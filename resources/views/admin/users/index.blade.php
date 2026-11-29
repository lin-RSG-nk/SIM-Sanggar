@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page-heading', 'Kelola Pengguna')
@section('page-description', 'Daftar akun Admin, Kasir, dan Owner SIM-Sanggar')

@push('styles')
<style>
    .user-toolbar {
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

    .user-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(290px, .95fr);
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

    .user-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .user-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .user-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .user-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .user-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .user-table tbody tr:nth-child(even) {
        background: #F8FAFC;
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

    .role-pill {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #FCE8EB;
        color: #8A0014;
        white-space: nowrap;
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
        .user-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .user-table {
            min-width: 580px;
        }

        .user-table:has(.empty-state) {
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
            Terdapat kesalahan pada formulir pengguna. Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="user-toolbar">
        <a href="#user-form" class="btn btn-primary">
            ＋ Tambah Pengguna
        </a>
    </div>

    <section class="filter-panel">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-grid">
            <div>
                <label for="q" class="form-label">Cari Pengguna (Nama atau Username)</label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Nama atau username..."
                >
            </div>

            <div>
                <label for="filter-role" class="form-label">Role</label>
                <select name="role_id" id="filter-role" class="form-control">
                    <option value="">Semua Role</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r->id }}" {{ (int) ($roleId ?? 0) === $r->id ? 'selected' : '' }}>
                            {{ $r->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <div class="user-layout">

        <section class="panel table-panel">
            <div class="table-wrapper">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Nama &amp; Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>
                                    <span class="item-title">{{ $u->name }}</span>
                                    <span class="item-meta">@<span>{{ $u->username }}</span></span>
                                </td>

                                <td>{{ $u->email ?: '—' }}</td>

                                <td>
                                    <span class="role-pill">{{ $u->role?->name ?? '—' }}</span>
                                </td>

                                <td>{{ $u->created_at?->format('d M Y') ?? '—' }}</td>

                                <td>
                                    <a href="{{ route('admin.users.show', $u) }}" class="action-link">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada pengguna yang sesuai dengan filter.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="pagination-area">
                    <span>
                        Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }}
                        dari {{ $users->total() }} pengguna
                    </span>

                    <div class="pagination-buttons">
                        @if ($users->onFirstPage())
                            <span class="pagination-link pagination-disabled">Sebelumnya</span>
                        @else
                            <a class="pagination-link" href="{{ $users->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span>{{ $users->currentPage() }} / {{ $users->lastPage() }}</span>

                        @if ($users->hasMorePages())
                            <a class="pagination-link" href="{{ $users->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span class="pagination-link pagination-disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        <section class="form-panel" id="user-form">
            <h2 class="panel-title">Tambah Akun Pengguna</h2>

            <form method="POST" action="{{ route('admin.users.store') }}">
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
                        maxlength="255"
                        required
                    >
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="username" class="form-label">
                            Username <span class="required-mark">*</span>
                        </label>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control"
                            value="{{ old('username') }}"
                            maxlength="50"
                            placeholder="tanpa spasi"
                            required
                        >
                        @error('username')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role_id" class="form-label">
                            Role <span class="required-mark">*</span>
                        </label>
                        <select name="role_id" id="role_id" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $r)
                                <option value="{{ $r->id }}" {{ (int) old('role_id') === $r->id ? 'selected' : '' }}>
                                    {{ $r->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email (Opsional)</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        maxlength="255"
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password <span class="required-mark">*</span>
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            minlength="8"
                            required
                        >
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password <span class="required-mark">*</span>
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            minlength="8"
                            required
                        >
                    </div>
                </div>

                <div class="form-hint">
                    ⚠ Login menggunakan <strong>username</strong> dan password.
                    Email bersifat opsional, namun harus unik jika diisi.
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Pengguna
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection
