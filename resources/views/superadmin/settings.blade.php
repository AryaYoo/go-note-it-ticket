@extends('layouts.app')
@section('title', 'Super Admin — Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@push('head')
<style>
    .settings-container {
        max-width: 820px;
    }
    .settings-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        margin-bottom: 24px;
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }
    .settings-card-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        background: #FAFAFA;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease;
    }
    .settings-card-header:hover {
        background: #F4F5F7;
    }
    .settings-card.is-collapsed .settings-card-header {
        border-bottom: none;
    }
    .settings-card.is-collapsed .settings-card-body {
        display: none;
    }
    .card-collapse-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        color: var(--muted);
        cursor: pointer;
        transition: all 0.2s ease;
        padding: 0;
        flex-shrink: 0;
    }
    .card-collapse-btn:hover {
        background: #E5E7EB;
        color: var(--text);
    }
    .card-collapse-btn svg {
        transition: transform 0.25s ease;
    }
    .settings-card.is-collapsed .card-collapse-btn svg {
        transform: rotate(-90deg);
    }
    .settings-card-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--text);
    }
    .settings-card-desc {
        font-size: 12px;
        color: var(--muted);
        margin-top: 2px;
    }
    .settings-item {
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        border-bottom: 1px solid #F3F4F6;
    }
    .settings-item:last-child {
        border-bottom: none;
    }
    .settings-info {
        flex: 1;
    }
    .settings-label {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 4px;
    }
    .settings-subtext {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.5;
    }

    /* iOS-style toggle switch */
    .switch {
        position: relative;
        display: inline-block;
        width: 48px;
        height: 26px;
        flex-shrink: 0;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #D1D5DB;
        transition: .25s ease;
        border-radius: 26px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .25s ease;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    input:checked + .slider {
        background-color: #7C3AED;
    }
    input:focus + .slider {
        box-shadow: 0 0 1px #7C3AED;
    }
    input:checked + .slider:before {
        transform: translateX(22px);
    }

    /* Preview Box */
    .preview-section {
        background: #F9FAFB;
        border: 1px dashed var(--border);
        border-radius: 8px;
        padding: 20px;
        margin-top: 14px;
    }
    .preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .preview-badge {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
    }
    .preview-status {
        font-size: 11.5px;
        font-weight: 600;
    }
    .preview-demo-box {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 14px;
        text-align: center;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.6;
        transition: opacity 0.3s ease, filter 0.3s ease;
    }
    .preview-demo-box.hidden-state {
        opacity: 0.35;
        filter: grayscale(1);
    }

    .quota-company-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 12px 16px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')
<div class="settings-container">
    <div class="page-header" style="margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 20px; font-weight: 700; color: var(--text);">Pengaturan Sistem</h1>
            <div class="page-header-sub">Konfigurasi visibilitas halaman login global dan pemantauan kuota Gemini AI</div>
        </div>
    </div>

    <!-- Card 1: Tampilan & Aksesibilitas Login -->
    <div class="settings-card" id="card-settings-login" data-card-id="settings-login">
        <div class="settings-card-header" style="display: flex; align-items: center; justify-content: space-between; gap: 16px;" onclick="toggleCardCollapse('card-settings-login', event)">
            <div style="flex: 1; min-width: 0;">
                <div class="settings-card-title">Tampilan &amp; Aksesibilitas Login</div>
                <div class="settings-card-desc">Atur elemen yang tampil untuk pengguna umum saat membuka form autentikasi</div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                <button type="button" class="card-collapse-btn" aria-label="Minimize Card" title="Minimize / Perluas">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        <div class="settings-card-body">
            <form id="settings-form" action="{{ route('superadmin.settings.update') }}" method="POST">
                @csrf

                <div class="settings-item">
                    <div class="settings-info">
                        <div class="settings-label">Tampilkan Info Akun Demo</div>
                        <div class="settings-subtext">
                            Menampilkan informasi bantuan kredensial default demo (<em>Staff IT</em>, <em>Manager IT</em> &amp; <em>Super Admin</em>) di bawah tombol masuk pada halaman login.
                        </div>
                    </div>
                    <div>
                        <label class="switch" title="Toggle Tampilkan / Sembunyikan Info Demo">
                            <input type="checkbox" id="toggle-demo" name="show_demo_credentials" value="1" {{ $showDemoCredentials ? 'checked' : '' }} onchange="handleToggle(this)">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

                <div style="padding: 0 22px 22px 22px;">
                    <div class="preview-section">
                        <div class="preview-header">
                            <span class="preview-badge">Preview Elemen Halaman Login:</span>
                            <span id="preview-status" class="preview-status" style="color: {{ $showDemoCredentials ? 'var(--success)' : 'var(--danger)' }};">
                                {{ $showDemoCredentials ? '● Aktif (Tampil di Login)' : '○ Tersembunyi (Disembunyikan)' }}
                            </span>
                        </div>

                        <div id="demo-preview-card" class="preview-demo-box {{ $showDemoCredentials ? '' : 'hidden-state' }}" style="padding: 12px;">
                            <div style="font-size:11px;font-weight:600;color:var(--text-secondary,#64748B);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;text-align:center;">
                                Akun Demo (Klik untuk Isi Otomatis)
                            </div>
                            <div style="display:flex;flex-direction:column;gap:6px;font-size:11.5px;">
                                <div style="display:flex;justify-content:space-between;align-items:center;background:#fff;border:1px solid #E2E8F0;border-radius:5px;padding:5px 8px;">
                                    <span><strong>Staff IT:</strong> <code>it</code> / <code>it</code></span>
                                    <span style="color:#2563EB;font-weight:600;font-size:10px;">Gunakan &rsaquo;</span>
                                </div>
                                <div style="display:flex;justify-content:space-between;align-items:center;background:#fff;border:1px solid #E2E8F0;border-radius:5px;padding:5px 8px;">
                                    <span><strong>Manager IT:</strong> <code>managerit@gmail.com</code> / <code>password</code></span>
                                    <span style="color:#2563EB;font-weight:600;font-size:10px;">Gunakan &rsaquo;</span>
                                </div>
                                <div style="display:flex;justify-content:space-between;align-items:center;background:#fff;border:1px solid #E2E8F0;border-radius:5px;padding:5px 8px;">
                                    <span><strong>Super Admin:</strong> <code>superadmin@system.local</code> / <code>admin123</code></span>
                                    <span style="color:#2563EB;font-weight:600;font-size:10px;">Gunakan &rsaquo;</span>
                                </div>
                            </div>
                            <div style="margin-top:6px;font-size:10px;color:#94A3B8;text-align:center;">
                                Tersedia juga alias: <em>staff@gonote.id</em> &amp; <em>admin@hsitoperasional.com</em>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Perusahaan untuk Pemantauan Kuota Gemini --}}
    <form method="GET" action="{{ route('superadmin.settings') }}" class="quota-company-bar">
        <div>
            <div style="font-size: 13px; font-weight: 600; color: var(--text);">Pemantauan Kuota Gemini AI per Perusahaan</div>
            <div style="font-size: 11.5px; color: var(--muted);">Pilih perusahaan untuk melihat penggunaan request &amp; token hari ini</div>
        </div>
        <select name="company_id" class="form-input" style="width: auto; min-width: 220px; padding: 7px 10px; font-size: 12.5px;" onchange="this.form.submit()">
            @foreach($companies as $c)
                <option value="{{ $c->id }}" {{ $selectedCompany && $selectedCompany->id === $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
            <option value="global" {{ !$selectedCompany ? 'selected' : '' }}>Global (Default Sistem)</option>
        </select>
    </form>

    <!-- Card 2: Kuota Gemini AI - Analisis Tiket -->
    <div class="settings-card" id="card-gemini-tiket" data-card-id="gemini-tiket">
        <div class="settings-card-header" style="display: flex; align-items: center; justify-content: space-between; gap: 16px;" onclick="toggleCardCollapse('card-gemini-tiket', event)">
            <div style="flex: 1; min-width: 0;">
                <div class="settings-card-title">Pemantauan Kuota Gemini AI (Analisis Tiket)</div>
                <div class="settings-card-desc">
                    Estimasi penggunaan request &amp; token harian — <strong>{{ $selectedCompany ? $selectedCompany->name : 'Global (Default)' }}</strong>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                @if(!$geminiStats['has_api_key'])
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #FEE2E2; color: #DC2626;">API Key Belum Diisi</span>
                @elseif(!empty($geminiStats['last_error']))
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #FEF3C7; color: #D97706;">{{ $geminiStats['last_error'] }}</span>
                @elseif($geminiStats['remaining_requests'] <= 0)
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #FEE2E2; color: #DC2626;">Limit Habis</span>
                @else
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #DCFCE7; color: #16A34A;">● Siap Digunakan</span>
                @endif
                <button type="button" class="card-collapse-btn" aria-label="Minimize Card" title="Minimize / Perluas">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        <div class="settings-card-body">
            <div style="padding: 20px 22px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 14px; margin-bottom: 18px;">
                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Request Hari Ini</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--text);">
                            {{ $geminiStats['used_requests'] }} <span style="font-size: 12px; font-weight: 400; color: var(--muted);">/ {{ $geminiStats['daily_limit'] }}</span>
                        </div>
                    </div>

                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Sisa Request</div>
                        <div style="font-size: 18px; font-weight: 700; color: {{ $geminiStats['remaining_requests'] > 0 ? '#16A34A' : '#DC2626' }};">
                            {{ $geminiStats['remaining_requests'] }} <span style="font-size: 11px; font-weight: 400; color: var(--muted);">tersisa</span>
                        </div>
                    </div>

                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Token Terpakai</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--text);">
                            {{ number_format($geminiStats['used_tokens']) }}
                        </div>
                    </div>

                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Model Aktif</div>
                        <div style="font-size: 12.5px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $geminiStats['model'] }}">
                            {{ $geminiStats['model'] }}
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 14px;">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--muted); margin-bottom: 5px;">
                        <span>Beban Kuota Harian</span>
                        <span>{{ $geminiStats['percentage'] }}%</span>
                    </div>
                    <div style="width: 100%; height: 7px; background: #E5E7EB; border-radius: 4px; overflow: hidden;">
                        <div style="width: {{ $geminiStats['percentage'] }}%; height: 100%; background: {{ $geminiStats['percentage'] >= 100 ? '#DC2626' : ($geminiStats['percentage'] >= 80 ? '#D97706' : '#2563EB') }}; border-radius: 4px; transition: width 0.3s ease;"></div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 11.5px; color: var(--muted); border-top: 1px solid #F3F4F6; padding-top: 12px;">
                    <div>
                        ℹ️ Kuota harian akun gratis di-reset otomatis setiap pukul 07:00 WIB.
                    </div>
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <form action="{{ route('superadmin.settings.reset-gemini') }}" method="POST" onsubmit="return confirm('Reset statistik kuota analisis tiket hari ini?')">
                            @csrf
                            <input type="hidden" name="type" value="tiket">
                            @if($selectedCompany)
                                <input type="hidden" name="company_id" value="{{ $selectedCompany->id }}">
                            @endif
                            <button type="submit" style="background: none; border: none; color: var(--muted); text-decoration: underline; font-size: 11px; cursor: pointer; padding: 0;">Reset Hitungan</button>
                        </form>
                        <a href="https://ai.dev/rate-limit" target="_blank" rel="noopener noreferrer" style="color: #2563EB; text-decoration: none; font-weight: 500;">
                            Cek Resmi di AI Studio ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Kuota Gemini AI - Chat Dokumentasi -->
    <div class="settings-card" id="card-gemini-doc" data-card-id="gemini-doc">
        <div class="settings-card-header" style="display: flex; align-items: center; justify-content: space-between; gap: 16px;" onclick="toggleCardCollapse('card-gemini-doc', event)">
            <div style="flex: 1; min-width: 0;">
                <div class="settings-card-title">Pemantauan Kuota Gemini AI (Chat Dokumentasi)</div>
                <div class="settings-card-desc">
                    Estimasi penggunaan request &amp; token harian — <strong>{{ $selectedCompany ? $selectedCompany->name : 'Global (Default)' }}</strong>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                @if(!$docGeminiStats['has_api_key'])
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #FEE2E2; color: #DC2626;">API Key Belum Diisi</span>
                @elseif(!empty($docGeminiStats['last_error']))
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #FEF3C7; color: #D97706;">{{ $docGeminiStats['last_error'] }}</span>
                @elseif($docGeminiStats['remaining_requests'] <= 0)
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #FEE2E2; color: #DC2626;">Limit Habis</span>
                @else
                    <span style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 12px; background: #DCFCE7; color: #16A34A;">● Siap Digunakan</span>
                @endif
                <button type="button" class="card-collapse-btn" aria-label="Minimize Card" title="Minimize / Perluas">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        <div class="settings-card-body">
            <div style="padding: 20px 22px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 14px; margin-bottom: 18px;">
                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Request Hari Ini</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--text);">
                            {{ $docGeminiStats['used_requests'] }} <span style="font-size: 12px; font-weight: 400; color: var(--muted);">/ {{ $docGeminiStats['daily_limit'] }}</span>
                        </div>
                    </div>

                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Sisa Request</div>
                        <div style="font-size: 18px; font-weight: 700; color: {{ $docGeminiStats['remaining_requests'] > 0 ? '#16A34A' : '#DC2626' }};">
                            {{ $docGeminiStats['remaining_requests'] }} <span style="font-size: 11px; font-weight: 400; color: var(--muted);">tersisa</span>
                        </div>
                    </div>

                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Token Terpakai</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--text);">
                            {{ number_format($docGeminiStats['used_tokens']) }}
                        </div>
                    </div>

                    <div style="background: #F9FAFB; border: 1px solid var(--border); border-radius: 6px; padding: 12px 14px;">
                        <div style="font-size: 11px; color: var(--muted); margin-bottom: 4px; font-weight: 500;">Model Aktif</div>
                        <div style="font-size: 12.5px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $docGeminiStats['model'] }}">
                            {{ $docGeminiStats['model'] }}
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 14px;">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--muted); margin-bottom: 5px;">
                        <span>Beban Kuota Harian</span>
                        <span>{{ $docGeminiStats['percentage'] }}%</span>
                    </div>
                    <div style="width: 100%; height: 7px; background: #E5E7EB; border-radius: 4px; overflow: hidden;">
                        <div style="width: {{ $docGeminiStats['percentage'] }}%; height: 100%; background: {{ $docGeminiStats['percentage'] >= 100 ? '#DC2626' : ($docGeminiStats['percentage'] >= 80 ? '#D97706' : '#2563EB') }}; border-radius: 4px; transition: width 0.3s ease;"></div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 11.5px; color: var(--muted); border-top: 1px solid #F3F4F6; padding-top: 12px;">
                    <div>
                        ℹ️ Kuota harian akun gratis di-reset otomatis setiap pukul 07:00 WIB.
                    </div>
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <form action="{{ route('superadmin.settings.reset-gemini') }}" method="POST" onsubmit="return confirm('Reset statistik kuota chat dokumentasi hari ini?')">
                            @csrf
                            <input type="hidden" name="type" value="documentation">
                            @if($selectedCompany)
                                <input type="hidden" name="company_id" value="{{ $selectedCompany->id }}">
                            @endif
                            <button type="submit" style="background: none; border: none; color: var(--muted); text-decoration: underline; font-size: 11px; cursor: pointer; padding: 0;">Reset Hitungan</button>
                        </form>
                        <a href="https://ai.dev/rate-limit" target="_blank" rel="noopener noreferrer" style="color: #2563EB; text-decoration: none; font-weight: 500;">
                            Cek Resmi di AI Studio ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function handleToggle(checkbox) {
    const isChecked = checkbox.checked;
    const previewCard = document.getElementById('demo-preview-card');
    const previewStatus = document.getElementById('preview-status');

    if (isChecked) {
        previewCard.classList.remove('hidden-state');
        previewStatus.textContent = '● Aktif (Tampil di Login)';
        previewStatus.style.color = 'var(--success)';
    } else {
        previewCard.classList.add('hidden-state');
        previewStatus.textContent = '○ Tersembunyi (Disembunyikan)';
        previewStatus.style.color = 'var(--danger)';
    }

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    if (isChecked) {
        formData.append('show_demo_credentials', '1');
    }

    fetch('{{ route('superadmin.settings.update') }}', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: data.message || 'Pengaturan berhasil diperbarui',
                showConfirmButton: false,
                timer: 2000
            });
        }
    })
    .catch(err => {
        console.error('Save failed:', err);
        document.getElementById('settings-form').submit();
    });
}

function toggleCardCollapse(cardId, e) {
    if (e) {
        if (e.target.closest('a') || e.target.closest('input') || e.target.closest('select') || (e.target.closest('button') && !e.target.closest('.card-collapse-btn'))) {
            return;
        }
    }
    const card = document.getElementById(cardId);
    if (!card) return;

    card.classList.toggle('is-collapsed');
    const isCollapsed = card.classList.contains('is-collapsed');
    const storageKey = 'settings_card_collapsed_' + (card.dataset.cardId || cardId);
    try {
        localStorage.setItem(storageKey, isCollapsed ? '1' : '0');
    } catch (err) {}
}

document.addEventListener('DOMContentLoaded', function() {
    ['settings-login', 'gemini-tiket', 'gemini-doc'].forEach(cardId => {
        try {
            const isCollapsed = localStorage.getItem('settings_card_collapsed_' + cardId) === '1';
            const card = document.querySelector(`[data-card-id="${cardId}"]`);
            if (card && isCollapsed) {
                card.classList.add('is-collapsed');
            }
        } catch (err) {}
    });
});
</script>
@endpush
