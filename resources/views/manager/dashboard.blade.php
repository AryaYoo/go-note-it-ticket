@extends('layouts.app')
@section('title', 'Dashboard Manager')
@section('page-title', 'Dashboard Manager')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .manager-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 18px 20px;
        border-left: 4px solid var(--border);
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .stat-card.total { border-left-color: var(--muted); }
    .stat-card.open { border-left-color: var(--primary); }
    .stat-card.progress { border-left-color: var(--warning); }
    .stat-card.resolved { border-left-color: var(--success); }
    
    .stat-label {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--text);
    }
    .stat-card.open .stat-value { color: var(--primary); }
    .stat-card.progress .stat-value { color: var(--warning); }
    .stat-card.resolved .stat-value { color: var(--success); }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .chart-box {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .chart-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 16px;
    }
    .chart-container {
        position: relative;
        height: 260px;
        width: 100%;
    }

    .table-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .table-clean {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .table-clean th {
        background: #F9FAFB;
        padding: 10px 14px;
        font-weight: 600;
        font-size: 11.5px;
        text-transform: uppercase;
        color: var(--muted);
        border-bottom: 1px solid var(--border);
    }
    .table-clean td {
        padding: 12px 14px;
        border-bottom: 1px solid #F3F4F6;
        color: var(--text);
    }
    .table-clean tr:last-child td {
        border-bottom: none;
    }

    /* Problematic Devices Section */
    .device-section-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        margin-bottom: 24px;
    }
    .device-section-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .device-section-sub {
        font-size: 12px;
        color: var(--muted);
        margin-top: 2px;
    }
    .device-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FECACA;
    }
    .device-chart-wrap {
        position: relative;
        height: 290px;
        width: 100%;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #F3F4F6;
    }
    .rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        background: #F3F4F6;
        color: #4B5563;
    }
    .rank-badge.rank-1 { background: #FEE2E2; color: #B91C1C; }
    .rank-badge.rank-2 { background: #FFEDD5; color: #C2410C; }
    .rank-badge.rank-3 { background: #FEF3C7; color: #B45309; }
    .ticket-ref-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .ticket-ref-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        background: #F8FAFC;
        color: #1E293B;
        border: 1px solid #E2E8F0;
        transition: all .15s ease;
    }
    .ticket-ref-chip:hover {
        background: #EFF6FF;
        border-color: #93C5FD;
        color: #1D4ED8;
    }
    .ticket-ref-chip .ref-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .ticket-ref-chip .ref-date {
        font-weight: 400;
        font-size: 10.5px;
        color: var(--muted);
    }
    .ticket-ref-more-btn {
        background: #F3F4F6;
        border: 1px solid #E5E7EB;
        color: #374151;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        cursor: pointer;
    }
    .ticket-ref-more-btn:hover {
        background: #E5E7EB;
    }
    .ticket-ref-hidden {
        display: none;
    }
    .ticket-ref-list.expanded .ticket-ref-hidden {
        display: inline-flex;
    }
    .device-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-end;
        padding: 12px 14px;
        background: #F9FAFB;
        border: 1px solid var(--border);
        border-radius: 8px;
        margin-bottom: 16px;
    }
    .device-filter-field {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 150px;
        flex: 1 1 160px;
    }
    .device-filter-field label {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .device-filter-control {
        height: 34px;
        padding: 0 10px;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        background: #fff;
        font-size: 12.5px;
        color: var(--text);
        font-family: inherit;
    }
    .device-filter-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
    }
    .device-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .source-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .source-badge-asset {
        background: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #BFDBFE;
    }
    .source-badge-non-asset {
        background: #FFFBEB;
        color: #B45309;
        border: 1px solid #FDE68A;
    }
    .chart-source-legend {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        font-size: 11.5px;
        color: var(--muted);
        margin-bottom: 10px;
    }
    .chart-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
    }
    .chart-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        display: inline-block;
    }
</style>
@endpush

@section('content')
<div class="page-header" style="margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 20px; font-weight: 700; color: var(--text);">Ringkasan Tiket {{ auth()->user()->divisi ?: (str_starts_with(auth()->user()->name, 'Manager ') ? substr(auth()->user()->name, 8) : auth()->user()->name) }}</h1>
        <div class="page-header-sub">Ikhtisar metrik tiket, progres pengerjaan, dan distribusi toko</div>
    </div>
</div>

