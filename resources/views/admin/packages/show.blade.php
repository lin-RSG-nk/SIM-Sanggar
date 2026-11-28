@extends('layouts.admin')

@section('title', 'Detail Paket - ' . $package->name)
@section('page-heading', 'Detail Paket Membership')
@section('page-description', 'Informasi ketentuan paket, perubahan data, dan status ketersediaan')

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

    .form-control:disabled {
        background: #F1F5F9;
        color: #6B6670;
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
            Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="detail-toolbar">
        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Paket
        </a>

        <div class="toolbar-actions">
            @if (! $isEditing)
                <a
                    href="{{ route('admin.packages.show', ['package' => $package, 'edit' => 1]) }}#edit-form"
                    class="btn btn-primary"
                >
                    ✎ Ubah Paket
                </a>
            @endif

            <form
                method="POST"
                action="{{ route('admin.packages.toggle-status', $package) }}"
                onsubmit="return confirm('{{ $package->status === 'active'
                    ? 'Nonaktifkan paket ini? Paket nonaktif tidak dapat digunakan untuk pembelian baru.'
                    : 'Aktifkan kembali paket ini?' }}')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $package->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                >
                    {{ $package->status === 'active' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                </button>
            </form>
        </div>
    </div>

    <div class="detail-stack">

        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $package->name }}</h2>
                    <p class="section-subtitle">
                        Kode Paket: <strong>{{ $package->package_code }}</strong>
                    </p>
                </div>

                @if ($package->status === 'active')
                    <span class="status-pill status-active">Aktif</span>
                @else
                    <span class="status-pill status-inactive">Nonaktif</span>
                @endif
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Harga Paket</div>
                    <div class="info-value">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Masa Berlaku</div>
                    <div class="info-value">{{ $package->validity_days }} hari</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jenis &amp; Kuota</div>
                    <div class="info-value">
                        {{ $package->class_quota === null ? 'Unlimited (Tanpa Batas Kuota)' : 'Terbatas (' . $package->class_quota . ' sesi)' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Riwayat Penggunaan</div>
                    <div class="info-value">{{ $package->memberships_count }} membership</div>
                </div>

                <div class="info-item full-span">
                    <div class="info-label">Deskripsi / Ketentuan</div>
                    <div class="info-value">{{ $package->description ?: '—' }}</div>
                </div>
            </div>
        </section>

        @if ($isEditing)
            <section class="panel section-panel" id="edit-form">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Ubah Paket Membership</h2>
                        <p class="section-subtitle">
                            Perubahan hanya berlaku untuk pembelian baru dan tidak mengubah membership atau transaksi terdahulu.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.packages.update', $package) }}">
                    @csrf
                    @method('PUT')

                    <div class="edit-grid">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                Nama Paket <span class="required-mark">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $package->name) }}"
                                maxlength="100"
                                required
                            >
                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="price" class="form-label">
                                Harga (Rp) <span class="required-mark">*</span>
                            </label>
                            <input
                                type="number"
                                name="price"
                                id="price"
                                class="form-control"
                                value="{{ old('price', (float) $package->price) }}"
                                min="0"
                                step="0.01"
                                required
                            >
                            @error('price')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="validity_days" class="form-label">
                                Masa Berlaku (Hari) <span class="required-mark">*</span>
                            </label>
                            <input
                                type="number"
                                name="validity_days"
                                id="validity_days"
                                class="form-control"
                                value="{{ old('validity_days', $package->validity_days) }}"
                                min="1"
                                max="3650"
                                required
                            >
                            @error('validity_days')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="package_type" class="form-label">
                                Jenis Paket <span class="required-mark">*</span>
                            </label>
                            @php
                                $defaultType = $package->class_quota === null ? 'unlimited' : 'limited';
                                $selectedType = old('package_type', $defaultType);
                            @endphp
                            <select name="package_type" id="package_type" class="form-control" required>
                                <option value="limited" {{ $selectedType === 'limited' ? 'selected' : '' }}>Terbatas (Kuota)</option>
                                <option value="unlimited" {{ $selectedType === 'unlimited' ? 'selected' : '' }}>Unlimited</option>
                            </select>
                            @error('package_type')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="class_quota" class="form-label">Kuota Sesi</label>
                            <input
                                type="number"
                                name="class_quota"
                                id="class_quota"
                                class="form-control"
                                value="{{ old('class_quota', $package->class_quota) }}"
                                min="1"
                                max="65535"
                            >
                            @error('class_quota')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-span">
                            <label for="description" class="form-label">Deskripsi / Ketentuan</label>
                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                maxlength="5000"
                            >{{ old('description', $package->description) }}</textarea>
                            @error('description')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-hint">
                        ⚠ Paket ini telah digunakan pada {{ $package->memberships_count }} membership.
                        Perubahan yang Anda simpan tidak mengubah kuota atau nilai transaksi historis.
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            ✓ Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.packages.show', $package) }}" class="btn btn-outline">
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
        const typeSelect = document.getElementById('package_type');
        const quotaInput = document.getElementById('class_quota');
        if (!typeSelect || !quotaInput) return;

        function syncQuotaState() {
            const isUnlimited = typeSelect.value === 'unlimited';
            quotaInput.disabled = isUnlimited;
            quotaInput.required = !isUnlimited;
            if (isUnlimited) {
                quotaInput.value = '';
            }
        }

        typeSelect.addEventListener('change', syncQuotaState);
        syncQuotaState();
    })();
</script>
@endpush
