
@extends('layouts.admin')

@section('title', 'Data Kelas Senam')
@section('page-heading', 'Data Kelas Senam')
@section('page-description', 'Kelola daftar kelas yang tersedia')

@push('styles')
<style>
    .class-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .class-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(280px, .9fr);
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
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .class-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .class-table th {
        padding: 13px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .class-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .class-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .class-table td {
        padding: 14px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .class-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .class-table tbody tr.inactive-row {
        opacity: .62;
    }

    .class-name {
        font-weight: 700;
        color: #241A1D;
    }

    .class-code {
        display: block;
        margin-top: 5px;
        color: #6B6670;
        font-size: 10px;
        font-weight: 400;
    }

    .description-cell {
        min-width: 130px;
        color: #6B6670;
        line-height: 1.5;
    }

    .duration-cell {
        white-space: nowrap;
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

    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .action-link {
        padding: 0;
        border: 0;
        background: transparent;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .action-edit {
        color: #8A0014;
    }

    .action-toggle {
        color: #B42332;
    }

    .action-activate {
        color: #18734f;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #241A1D;
        font-size: 12px;
        font-weight: 700;
    }

    .form-control {
        display: block;
        width: 100%;
        min-height: 40px;
        padding: 10px 12px;
        border: 1px solid #C0C5CD;
        border-radius: 9px;
        outline: none;
        background: #FFFFFF;
        color: #241A1D;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(138, 0, 20, .12);
    }

    textarea.form-control {
        min-height: 85px;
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
        border: 1px dashed #e6cd91;
        border-radius: 9px;
        background: #fff8e8;
        color: #806329;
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

    .notice {
        margin-top: 15px;
        padding: 12px;
        border: 1px dashed #e6cd91;
        border-radius: 9px;
        background: #fff8e8;
        color: #806329;
        font-size: 11px;
        line-height: 1.5;
    }

    .blocking-panel {
        margin-bottom: 18px;
        padding: 18px 20px;
        border: 1px solid #f2b8be;
        border-left: 4px solid #8A0014;
        border-radius: 12px;
        background: #fff5f6;
    }

    .blocking-title {
        margin: 0 0 8px;
        color: #8A0014;
        font-size: 15px;
        font-weight: 800;
    }

    .blocking-summary {
        margin: 0 0 14px;
        color: #241A1D;
        font-size: 12px;
        line-height: 1.6;
    }

    .blocking-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
        background: #FFFFFF;
        border-radius: 9px;
        overflow: hidden;
    }

    .blocking-table th {
        padding: 10px 12px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .blocking-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .blocking-table tbody tr:last-child td {
        border-bottom: 0;
    }

    @media (max-width: 1050px) {
        .class-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .form-panel {
            max-width: none;
        }
    }

    @media (max-width: 850px) {
        .class-table {
            min-width: 650px;
        }

        .class-table:has(.empty-state) {
            min-width: 100%;
        }

        .blocking-table {
            min-width: 580px;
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
    @if ($errors->any() && ! session('blocking_schedules'))
        <div class="alert alert-error">
            @if ($errors->has('status'))
                {{ $errors->first('status') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    {{-- Panel daftar jadwal aktif yang menghalangi penonaktifan kelas --}}
    @if (session('blocking_schedules'))
        @php
            $blockingSchedules = session('blocking_schedules');
            $blockingClassName = session('blocking_class_name', 'Kelas terpilih');
        @endphp

        <section class="blocking-panel" role="alert">
            <h2 class="blocking-title">
                ⚠ Kelas "{{ $blockingClassName }}" Tidak Dapat Dinonaktifkan
            </h2>

            <p class="blocking-summary">
                {{ $errors->first('status') ?: 'Kelas ini tidak dapat dinonaktifkan karena masih memiliki jadwal kelas aktif.' }}
                Terdapat <strong>{{ count($blockingSchedules) }}</strong> jadwal aktif yang harus dinonaktifkan terlebih dahulu:
            </p>

            <div class="table-wrapper">
                <table class="blocking-table">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Instruktur</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($blockingSchedules as $blocking)
                            <tr>
                                <td><strong>{{ $blocking['day_name'] }}</strong></td>
                                <td>{{ $blocking['start_time'] }} – {{ $blocking['end_time'] }}</td>
                                <td>{{ $blocking['instructor_name'] }}</td>
                                <td>{{ $blocking['location'] ?: '—' }}</td>
                                <td>
                                    <a
                                        href="{{ route('admin.schedules.show', $blocking['id']) }}"
                                        class="action-link action-edit"
                                    >
                                        Buka Jadwal →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <div class="class-toolbar">
        <a href="{{ route('admin.classes.index') }}#class-form" class="btn btn-primary">
            ＋ Tambah
        </a>
    </div>

    <div class="class-layout">

        {{-- Tabel data kelas --}}
        <section class="panel table-panel">

            <div class="table-wrapper">
                <table class="class-table">
                    <thead>
                        <tr>
                            <th>Nama Kelas</th>
                            <th>Deskripsi</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($classes as $class)
                            <tr class="{{ $class->status === 'inactive' ? 'inactive-row' : '' }}">

                                <td>
                                    <span class="class-name">
                                        {{ $class->name }}
                                    </span>

                                    <span class="class-code">
                                        {{ $class->class_code }}
                                    </span>
                                </td>

                                <td class="description-cell">
                                    {{ $class->description ?: '—' }}
                                </td>

                                <td class="duration-cell">
                                    {{ $class->duration_minutes }} mnt
                                </td>

                                <td>
                                    @if ($class->status === 'active')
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
                                    <div class="actions">

                                        <a
                                            href="{{ route('admin.classes.index', ['edit' => $class->id]) }}#class-form"
                                            class="action-link action-edit"
                                        >
                                            Ubah
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.classes.toggle-status', $class) }}"
                                            onsubmit="return confirm('Yakin ingin {{ $class->status === 'active' ? 'menonaktifkan' : 'mengaktifkan kembali' }} kelas ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="action-link {{ $class->status === 'active' ? 'action-toggle' : 'action-activate' }}"
                                            >
                                                {{ $class->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        Belum ada data kelas.
                                        Silakan tambahkan kelas baru.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Navigasi halaman --}}
            @if ($classes->hasPages())
                <div class="pagination-area">

                    <span>
                        Menampilkan
                        {{ $classes->firstItem() }}
                        sampai
                        {{ $classes->lastItem() }}
                        dari
                        {{ $classes->total() }} kelas
                    </span>

                    <div class="pagination-buttons">

                        @if ($classes->onFirstPage())
                            <span class="pagination-link pagination-disabled">
                                Sebelumnya
                            </span>
                        @else
                            <a
                                class="pagination-link"
                                href="{{ $classes->previousPageUrl() }}"
                            >
                                Sebelumnya
                            </a>
                        @endif

                        <span>
                            {{ $classes->currentPage() }}
                            / {{ $classes->lastPage() }}
                        </span>

                        @if ($classes->hasMorePages())
                            <a
                                class="pagination-link"
                                href="{{ $classes->nextPageUrl() }}"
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

        {{-- Form tambah atau ubah --}}
        <section class="form-panel" id="class-form">

            <h2 class="panel-title">
                {{ $editClass ? 'Ubah Data Kelas' : 'Form Kelas' }}
            </h2>

            <form
                method="POST"
                action="{{ $editClass
                    ? route('admin.classes.update', $editClass)
                    : route('admin.classes.store') }}"
            >
                @csrf

                @if ($editClass)
                    @method('PUT')
                @endif

                <div class="form-group">

                    <label for="name" class="form-label">
                        Nama kelas
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', $editClass?->name) }}"
                        placeholder="Contoh: Zumba"
                        maxlength="100"
                        required
                    >

                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="description" class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        placeholder="Deskripsi singkat kelas"
                        maxlength="5000"
                    >{{ old('description', $editClass?->description) }}</textarea>

                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="duration_minutes" class="form-label">
                        Durasi (menit)
                    </label>

                    <input
                        type="number"
                        name="duration_minutes"
                        id="duration_minutes"
                        class="form-control"
                        value="{{ old('duration_minutes', $editClass?->duration_minutes ?? 60) }}"
                        min="1"
                        max="1440"
                        required
                    >

                    @error('duration_minutes')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-hint">
                    ⚠ Nama kelas yang sama dengan kelas lain akan ditolak.
                    Kode kelas dibuat otomatis oleh sistem.
                </div>

                <div class="form-buttons">

                    <button type="submit" class="btn btn-primary">
                        ✓ {{ $editClass ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>

                    <a
                        href="{{ route('admin.classes.index') }}"
                        class="btn btn-outline"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </section>

    </div>

@endsection