{{-- KPI Summary Cards --}}
<div class="manager-stats-grid">
    <div class="stat-card total">
        <div class="stat-label">Total Tiket</div>
        <div class="stat-value">{{ $totalTickets }}</div>
    </div>
    <div class="stat-card open">
        <div class="stat-label">Tiket Open</div>
        <div class="stat-value">{{ $openTickets }}</div>
    </div>
    <div class="stat-card progress">
        <div class="stat-label">Sedang Diproses</div>
        <div class="stat-value">{{ $inProgressTickets }}</div>
    </div>
    <div class="stat-card resolved">
        <div class="stat-label">Selesai / Ditutup</div>
        <div class="stat-value">{{ $resolvedTickets + $closedTickets }}</div>
    </div>
</div>

{{-- Charts Row --}}
<div class="charts-grid">
    <div class="chart-box">
        <div class="chart-title">Berdasarkan Status</div>
        <div class="chart-container">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
    <div class="chart-box">
        <div class="chart-title">Berdasarkan Kategori</div>
        <div class="chart-container">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

{{-- Perangkat & Laporan Non-Aset Paling Banyak Bermasalah & Referensi Tiket --}}
@php
    $hasDeviceFilter = ($deviceSource !== '') || ($deviceType !== '') || !empty($deviceStoreId) || ($deviceTicketStatus !== '') || ($deviceSearch !== '');
    $topDeviceChartData = $topProblematicDevices->take(10)->map(function ($item) {
        return [
            'label'       => $item->chart_label,
            'count'       => (int) $item->tickets_count,
            'source_type' => $item->source_type,
        ];
    })->values();
