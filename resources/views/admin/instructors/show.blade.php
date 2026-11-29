@extends('layouts.admin')

@section('title', 'Detail Instruktur - ' . $instructor->name)
@section('page-heading', 'Detail Instruktur')
@section('page-description', 'Profil lengkap, perubahan data, status, dan jadwal kelas instruktur')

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

    .toolbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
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

    .status-pill {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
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

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .profile-item {
        padding: 12px 14px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E2E5EA;
    }

    .profile-item.full-span {
        grid-column: 1 / -1;
    }

    .profile-label {
        margin-bottom: 6px;
        color: #6B6670;
        font-size: 11px;
        font-weight: 700;
    }

    .profile-value {
        color: #241A1D;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.5;
        word-break: break-word;
    }

    .blocking-panel {
        padding: 18px 20px;
        border: 1px dashed #d9a441;
        border-radius: 15px;
        background: #fff8e8;
        color: #704d16;
    }

    .blocking-title {
        margin: 0 0 8px;
        font-size: 15px;
        font-weight: 800;
        color: #8A0014;
    }

    .blocking-summary {
        margin: 0 0 14px;
        font-size: 12px;
        line-height: 1.6;
    }

    .blocking-instructions {
        margin: 14px 0 0;
        padding-left: 18px;
        font-size: 12px;
        line-height: 1.6;
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .data-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .data-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .data-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .data-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
        background: #FFFFFF;
    }

    .data-table tbody tr:nth-child(even) td {
        background: #F8FAFC;
    }

    .data-table tbody tr.inactive-row {
        opacity: .62;
    }

    .class-name {
        font-weight: 700;
        color: #241A1D;
    }

    .class-meta {
        display: block;
        margin-top: 4px;
        color: #6B6670;
        font-size: 10px;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group.full-span {
        grid-column: 1 / -1;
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

    textarea.form-control {
        min-height: 82px;
        resize: vertical;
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

    .empty-state {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 28px 15px;
        text-align: center;
        color: #6B6670;
        font-size: 12px;
        line-height: 1.6;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .profile-grid,
        .edit-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .data-table {
            min-width: 620px;
        }

        .data-table:has(.empty-state) {
            min-width: 100%;
        }
    }
</style>
@endpush

@section('content')

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi error umum / status --}}
    @if ($errors->any() && ! session('blocking_schedules'))
        <div class="alert alert-error">
            @if ($errors->has('status'))
                {{ $errors->first('status') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    {{-- Toolbar navigasi & aksi utama --}}
    <div class="detail-toolbar">
        <a href="{{ route('admin.instructors.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Instruktur
        </a>

        <div class="toolbar-actions">
            @if (! $isEditing)
                <a
                    href="{{ route('admin.instructors.show', ['instructor' => $instructor, 'edit' => 1]) }}#edit-form"
                    class="btn btn-primary"
                >
                    ✎ Ubah Data
                </a>
            @endif

            <form
                method="POST"
                action="{{ route('admin.instructors.toggle-status', $instructor) }}"
                onsubmit="return confirm('{{ $instructor->status === 'active'
                    ? 'Nonaktifkan instruktur ini? Penonaktifan hanya diproses jika tidak ada jadwal kelas aktif.'
                    : 'Aktifkan kembali instruktur ini?' }}')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $instructor->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                >
                    {{ $instructor->status === 'active' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                </button>
            </form>
        </div>
    </div>

    <div class="detail-stack">

        {{-- Panel peringatan penonaktifan (jika diblokir jadwal aktif) --}}
        @if (session('blocking_schedules'))
            @php
                $blockingSchedules = session('blocking_schedules');
            @endphp

            <section class="blocking-panel" role="alert">
                <h2 class="blocking-title">
                    ⚠ Instruktur Tidak Dapat Dinonaktifkan
                </h2>

                <p class="blocking-summary">
                    {{ $errors->first('status') ?: 'Instruktur ini tidak dapat dinonaktifkan karena masih memiliki jadwal kelas aktif.' }}
                    Terdapat <strong>{{ count($blockingSchedules) }}</strong> jadwal kelas aktif yang masih menggunakan instruktur ini:
                </p>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama Kelas</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($blockingSchedules as $blocking)
                                <tr>
                                    <td>
                                        <span class="class-name">
                                            {{ $blocking['class_name'] }}
                                        </span>

                                        @if (($blocking['class_status'] ?? 'active') !== 'active')
                                            <span class="class-meta">
                                                Status kelas induk: Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $blocking['day_name'] }}</td>
                                    <td>{{ $blocking['start_time'] }} – {{ $blocking['end_time'] }}</td>
                                    <td>{{ $blocking['location'] ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <ol class="blocking-instructions">
                    <li>Nonaktifkan setiap jadwal kelas aktif di atas jika belum ada instruktur pengganti, atau</li>
                    <li>Ganti instruktur pada jadwal tersebut dengan instruktur lain yang berstatus aktif.</li>
                    <li>Setelah tidak ada lagi jadwal kelas aktif yang terhubung, instruktur ini dapat dinonaktifkan.</li>
                </ol>
            </section>
        @endif

        {{-- Seksi 1: Profil instruktur --}}
        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $instructor->name }}</h2>
                    <p class="section-subtitle">
                        Kode Instruktur: <strong>{{ $instructor->instructor_code }}</strong>
                    </p>
                </div>

                @if ($instructor->status === 'active')
                    <span class="status-pill status-active">Aktif</span>
                @else
                    <span class="status-pill status-inactive">Nonaktif</span>
                @endif
            </div>

            <div class="profile-grid">
                <div class="profile-item">
                    <div class="profile-label">Kode Instruktur</div>
                    <div class="profile-value">{{ $instructor->instructor_code }}</div>
                </div>

                <div class="profile-item">
                    <div class="profile-label">Nama Lengkap</div>
                    <div class="profile-value">{{ $instructor->name }}</div>
                </div>

                <div class="profile-item">
                    <div class="profile-label">Jenis Kelamin</div>
                    <div class="profile-value">
                        @if ($instructor->gender === 'male')
                            Laki-laki
                        @elseif ($instructor->gender === 'female')
                            Perempuan
                        @else
                            —
                        @endif
                    </div>
                </div>

                <div class="profile-item">
                    <div class="profile-label">Nomor Telepon</div>
                    <div class="profile-value">{{ $instructor->phone ?: '—' }}</div>
                </div>

                <div class="profile-item">
                    <div class="profile-label">Email</div>
                    <div class="profile-value">{{ $instructor->email ?: '—' }}</div>
                </div>

                <div class="profile-item">
                    <div class="profile-label">Tanggal Mulai Kerja</div>
                    <div class="profile-value">
                        {{ $instructor->hire_date
                            ? \Carbon\Carbon::parse($instructor->hire_date)->format('d M Y')
                            : '—' }}
                    </div>
                </div>

                <div class="profile-item">
                    <div class="profile-label">Status</div>
                    <div class="profile-value">
                        {{ $instructor->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </div>
                </div>

                <div class="profile-item full-span">
                    <div class="profile-label">Alamat</div>
                    <div class="profile-value">{{ $instructor->address ?: '—' }}</div>
                </div>

                <div class="profile-item full-span">
                    <div class="profile-label">Catatan</div>
                    <div class="profile-value">{{ $instructor->notes ?: '—' }}</div>
                </div>
            </div>
        </section>

        {{-- Form edit inline (?edit=1 atau saat validasi gagal) --}}
        @if ($isEditing)
            <section class="section-flat" id="edit-form">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Ubah Data Instruktur</h2>
                        <p class="section-subtitle">
                            Perbarui informasi profil instruktur {{ $instructor->instructor_code }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.instructors.update', $instructor) }}">
                    @csrf
                    @method('PUT')

                    <div class="edit-grid">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                Nama lengkap <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $instructor->name) }}"
                                maxlength="100"
                                required
                            >

                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="gender" class="form-label">
                                Jenis kelamin
                            </label>

                            @php
                                $selectedGender = old('gender', $instructor->gender);
                            @endphp

                            <select name="gender" id="gender" class="form-control">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="male" {{ $selectedGender === 'male' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="female" {{ $selectedGender === 'female' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>

                            @error('gender')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">
                                Nomor telepon
                            </label>

                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                class="form-control"
                                value="{{ old('phone', $instructor->phone) }}"
                                maxlength="20"
                            >

                            @error('phone')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email', $instructor->email) }}"
                                maxlength="100"
                            >

                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="hire_date" class="form-label">
                                Tanggal mulai kerja
                            </label>

                            <input
                                type="date"
                                name="hire_date"
                                id="hire_date"
                                class="form-control"
                                value="{{ old('hire_date', $instructor->hire_date ? \Carbon\Carbon::parse($instructor->hire_date)->format('Y-m-d') : '') }}"
                            >

                            @error('hire_date')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-span">
                            <label for="address" class="form-label">
                                Alamat
                            </label>

                            <textarea
                                name="address"
                                id="address"
                                class="form-control"
                                maxlength="5000"
                            >{{ old('address', $instructor->address) }}</textarea>

                            @error('address')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-span">
                            <label for="notes" class="form-label">
                                Catatan
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                class="form-control"
                                maxlength="5000"
                            >{{ old('notes', $instructor->notes) }}</textarea>

                            @error('notes')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            ✓ Simpan Perubahan
                        </button>

                        <a
                            href="{{ route('admin.instructors.show', $instructor) }}"
                            class="btn btn-outline"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </section>
        @endif

        {{-- Seksi 2: Daftar jadwal kelas terkait (read-only) --}}
        <section class="section-flat">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Jadwal Kelas Terkait</h2>
                    <p class="section-subtitle">
                        Daftar seluruh jadwal kelas (aktif maupun nonaktif) yang terhubung dengan instruktur ini
                    </p>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Kelas</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($instructor->schedules as $schedule)
                            <tr class="{{ $schedule->status === 'inactive' ? 'inactive-row' : '' }}">
                                <td>
                                    <span class="class-name">
                                        {{ $schedule->studioClass?->name ?? 'Kelas tidak ditemukan' }}
                                    </span>

                                    @if ($schedule->studioClass?->class_code)
                                        <span class="class-meta">
                                            {{ $schedule->studioClass->class_code }}
                                            @if ($schedule->studioClass->status !== 'active')
                                                · Kelas induk nonaktif
                                            @endif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $dayNames[(int) $schedule->day_of_week] ?? '-' }}
                                </td>

                                <td>
                                    {{ substr((string) $schedule->start_time, 0, 5) }}
                                    –
                                    {{ substr((string) $schedule->end_time, 0, 5) }}
                                </td>

                                <td>{{ $schedule->location ?: '—' }}</td>

                                <td>{{ $schedule->capacity }} orang</td>

                                <td>
                                    @if ($schedule->status === 'active')
                                        <span class="status-pill status-active">Aktif</span>
                                    @else
                                        <span class="status-pill status-inactive">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        Instruktur ini belum memiliki jadwal kelas terkait.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>

@endsection
