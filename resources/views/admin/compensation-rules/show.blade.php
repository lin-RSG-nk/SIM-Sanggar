@extends('layouts.admin')

@section('title', 'Detail Aturan Honor Instruktur')
@section('page-heading', 'Detail Aturan Honor Instruktur')
@section('page-description', 'Rincian konfigurasi kompensasi, perlindungan histori, dan status aturan')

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
            @if ($errors->has('rule'))
                {{ $errors->first('rule') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="detail-toolbar">
        <a href="{{ route('admin.compensation-rules.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Aturan
        </a>

        <div class="toolbar-actions">
            @if (! $isEditing)
                <a
                    href="{{ route('admin.compensation-rules.show', ['rule' => $rule, 'edit' => 1]) }}#edit-form"
                    class="btn btn-primary"
                >
                    ✎ {{ $isUsed ? 'Ubah Keterangan' : 'Ubah Aturan' }}
                </a>
            @endif

            <form
                method="POST"
                action="{{ route('admin.compensation-rules.toggle-status', $rule) }}"
                onsubmit="return confirm('{{ $rule->status === 'active'
                    ? 'Nonaktifkan aturan kompensasi ini?'
                    : 'Aktifkan kembali aturan kompensasi ini?' }}')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $rule->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                >
                    {{ $rule->status === 'active' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                </button>
            </form>
        </div>
    </div>

    <div class="detail-stack">

        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $rule->instructor?->name ?? '—' }}</h2>
                    <p class="section-subtitle">
                        Cakupan: <strong>{{ $rule->class_id === null ? 'Aturan Umum (Semua Kelas)' : ($rule->studioClass?->name ?? '—') }}</strong>
                    </p>
                </div>

                @if ($rule->status === 'active')
                    <span class="status-pill status-active">Aktif</span>
                @else
                    <span class="status-pill status-inactive">Nonaktif</span>
                @endif
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Instruktur</div>
                    <div class="info-value">
                        {{ $rule->instructor?->name ?? '—' }}
                        ({{ $rule->instructor?->instructor_code ?? '' }})
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Cakupan Kelas</div>
                    <div class="info-value">
                        {{ $rule->class_id === null ? 'Aturan Umum' : ($rule->studioClass?->name ?? '—') }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Metode Perhitungan</div>
                    <div class="info-value">
                        {{ $rule->calculation_type === 'per_session' ? 'Honor Per Pertemuan' : 'Persentase Pendapatan' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Nilai Kompensasi</div>
                    <div class="info-value">
                        @if ($rule->calculation_type === 'per_session')
                            Rp {{ number_format((float) $rule->fixed_amount, 0, ',', '.') }} / pertemuan
                        @else
                            {{ number_format((float) $rule->percentage, 2, ',', '.') }}%
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Basis Pendapatan</div>
                    <div class="info-value">
                        {{ $rule->revenue_basis ? ($revenueBases[$rule->revenue_basis] ?? $rule->revenue_basis) : '—' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Masa Berlaku</div>
                    <div class="info-value">
                        {{ $rule->effective_from?->format('d M Y') }}
                        –
                        {{ $rule->effective_until ? $rule->effective_until->format('d M Y') : 'Seterusnya' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Riwayat Honor Terhubung</div>
                    <div class="info-value">
                        {{ $rule->fee_records_count }} catatan honor
                    </div>
                </div>

                <div class="info-item full-span">
                    <div class="info-label">Keterangan</div>
                    <div class="info-value">{{ $rule->notes ?: '—' }}</div>
                </div>
            </div>
        </section>

        @if ($isEditing)
            <section class="panel section-panel" id="edit-form">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            {{ $isUsed ? 'Ubah Keterangan Aturan' : 'Ubah Aturan Kompensasi' }}
                        </h2>
                        <p class="section-subtitle">
                            @if ($isUsed)
                                Aturan ini sudah digunakan pada pencatatan honor sehingga nilai perhitungan dan periode terkunci.
                            @else
                                Perbarui konfigurasi aturan kompensasi sebelum digunakan pada pencatatan honor.
                            @endif
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.compensation-rules.update', $rule) }}">
                    @csrf
                    @method('PUT')

                    @if ($isUsed)
                        <input type="hidden" name="instructor_id" value="{{ $rule->instructor_id }}">
                        <input type="hidden" name="class_id" value="{{ $rule->class_id ?? '' }}">
                        <input type="hidden" name="calculation_type" value="{{ $rule->calculation_type }}">
                        @if ($rule->calculation_type === 'per_session')
                            <input type="hidden" name="fixed_amount" value="{{ (float) $rule->fixed_amount }}">
                        @else
                            <input type="hidden" name="percentage" value="{{ (float) $rule->percentage }}">
                            <input type="hidden" name="revenue_basis" value="{{ $rule->revenue_basis }}">
                        @endif
                        <input type="hidden" name="effective_from" value="{{ $rule->effective_from?->format('Y-m-d') }}">
                        <input type="hidden" name="effective_until" value="{{ $rule->effective_until?->format('Y-m-d') ?? '' }}">

                        <div class="form-hint" style="margin-top:0; margin-bottom:16px;">
                            ⚠ Nilai perhitungan, instruktur, cakupan kelas, dan masa berlaku terkunci demi menjaga histori
                            ({{ $rule->fee_records_count }} catatan honor). Untuk mengubah kebijakan, nonaktifkan aturan ini
                            dan buat aturan baru dengan periode berlaku baru.
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Keterangan</label>
                            <textarea
                                name="notes"
                                id="notes"
                                class="form-control"
                                maxlength="5000"
                            >{{ old('notes', $rule->notes) }}</textarea>
                            @error('notes')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    @else
                        <div class="edit-grid">
                            <div class="form-group">
                                <label for="instructor_id" class="form-label">
                                    Instruktur <span class="required-mark">*</span>
                                </label>
                                <select name="instructor_id" id="instructor_id" class="form-control" required>
                                    @foreach ($activeInstructors as $inst)
                                        <option value="{{ $inst->id }}" {{ (int) old('instructor_id', $rule->instructor_id) === $inst->id ? 'selected' : '' }}>
                                            {{ $inst->name }} ({{ $inst->instructor_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('instructor_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="class_id" class="form-label">Cakupan Kelas</label>
                                <select name="class_id" id="class_id" class="form-control">
                                    <option value="">Aturan Umum (Semua Kelas)</option>
                                    @foreach ($activeClasses as $c)
                                        <option value="{{ $c->id }}" {{ (int) old('class_id', $rule->class_id) === $c->id ? 'selected' : '' }}>
                                            Khusus Kelas: {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('class_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="calculation_type" class="form-label">
                                    Metode Perhitungan <span class="required-mark">*</span>
                                </label>
                                @php
                                    $calcType = old('calculation_type', $rule->calculation_type);
                                @endphp
                                <select name="calculation_type" id="calculation_type" class="form-control" required>
                                    <option value="per_session" {{ $calcType === 'per_session' ? 'selected' : '' }}>
                                        Honor Per Pertemuan
                                    </option>
                                    <option value="percentage" {{ $calcType === 'percentage' ? 'selected' : '' }}>
                                        Persentase Pendapatan Kelas
                                    </option>
                                </select>
                                @error('calculation_type')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group" id="group-fixed-amount">
                                <label for="fixed_amount" class="form-label">
                                    Nominal Honor Per Pertemuan (Rp) <span class="required-mark">*</span>
                                </label>
                                <input
                                    type="number"
                                    name="fixed_amount"
                                    id="fixed_amount"
                                    class="form-control"
                                    value="{{ old('fixed_amount', $rule->fixed_amount !== null ? (float) $rule->fixed_amount : '') }}"
                                    min="0.01"
                                    step="0.01"
                                >
                                @error('fixed_amount')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group" id="group-percentage-val" style="display:none;">
                                <label for="percentage" class="form-label">
                                    Persentase (%) <span class="required-mark">*</span>
                                </label>
                                <input
                                    type="number"
                                    name="percentage"
                                    id="percentage"
                                    class="form-control"
                                    value="{{ old('percentage', $rule->percentage !== null ? (float) $rule->percentage : '') }}"
                                    min="0.01"
                                    max="100"
                                    step="0.01"
                                >
                                @error('percentage')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group" id="group-revenue-basis" style="display:none;">
                                <label for="revenue_basis" class="form-label">
                                    Basis Pendapatan <span class="required-mark">*</span>
                                </label>
                                @php
                                    $selectedBasis = old('revenue_basis', $rule->revenue_basis);
                                @endphp
                                <select name="revenue_basis" id="revenue_basis" class="form-control">
                                    <option value="">-- Pilih Basis Pendapatan --</option>
                                    @foreach ($revenueBases as $basisKey => $basisLabel)
                                        <option value="{{ $basisKey }}" {{ $selectedBasis === $basisKey ? 'selected' : '' }}>
                                            {{ $basisLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('revenue_basis')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="effective_from" class="form-label">
                                    Berlaku Mulai <span class="required-mark">*</span>
                                </label>
                                <input
                                    type="date"
                                    name="effective_from"
                                    id="effective_from"
                                    class="form-control"
                                    value="{{ old('effective_from', $rule->effective_from?->format('Y-m-d')) }}"
                                    required
                                >
                                @error('effective_from')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="effective_until" class="form-label">Berlaku Sampai</label>
                                <input
                                    type="date"
                                    name="effective_until"
                                    id="effective_until"
                                    class="form-control"
                                    value="{{ old('effective_until', $rule->effective_until?->format('Y-m-d')) }}"
                                >
                                @error('effective_until')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-span">
                                <label for="notes" class="form-label">Keterangan</label>
                                <textarea
                                    name="notes"
                                    id="notes"
                                    class="form-control"
                                    maxlength="5000"
                                >{{ old('notes', $rule->notes) }}</textarea>
                                @error('notes')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            ✓ Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.compensation-rules.show', $rule) }}" class="btn btn-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </section>
        @endif

    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const typeSelect = document.getElementById('calculation_type');
        const groupFixed = document.getElementById('group-fixed-amount');
        const groupPctVal = document.getElementById('group-percentage-val');
        const groupBasis = document.getElementById('group-revenue-basis');
        const fixedInput = document.getElementById('fixed_amount');
        const pctInput = document.getElementById('percentage');
        const basisSelect = document.getElementById('revenue_basis');

        function syncType() {
            if (!typeSelect) return;
            const isPerSession = typeSelect.value === 'per_session';
            if (groupFixed) groupFixed.style.display = isPerSession ? 'block' : 'none';
            if (groupPctVal) groupPctVal.style.display = isPerSession ? 'none' : 'block';
            if (groupBasis) groupBasis.style.display = isPerSession ? 'none' : 'block';
            if (fixedInput) fixedInput.required = isPerSession;
            if (pctInput) pctInput.required = !isPerSession;
            if (basisSelect) basisSelect.required = !isPerSession;
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', syncType);
            syncType();
        }
    })();
</script>
@endpush