@endphp
<div class="device-section-card" id="problematic-devices">
    <div class="device-section-header">
        <div>
            <div class="chart-title" style="margin-bottom: 0;">Perangkat &amp; Laporan Non-Aset Paling Banyak Bermasalah</div>
            <div class="device-section-sub">Peringkat perangkat aset terdaftar maupun laporan non-aset berdasarkan nama toko pada Master Data (tiket tanpa nama toko Master Data tidak ditampilkan)</div>
        </div>
        @if($totalAffectedDevices > 0)
            <span class="device-summary-pill">
                @if($hasDeviceFilter)
                    {{ $totalFilteredAffectedDevices }} dari {{ $totalAffectedDevices }} Item ({{ $totalFilteredAssetCount }} Aset · {{ $totalFilteredNonAssetCount }} Non-Aset)
                @else
                    {{ $totalAffectedDevices }} Item Terdampak ({{ $totalAffectedAssets }} Aset · {{ $totalNonAssetGroups }} Non-Aset)
                @endif
            </span>
        @endif
    </div>

    @if($totalAffectedDevices > 0)
        <form method="GET" action="{{ route('manager.dashboard') }}#problematic-devices" class="device-filter-bar">
            <div class="device-filter-field">
                <label for="filter-device-source">Sumber Laporan</label>
                <select id="filter-device-source" name="device_source" class="device-filter-control" onchange="this.form.submit()">
                    <option value="" {{ $deviceSource === '' ? 'selected' : '' }}>Semua (Aset + Non-Aset)</option>
                    <option value="asset" {{ $deviceSource === 'asset' ? 'selected' : '' }}>Aset Terdaftar</option>
                    <option value="non_asset" {{ $deviceSource === 'non_asset' ? 'selected' : '' }}>Non-Aset (Tiket Langsung)</option>
                </select>
            </div>

            <div class="device-filter-field">
                <label for="filter-device-type">Tipe / Kategori</label>
                <select id="filter-device-type" name="device_type" class="device-filter-control" onchange="this.form.submit()">
                    <option value="">Semua Tipe / Kategori</option>
                    @foreach($deviceTypes as $t)
                        <option value="{{ $t }}" {{ $deviceType === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="device-filter-field" style="flex: 1.4 1 200px;">
                <label for="filter-device-store">Toko (Master Data)</label>
                <select id="filter-device-store" name="device_store" class="device-filter-control" onchange="this.form.submit()">
                    <option value="">Semua Toko</option>
                    @foreach($deviceStores as $s)
                        <option value="{{ $s->id }}" {{ (int) $deviceStoreId === (int) $s->id ? 'selected' : '' }}>
                            {{ $s->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="device-filter-field">
                <label for="filter-device-status">Status Tiket</label>
                <select id="filter-device-status" name="device_ticket_status" class="device-filter-control" onchange="this.form.submit()">
                    <option value="" {{ $deviceTicketStatus === '' ? 'selected' : '' }}>Semua Status</option>
                    <option value="active" {{ $deviceTicketStatus === 'active' ? 'selected' : '' }}>Masih Aktif (Belum Selesai)</option>
                    <option value="closed" {{ $deviceTicketStatus === 'closed' ? 'selected' : '' }}>Sudah Selesai</option>
                </select>
            </div>

            <div class="device-filter-field" style="flex: 1.4 1 200px;">
                <label for="filter-device-search">Cari Perangkat / Kategori / Tiket</label>
                <input type="text"
                       id="filter-device-search"
                       name="device_search"
                       value="{{ $deviceSearch }}"
                       placeholder="Contoh: CCTV, POS, Modem, IT-..."
                       class="device-filter-control">
            </div>

            <div class="device-filter-actions">
                <button type="submit" class="btn btn-primary" style="height: 34px; padding: 0 14px;">Filter</button>
                @if($hasDeviceFilter)
                    <a href="{{ route('manager.dashboard') }}#problematic-devices" class="btn btn-secondary" style="height: 34px; padding: 0 12px;">Reset</a>
                @endif
            </div>
        </form>
    @endif

    @if($topProblematicDevices->isNotEmpty())
        <div class="chart-source-legend">
            <span class="chart-legend-item">
                <span class="chart-legend-dot" style="background: #2563EB;"></span>
                Aset Terdaftar
            </span>
            <span class="chart-legend-item">
                <span class="chart-legend-dot" style="background: #F59E0B;"></span>
                Non-Aset (Tiket Langsung)
            </span>
        </div>
        <div class="device-chart-wrap">
            <canvas id="problematicDevicesChart"></canvas>
        </div>

        <div style="overflow-x: auto;">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Perangkat / Kategori</th>
                        <th>Sumber</th>
                        <th>Toko</th>
                        <th style="text-align: center; width: 120px;">Jumlah Tiket</th>
                        <th>Referensi Tiket</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProblematicDevices as $idx => $device)
                        @php
                            $rank = $idx + 1;
                            $rankClass = $rank <= 3 ? "rank-{$rank}" : '';
                            $activeCount = $device->tickets->filter(fn($t) => !in_array($t->status, ['Closed', 'Selesai']))->count();
                            $visibleTickets = $device->tickets->take(3);
                            $extraTickets = $device->tickets->slice(3);
                        @endphp
                        <tr>
                            <td>
                                <span class="rank-badge {{ $rankClass }}">{{ $rank }}</span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span class="badge {{ $device->type_badge_class }}">{{ $device->type }}</span>
                                    <span style="font-weight: 600;">{{ $device->name }}</span>
                                </div>
                                @if($device->serial_number)
                                    <div style="font-size: 11px; color: var(--muted); margin-top: 2px;">SN: {{ $device->serial_number }}</div>
                                @endif
                            </td>
                            <td>
                                @if($device->source_type === 'asset')
                                    <span class="source-badge source-badge-asset">Aset</span>
                                @else
                                    <span class="source-badge source-badge-non-asset">Non-Aset</span>
                                @endif
                            </td>
                            <td style="font-weight: 500;">
                                {{ $device->location }}
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: #FEF2F2; color: #DC2626; font-weight: 700; padding: 3px 10px; border-radius: 12px;">
                                    {{ $device->tickets_count }} tiket
                                </span>
                                @if($activeCount > 0)
                                    <div style="font-size: 10.5px; color: #D97706; font-weight: 600; margin-top: 3px;">
                                        {{ $activeCount }} masih aktif
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="ticket-ref-list" id="device-refs-{{ $device->key }}">
                                    @foreach($visibleTickets as $t)
                                        @php
                                            $dotColor = match(strtolower($t->status ?? '')) {
                                                'open' => '#3B82F6',
                                                'in progress' => '#F59E0B',
                                                'eskalasi' => '#EF4444',
                                                'resolved', 'closed', 'selesai' => '#10B981',
                                                default => '#9CA3AF',
                                            };
                                        @endphp
                                        <a href="{{ route('tickets.show', $t) }}"
                                           class="ticket-ref-chip"
                                           title="{{ $t->status }} — {{ \Illuminate\Support\Str::limit($t->deskripsi_kendala, 80) }}">
                                            <span class="ref-dot" style="background: {{ $dotColor }};"></span>
                                            <span>{{ $t->nomor_tiket }}</span>
                                            @if($t->tanggal_kejadian)
                                                <span class="ref-date">{{ $t->tanggal_kejadian->format('d/m/y') }}</span>
                                            @endif
                                        </a>
                                    @endforeach

                                    @foreach($extraTickets as $t)
                                        @php
                                            $dotColor = match(strtolower($t->status ?? '')) {
                                                'open' => '#3B82F6',
                                                'in progress' => '#F59E0B',
                                                'eskalasi' => '#EF4444',
                                                'resolved', 'closed', 'selesai' => '#10B981',
                                                default => '#9CA3AF',
                                            };
                                        @endphp
                                        <a href="{{ route('tickets.show', $t) }}"
                                           class="ticket-ref-chip ticket-ref-hidden"
                                           title="{{ $t->status }} — {{ \Illuminate\Support\Str::limit($t->deskripsi_kendala, 80) }}">
                                            <span class="ref-dot" style="background: {{ $dotColor }};"></span>
                                            <span>{{ $t->nomor_tiket }}</span>
                                            @if($t->tanggal_kejadian)
                                                <span class="ref-date">{{ $t->tanggal_kejadian->format('d/m/y') }}</span>
                                            @endif
                                        </a>
                                    @endforeach

                                    @if($extraTickets->isNotEmpty())
                                        <button type="button"
                                                class="ticket-ref-more-btn"
                                                data-extra-count="{{ $extraTickets->count() }}"
                                                onclick="toggleTicketRefs('device-refs-{{ $device->key }}', this)">
                                            +{{ $extraTickets->count() }} lainnya
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; color: var(--muted); padding: 28px 16px; font-size: 13px;">
            {{ $hasDeviceFilter ? 'Tidak ada perangkat atau laporan non-aset yang sesuai dengan filter.' : 'Belum ada data tiket gangguan.' }}
        </div>
    @endif
</div>

{{-- Division / Toko Breakdown --}}
<div class="table-card">
    <div class="chart-title" style="margin-bottom: 12px;">Distribusi Tiket Berdasarkan Divisi / Toko</div>
    <div style="overflow-x: auto;">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Divisi / Toko</th>
                    <th style="text-align: right;">Jumlah Tiket</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ticketsByDivisi as $stat)
                <tr>
                    <td style="font-weight: 500;">{{ $stat->divisi_toko ?: 'Umum / Tidak Disebutkan' }}</td>
                    <td style="text-align: right;">
                        <span class="badge" style="background: #EFF6FF; color: var(--primary); font-weight: 600; padding: 3px 10px; border-radius: 12px;">
                            {{ $stat->count }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="text-align: center; color: var(--muted); padding: 24px;">Tidak ada data tiket.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Status Chart
        const statusData = @json($ticketsByStatus);
        const statusLabels = statusData.map(item => item.status || 'Lainnya');
        const statusCounts = statusData.map(item => item.count);

        const statusColorMap = {
            'open': '#3b82f6',
            'in progress': '#f59e0b',
            'resolved': '#10b981',
            'closed': '#059669',
            'eskalasi': '#ef4444'
        };

        const statusColors = statusLabels.map(s => statusColorMap[s.toLowerCase()] || '#9ca3af');

        if (document.getElementById('statusChart')) {
            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusCounts,
                        backgroundColor: statusColors,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' }
                    }
                }
            });
        }

        // Category Chart
        const categoryData = @json($ticketsByCategory);
        const categoryLabels = categoryData.map(item => item.kategori || 'Tanpa Kategori');
        const categoryCounts = categoryData.map(item => item.count);

        if (document.getElementById('categoryChart')) {
            new Chart(document.getElementById('categoryChart'), {
                type: 'bar',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        label: 'Jumlah Tiket',
                        data: categoryCounts,
                        backgroundColor: '#2563EB',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }

        if (typeof window.initSearchableSelect === 'function') {
            window.initSearchableSelect('filter-device-store', {
                placeholder: 'Semua Toko',
                searchPlaceholder: 'Cari nama toko...',
                emptyText: 'Toko tidak ditemukan',
                triggerHeight: '34px',
            });
        }

        // Problematic Devices Chart (Top 10: Aset + Non-Aset)
        const problematicDevices = @json($topDeviceChartData);
        if (document.getElementById('problematicDevicesChart') && problematicDevices.length > 0) {
            new Chart(document.getElementById('problematicDevicesChart'), {
                type: 'bar',
                data: {
                    labels: problematicDevices.map(item => item.label),
                    datasets: [{
                        label: 'Jumlah Tiket',
                        data: problematicDevices.map(item => item.count),
                        backgroundColor: problematicDevices.map(item => item.source_type === 'non_asset' ? '#F59E0B' : '#2563EB'),
                        borderRadius: 6,
                        barThickness: 18,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }
    });

    function toggleTicketRefs(containerId, btn) {
        const el = document.getElementById(containerId);
        if (!el) return;
        const expanded = el.classList.toggle('expanded');
        const extraCount = btn.getAttribute('data-extra-count') || '';
        btn.textContent = expanded ? 'Tutup' : `+${extraCount} lainnya`;
    }
</script>
@endpush
