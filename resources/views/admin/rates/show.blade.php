@extends('layouts.admin')

@section('title', 'Detail Tarif - ' . $rate->rate_code)
@section('page-heading', 'Detail Tarif Pay-Per-Class')
@section('page-description', 'Informasi tarif, periode berlaku, dan status ketersediaan')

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
            @if ($errors->has('rate'))
                {{ $errors->first('rate') }}
            @else
                Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    <div class="detail-toolbar">
        <a href="{{ route('admin.rates.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Tarif
        </a>

        <div class="toolbar-actions">
            @if (! $isEditing)
                <a
                    href="{{ route('admin.rates.show', ['rate' => $rate, 'edit' => 1]) }}#edit-form"
                    class="btn btn-primary"
                >
                    ✎ Ubah Tarif
                </a>
            @endif

            <form
                method="POST"
                action="{{ route('admin.rates.toggle-status', $rate) }}"
                onsubmit="return confirm('{{ $rate->status === 'active'
                    ? 'Nonaktifkan tarif ini? Tarif nonaktif tidak dapat digunakan untuk transaksi baru.'
                    : 'Aktifkan kembali tarif ini?' }}')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $rate->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                >
                    {{ $rate->status === 'active' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                </button>
            </form>
        </div>
    </div>

    <div class="detail-stack">

        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $rate->studioClass?->name ?? 'Kelas tidak ditemukan' }}</h2>
                    <p class="section-subtitle">
                        Kode Tarif: <strong>{{ $rate->rate_code }}</strong>
                    </p>
                </div>

                @if ($rate->status === 'active')
                    <span class="status-pill status-active">Aktif</span>
                @else
                    <span class="status-pill status-inactive">Nonaktif</span>
                @endif
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">
                        {{ $rate->studioClass?->name ?? '—' }}
                        @if ($rate->studioClass)
                            ({{ $rate->studioClass->status === 'active' ? 'Aktif' : 'Nonaktif' }})
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Harga Per Sesi</div>
                    <div class="info-value">Rp {{ number_format((float) $rate->price, 0, ',', '.') }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Periode Berlaku</div>
                    <div class="info-value">
                        {{ $rate->effective_from?->format('d M Y') }}
                        –
                        {{ $rate->effective_until ? $rate->effective_until->format('d M Y') : 'Seterusnya' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Riwayat Penggunaan</div>
                    <div class="info-value">{{ $rate->transaction_details_count }} detail transaksi</div>
                </div>

                <div class="info-item full-span">
                    <div class="info-label">Catatan</div>
                    <div class="info-value">{{ $rate->notes ?: '—' }}</div>
                </div>
            </div>
        </section>

        @if ($isEditing)
            <section class="panel section-panel" id="edit-form">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Ubah Tarif Pay-Per-Class</h2>
                        <p class="section-subtitle">
                            Perubahan tarif tidak memengaruhi nilai transaksi yang sudah dibayar.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.rates.update', $rate) }}">
                    @csrf
                    @method('PUT')

                    <div class="edit-grid">
                        <div class="form-group">
                            <label for="class_id" class="form-label">
                                Kelas <span class="required-mark">*</span>
                            </label>
                            <select name="class_id" id="class_id" class="form-control" required>
                                @foreach ($activeClasses as $c)
                                    <option value="{{ $c->id }}" {{ (int) old('class_id', $rate->class_id) === $c->id ? 'selected' : '' }}>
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
                                value="{{ old('price', (float) $rate->price) }}"
                                min="0"
                                step="0.01"
                                required
                            >
                            @error('price')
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
                                value="{{ old('effective_from', $rate->effective_from?->format('Y-m-d')) }}"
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
                                value="{{ old('effective_until', $rate->effective_until?->format('Y-m-d')) }}"
                            >
                            @error('effective_until')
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
                            >{{ old('notes', $rate->notes) }}</textarea>
                            @error('notes')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-hint">
                        ⚠ Tarif ini tercatat pada {{ $rate->transaction_details_count }} detail transaksi.
                        Mengubah tarif di sini tidak mengubah nilai transaksi historis.
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            ✓ Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.rates.show', $rate) }}" class="btn btn-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </section>
        @endif

    </div>

@endsection
