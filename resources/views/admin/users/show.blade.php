@extends('layouts.admin')

@section('title', 'Detail Pengguna - ' . $user->name)
@section('page-heading', 'Detail Pengguna')
@section('page-description', 'Informasi akun, perubahan role, dan reset password')

@push('styles')
<style>
    .detail-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .detail-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .section-panel {
        padding: 20px;
    }

    .section-flat {
        padding: 20px;
        border: 1px solid #E2E5EA;
        border-radius: 14px;
        background: #FFFFFF;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #E2E5EA;
    }

    .section-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #241A1D;
    }

    .section-subtitle {
        margin: 5px 0 0;
        color: #6B6670;
        font-size: 12px;
    }

    .role-pill {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #FCE8EB;
        color: #8A0014;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .info-item {
        padding: 12px 14px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E2E5EA;
    }

    .info-label {
        margin-bottom: 6px;
        color: #6B6670;
        font-size: 11px;
        font-weight: 700;
    }

    .info-value {
        color: #241A1D;
        font-size: 13px;
        font-weight: 600;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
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
        min-height: 40px;
        padding: 9px 12px;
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
        margin-top: 6px;
        color: #b74343;
        font-size: 11px;
    }

    .form-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    @media (max-width: 900px) {
        .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .info-grid,
        .edit-grid {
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
            @if ($errors->has('user'))
                {{ $errors->first('user') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="detail-toolbar">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Pengguna
        </a>

        @if (! $isEditing)
            <a
                href="{{ route('admin.users.show', ['user' => $user, 'edit' => 1]) }}#edit-form"
                class="btn btn-primary"
            >
                ✎ Ubah Data Akun
            </a>
        @endif
    </div>

    <div class="detail-stack">

        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $user->name }}</h2>
                    <p class="section-subtitle">
                        Username: <strong>{{ $user->username }}</strong>
                    </p>
                </div>

                <span class="role-pill">{{ $user->role?->name ?? '—' }}</span>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">{{ $user->name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Username</div>
                    <div class="info-value">{{ $user->username }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $user->email ?: '—' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Role</div>
                    <div class="info-value">{{ $user->role?->name ?? '—' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Dibuat Pada</div>
                    <div class="info-value">{{ $user->created_at?->format('d M Y H:i') ?? '—' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Terakhir Diperbarui</div>
                    <div class="info-value">{{ $user->updated_at?->format('d M Y H:i') ?? '—' }}</div>
                </div>
            </div>
        </section>

        @if ($isEditing)
            <section class="section-flat" id="edit-form">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Ubah Data Akun</h2>
                        <p class="section-subtitle">
                            Perbarui nama, username, email, atau role pengguna.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="edit-grid">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                Nama Lengkap <span class="required-mark">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                maxlength="255"
                                required
                            >
                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="username" class="form-label">
                                Username <span class="required-mark">*</span>
                            </label>
                            <input
                                type="text"
                                name="username"
                                id="username"
                                class="form-control"
                                value="{{ old('username', $user->username) }}"
                                maxlength="50"
                                required
                            >
                            @error('username')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email (Opsional)</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                maxlength="255"
                            >
                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="role_id" class="form-label">
                                Role <span class="required-mark">*</span>
                            </label>
                            @if ((int) auth()->id() === (int) $user->id)
                                <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $user->role?->name ?? 'Admin' }} (Tidak dapat mengubah role sendiri)"
                                    disabled
                                >
                            @else
                                <select name="role_id" id="role_id" class="form-control" required>
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->id }}" {{ (int) old('role_id', $user->role_id) === $r->id ? 'selected' : '' }}>
                                            {{ $r->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @error('role_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            ✓ Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </section>
        @endif

        {{-- Reset Password --}}
        <section class="section-flat">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Reset Password Pengguna</h2>
                    <p class="section-subtitle">
                        Tetapkan password baru minimal 8 karakter untuk akun ini.
                    </p>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('admin.users.reset-password', $user) }}"
                onsubmit="return confirm('Reset password untuk pengguna {{ $user->username }}?')"
            >
                @csrf
                @method('PATCH')

                <div class="edit-grid">
                    <div class="form-group">
                        <label for="reset_password" class="form-label">
                            Password Baru <span class="required-mark">*</span>
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="reset_password"
                            class="form-control"
                            minlength="8"
                            required
                        >
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="reset_password_confirmation" class="form-label">
                            Konfirmasi Password Baru <span class="required-mark">*</span>
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="reset_password_confirmation"
                            class="form-control"
                            minlength="8"
                            required
                        >
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-danger">
                        ↻ Reset Password
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection
