@extends('layouts.app')
@section('title', 'Master Data — Toko')

@push('head')
<style>
    .master-table-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .master-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .master-table th {
        background: #F9FAFB;
        padding: 11px 16px;
        font-weight: 600;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--muted);
        border-bottom: 1px solid var(--border);
        text-align: left;
    }
    .master-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #F3F4F6;
        color: var(--text);
        vertical-align: middle;
    }
    .master-table tr:last-child td { border-bottom: none; }
    .master-table tr:hover td { background: #FDFDFD; }

    /* Modal */
    .modal-backdrop {
        position: fixed; inset: 0; z-index: 1000;
        background: rgba(17,24,39,0.4);
        display: flex; align-items: center; justify-content: center; padding: 16px;
    }
    .modal-backdrop.hidden { display: none !important; }
    .modal-box {
        background: #fff; border-radius: 8px; width: 100%; max-width: 460px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden;
    }
    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .modal-title { font-size: 14px; font-weight: 600; color: var(--text); }
    .modal-body  { padding: 20px; }
    .modal-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        display: flex; justify-content: flex-end; gap: 8px;
    }
    .badge-active   { background: #F0FDF4; color: var(--success); padding: 2px 8px; border-radius: 3px; font-size: 11px; font-weight: 500; }
    .badge-inactive { background: #F9FAFB; color: var(--muted);   padding: 2px 8px; border-radius: 3px; font-size: 11px; font-weight: 500; }

    /* Icon-only action buttons */
    .icon-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; border-radius: 6px;
        border: 1px solid var(--border); background: #fff; color: var(--muted);
        cursor: pointer; transition: all 0.15s ease; position: relative;
    }
    .icon-btn:hover { background: #F3F4F6; color: var(--text); border-color: #D1D5DB; }
    .icon-btn.icon-btn-danger { color: #EF4444; border-color: #FECACA; background: #FFF5F5; }
    .icon-btn.icon-btn-danger:hover { background: #FEE2E2; border-color: #EF4444; }
    .icon-btn[title]:hover::after {
        content: attr(title); position: absolute; bottom: calc(100% + 6px); left: 50%;
        transform: translateX(-50%); background: #111827; color: #fff;
        font-size: 11px; padding: 3px 7px; border-radius: 4px;
        white-space: nowrap; pointer-events: none; z-index: 100;
    }

    /* Status dot indicators (bulat hijau/merah simpel & jelas) */
    .status-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        position: relative;
        vertical-align: middle;
        transition: all 0.15s ease;
    }
    .status-dot.status-ok {
        background: #16A34A;
        box-shadow: 0 0 0 3.5px rgba(22, 163, 74, 0.22);
    }
    .status-dot.status-offline {
        background: #DC2626;
        box-shadow: 0 0 0 3.5px rgba(220, 38, 38, 0.22);
    }
    .status-dot[title]:hover::after {
        content: attr(title);
        position: absolute;
        bottom: calc(100% + 7px);
        left: 50%;
        transform: translateX(-50%);
        background: #111827;
        color: #fff;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 4px;
        white-space: nowrap;
        pointer-events: none;
        z-index: 100;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Master Data — Toko</h1>
        <div class="page-header-sub">{{ $stores->count() }} toko terdaftar</div>
    </div>
    <div class="flex gap-8 master-toolbar" style="align-items:center; flex-wrap:wrap;">
        <a href="{{ route('master.stores.export') }}" class="btn btn-secondary" title="Ekspor data toko ke file CSV">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Ekspor CSV
        </a>
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-import').classList.remove('hidden')">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
            Impor CSV
        </button>
        <button type="button" class="btn btn-primary" onclick="openAddModal()">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Toko
        </button>
    </div>
</div>

{{-- CSV Format Info --}}
<div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:6px; padding:10px 14px; margin-bottom:16px; font-size:12px; color:#1D4ED8;">
    <strong>Format CSV Toko:</strong> kolom urutan — <code>name, branch, contact</code> (baris pertama adalah header, dilewati otomatis)
</div>

<div class="master-table-card">
    <div style="overflow-x:auto;">
        <table class="master-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Toko</th>
                    <th>Cabang / Divisi</th>
                    <th>Kontak</th>
                    <th>Jumlah Device</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stores as $store)
                <tr>
                    <td style="color:var(--muted);">{{ $loop->iteration }}</td>
                    <td style="font-weight:600;">{{ $store->name }}</td>
                    <td>{{ $store->branch ?: '—' }}</td>
                    <td>{{ $store->contact ?: '—' }}</td>
                    <td>
                        <span class="badge" style="background:#EFF6FF; color:var(--primary);">{{ $store->devices_count }}</span>
                    </td>
                    <td>
                        @if($store->is_active)
                            <span class="status-dot status-ok" title="Aktif"></span>
                        @else
                            <span class="status-dot status-offline" title="Non-aktif"></span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <div class="flex gap-8" style="justify-content:flex-end;">
                            <button class="icon-btn" title="Edit Toko" onclick="openEditModal({{ json_encode($store) }})">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </button>
                            <form method="POST" action="{{ route('master.stores.destroy', $store) }}" onsubmit="return confirmDelete(event, '{{ $store->name }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-danger" title="Hapus Toko">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:var(--muted); padding:32px;">
                        Belum ada toko terdaftar. Klik <strong>Tambah Toko</strong> atau <strong>Impor CSV</strong> untuk memulai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal-backdrop hidden" id="modal-add">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Tambah Toko</div>
            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('modal-add').classList.add('hidden')">✕</button>
        </div>
        <form method="POST" action="{{ route('master.stores.store') }}">
            @csrf
            <div class="modal-body" style="display:flex; flex-direction:column; gap:14px;">
                <div class="form-group">
                    <label class="form-label">Nama Toko <span class="required">*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="Contoh: Toko Sudirman" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Cabang / Divisi</label>
                    <input type="text" name="branch" class="form-input" placeholder="Contoh: Cabang Jakarta Pusat">
                </div>
                <div class="form-group">
                    <label class="form-label">Kontak PIC Toko</label>
                    <input type="text" name="contact" class="form-input" placeholder="Contoh: Budi – 0812-xxxx">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-add').classList.add('hidden')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal-backdrop hidden" id="modal-edit">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Edit Toko</div>
            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('modal-edit').classList.add('hidden')">✕</button>
        </div>
        <form method="POST" id="form-edit" action="">
            @csrf @method('PUT')
            <div class="modal-body" style="display:flex; flex-direction:column; gap:14px;">
                <div class="form-group">
                    <label class="form-label">Nama Toko <span class="required">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Cabang / Divisi</label>
                    <input type="text" name="branch" id="edit-branch" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Kontak PIC Toko</label>
                    <input type="text" name="contact" id="edit-contact" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" id="edit-active" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Non-aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-edit').classList.add('hidden')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Import CSV --}}
<div class="modal-backdrop hidden" id="modal-import">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Impor Toko dari CSV</div>
            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('modal-import').classList.add('hidden')">✕</button>
        </div>
        <form method="POST" action="{{ route('master.stores.import-csv') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:6px; padding:10px 14px; margin-bottom:14px; font-size:12px; color:#92400E;">
                    Format kolom CSV: <strong>name, branch, contact</strong><br>Baris pertama (header) dilewati otomatis.
                </div>
                <div class="form-group">
                    <label class="form-label">File CSV <span class="required">*</span></label>
                    <input type="file" name="csv_file" class="form-input" accept=".csv,.txt" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-import').classList.add('hidden')">Batal</button>
                <button type="submit" class="btn btn-primary">Impor</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openAddModal() {
    document.getElementById('modal-add').classList.remove('hidden');
}
function openEditModal(store) {
    document.getElementById('edit-name').value    = store.name;
    document.getElementById('edit-branch').value  = store.branch || '';
    document.getElementById('edit-contact').value = store.contact || '';
    document.getElementById('edit-active').value  = store.is_active ? '1' : '0';
    document.getElementById('form-edit').action   = `{{ url('/master/stores') }}/${store.id}`;
    document.getElementById('modal-edit').classList.remove('hidden');
}
async function confirmDelete(e, name) {
    e.preventDefault();
    const form = e.target;
    const result = await Swal.fire({
        title: 'Hapus Toko?',
        text: `Toko "${name}" akan dihapus. Pastikan tidak ada device yang terdaftar.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#DC2626',
    });
    if (result.isConfirmed) form.submit();
    return false;
}
</script>
@endpush
