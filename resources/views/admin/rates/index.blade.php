@extends('layouts.admin')

@section('title', 'Tarif Pay-Per-Class')
@section('page-heading', 'Tarif Pay-Per-Class')
@section('page-description', 'Kelola tarif harian per kelas beserta periode berlakunya')

@push('styles')
<style>
    .rate-toolbar {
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
        grid-template-columns: minmax(200px, 1.2fr) minmax(160px, .8fr) auto;
        gap: 12px;
        align-items: end;
    }

    .rate-layout {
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

    .rate-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .rate-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rate-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .rate-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .rate-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .rate-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .rate-table tbody tr.inactive-row {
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
        min-height: 74px;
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

    @media (max-width: 1050px) {
        .filter-grid,
        .rate-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .rate-table {
            min-width: 640px;
        }

        .rate-table:has(.empty-state) {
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
            @if ($errors->has('rate'))
                {{ $errors->first('rate') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="rate-toolbar">
        <a href="#rate-form" class="btn btn-primary">
            ＋ Tambah Tarif PPC
        </a>
    </div>

    {{-- Filter tarif --}}
    <section class="filter-panel">
        <form method="GET" action="{{ route('admin.rates.index') }}" class="filter-grid">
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
                <label for="filter-status" class="form-label">Status</label>
                <select name="status" id="filter-status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.rates.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <div class="rate-layout">

        {{-- Tabel tarif --}}
        <section class="panel table-panel">
            <div class="table-wrapper">
                <table class="rate-table">
                    <thead>
                        <tr>
                            <th>Kelas &amp; Kode Tarif</th>
                            <th>Harga</th>
                            <th>Periode Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rates as $rate)
                            <tr class="{{ $rate->status === 'inactive' ? 'inactive-row' : '' }}">
                                <td>
                                    <span class="item-title">
                                        {{ $rate->studioClass?->name ?? 'Kelas tidak ditemukan' }}
                                    </span>
                                    <span class="item-meta">
                                        {{ $rate->rate_code }}
                                        @if ($rate->studioClass && $rate->studioClass->status !== 'active')
                                            · Kelas nonaktif
                                        @endif
                                    </span>
                                </td>

                                <td>
                                    <span class="item-title">
                                        Rp {{ number_format((float) $rate->price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $rate->effective_from?->format('d M Y') }}
                                    –
                                    {{ $rate->effective_until ? $rate->effective_until->format('d M Y') : 'Seterusnya' }}
                                </td>

                                <td>
                                    @if ($rate->status === 'active')
                                        <span class="status-pill status-active">Aktif</span>
                                    @else
                                        <span class="status-pill status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('admin.rates.show', $rate) }}"
                                        class="action-link"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        Belum ada tarif Pay-Per-Class yang sesuai dengan filter.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($rates->hasPages())
                <div class="pagination-area">
                    <span>
                        Menampilkan {{ $rates->firstItem() }} sampai {{ $rates->lastItem() }}
                        dari {{ $rates->total() }} tarif
                    </span>

                    <div class="pagination-buttons">
                        @if ($rates->onFirstPage())
                            <span class="pagination-link pagination-disabled">Sebelumnya</span>
                        @else
                            <a class="pagination-link" href="{{ $rates->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span>{{ $rates->currentPage() }} / {{ $rates->lastPage() }}</span>

                        @if ($rates->hasMorePages())
                            <a class="pagination-link" href="{{ $rates->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span class="pagination-link pagination-disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        {{-- Form tambah tarif --}}
        <section class="form-panel" id="rate-form">
            <h2 class="panel-title">Tambah Tarif Baru</h2>

            <form method="POST" action="{{ route('admin.rates.store') }}">
                @csrf

                <div class="form-group">
                    <label for="class_id" class="form-label">
                        Kelas <span class="required-mark">*</span>
                    </label>
                    <select name="class_id" id="class_id" class="form-control" required>
                        <option value="">-- Pilih Kelas Aktif --</option>
                        @foreach ($activeClasses as $c)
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
                    <label for="price" class="form-label">
                        Harga Per Sesi (Rp) <span class="required-mark">*</span>
                    </label>
                    <input
                        type="number"
                        name="price"
                        id="price"
                        class="form-control"
                        value="{{ old('price') }}"
                        min="0"
                        step="0.01"
                        placeholder="35000"
                        required
                    >
                    @error('price')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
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
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        placeholder="Catatan tambahan tarif (opsional)"
                        maxlength="5000"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-hint">
                    ⚠ Tarif aktif untuk kelas yang sama tidak boleh memiliki periode berlaku yang bertumpuk.
                    Kosongkan "Berlaku Sampai" jika tarif berlaku seterusnya.
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Tarif
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection
