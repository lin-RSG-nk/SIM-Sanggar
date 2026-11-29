@extends($layout)

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Akun')
@section('page-description', 'Kelola informasi profil dan kata sandi akun Anda')

@push('styles')
<style>
    .profile-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .section-panel {
        padding: 20px;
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

    .form-grid {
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

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--primary);
        color: #FFFFFF;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
    }

    .alert {
        margin-bottom: 16px;
        padding: 12px 15px;
        border: 1px solid;
        border-radius: 9px;
        font-size: 12px;
    }

    .alert-success {
        border-color: #bde5cf;
        background: #e9f8ef;
        color: #176b48;
    }

    .alert-error {
        border-color: #efcaca;
        background: #fff0f0;
        color: #9e4242;
    }

    @media (max-width: 650px) {
        .form-grid {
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

    <div class="profile-stack">

        {{-- Informasi & Edit Profil --}}
        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $user->name }}</h2>
                    <p class="section-subtitle">
                        Username: <strong>{{ $user->username }}</strong>
                        · Terdaftar sejak {{ $user->created_at?->format('d M Y') ?? '—' }}
                    </p>
                </div>

                <span class="role-pill">{{ $user->role?->name ?? 'Pengguna' }}</span>
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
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
                        <label class="form-label">Role Akun</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ $user->role?->name ?? 'Pengguna' }}"
                            disabled
                        >
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        {{-- Ubah Password --}}
        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Ubah Password</h2>
                    <p class="section-subtitle">
                        Masukkan password saat ini sebelum menetapkan password baru (minimal 8 karakter).
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="current_password" class="form-label">
                            Password Saat Ini <span class="required-mark">*</span>
                        </label>
                        <input
                            type="password"
                            name="current_password"
                            id="current_password"
                            class="form-control"
                            required
                        >
                        @error('current_password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password Baru <span class="required-mark">*</span>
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
                            Konfirmasi Password Baru <span class="required-mark">*</span>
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

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Perbarui Password
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection
