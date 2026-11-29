@push('styles')
<style>
    .member-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .search-panel {
        padding: 0 0 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid #E2E5EA;
    }

    .search-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) minmax(160px, .7fr) auto;
        gap: 12px;
        align-items: end;
    }

    .member-layout {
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

    .member-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .member-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .member-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .member-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .member-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .member-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .member-table tbody tr.inactive-row {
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

    textarea.form-control {
        min-height: 70px;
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
        .search-grid,
        .member-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .member-table {
            min-width: 620px;
        }

        .member-table:has(.empty-state) {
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

@if (session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

@if ($errors->any() && ! session('duplicate_candidates'))
    <div class="alert alert-error">
        Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
    </div>
@endif

@include('members._duplicate_warning', [
    'profileRoutePrefix' => $routePrefix,
    'allowSelectExisting' => false,
])

<div class="member-toolbar">
    <a href="#member-form" class="btn btn-primary">
        ＋ Daftarkan Member
    </a>
</div>

<section class="search-panel">
    <form method="GET" action="{{ route($routePrefix . '.index') }}" class="search-grid">
        <div>
            <label for="q" class="form-label">Cari Member (Kode, Nama, atau Telepon)</label>
            <input
                type="text"
                name="q"
                id="q"
                class="form-control"
                value="{{ $search }}"
                placeholder="Contoh: MBR- atau nama member..."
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
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route($routePrefix . '.index') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>
</section>

<div class="member-layout">

    {{-- Tabel daftar member --}}
    <section class="panel table-panel">
        <div class="table-wrapper">
            <table class="member-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Telepon &amp; Email</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members as $member)
                        <tr class="{{ $member->status === 'inactive' ? 'inactive-row' : '' }}">
                            <td>
                                <span class="item-title">{{ $member->name }}</span>
                                <span class="item-meta">{{ $member->member_code }}</span>
                            </td>

                            <td>
                                <span class="item-title">{{ $member->phone ?: '—' }}</span>
                                <span class="item-meta">{{ $member->email ?: '—' }}</span>
                            </td>

                            <td>
                                {{ $member->registered_at ? $member->registered_at->format('d M Y') : '—' }}
                            </td>

                            <td>
                                @if ($member->status === 'active')
                                    <span class="status-pill status-active">Aktif</span>
                                @else
                                    <span class="status-pill status-inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route($routePrefix . '.show', $member) }}"
                                    class="action-link"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    Belum ada data member yang sesuai dengan pencarian.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="pagination-area">
                <span>
                    Menampilkan {{ $members->firstItem() }} sampai {{ $members->lastItem() }}
                    dari {{ $members->total() }} member
                </span>

                <div class="pagination-buttons">
                    @if ($members->onFirstPage())
                        <span class="pagination-link pagination-disabled">Sebelumnya</span>
                    @else
                        <a class="pagination-link" href="{{ $members->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span>{{ $members->currentPage() }} / {{ $members->lastPage() }}</span>

                    @if ($members->hasMorePages())
                        <a class="pagination-link" href="{{ $members->nextPageUrl() }}">Selanjutnya</a>
                    @else
                        <span class="pagination-link pagination-disabled">Selanjutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </section>

    {{-- Form tambah member --}}
    <section class="form-panel" id="member-form">
        <h2 class="panel-title">Daftar Member Baru</h2>

        <form method="POST" action="{{ route($routePrefix . '.store') }}">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">
                    Nama Lengkap <span class="required-mark">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Siti Rahmawati"
                    maxlength="100"
                    required
                >
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="gender" class="form-label">Jenis Kelamin</label>
                    <select name="gender" id="gender" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Perempuan</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Laki-laki</option>
                    </select>
                    @error('gender')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="birth_date" class="form-label">Tanggal Lahir</label>
                    <input
                        type="date"
                        name="birth_date"
                        id="birth_date"
                        class="form-control"
                        value="{{ old('birth_date') }}"
                    >
                    @error('birth_date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        maxlength="20"
                    >
                    @error('phone')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="opsional"
                        maxlength="100"
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="registered_at" class="form-label">Tanggal Daftar</label>
                <input
                    type="date"
                    name="registered_at"
                    id="registered_at"
                    class="form-control"
                    value="{{ old('registered_at', today()->toDateString()) }}"
                >
                @error('registered_at')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Alamat</label>
                <textarea
                    name="address"
                    id="address"
                    class="form-control"
                    placeholder="Alamat lengkap (opsional)"
                    maxlength="5000"
                >{{ old('address') }}</textarea>
                @error('address')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="notes" class="form-label">Catatan</label>
                <textarea
                    name="notes"
                    id="notes"
                    class="form-control"
                    placeholder="Catatan tambahan (opsional)"
                    maxlength="5000"
                >{{ old('notes') }}</textarea>
                @error('notes')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-hint">
                ⚠ Pastikan member belum terdaftar sebelumnya agar tidak terjadi profil ganda.
                Kode member dibuat otomatis oleh sistem.
            </div>

            @if (session('duplicate_candidates') && session('duplicate_check_token'))
                <div style="margin-top: 12px; padding: 12px; border: 1px solid #e6cd91; border-radius: 9px; background: #fff9ec;">
                    <input type="hidden" name="duplicate_check_token" value="{{ session('duplicate_check_token') }}">
                    <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: #241A1D; cursor: pointer;">
                        <input type="checkbox" name="confirm_new_member" value="1" style="margin-top: 2px;">
                        <span>
                            <strong>Konfirmasi Pembuatan Baru:</strong> Saya sudah memeriksa daftar kandidat di atas dan memastikan ini adalah member berbeda (misalnya anggota keluarga).
                        </span>
                    </label>
                </div>
            @endif

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">
                    ✓ Simpan Member
                </button>
            </div>
        </form>
    </section>

</div>
