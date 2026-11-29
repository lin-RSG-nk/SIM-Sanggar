@extends('layouts.admin')

@section('title', 'Aturan Honor Instruktur')
@section('page-heading', 'Aturan Honor Instruktur')
@section('page-description', 'Konfigurasi skema kompensasi per pertemuan atau persentase pendapatan kelas')

@push('styles')
<style>
    .rule-toolbar {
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
        grid-template-columns: repeat(5, minmax(0, 1fr)) auto;
        gap: 10px;
        align-items: end;
    }

    .rule-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(300px, .95fr);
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

    .rule-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .rule-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rule-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .rule-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .rule-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .rule-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .rule-table tbody tr.inactive-row {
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

    .scope-pill {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        background: #F1F5F9;
        color: #241A1D;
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

    @media (max-width: 1150px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .rule-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .rule-table {
            min-width: 720px;
        }

        .rule-table:has(.empty-state) {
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
            @if ($errors->has('rule'))
                {{ $errors->first('rule') }}
            @else
                Terdapat kesalahan pada formulir aturan kompensasi. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="rule-toolbar">
        <a href="#rule-form" class="btn btn-primary">
            ＋ Tambah Aturan Honor
        </a>
    </div>

    {{-- Filter aturan --}}
    <section class="filter-panel">
        <form method="GET" action="{{ route('admin.compensation-rules.index') }}" class="filter-grid">
            <div>
                <label for="q" class="form-label">Cari Instruktur</label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Nama atau kode instruktur..."
                >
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
                <label for="filter-scope" class="form-label">Kelas / Cakupan</label>
                <select name="class_scope" id="filter-scope" class="form-control">
                    <option value="">Semua Cakupan</option>
                    <option value="general" {{ ($filters['class_scope'] ?? '') === 'general' ? 'selected' : '' }}>Aturan Umum</option>
                    @foreach ($allClasses as $c)
                        <option value="{{ $c->id }}" {{ ($filters['class_scope'] ?? '') === (string) $c->id ? 'selected' : '' }}>
                            {{ $c->name }}{{ $c->status !== 'active' ? ' (Nonaktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-type" class="form-label">Metode</label>
                <select name="calculation_type" id="filter-type" class="form-control">
                    <option value="">Semua Metode</option>
                    <option value="per_session" {{ ($filters['calculation_type'] ?? '') === 'per_session' ? 'selected' : '' }}>Per Pertemuan</option>
                    <option value="percentage" {{ ($filters['calculation_type'] ?? '') === 'percentage' ? 'selected' : '' }}>Persentase</option>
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
                <a href="{{ route('admin.compensation-rules.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <div class="rule-layout">

        {{-- Tabel daftar aturan --}}
        <section class="panel table-panel">
            <div class="table-wrapper">
                <table class="rule-table">
                    <thead>
                        <tr>
                            <th>Instruktur</th>
                            <th>Cakupan Kelas</th>
                            <th>Metode &amp; Nilai</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rules as $rule)
                            <tr class="{{ $rule->status === 'inactive' ? 'inactive-row' : '' }}">
                                <td>
                                    <span class="item-title">{{ $rule->instructor?->name ?? '—' }}</span>
                                    <span class="item-meta">{{ $rule->instructor?->instructor_code ?? '' }}</span>
                                </td>

                                <td>
                                    @if ($rule->class_id === null)
                                        <span class="scope-pill">Aturan Umum</span>
                                    @else
                                        <span class="item-title">{{ $rule->studioClass?->name ?? '—' }}</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($rule->calculation_type === 'per_session')
                                        <span class="item-title">
                                            Rp {{ number_format((float) $rule->fixed_amount, 0, ',', '.') }}
                                        </span>
                                        <span class="item-meta">Per Pertemuan</span>
                                    @else
                                        <span class="item-title">
                                            {{ number_format((float) $rule->percentage, 2, ',', '.') }}%
                                        </span>
                                        <span class="item-meta">
                                            {{ $revenueBases[$rule->revenue_basis] ?? $rule->revenue_basis }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $rule->effective_from?->format('d M Y') }}
                                    –
                                    {{ $rule->effective_until ? $rule->effective_until->format('d M Y') : 'Seterusnya' }}
                                    @if ($rule->notes)
                                        <span class="item-meta">{{ \Illuminate\Support\Str::limit($rule->notes, 45) }}</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($rule->status === 'active')
                                        <span class="status-pill status-active">Aktif</span>
                                    @else
                                        <span class="status-pill status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('admin.compensation-rules.show', $rule) }}"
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
                                        Belum ada aturan kompensasi instruktur yang sesuai dengan filter.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($rules->hasPages())
                <div class="pagination-area">
                    <span>
                        Menampilkan {{ $rules->firstItem() }} sampai {{ $rules->lastItem() }}
                        dari {{ $rules->total() }} aturan
                    </span>

                    <div class="pagination-buttons">
                        @if ($rules->onFirstPage())
                            <span class="pagination-link pagination-disabled">Sebelumnya</span>
                        @else
                            <a class="pagination-link" href="{{ $rules->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span>{{ $rules->currentPage() }} / {{ $rules->lastPage() }}</span>

                        @if ($rules->hasMorePages())
                            <a class="pagination-link" href="{{ $rules->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span class="pagination-link pagination-disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        {{-- Form tambah aturan --}}
        <section class="form-panel" id="rule-form">
            <h2 class="panel-title">Tambah Aturan Kompensasi</h2>

            <form method="POST" action="{{ route('admin.compensation-rules.store') }}">
                @csrf

                <div class="form-group">
                    <label for="instructor_id" class="form-label">
                        Instruktur Aktif <span class="required-mark">*</span>
                    </label>
                    <select name="instructor_id" id="instructor_id" class="form-control" required>
                        <option value="">-- Pilih Instruktur --</option>
                        @foreach ($activeInstructors as $inst)
                            <option value="{{ $inst->id }}" {{ (int) old('instructor_id') === $inst->id ? 'selected' : '' }}>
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
                        <option value="" {{ old('class_id') === null || old('class_id') === '' ? 'selected' : '' }}>
                            Aturan Umum (Berlaku untuk Semua Kelas)
                        </option>
                        @foreach ($activeClasses as $c)
                            <option value="{{ $c->id }}" {{ (int) old('class_id') === $c->id ? 'selected' : '' }}>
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
                        $calcType = old('calculation_type', 'per_session');
                    @endphp
                    <select name="calculation_type" id="calculation_type" class="form-control" required>
                        <option value="per_session" {{ $calcType === 'per_session' ? 'selected' : '' }}>
                            Honor Per Pertemuan (Nominal Tetap)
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
                        value="{{ old('fixed_amount') }}"
                        min="0.01"
                        step="0.01"
                        placeholder="Masukkan nominal sesuai kebijakan pemilik"
                    >
                    @error('fixed_amount')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div id="group-percentage" style="display:none;">
                    <div class="form-group">
                        <label for="percentage" class="form-label">
                            Persentase (%) <span class="required-mark">*</span>
                        </label>
                        <input
                            type="number"
                            name="percentage"
                            id="percentage"
                            class="form-control"
                            value="{{ old('percentage') }}"
                            min="0.01"
                            max="100"
                            step="0.01"
                            placeholder="0.01 - 100"
                        >
                        @error('percentage')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="revenue_basis" class="form-label">
                            Basis Pendapatan <span class="required-mark">*</span>
                        </label>
                        <select name="revenue_basis" id="revenue_basis" class="form-control">
                            <option value="">-- Pilih Basis Pendapatan --</option>
                            @foreach ($revenueBases as $basisKey => $basisLabel)
                                <option value="{{ $basisKey }}" {{ old('revenue_basis') === $basisKey ? 'selected' : '' }}>
                                    {{ $basisLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('revenue_basis')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="effective_from" class="form-label">
                            Berlaku Mulai <span class="required-mark">*</span>
                        </label>
                        <input
                            type="date"
                            name="effective_from"
                            id="effective_from"
                            class="form-control"
                            value="{{ old('effective_from', today()->toDateString()) }}"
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
                            value="{{ old('effective_until') }}"
                        >
                        @error('effective_until')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Keterangan</label>
                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        placeholder="Catatan atau dasar keputusan aturan (opsional)"
                        maxlength="5000"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-hint">
                    ⚠ Masukkan nominal atau persentase sesuai kesepakatan pemilik.
                    Dua aturan aktif pada instruktur &amp; cakupan kelas sama tidak boleh memiliki periode bertumpuk.
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Aturan
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const typeSelect = document.getElementById('calculation_type');
        const groupFixed = document.getElementById('group-fixed-amount');
        const groupPct = document.getElementById('group-percentage');
        const fixedInput = document.getElementById('fixed_amount');
        const pctInput = document.getElementById('percentage');
        const basisSelect = document.getElementById('revenue_basis');

        function syncType() {
            const isPerSession = typeSelect.value === 'per_session';
            groupFixed.style.display = isPerSession ? 'block' : 'none';
            groupPct.style.display = isPerSession ? 'none' : 'block';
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
