@extends('layouts.admin')

@section('title', 'Data Instruktur')
@section('page-heading', 'Data Instruktur')
@section('page-description', 'Kelola daftar instruktur sanggar senam')

@push('styles')
<style>
    .instructor-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .instructor-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(290px, .9fr);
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
        margin: 0 0 22px;
        font-size: 15px;
        font-weight: 800;
        color: var(--text);
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .instructor-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .instructor-table th {
        padding: 13px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .instructor-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .instructor-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .instructor-table td {
        padding: 14px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .instructor-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .instructor-table tbody tr.inactive-row {
        opacity: .62;
    }

    .instructor-name {
        font-weight: 700;
        color: #241A1D;
    }

    .instructor-code {
        display: block;
        margin-top: 5px;
        color: #6B6670;
        font-size: 10px;
        font-weight: 400;
    }

    .contact-primary {
        color: #241A1D;
        font-size: 12px;
        white-space: nowrap;
    }

    .contact-secondary {
        display: block;
        margin-top: 4px;
        color: #6B6670;
        font-size: 11px;
        word-break: break-word;
    }

    .nowrap-cell {
        white-space: nowrap;
        color: #241A1D;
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
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border: 1px solid #C0C5CD;
        border-radius: 7px;
        background: #FFFFFF;
        color: #8A0014;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .action-link:hover {
        border-color: #8A0014;
        background: #FCE8EB;
    }

    .form-group {
        margin-bottom: 16px;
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
        min-height: 76px;
        resize: vertical;
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: #b74343;
        font-size: 11px;
    }

    .form-hint {
        padding: 12px;
        border: 1px dashed #C0C5CD;
        border-radius: 9px;
        background: #F8FAFC;
        color: #6B6670;
        font-size: 11px;
        line-height: 1.5;
        margin-bottom: 18px;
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
        padding: 35px 15px;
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
        .instructor-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .form-panel {
            max-width: none;
        }
    }

    @media (max-width: 850px) {
        .instructor-table {
            min-width: 680px;
        }

        .instructor-table:has(.empty-state) {
            min-width: 100%;
        }
    }

    @media (max-width: 560px) {
        .pagination-area {
            align-items: flex-start;
            flex-direction: column;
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

    {{-- Notifikasi kegagalan --}}
    @if ($errors->any())
        <div class="alert alert-error">
            Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="instructor-toolbar">
        <a href="{{ route('admin.instructors.index') }}#instructor-form" class="btn btn-primary">
            ＋ Tambah Instruktur
        </a>
    </div>

    <div class="instructor-layout">

        {{-- Panel kiri: Tabel daftar instruktur --}}
        <section class="panel table-panel">

            <div class="table-wrapper">
                <table class="instructor-table">
                    <thead>
                        <tr>
                            <th>Instruktur</th>
                            <th>Kontak</th>
                            <th>Jenis Kelamin</th>
                            <th>Mulai Kerja</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($instructors as $instructor)
                            <tr class="{{ $instructor->status === 'inactive' ? 'inactive-row' : '' }}">

                                <td>
                                    <span class="instructor-name">
                                        {{ $instructor->name }}
                                    </span>

                                    <span class="instructor-code">
                                        {{ $instructor->instructor_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="contact-primary">
                                        {{ $instructor->phone ?: '—' }}
                                    </span>

                                    <span class="contact-secondary">
                                        {{ $instructor->email ?: '—' }}
                                    </span>
                                </td>

                                <td class="nowrap-cell">
                                    @if ($instructor->gender === 'male')
                                        Laki-laki
                                    @elseif ($instructor->gender === 'female')
                                        Perempuan
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="nowrap-cell">
                                    {{ $instructor->hire_date
                                        ? \Carbon\Carbon::parse($instructor->hire_date)->format('d M Y')
                                        : '—' }}
                                </td>

                                <td>
                                    @if ($instructor->status === 'active')
                                        <span class="status-pill status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status-pill status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('admin.instructors.show', $instructor) }}"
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
                                        Belum ada data instruktur.
                                        Silakan tambahkan instruktur baru melalui formulir di samping.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Navigasi halaman --}}
            @if ($instructors->hasPages())
                <div class="pagination-area">

                    <span>
                        Menampilkan
                        {{ $instructors->firstItem() }}
                        sampai
                        {{ $instructors->lastItem() }}
                        dari
                        {{ $instructors->total() }} instruktur
                    </span>

                    <div class="pagination-buttons">

                        @if ($instructors->onFirstPage())
                            <span class="pagination-link pagination-disabled">
                                Sebelumnya
                            </span>
                        @else
                            <a
                                class="pagination-link"
                                href="{{ $instructors->previousPageUrl() }}"
                            >
                                Sebelumnya
                            </a>
                        @endif

                        <span>
                            {{ $instructors->currentPage() }}
                            / {{ $instructors->lastPage() }}
                        </span>

                        @if ($instructors->hasMorePages())
                            <a
                                class="pagination-link"
                                href="{{ $instructors->nextPageUrl() }}"
                            >
                                Selanjutnya
                            </a>
                        @else
                            <span class="pagination-link pagination-disabled">
                                Selanjutnya
                            </span>
                        @endif

                    </div>
                </div>
            @endif

        </section>

        {{-- Panel kanan: Formulir tambah instruktur --}}
        <section class="form-panel" id="instructor-form">

            <h2 class="panel-title">
                Tambah Instruktur
            </h2>

            <form method="POST" action="{{ route('admin.instructors.store') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">
                        Nama lengkap <span class="required-mark">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Rina Kartika"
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

                    <select name="gender" id="gender" class="form-control">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>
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
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 081234567890"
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
                        value="{{ old('email') }}"
                        placeholder="Contoh: rina@takastudio.id"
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
                        value="{{ old('hire_date') }}"
                    >

                    @error('hire_date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">
                        Alamat
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        class="form-control"
                        placeholder="Alamat lengkap instruktur"
                        maxlength="5000"
                    >{{ old('address') }}</textarea>

                    @error('address')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">
                        Catatan
                    </label>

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
                    ℹ Kode instruktur dibuat otomatis oleh sistem dan status awal instruktur baru ditetapkan sebagai <strong>Aktif</strong>.
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan
                    </button>

                    <a
                        href="{{ route('admin.instructors.index') }}"
                        class="btn btn-outline"
                    >
                        Reset
                    </a>
                </div>

            </form>

        </section>

    </div>

@endsection
