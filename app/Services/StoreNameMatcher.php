<?php

namespace App\Services;

use App\Models\Store;
use App\Models\Ticket;
use Illuminate\Support\Collection;

class StoreNameMatcher
{
    /**
     * Common shorthand / spelling aliases keyed by lowercased canonical Store::name.
     */
    private const STORE_ALIASES = [
        'asia plaza sumedang'         => ['plaza asia sumedang'],
        'bandung indah plaza'         => ['bip'],
        'beachwalk bali mall'         => ['beachwalk'],
        'bg junction'                 => ['bgj'],
        'center point medan'          => ['centre point medan', 'center point', 'centre point'],
        'ciputra seraya pekanbaru'    => ['ciputra seraya'],
        'citimall garut'              => ['ctm garut'],
        'citylink bandung'            => ['citylink'],
        'ciwalk bandung'              => ['ciwalk'],
        'csb mall'                    => ['csb'],
        'delipark mall medan'         => ['delipark medan', 'deli park medan', 'delipark', 'deli park'],
        'discovery mall bali'         => ['discovery mall'],
        'grage mall'                  => ['grage'],
        'grand metropolitan'          => ['gmm'],
        'green sedayu mall'           => ['green sedayu'],
        'gresik mall'                 => ['gressmall'],
        'jatinangor town square'      => ['jatos'],
        'karawang central park'       => ['kcp'],
        'kediri town square'          => ['ketos'],
        'level 21 bali'               => ['level 21 mall', 'level 21'],
        'lippo ekalokasari bogor'     => ['ekalokasari'],
        'lippo keramat jati'          => ['lippo kramat jati'],
        'lw alam sutera'              => ['lw alsut', 'alam sutera'],
        'lw grand wisata'             => ['grand wisata'],
        'lw kota wisata'              => ['kota wisata'],
        'mal artha gading'            => ['mag'],
        'malang city point'           => ['mcp'],
        'mall bassura'                => ['bassura mall', 'bassura'],
        'mall olympic garden'         => ['mog'],
        'manhattan mall medan'        => ['manhattan medan'],
        'margo city'                  => ['margocity'],
        'metropolitan mall bekasi'    => ['mm bekasi'],
        'metropolitan mall cileungsi' => ['mm cileungsi', 'cilengusi'],
        'pacific mall tegal'          => ['pasific tegal', 'pacific tegal'],
        'pakuwon trade center'        => ['ptc'],
        'palembang square'            => ['ps mall'],
        'plaza malioboro'             => ['malioboro', 'malio'],
        'plaza medan fair'            => ['medan fair'],
        'resinda mall'                => ['resinda'],
        'ringroad city walk'          => ['ringroad citywalk'],
        'royal plaza'                 => ['heaven scent — royal', 'heaven scent - royal', 'hs royal'],
        'ska mall pekanbaru'          => ['ska pekanbaru'],
        'sleman city hall'            => ['sch', 'seleman city hall'],
        'summarecon bandung'          => ['sumarecon bandung'],
        'suncity sidoarjo'            => ['suncity sda'],
        'sunrise mojokerto'           => ['sunrise'],
        'tangerang city mall'         => ['tangcity', 'tangcit'],
        'the kings bandung'           => ['the kings'],
        'the park sawangan'           => ['park sawangan'],
        'the park semarang'           => ['park semarang'],
        'the park solo'               => ['park solo'],
        'tunjungan plaza'             => ['game tp'],
        'unimas district'             => ['unimas distrik', 'unimas'],
    ];

    /**
     * Compiled patterns sorted longest-first to prefer specific store names.
     *
     * @var array<int, array{store: Store, needle: string, compact: bool}>
     */
    private array $patterns = [];

    /** @var Collection<int, Store> */
    private Collection $storesById;

    public function __construct(Collection $stores)
    {
        $this->storesById = $stores->keyBy('id');
        $this->compilePatterns($stores);
    }

    /**
     * Extract all Master Data stores referenced inside a ticket report.
     * Excludes reporter name (`nama_pelapor`) and non-store divisions; returns empty if none found.
     *
     * @return Collection<int, Store>
     */
    public function matchTicket(Ticket $ticket): Collection
    {
        $matched = [];

        if ($ticket->store_id && $this->storesById->has($ticket->store_id)) {
            $store = $this->storesById->get($ticket->store_id);
            $matched[$store->id] = $store;
        }

        $reportText = strtolower(implode(' ', [
            $ticket->deskripsi_kendala ?? '',
            $ticket->dampak_operasional ?? '',
            $ticket->catatan ?? '',
        ]));

        if ($reportText !== '') {
            $this->scanText($reportText, $matched, true);
        }

        // Only inspect divisi_toko when report body didn't yield a store and it isn't a division/role prefix.
        if (empty($matched)) {
            $divisi = strtolower(trim((string) ($ticket->divisi_toko ?? '')));
            if (
                $divisi !== '' &&
                !preg_match('/^(manager|spv|staff|tim|oc|admin|hr|finance|audit|procurement|marketing|crm|bd|traffic|cs|kernet|operasional|head office|office|gudang|kantor|satelit)\b/i', $divisi)
            ) {
                $this->scanText($divisi, $matched, false);
            }
        }

        return collect($matched)->values();
    }

    private function compilePatterns(Collection $stores): void
    {
        $patterns = [];

        foreach ($stores as $store) {
            $nameLower = strtolower(trim((string) $store->name));

            // "Heaven Scent (BGJ Unit)" must match its branch instead of the brand prefix "Heaven Scent".
            if ($nameLower === 'heaven scent') {
                $branchLower = strtolower(trim((string) ($store->branch ?? '')));
                if ($branchLower !== '') {
                    $patterns[] = ['store' => $store, 'needle' => $branchLower, 'compact' => false];
                    if (str_contains($branchLower, 'bgj')) {
                        $patterns[] = ['store' => $store, 'needle' => 'unit bgj', 'compact' => false];
                    }
                }
                continue;
            }

            if ($nameLower !== '') {
                $patterns[] = ['store' => $store, 'needle' => $nameLower, 'compact' => true];
            }

            foreach (self::STORE_ALIASES[$nameLower] ?? [] as $alias) {
                $patterns[] = ['store' => $store, 'needle' => $alias, 'compact' => strlen(str_replace(' ', '', $alias)) >= 8];
            }
        }

        usort($patterns, fn($a, $b) => strlen($b['needle']) <=> strlen($a['needle']));
        $this->patterns = $patterns;
    }

    private function scanText(string $textLower, array &$matched, bool $allowCompact): void
    {
        $workingText = $textLower;
        $compactText = $allowCompact ? str_replace(' ', '', $textLower) : '';

        foreach ($this->patterns as $pattern) {
            $needle = $pattern['needle'];
            $regex = '/\b' . preg_quote($needle, '/') . '\b/i';

            if (preg_match($regex, $workingText)) {
                $matched[$pattern['store']->id] = $pattern['store'];
                $workingText = preg_replace($regex, ' ', $workingText) ?? $workingText;
                continue;
            }

            if ($allowCompact && $pattern['compact']) {
                $compactNeedle = str_replace(' ', '', $needle);
                if (strlen($compactNeedle) >= 8 && str_contains($compactText, $compactNeedle)) {
                    $matched[$pattern['store']->id] = $pattern['store'];
                    $compactText = str_replace($compactNeedle, ' ', $compactText);
                }
            }
        }
    }
}
