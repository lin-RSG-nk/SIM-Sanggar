@extends('layouts.admin')

@section('title', 'Paket Membership')
@section('page-heading', 'Paket Membership')
@section('page-description', 'Kelola daftar paket keanggotaan terbatas dan unlimited')

@push('styles')
<style>
    .pkg-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .filter-panel {
        padding: 0 0 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid #E2E5EA;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) minmax(160px, .7fr) auto;
        gap: 12px;
        align-items: end;
    }

    .pkg-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(290px, .9fr);
        gap: 20px;
        align-items: start;
    }

    .table-panel {
        padding: 18px;
        min-width: 0;
    }

    .form-panel {
        padding: 20px;
        border: 1px solid #E2E5EA;
        border-radius: 14px;
        background: #FFFFFF;
    }

    .panel-title {
        margin: 0 0 18px;
        font-size: 15px;
        font-weight: 800;
        color: #241A1D;
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .pkg-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .pkg-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pkg-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .pkg-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .pkg-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .pkg-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .pkg-table tbody tr.inactive-row {
        opacity: .62;
    }

    .item-title {
        font-weight: 700;
        color: #241A1D;
    }

    .item-meta {
        display: block;
        margin-top: 4px;
        color: #6B6670;
        font-size: 10px;
    }

    .status-pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-active {
        background: #d9f3e8;
        color: #18734f;
    }

    .status-inactive {
        background: #fce5e5;
        color: #a04444;
    }

    .type-pill {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        background: #F1F5F9;
        color: #241A1D;
    }

    .action-link {
        color: #8A0014;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-row-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .form-label {
        display: block;
        margin-bottom: 6px;
        color: #241A1D;
        font-size: 12px;
        font-weight: 700;
    }

    .required-mark {
        color: #E62434;
    }

    .form-control {
        display: block;
        width: 100%;
        min-height: 39px;
        padding: 8px 11px;
        border: 1px solid #C0C5CD;
        border-radius: 9px;
        outline: none;
        background: #FFFFFF;
        color: #241A1D;
        font-family: inherit;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(138, 0, 20, .12);
    }

    .form-control:disabled {
        background: #F1F5F9;
        color: #6B6670;
    }

    textarea.form-control {
        min-height: 74px;
        resize: vertical;
    }

    .field-error {
        display: block;
        margin-top: 5px;
        color: #b74343;
        font-size: 11px;
    }

    .form-hint {
        padding: 11px;
        border: 1px dashed #e6cd91;
        border-radius: 9px;
        background: #fff8e8;
        color: #806329;
        font-size: 11px;
        line-height: 1.5;
        margin-bottom: 16px;
    }

    .form-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .empty-state {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 32px 15px;
        text-align: center;
        color: #6B6670;
        font-size: 12px;
        line-height: 1.6;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .pagination-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 16px;
        color: #6B6670;
        font-size: 11px;
    }

    .pagination-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-link {
        padding: 7px 10px;
        border: 1px solid #C0C5CD;
        border-radius: 7px;
        background: #FFFFFF;
        color: #8A0014;
        text-decoration: none;
    }

    .pagination-disabled {
        color: #aab3b0;
        background: #f5f7f6;
    }

    @media (max-width: 1050px) {
        .filter-grid,
        .pkg-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .pkg-table {
            min-width: 650px;
        }

        .pkg-table:has(.empty-state) {
            min-width: 100%;
        }
    }

    @media (max-width: 560px) {
        .form-row-2 {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endpush

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="pkg-toolbar">
        <a href="#package-form" class="btn btn-primary">
            ＋ Tambah Paket
        </a>
    </div>

    {{-- Filter paket --}}
    <section class="filter-panel">
        <form method="GET" action="{{ route('admin.packages.index') }}" class="filter-grid">
            <div>
                <label for="q" class="form-label">Cari Paket (Kode atau Nama)</label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Contoh: PKG- atau nama paket..."
                >
            </div>

            <div>
                <label for="filter-status" class="form-label">Status</label>
                <select name="status" id="filter-status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <div class="pkg-layout">

        {{-- Tabel daftar paket --}}
        <section class="panel table-panel">
            <div class="table-wrapper">
                <table class="pkg-table">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Jenis &amp; Kuota</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($packages as $package)
                            <tr class="{{ $package->status === 'inactive' ? 'inactive-row' : '' }}">
                                <td>
                                    <span class="item-title">{{ $package->name }}</span>
                                    <span class="item-meta">{{ $package->package_code }}</span>
                                </td>

                                <td>
                                    @if ($package->class_quota === null)
                                        <span class="type-pill">Unlimited</span>
                                    @else
                                        <span class="type-pill">Terbatas</span>
                                        <span class="item-meta">{{ $package->class_quota }} sesi</span>
                                    @endif
                                </td>

                                <td>{{ $package->validity_days }} hari</td>

                                <td>
                                    <span class="item-title">
                                        Rp {{ number_format((float) $package->price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($package->status === 'active')
                                        <span class="status-pill status-active">Aktif</span>
                                    @else
                                        <span class="status-pill status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('admin.packages.show', $package) }}"
                                        class="action-link"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        Belum ada paket membership yang sesuai dengan filter.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($packages->hasPages())
                <div class="pagination-area">
                    <span>
                        Menampilkan {{ $packages->firstItem() }} sampai {{ $packages->lastItem() }}
                        dari {{ $packages->total() }} paket
                    </span>

                    <div class="pagination-buttons">
                        @if ($packages->onFirstPage())
                            <span class="pagination-link pagination-disabled">Sebelumnya</span>
                        @else
                            <a class="pagination-link" href="{{ $packages->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span>{{ $packages->currentPage() }} / {{ $packages->lastPage() }}</span>

                        @if ($packages->hasMorePages())
                            <a class="pagination-link" href="{{ $packages->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span class="pagination-link pagination-disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        {{-- Form tambah paket --}}
        <section class="form-panel" id="package-form">
            <h2 class="panel-title">Tambah Paket Baru</h2>

            <form method="POST" action="{{ route('admin.packages.store') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">
                        Nama Paket <span class="required-mark">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Paket 8x Bulanan"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="price" class="form-label">
                            Harga (Rp) <span class="required-mark">*</span>
                        </label>
                        <input
                            type="number"
                            name="price"
                            id="price"
                            class="form-control"
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            placeholder="150000"
                            required
                        >
                        @error('price')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="validity_days" class="form-label">
                            Masa Berlaku (Hari) <span class="required-mark">*</span>
                        </label>
                        <input
                            type="number"
                            name="validity_days"
                            id="validity_days"
                            class="form-control"
                            value="{{ old('validity_days', 30) }}"
                            min="1"
                            max="3650"
                            required
                        >
                        @error('validity_days')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="package_type" class="form-label">
                            Jenis Paket <span class="required-mark">*</span>
                        </label>
                        @php
                            $selectedType = old('package_type', 'limited');
                        @endphp
                        <select name="package_type" id="package_type" class="form-control" required>
                            <option value="limited" {{ $selectedType === 'limited' ? 'selected' : '' }}>Terbatas (Kuota)</option>
                            <option value="unlimited" {{ $selectedType === 'unlimited' ? 'selected' : '' }}>Unlimited</option>
                        </select>
                        @error('package_type')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="class_quota" class="form-label">
                            Kuota Sesi
                        </label>
                        <input
                            type="number"
                            name="class_quota"
                            id="class_quota"
                            class="form-control"
                            value="{{ old('class_quota', 8) }}"
                            min="1"
                            max="65535"
                        >
                        @error('class_quota')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Ketentuan / Deskripsi</label>
                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        placeholder="Deskripsi dan ketentuan paket (opsional)"
                        maxlength="5000"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-hint">
                    ⚠ Paket Unlimited tidak menggunakan kuota (disimpan sebagai tanpa batas).
                    Perubahan harga paket tidak akan mengubah transaksi yang sudah terjadi.
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Paket
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const typeSelect = document.getElementById('package_type');
        const quotaInput = document.getElementById('class_quota');
        if (!typeSelect || !quotaInput) return;

        function syncQuotaState() {
            const isUnlimited = typeSelect.value === 'unlimited';
            quotaInput.disabled = isUnlimited;
            quotaInput.required = !isUnlimited;
            if (isUnlimited) {
                quotaInput.value = '';
            }
        }

        typeSelect.addEventListener('change', syncQuotaState);
        syncQuotaState();
    })();
</script>
@endpush
