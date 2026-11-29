@extends('layouts.admin')

@section('title', 'Jadwal Kelas')
@section('page-heading', 'Jadwal Kelas')
@section('page-description', 'Kelola jadwal rutin kelas senam dan instruktur pengajar')

@push('styles')
<style>
    .schedule-toolbar {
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
        grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
        gap: 12px;
        align-items: end;
    }

    .schedule-layout {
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

    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .schedule-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .schedule-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .schedule-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .schedule-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .schedule-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .schedule-table tbody tr.inactive-row {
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

    .action-detail {
        color: #8A0014;
    }

    .form-group {
        margin-bottom: 15px;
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
        min-height: 72px;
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

    @media (max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .schedule-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .schedule-table {
            min-width: 680px;
        }

        .schedule-table:has(.empty-state) {
            min-width: 100%;
        }
    }

    @media (max-width: 560px) {
        .filter-grid,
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
            @if ($errors->has('schedule'))
                {{ $errors->first('schedule') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="schedule-toolbar">
        <a href="#schedule-form" class="btn btn-primary">
            ＋ Tambah Jadwal
        </a>
    </div>

    {{-- Filter jadwal --}}
    <section class="filter-panel">
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="filter-grid">
            <div>
                <label for="filter-day" class="form-label">Hari</label>
                <select name="day" id="filter-day" class="form-control">
                    <option value="">Semua Hari</option>
                    @foreach ($dayNames as $dayNum => $dayLabel)
                        <option value="{{ $dayNum }}" {{ (int) ($filters['day'] ?? 0) === $dayNum ? 'selected' : '' }}>
                            {{ $dayLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-class" class="form-label">Kelas</label>
                <select name="class_id" id="filter-class" class="form-control">
                    <option value="">Semua Kelas</option>
                    @foreach ($allClasses as $c)
                        <option value="{{ $c->id }}" {{ (int) ($filters['class_id'] ?? 0) === $c->id ? 'selected' : '' }}>
                            {{ $c->name }}{{ $c->status !== 'active' ? ' (Nonaktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-instructor" class="form-label">Instruktur</label>
                <select name="instructor_id" id="filter-instructor" class="form-control">
                    <option value="">Semua Instruktur</option>
                    @foreach ($allInstructors as $inst)
                        <option value="{{ $inst->id }}" {{ (int) ($filters['instructor_id'] ?? 0) === $inst->id ? 'selected' : '' }}>
                            {{ $inst->name }}{{ $inst->status !== 'active' ? ' (Nonaktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-status" class="form-label">Status</label>
                <select name="status" id="filter-status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <div class="schedule-layout">

        {{-- Tabel daftar jadwal --}}
        <section class="panel table-panel">
            <div class="table-wrapper">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Hari &amp; Jam</th>
                            <th>Kelas</th>
                            <th>Instruktur</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr class="{{ $schedule->status === 'inactive' ? 'inactive-row' : '' }}">
                                <td>
                                    <span class="item-title">
                                        {{ $dayNames[(int) $schedule->day_of_week] ?? '-' }}
                                    </span>
                                    <span class="item-meta">
                                        {{ substr((string) $schedule->start_time, 0, 5) }}
                                        –
                                        {{ substr((string) $schedule->end_time, 0, 5) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="item-title">
                                        {{ $schedule->studioClass?->name ?? 'Kelas tidak ditemukan' }}
                                    </span>
                                    @if ($schedule->studioClass?->class_code)
                                        <span class="item-meta">
                                            {{ $schedule->studioClass->class_code }}
                                            @if ($schedule->studioClass->status !== 'active')
                                                · Nonaktif
                                            @endif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="item-title">
                                        {{ $schedule->instructor?->name ?? 'Instruktur tidak ditemukan' }}
                                    </span>
                                    @if ($schedule->instructor?->instructor_code)
                                        <span class="item-meta">
                                            {{ $schedule->instructor->instructor_code }}
                                            @if ($schedule->instructor->status !== 'active')
                                                · Nonaktif
                                            @endif
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $schedule->location ?: '—' }}</td>

                                <td>{{ $schedule->capacity }} org</td>

                                <td>
                                    @if ($schedule->status === 'active')
                                        <span class="status-pill status-active">Aktif</span>
                                    @else
                                        <span class="status-pill status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="{{ route('admin.schedules.show', $schedule) }}"
                                            class="action-link action-detail"
                                        >
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        Belum ada jadwal kelas yang sesuai dengan filter.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($schedules->hasPages())
                <div class="pagination-area">
                    <span>
                        Menampilkan {{ $schedules->firstItem() }} sampai {{ $schedules->lastItem() }}
                        dari {{ $schedules->total() }} jadwal
                    </span>

                    <div class="pagination-buttons">
                        @if ($schedules->onFirstPage())
                            <span class="pagination-link pagination-disabled">Sebelumnya</span>
                        @else
                            <a class="pagination-link" href="{{ $schedules->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span>{{ $schedules->currentPage() }} / {{ $schedules->lastPage() }}</span>

                        @if ($schedules->hasMorePages())
                            <a class="pagination-link" href="{{ $schedules->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span class="pagination-link pagination-disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        {{-- Form tambah jadwal baru --}}
        <section class="form-panel" id="schedule-form">
            <h2 class="panel-title">Tambah Jadwal Baru</h2>

            <form method="POST" action="{{ route('admin.schedules.store') }}">
                @csrf

                <div class="form-group">
                    <label for="class_id" class="form-label">
                        Kelas <span class="required-mark">*</span>
                    </label>
                    <select name="class_id" id="class_id" class="form-control" required>
                        <option value="">-- Pilih Kelas Aktif --</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" {{ (int) old('class_id') === $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="instructor_id" class="form-label">
                        Instruktur <span class="required-mark">*</span>
                    </label>
                    <select name="instructor_id" id="instructor_id" class="form-control" required>
                        <option value="">-- Pilih Instruktur Aktif --</option>
                        @foreach ($instructors as $inst)
                            <option value="{{ $inst->id }}" {{ (int) old('instructor_id') === $inst->id ? 'selected' : '' }}>
                                {{ $inst->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('instructor_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="day_of_week" class="form-label">
                        Hari <span class="required-mark">*</span>
                    </label>
                    <select name="day_of_week" id="day_of_week" class="form-control" required>
                        <option value="">-- Pilih Hari --</option>
                        @foreach ($dayNames as $dayNum => $dayLabel)
                            <option value="{{ $dayNum }}" {{ (int) old('day_of_week') === $dayNum ? 'selected' : '' }}>
                                {{ $dayLabel }}
                            </option>
                        @endforeach
                    </select>
                    @error('day_of_week')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="start_time" class="form-label">
                            Jam Mulai <span class="required-mark">*</span>
                        </label>
                        <input
                            type="time"
                            name="start_time"
                            id="start_time"
                            class="form-control"
                            value="{{ old('start_time') }}"
                            required
                        >
                        @error('start_time')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_time" class="form-label">
                            Jam Selesai <span class="required-mark">*</span>
                        </label>
                        <input
                            type="time"
                            name="end_time"
                            id="end_time"
                            class="form-control"
                            value="{{ old('end_time') }}"
                            required
                        >
                        @error('end_time')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="capacity" class="form-label">
                            Kapasitas <span class="required-mark">*</span>
                        </label>
                        <input
                            type="number"
                            name="capacity"
                            id="capacity"
                            class="form-control"
                            value="{{ old('capacity', 20) }}"
                            min="1"
                            max="999"
                            required
                        >
                        @error('capacity')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="location" class="form-label">Lokasi / Ruangan</label>
                        <input
                            type="text"
                            name="location"
                            id="location"
                            class="form-control"
                            value="{{ old('location') }}"
                            placeholder="Contoh: Studio A"
                            maxlength="100"
                        >
                        @error('location')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        placeholder="Catatan tambahan jadwal (opsional)"
                        maxlength="5000"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-hint">
                    ⚠ Hanya kelas dan instruktur aktif yang dapat dipilih.
                    Sistem otomatis menolak jadwal yang bentrok dengan instruktur atau lokasi yang sama.
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Jadwal
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection
