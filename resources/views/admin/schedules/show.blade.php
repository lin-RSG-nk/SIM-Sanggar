@extends('layouts.admin')

@section('title', 'Detail Jadwal Kelas')
@section('page-heading', 'Detail Jadwal Kelas')
@section('page-description', 'Informasi lengkap, perubahan data, dan status jadwal rutin')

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

    .info-item.full-span {
        grid-column: 1 / -1;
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
        line-height: 1.5;
        word-break: break-word;
    }

    .info-meta {
        display: block;
        margin-top: 3px;
        color: #6B6670;
        font-size: 11px;
        font-weight: 400;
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

    .form-hint {
        margin-top: 16px;
        padding: 12px;
        border: 1px dashed #e6cd91;
        border-radius: 9px;
        background: #fff8e8;
        color: #806329;
        font-size: 11px;
        line-height: 1.5;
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
            @if ($errors->has('schedule'))
                {{ $errors->first('schedule') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="detail-toolbar">
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Jadwal
        </a>

        <div class="toolbar-actions">
            @if (! $isEditing)
                <a
                    href="{{ route('admin.schedules.show', ['schedule' => $schedule, 'edit' => 1]) }}#edit-form"
                    class="btn btn-primary"
                >
                    ✎ Ubah Jadwal
                </a>
            @endif

            <form
                method="POST"
                action="{{ route('admin.schedules.toggle-status', $schedule) }}"
                onsubmit="return confirm('{{ $schedule->status === 'active'
                    ? 'Nonaktifkan jadwal kelas ini?'
                    : 'Aktifkan kembali jadwal kelas ini?' }}')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $schedule->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                >
                    {{ $schedule->status === 'active' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                </button>
            </form>
        </div>
    </div>

    <div class="detail-stack">

        {{-- Detail jadwal --}}
        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">
                        {{ $schedule->studioClass?->name ?? 'Kelas tidak ditemukan' }}
                    </h2>
                    <p class="section-subtitle">
                        {{ $dayNames[(int) $schedule->day_of_week] ?? '-' }},
                        {{ substr((string) $schedule->start_time, 0, 5) }} – {{ substr((string) $schedule->end_time, 0, 5) }}
                    </p>
                </div>

                @if ($schedule->status === 'active')
                    <span class="status-pill status-active">Aktif</span>
                @else
                    <span class="status-pill status-inactive">Nonaktif</span>
                @endif
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">
                        {{ $schedule->studioClass?->name ?? '—' }}
                        @if ($schedule->studioClass?->class_code)
                            <span class="info-meta">
                                {{ $schedule->studioClass->class_code }}
                                · {{ $schedule->studioClass->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Instruktur</div>
                    <div class="info-value">
                        {{ $schedule->instructor?->name ?? '—' }}
                        @if ($schedule->instructor?->instructor_code)
                            <span class="info-meta">
                                {{ $schedule->instructor->instructor_code }}
                                · {{ $schedule->instructor->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Hari &amp; Jam</div>
                    <div class="info-value">
                        {{ $dayNames[(int) $schedule->day_of_week] ?? '-' }}
                        <span class="info-meta">
                            {{ substr((string) $schedule->start_time, 0, 5) }} – {{ substr((string) $schedule->end_time, 0, 5) }}
                        </span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Kapasitas</div>
                    <div class="info-value">{{ $schedule->capacity }} orang</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Lokasi / Ruangan</div>
                    <div class="info-value">{{ $schedule->location ?: '—' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Riwayat Absensi</div>
                    <div class="info-value">
                        {{ $attendanceCount }} catatan
                        @if ($attendanceCount > 0)
                            <span class="info-meta">Instruktur terkunci demi keutuhan histori</span>
                        @endif
                    </div>
                </div>

                <div class="info-item full-span">
                    <div class="info-label">Catatan</div>
                    <div class="info-value">{{ $schedule->notes ?: '—' }}</div>
                </div>
            </div>
        </section>

        {{-- Form edit inline --}}
        @if ($isEditing)
            <section class="panel section-panel" id="edit-form">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Ubah Jadwal Kelas</h2>
                        <p class="section-subtitle">
                            Perbarui detail jadwal rutin kelas senam
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
                    @csrf
                    @method('PUT')

                    <div class="edit-grid">
                        <div class="form-group">
                            <label for="class_id" class="form-label">
                                Kelas <span class="required-mark">*</span>
                            </label>
                            <select name="class_id" id="class_id" class="form-control" required>
                                @foreach ($classes as $c)
                                    <option value="{{ $c->id }}" {{ (int) old('class_id', $schedule->class_id) === $c->id ? 'selected' : '' }}>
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
                            @if ($attendanceCount > 0)
                                <input type="hidden" name="instructor_id" value="{{ $schedule->instructor_id }}">
                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $schedule->instructor?->name ?? '-' }} (Terkunci karena ada riwayat absensi)"
                                    disabled
                                >
                            @else
                                <select name="instructor_id" id="instructor_id" class="form-control" required>
                                    @foreach ($instructors as $inst)
                                        <option value="{{ $inst->id }}" {{ (int) old('instructor_id', $schedule->instructor_id) === $inst->id ? 'selected' : '' }}>
                                            {{ $inst->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @error('instructor_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="day_of_week" class="form-label">
                                Hari <span class="required-mark">*</span>
                            </label>
                            <select name="day_of_week" id="day_of_week" class="form-control" required>
                                @foreach ($dayNames as $dayNum => $dayLabel)
                                    <option value="{{ $dayNum }}" {{ (int) old('day_of_week', $schedule->day_of_week) === $dayNum ? 'selected' : '' }}>
                                        {{ $dayLabel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('day_of_week')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="capacity" class="form-label">
                                Kapasitas <span class="required-mark">*</span>
                            </label>
                            <input
                                type="number"
                                name="capacity"
                                id="capacity"
                                class="form-control"
                                value="{{ old('capacity', $schedule->capacity) }}"
                                min="1"
                                max="999"
                                required
                            >
                            @error('capacity')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="start_time" class="form-label">
                                Jam Mulai <span class="required-mark">*</span>
                            </label>
                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                class="form-control"
                                value="{{ old('start_time', substr((string) $schedule->start_time, 0, 5)) }}"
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
                                value="{{ old('end_time', substr((string) $schedule->end_time, 0, 5)) }}"
                                required
                            >
                            @error('end_time')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-span">
                            <label for="location" class="form-label">Lokasi / Ruangan</label>
                            <input
                                type="text"
                                name="location"
                                id="location"
                                class="form-control"
                                value="{{ old('location', $schedule->location) }}"
                                maxlength="100"
                            >
                            @error('location')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-span">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea
                                name="notes"
                                id="notes"
                                class="form-control"
                                maxlength="5000"
                            >{{ old('notes', $schedule->notes) }}</textarea>
                            @error('notes')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @if ($attendanceCount > 0)
                        <div class="form-hint">
                            ⚠ Jadwal ini sudah memiliki {{ $attendanceCount }} catatan absensi.
                            Instruktur tidak dapat diganti pada jadwal yang sama. Untuk mengganti instruktur,
                            nonaktifkan jadwal ini dan buat jadwal baru.
                        </div>
                    @endif

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            ✓ Simpan Perubahan
                        </button>

                        <a
                            href="{{ route('admin.schedules.show', $schedule) }}"
                            class="btn btn-outline"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </section>
        @endif

    </div>

@endsection
