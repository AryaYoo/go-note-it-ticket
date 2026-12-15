@extends('layouts.app')
@section('title', 'Super Admin — Migrasi Data')

@push('head')
<style>
    :root {
        --sa-purple:   #7C3AED;
        --sa-purple-l: #EDE9FE;
        --sa-indigo:   #4F46E5;
        --sa-green:    #059669;
        --sa-green-l:  #D1FAE5;
        --sa-amber:    #D97706;
        --sa-amber-l:  #FEF3C7;
        --sa-red:      #DC2626;
        --sa-red-l:    #FEE2E2;
    }

    .sa-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .sa-page-title { font-size: 20px; font-weight: 700; color: var(--text); }
    .sa-page-sub   { font-size: 13px; color: var(--muted); margin-top: 2px; }

    .mig-stats-panel {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 18px 20px;
        margin-bottom: 22px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .mig-stats-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    .mig-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
        gap: 10px;
    }
    .mig-stat-box {
        background: #F9FAFB;
        border: 1px solid #F3F4F6;
        border-radius: 8px;
        padding: 10px 12px;
    }
    .mig-stat-val {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.2;
    }
    .mig-stat-lbl {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        margin-top: 2px;
    }

    .mig-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 960px) {
        .mig-grid { grid-template-columns: 1fr; }
    }

    .mig-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .mig-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 12px;
        background: #FAFAFA;
    }
    .mig-card-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mig-card-title { font-size: 15px; font-weight: 700; color: var(--text); }
    .mig-card-sub   { font-size: 12px; color: var(--muted); margin-top: 1px; }
    .mig-card-body  { padding: 20px; }

    .mig-dropzone {
        border: 2px dashed #CBD5E1;
        border-radius: 10px;
        padding: 22px 16px;
        text-align: center;
        background: #F8FAFC;
        cursor: pointer;
        transition: border-color .15s, background .15s;
        margin-bottom: 16px;
    }
    .mig-dropzone:hover,
    .mig-dropzone.dragover {
        border-color: var(--sa-purple);
        background: #F5F3FF;
    }
    .mig-file-name {
        margin-top: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--sa-indigo);
    }

    .mig-option-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 16px;
    }
    .mig-option-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 13px;
        border: 1.5px solid var(--border);
        border-radius: 9px;
        cursor: pointer;
        transition: border-color .15s, background .15s;
    }
    .mig-option-card:hover {
        border-color: #C4B5FD;
        background: #FAFAFF;
    }
    .mig-option-card input[type="radio"] {
        margin-top: 3px;
        accent-color: var(--sa-purple);
        flex-shrink: 0;
    }
    .mig-option-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }
    .mig-option-desc {
        font-size: 11.5px;
        color: var(--muted);
        margin-top: 2px;
        line-height: 1.4;
    }

    .mig-option-card.danger-opt:hover {
        border-color: #FCA5A5;
        background: #FFFBFB;
    }
    .mig-option-card.danger-opt input[type="radio"] {
        accent-color: var(--sa-red);
    }

    .mig-notice {
        font-size: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 16px;
        line-height: 1.45;
    }
    .mig-notice-info {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1E40AF;
    }
    .mig-notice-danger {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .mig-form-group { margin-bottom: 14px; }
    .mig-label { display: block; font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 5px; }
    .mig-input {
        width: 100%;
        padding: 9px 12px;
        border-radius: 7px;
        border: 1.5px solid var(--border);
        font-size: 13px;
        color: var(--text);
        background: #fff;
        box-sizing: border-box;
    }
    .mig-input:focus { outline: none; border-color: var(--sa-purple); }

    .btn-mig-primary {
        width: 100%;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        background: var(--sa-purple);
        color: #fff;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background .15s;
    }
    .btn-mig-primary:hover { background: var(--sa-indigo); }

    .btn-mig-danger {
        width: 100%;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        background: var(--sa-red);
        color: #fff;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background .15s;
    }
    .btn-mig-danger:hover { background: #B91C1C; }
</style>
@endpush

@section('content')

<div class="sa-page-header">
    <div>
        <h1 class="sa-page-title">Migrasi Data</h1>
        <div class="sa-page-sub">Impor database SQL, bersihkan data existing, dan backup database <code>{{ $dbName }}</code>.</div>
    </div>
    <div style="position: relative;" id="mig-backup-dropdown">
        <button type="button" id="mig-backup-toggle" class="btn btn-secondary" style="padding: 8px 14px; border-radius: 8px; font-weight: 600;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Backup SQL Sebelum Migrasi
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div id="mig-backup-menu" style="display: none; position: absolute; right: 0; top: calc(100% + 6px); min-width: 220px; background: #fff; border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 6px; z-index: 50;">
            <a href="{{ route('superadmin.export-database', ['type' => 'full']) }}" style="display: flex; flex-direction: column; padding: 8px 12px; border-radius: 7px; text-decoration: none; color: var(--text); font-size: 13px; font-weight: 600;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                <span>Eksport Seluruh Database</span>
                <span style="font-size: 11px; font-weight: 400; color: var(--muted);">Structure + seluruh data tabel</span>
            </a>
            <a href="{{ route('superadmin.export-database', ['type' => 'structure']) }}" style="display: flex; flex-direction: column; padding: 8px 12px; border-radius: 7px; text-decoration: none; color: var(--text); font-size: 13px; font-weight: 600;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                <span>Eksport Structure Saja</span>
                <span style="font-size: 11px; font-weight: 400; color: var(--muted);">Skema tabel (DDL)</span>
            </a>
            <a href="{{ route('superadmin.export-database', ['type' => 'data']) }}" style="display: flex; flex-direction: column; padding: 8px 12px; border-radius: 7px; text-decoration: none; color: var(--text); font-size: 13px; font-weight: 600;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                <span>Export Data Saja</span>
                <span style="font-size: 11px; font-weight: 400; color: var(--muted);">Hanya isi baris tabel (INSERT)</span>
            </a>
        </div>
    </div>
</div>

{{-- Status Data Saat Ini --}}
<div class="mig-stats-panel">
    <div class="mig-stats-head">
        <div>
            <div style="font-size: 14px; font-weight: 700; color: var(--text);">Ringkasan Isi Database Saat Ini</div>
            <div style="font-size: 12px; color: var(--muted);">Database aktif: <strong>{{ $dbName }}</strong></div>
        </div>
    </div>
    <div class="mig-stats-grid">
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['companies']) }}</div>
            <div class="mig-stat-lbl">Perusahaan</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['users']) }}</div>
            <div class="mig-stat-lbl">Users</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['stores']) }}</div>
            <div class="mig-stat-lbl">Master Toko</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['devices']) }}</div>
            <div class="mig-stat-lbl">Master Perangkat</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['tickets']) }}</div>
            <div class="mig-stat-lbl">Tiket</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['ticket_histories']) }}</div>
            <div class="mig-stat-lbl">Riwayat Tiket</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['daily_checks']) }}</div>
            <div class="mig-stat-lbl">Daily Check</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['daily_check_items']) }}</div>
            <div class="mig-stat-lbl">Item Daily Check</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['monthly_analyses']) }}</div>
            <div class="mig-stat-lbl">Analisis Bulanan</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['documentation_conversations'] + $counts['documentation_chats']) }}</div>
            <div class="mig-stat-lbl">Dokumentasi AI</div>
        </div>
        <div class="mig-stat-box">
            <div class="mig-stat-val">{{ number_format($counts['settings']) }}</div>
            <div class="mig-stat-lbl">Settings</div>
        </div>
    </div>
</div>

<div class="mig-grid">
    {{-- Panel 1: Impor Database SQL --}}
    <div class="mig-card">
        <div class="mig-card-header">
            <div class="mig-card-icon" style="background: var(--sa-purple-l);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
            </div>
            <div>
                <div class="mig-card-title">Impor Database SQL</div>
                <div class="mig-card-sub">Unggah file <code>.sql</code> hasil ekspor Go-Note atau MySQL dump (maks. {{ $maxUploadSize }})</div>
            </div>
        </div>
        <div class="mig-card-body">
            <form method="POST" action="{{ route('superadmin.migration.import') }}" enctype="multipart/form-data" id="form-import-sql">
                @csrf

                <label for="sql_file" class="mig-dropzone" id="sql-dropzone" style="display: block;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 6px;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="12" y1="18" x2="12" y2="12"/>
                        <polyline points="9 15 12 12 15 15"/>
                    </svg>
                    <div style="font-size: 13px; font-weight: 600; color: var(--text);">Klik atau seret file <code>.sql</code> ke sini</div>
                    <div style="font-size: 11.5px; color: var(--muted); margin-top: 3px;">Mendukung dump Full Database, Structure Saja, maupun Data Saja</div>
                    <div class="mig-file-name" id="selected-sql-name">Belum ada file dipilih</div>
                    <input type="file" id="sql_file" name="sql_file" accept=".sql,.txt" required style="display: none;">
                </label>

                <div class="mig-label" style="margin-bottom: 8px;">Mode Impor</div>
                <div class="mig-option-list">
                    <label class="mig-option-card">
                        <input type="radio" name="import_mode" value="replace_data" checked>
                        <div>
                            <div class="mig-option-title">Kosongkan Data Existing Sebelum Impor (Replace)</div>
                            <div class="mig-option-desc">Direkomendasikan untuk file <strong>Data Saja</strong> atau migrasi bersih agar tidak terjadi error <em>Duplicate entry</em>.</div>
                        </div>
                    </label>
                    <label class="mig-option-card">
                        <input type="radio" name="import_mode" value="direct">
                        <div>
                            <div class="mig-option-title">Eksekusi Langsung File SQL</div>
                            <div class="mig-option-desc">Cocok untuk file <strong>Full Database</strong> (sudah berisi <code>DROP TABLE</code> &amp; <code>CREATE TABLE</code>) atau <strong>Structure Saja</strong>.</div>
                        </div>
                    </label>
                </div>

                <div class="mig-notice mig-notice-info">
                    <strong>Catatan:</strong> Akun Super Admin dan sesi login Anda saat ini akan dijaga agar tetap aktif setelah proses impor selesai.
                </div>

                <button type="submit" class="btn-mig-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    Mulai Impor SQL
                </button>
            </form>
        </div>
    </div>

    {{-- Panel 2: Hapus / Bersihkan Data --}}
    <div class="mig-card">
        <div class="mig-card-header">
            <div class="mig-card-icon" style="background: var(--sa-red-l);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    <line x1="10" y1="11" x2="10" y2="17"/>
                    <line x1="14" y1="11" x2="14" y2="17"/>
                </svg>
            </div>
            <div>
                <div class="mig-card-title">Hapus / Bersihkan Data</div>
                <div class="mig-card-sub">Kosongkan data yang sudah ada untuk persiapan migrasi data baru</div>
            </div>
        </div>
        <div class="mig-card-body">
            <form method="POST" action="{{ route('superadmin.migration.purge') }}" id="form-purge-data">
                @csrf

                <div class="mig-label" style="margin-bottom: 8px;">Pilih Cakupan Penghapusan</div>
                <div class="mig-option-list">
                    <label class="mig-option-card danger-opt">
                        <input type="radio" name="purge_scope" value="operational" checked>
                        <div>
                            <div class="mig-option-title">Hapus Data Operasional Saja</div>
                            <div class="mig-option-desc">Menghapus tiket, riwayat tiket, daily check, analisis bulanan, &amp; dokumentasi AI. Master Perusahaan, User, Toko, Perangkat, &amp; Settings tetap aman.</div>
                        </div>
                    </label>
                    <label class="mig-option-card danger-opt">
                        <input type="radio" name="purge_scope" value="company">
                        <div>
                            <div class="mig-option-title">Hapus Data Perusahaan Tertentu</div>
                            <div class="mig-option-desc">Menghapus seluruh tiket, master toko, perangkat, &amp; data operasional milik satu perusahaan yang dipilih.</div>
                        </div>
                    </label>
                    <label class="mig-option-card danger-opt">
                        <input type="radio" name="purge_scope" value="full_reset">
                        <div>
                            <div class="mig-option-title">Full Reset (Hapus Semua Data Aplikasi)</div>
                            <div class="mig-option-desc">Mengosongkan seluruh data transaksi, master toko/perangkat, perusahaan, &amp; user non-SuperAdmin. Akun Super Admin tetap dipertahankan.</div>
                        </div>
                    </label>
                </div>

                <div id="purge-company-box" style="display: none; padding: 12px; border-radius: 8px; background: #F9FAFB; border: 1px solid var(--border); margin-bottom: 14px;">
                    <div class="mig-form-group" style="margin-bottom: 10px;">
                        <label for="purge_company_id" class="mig-label">Pilih Perusahaan</label>
                        <select name="company_id" id="purge_company_id" class="mig-input">
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach($companies as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->users_count }} user · {{ $c->tickets_count }} tiket)</option>
                            @endforeach
                        </select>
                    </div>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text); cursor: pointer;">
                        <input type="checkbox" name="delete_company_record" value="1">
                        <span>Sekaligus hapus profil perusahaan &amp; akun user di perusahaan ini</span>
                    </label>
                </div>

                <div class="mig-notice mig-notice-danger">
                    <strong>Peringatan:</strong> Penghapusan data bersifat permanen dan tidak dapat dibatalkan. Disarankan melakukan <strong>Backup SQL</strong> terlebih dahulu.
                </div>

                <div class="mig-form-group">
                    <label for="confirm_text" class="mig-label">Ketik <code>HAPUS DATA</code> untuk konfirmasi</label>
                    <input type="text" id="confirm_text" name="confirm_text" class="mig-input" placeholder="Ketik HAPUS DATA" autocomplete="off" required>
                </div>

                <button type="submit" class="btn-mig-danger">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    Hapus Data Terpilih
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    // Backup dropdown
    const backupBtn = document.getElementById('mig-backup-toggle');
    const backupMenu = document.getElementById('mig-backup-menu');
    const backupWrap = document.getElementById('mig-backup-dropdown');
    if (backupBtn && backupMenu && backupWrap) {
        backupBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            backupMenu.style.display = backupMenu.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', function(e) {
            if (!backupWrap.contains(e.target)) {
                backupMenu.style.display = 'none';
            }
        });
    }

    // SQL File input & drag-drop
    const sqlInput = document.getElementById('sql_file');
    const dropzone = document.getElementById('sql-dropzone');
    const fileNameEl = document.getElementById('selected-sql-name');

    function updateSelectedFile(file) {
        if (!file || !fileNameEl) return;
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        fileNameEl.textContent = `${file.name} (${sizeMb} MB)`;
    }

    sqlInput?.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            updateSelectedFile(this.files[0]);
        }
    });

    if (dropzone && sqlInput) {
        ['dragenter', 'dragover'].forEach(ev => {
            dropzone.addEventListener(ev, function(e) {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropzone.addEventListener(ev, function(e) {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });
        });
        dropzone.addEventListener('drop', function(e) {
            const files = e.dataTransfer?.files;
            if (files && files.length > 0) {
                sqlInput.files = files;
                updateSelectedFile(files[0]);
            }
        });
    }

    // Toggle company selector on purge scope
    const companyBox = document.getElementById('purge-company-box');
    const companySelect = document.getElementById('purge_company_id');
    document.querySelectorAll('input[name="purge_scope"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const isCompany = this.value === 'company' && this.checked;
            if (companyBox) companyBox.style.display = isCompany ? 'block' : 'none';
            if (companySelect) companySelect.required = isCompany;
        });
    });

    // Confirm import SQL
    const importForm = document.getElementById('form-import-sql');
    importForm?.addEventListener('submit', function(e) {
        if (importForm.dataset.confirmed === '1') return;
        e.preventDefault();

        const file = sqlInput?.files?.[0];
        if (!file) {
            Swal.fire({ icon: 'warning', title: 'File belum dipilih', text: 'Silakan pilih file .sql terlebih dahulu.' });
            return;
        }

        const mode = importForm.querySelector('input[name="import_mode"]:checked')?.value;
        const modeDesc = mode === 'replace_data'
            ? 'Data existing akan dikosongkan terlebih dahulu sebelum file SQL diimpor.'
            : 'File SQL akan langsung dieksekusi ke database saat ini.';

        Swal.fire({
            icon: 'question',
            title: 'Konfirmasi Impor SQL',
            html: `File: <strong>${file.name}</strong><br><span style="font-size:13px;color:#4B5563;">${modeDesc}</span>`,
            showCancelButton: true,
            confirmButtonText: 'Ya, Impor Sekarang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#7C3AED',
        }).then(function(result) {
            if (result.isConfirmed) {
                importForm.dataset.confirmed = '1';
                Swal.fire({
                    title: 'Mengimpor Database...',
                    text: 'Mohon tunggu hingga proses selesai.',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                importForm.submit();
            }
        });
    });

    // Confirm purge data
    const purgeForm = document.getElementById('form-purge-data');
    purgeForm?.addEventListener('submit', function(e) {
        if (purgeForm.dataset.confirmed === '1') return;
        e.preventDefault();

        const confirmVal = (document.getElementById('confirm_text')?.value || '').trim().toUpperCase();
        if (confirmVal !== 'HAPUS DATA') {
            Swal.fire({ icon: 'warning', title: 'Konfirmasi Belum Sesuai', text: 'Ketik tepat "HAPUS DATA" pada kolom konfirmasi.' });
            return;
        }

        const scope = purgeForm.querySelector('input[name="purge_scope"]:checked')?.value;
        let scopeLabel = 'Data Operasional Saja';
        if (scope === 'full_reset') scopeLabel = 'Full Reset (Semua Data Aplikasi)';
        if (scope === 'company') {
            const selectedName = companySelect?.options[companySelect.selectedIndex]?.text || 'Perusahaan terpilih';
            scopeLabel = 'Data Perusahaan: ' + selectedName;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Yakin Hapus Data?',
            html: `Cakupan: <strong>${scopeLabel}</strong><br><span style="font-size:13px;color:#991B1B;">Tindakan ini permanen dan tidak bisa dibatalkan.</span>`,
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus Permanen',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#DC2626',
        }).then(function(result) {
            if (result.isConfirmed) {
                purgeForm.dataset.confirmed = '1';
                purgeForm.submit();
            }
        });
    });
})();
</script>
@endpush
