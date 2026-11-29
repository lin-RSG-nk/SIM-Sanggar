@extends('layouts.kasir')

@section('title', 'Transaksi Pay-Per-Class')
@section('page-heading', 'Transaksi Pay-Per-Class')
@section('page-description', 'Pembelian tiket harian kelas senam berdasarkan tarif aktif')

@push('styles')
<style>
    .tx-toolbar {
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
        grid-template-columns: minmax(220px, 1.5fr) minmax(160px, .7fr) auto;
        gap: 12px;
        align-items: end;
    }

    .tx-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(320px, 1fr);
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

    .tx-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .tx-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .tx-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .tx-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .tx-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .tx-table tbody tr:nth-child(even) {
        background: #F8FAFC;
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

    .status-paid {
        background: #d9f3e8;
        color: #18734f;
    }

    .status-pending {
        background: #fff3d9;
        color: #806329;
    }

    .status-other {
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
        min-height: 68px;
        resize: vertical;
    }

    .field-error {
        display: block;
        margin-top: 5px;
        color: #b74343;
        font-size: 11px;
    }

    .subbox {
        padding: 12px;
        border: 1px solid #E2E5EA;
        border-radius: 10px;
        background: #F8FAFC;
        margin-bottom: 14px;
    }

    .rate-preview {
        padding: 11px 12px;
        border-radius: 9px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 12px;
        line-height: 1.5;
        margin-bottom: 14px;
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
        .filter-grid,
        .tx-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 850px) {
        .tx-table {
            min-width: 650px;
        }

        .tx-table:has(.empty-state) {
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

    @if ($errors->any() && ! session('duplicate_candidates'))
        <div class="alert alert-error">
            @if ($errors->has('transaction'))
                {{ $errors->first('transaction') }}
            @else
                Terdapat kesalahan pada formulir transaksi PPC. Periksa kembali data yang dimasukkan.
            @endif
        </div>
    @endif

    @include('members._duplicate_warning', [
        'profileRoutePrefix' => 'kasir.members',
        'allowSelectExisting' => true,
    ])

    <div class="tx-toolbar">
        <a href="#ppc-tx-form" class="btn btn-primary">
            ＋ Transaksi PPC Baru
        </a>
    </div>

    <section class="filter-panel">
        <form method="GET" action="{{ route('kasir.transactions.ppc.index') }}" class="filter-grid">
            <div>
                <label for="q" class="form-label">Cari Transaksi (Kode Transaksi, Nama, atau Kode Member)</label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Contoh: TRX- atau MBR- atau nama member..."
                >
            </div>

            <div>
                <label for="filter-status" class="form-label">Status</label>
                <select name="status" id="filter-status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="refunded" {{ $status === 'refunded' ? 'selected' : '' }}>Refund</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('kasir.transactions.ppc.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <div class="tx-layout">

        {{-- Tabel histori transaksi PPC --}}
        <section class="panel table-panel">
            <div class="table-wrapper">
                <table class="tx-table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Tanggal</th>
                            <th>Member</th>
                            <th>Kelas &amp; Jadwal</th>
                            <th>Total &amp; Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $tx)
                            @php
                                $detail = $tx->details->first();
                                $sched = $detail?->classSchedule;
                            @endphp
                            <tr>
                                <td>
                                    <span class="item-title">{{ $tx->transaction_code }}</span>
                                    <span class="item-meta">
                                        {{ $tx->transaction_date?->format('d M Y H:i') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="item-title">{{ $tx->member?->name ?? '—' }}</span>
                                    <span class="item-meta">{{ $tx->member?->member_code ?? '' }}</span>
                                </td>

                                <td>
                                    <span class="item-title">
                                        {{ $sched?->studioClass?->name ?? ($detail?->notes ?? '—') }}
                                    </span>
                                    @if ($sched)
                                        <span class="item-meta">
                                            {{ $dayNames[(int) $sched->day_of_week] ?? '-' }},
                                            {{ substr((string) $sched->start_time, 0, 5) }}
                                            · {{ $sched->instructor?->name ?? '—' }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="item-title">
                                        Rp {{ number_format((float) $tx->total_amount, 0, ',', '.') }}
                                    </span>
                                    <span class="item-meta">
                                        {{ $tx->payment_method === 'cash' ? 'Tunai' : 'Transfer Bank' }}
                                    </span>
                                </td>

                                <td>
                                    @if ($tx->status === 'paid')
                                        <span class="status-pill status-paid">Lunas</span>
                                    @elseif ($tx->status === 'pending')
                                        <span class="status-pill status-pending">Pending</span>
                                    @else
                                        <span class="status-pill status-other">{{ ucfirst($tx->status) }}</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('kasir.transactions.ppc.show', $tx) }}"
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
                                        Belum ada transaksi Pay-Per-Class yang sesuai dengan filter.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="pagination-area">
                    <span>
                        Menampilkan {{ $transactions->firstItem() }} sampai {{ $transactions->lastItem() }}
                        dari {{ $transactions->total() }} transaksi
                    </span>

                    <div class="pagination-buttons">
                        @if ($transactions->onFirstPage())
                            <span class="pagination-link pagination-disabled">Sebelumnya</span>
                        @else
                            <a class="pagination-link" href="{{ $transactions->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        <span>{{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}</span>

                        @if ($transactions->hasMorePages())
                            <a class="pagination-link" href="{{ $transactions->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span class="pagination-link pagination-disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        {{-- Form transaksi PPC baru --}}
        <section class="form-panel" id="ppc-tx-form">
            <h2 class="panel-title">Pembelian Pay-Per-Class</h2>

            <form method="POST" action="{{ route('kasir.transactions.ppc.store') }}">
                @csrf

                <div class="form-group">
                    <label for="member_mode" class="form-label">
                        Pilihan Member <span class="required-mark">*</span>
                    </label>
                    @php
                        $memberMode = old('member_mode', 'existing');
                    @endphp
                    <select name="member_mode" id="member_mode" class="form-control" required>
                        <option value="existing" {{ $memberMode === 'existing' ? 'selected' : '' }}>
                            Pilih Member Terdaftar
                        </option>
                        <option value="new" {{ $memberMode === 'new' ? 'selected' : '' }}>
                            Daftarkan Member Baru
                        </option>
                    </select>
                </div>

                <div class="subbox" id="box-existing-member">
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="member_id" class="form-label">
                            Member Aktif <span class="required-mark">*</span>
                        </label>
                        <select name="member_id" id="member_id" class="form-control">
                            <option value="">-- Pilih Member --</option>
                            @foreach ($activeMembers as $m)
                                <option value="{{ $m->id }}" {{ (int) old('member_id') === $m->id ? 'selected' : '' }}>
                                    {{ $m->name }} ({{ $m->member_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="subbox" id="box-new-member" style="display:none;">
                    <div class="form-group">
                        <label for="new_member_name" class="form-label">
                            Nama Lengkap <span class="required-mark">*</span>
                        </label>
                        <input
                            type="text"
                            name="new_member_name"
                            id="new_member_name"
                            class="form-control"
                            value="{{ old('new_member_name') }}"
                            maxlength="100"
                        >
                        @error('new_member_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="new_member_phone" class="form-label">Telepon</label>
                            <input
                                type="text"
                                name="new_member_phone"
                                id="new_member_phone"
                                class="form-control"
                                value="{{ old('new_member_phone') }}"
                                maxlength="20"
                            >
                        </div>

                        <div class="form-group">
                            <label for="new_member_gender" class="form-label">Jenis Kelamin</label>
                            <select name="new_member_gender" id="new_member_gender" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="female" {{ old('new_member_gender') === 'female' ? 'selected' : '' }}>Perempuan</option>
                                <option value="male" {{ old('new_member_gender') === 'male' ? 'selected' : '' }}>Laki-laki</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label for="new_member_email" class="form-label">Email (Opsional)</label>
                        <input
                            type="email"
                            name="new_member_email"
                            id="new_member_email"
                            class="form-control"
                            value="{{ old('new_member_email') }}"
                            maxlength="100"
                        >
                        @error('new_member_email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="class_schedule_id" class="form-label">
                        Jadwal Kelas Aktif <span class="required-mark">*</span>
                    </label>
                    <select name="class_schedule_id" id="class_schedule_id" class="form-control" required>
                        <option value="">-- Pilih Jadwal Kelas --</option>
                        @foreach ($activeSchedules as $sched)
                            @php
                                $rate = $activeRatesByClass->get($sched->class_id);
                                $dayLabel = $dayNames[(int) $sched->day_of_week] ?? '-';
                                $timeLabel = substr((string) $sched->start_time, 0, 5) . '–' . substr((string) $sched->end_time, 0, 5);
                            @endphp
                            <option
                                value="{{ $sched->id }}"
                                data-price="{{ $rate ? (float) $rate->price : '' }}"
                                data-rate-code="{{ $rate?->rate_code ?? '' }}"
                                {{ (int) old('class_schedule_id') === $sched->id ? 'selected' : '' }}
                            >
                                {{ $dayLabel }} {{ $timeLabel }} · {{ $sched->studioClass?->name }} ({{ $sched->instructor?->name }})
                                — {{ $rate ? 'Rp ' . number_format((float) $rate->price, 0, ',', '.') : 'Tarif belum tersedia' }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_schedule_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="rate-preview" id="rate-preview" style="display:none;"></div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="discount" class="form-label">Diskon (Rp)</label>
                        <input
                            type="number"
                            name="discount"
                            id="discount"
                            class="form-control"
                            value="{{ old('discount', 0) }}"
                            min="0"
                            step="0.01"
                        >
                        @error('discount')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_method" class="form-label">
                            Metode Pembayaran <span class="required-mark">*</span>
                        </label>
                        <select name="payment_method" id="payment_method" class="form-control" required>
                            <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Tunai</option>
                            <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        </select>
                        @error('payment_method')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="payment_action" class="form-label">
                        Status Pembayaran <span class="required-mark">*</span>
                    </label>
                    <select name="payment_action" id="payment_action" class="form-control" required>
                        <option value="paid" {{ old('payment_action', 'paid') === 'paid' ? 'selected' : '' }}>
                            Konfirmasi Lunas Sekarang
                        </option>
                        <option value="pending" {{ old('payment_action') === 'pending' ? 'selected' : '' }}>
                            Simpan Pending (Belum Dibayar)
                        </option>
                    </select>
                    @error('payment_action')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        placeholder="Catatan transaksi (opsional)"
                        maxlength="5000"
                    >{{ old('notes') }}</textarea>
                </div>

                @if (session('duplicate_candidates') && session('duplicate_check_token'))
                    <div style="margin-bottom: 14px; padding: 12px; border: 1px solid #e6cd91; border-radius: 9px; background: #fff9ec;">
                        <input type="hidden" name="duplicate_check_token" value="{{ session('duplicate_check_token') }}">
                        <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: #241A1D; cursor: pointer;">
                            <input type="checkbox" name="confirm_new_member" value="1" style="margin-top: 2px;">
                            <span>
                                <strong>Konfirmasi Member Baru:</strong> Saya sudah memeriksa kandidat di atas dan memastikan ini member berbeda, tetap buat profil baru.
                            </span>
                        </label>
                    </div>
                @endif

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Proses Transaksi PPC
                    </button>
                </div>
            </form>
        </section>

    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const modeSelect = document.getElementById('member_mode');
        const boxExisting = document.getElementById('box-existing-member');
        const boxNew = document.getElementById('box-new-member');
        const schedSelect = document.getElementById('class_schedule_id');
        const preview = document.getElementById('rate-preview');
        const discountInput = document.getElementById('discount');

        function syncMemberMode() {
            const isNew = modeSelect.value === 'new';
            boxExisting.style.display = isNew ? 'none' : 'block';
            boxNew.style.display = isNew ? 'block' : 'none';
        }

        function updatePreview() {
            const opt = schedSelect.options[schedSelect.selectedIndex];
            if (!opt || !opt.value) {
                preview.style.display = 'none';
                return;
            }
            if (!opt.dataset.price) {
                preview.style.display = 'block';
                preview.innerHTML = '<strong>Perhatian:</strong> Kelas ini belum memiliki tarif PPC aktif yang berlaku hari ini.';
                return;
            }
            const price = parseFloat(opt.dataset.price || '0');
            const disc = Math.max(0, parseFloat(discountInput.value || '0'));
            const total = Math.max(0, price - disc);
            preview.style.display = 'block';
            preview.innerHTML =
                '<strong>Tarif Berlaku (' + opt.dataset.rateCode + '):</strong> Rp ' + price.toLocaleString('id-ID') +
                ' · Estimasi Total: <strong>Rp ' + total.toLocaleString('id-ID') + '</strong>';
        }

        if (modeSelect) {
            modeSelect.addEventListener('change', syncMemberMode);
            syncMemberMode();
        }
        document.querySelectorAll('.btn-use-existing-member').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const memberSelect = document.getElementById('member_id');
                if (modeSelect && memberSelect) {
                    modeSelect.value = 'existing';
                    syncMemberMode();
                    memberSelect.value = btn.dataset.memberId;
                    memberSelect.focus();
                }
            });
        });
        if (schedSelect && discountInput) {
            schedSelect.addEventListener('change', updatePreview);
            discountInput.addEventListener('input', updatePreview);
            updatePreview();
        }
    })();
</script>
@endpush
