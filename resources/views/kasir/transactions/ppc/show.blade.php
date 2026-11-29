@extends('layouts.kasir')

@section('title', 'Bukti Transaksi PPC - ' . $transaction->transaction_code)
@section('page-heading', 'Detail & Bukti Transaksi Pay-Per-Class')
@section('page-description', 'Rincian pembayaran dan kelayakan absensi Pay-Per-Class')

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
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .data-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .data-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
    }

    .pending-box {
        padding: 16px;
        border: 1px dashed #d9a441;
        border-radius: 12px;
        background: #fff8e8;
        color: #704d16;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 900px) {
        .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .info-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .data-table {
            min-width: 520px;
        }
    }

    @media print {
        .sidebar, .topbar, .detail-toolbar, .pending-box {
            display: none !important;
        }
        .main-area {
            padding: 0 !important;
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
            {{ $errors->first('transaction') ?: 'Terjadi kesalahan saat memproses transaksi.' }}
        </div>
    @endif

    <div class="detail-toolbar">
        <a href="{{ route('kasir.transactions.ppc.index') }}" class="btn btn-outline">
            ← Kembali ke Daftar Transaksi PPC
        </a>

        <button type="button" onclick="window.print()" class="btn btn-outline">
            ⎙ Cetak Bukti
        </button>
    </div>

    <div class="detail-stack">

        @if ($transaction->status === 'pending')
            <section class="pending-box">
                <div>
                    <strong>Menunggu Konfirmasi Pembayaran</strong>
                    <div style="font-size:12px; margin-top:4px;">
                        Transaksi PPC yang masih Pending belum dapat digunakan untuk absensi.
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('kasir.transactions.ppc.confirm', $transaction) }}"
                    onsubmit="return confirm('Konfirmasi bahwa pembayaran transaksi PPC ini sudah diterima?')"
                >
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary">
                        ✓ Konfirmasi Pembayaran Lunas
                    </button>
                </form>
            </section>
        @endif

        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">{{ $transaction->transaction_code }}</h2>
                    <p class="section-subtitle">
                        Tanggal Transaksi: {{ $transaction->transaction_date?->format('d M Y H:i') }}
                        · Kasir: {{ $transaction->user?->name ?? '—' }}
                    </p>
                </div>

                @if ($transaction->status === 'paid')
                    <span class="status-pill status-paid">Lunas</span>
                @elseif ($transaction->status === 'pending')
                    <span class="status-pill status-pending">Pending</span>
                @else
                    <span class="status-pill status-other">{{ ucfirst($transaction->status) }}</span>
                @endif
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Member</div>
                    <div class="info-value">
                        {{ $transaction->member?->name ?? '—' }}
                        ({{ $transaction->member?->member_code ?? '' }})
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">
                        {{ $transaction->payment_method === 'cash' ? 'Tunai' : 'Transfer Bank' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Waktu Pelunasan</div>
                    <div class="info-value">
                        {{ $transaction->paid_at ? $transaction->paid_at->format('d M Y H:i') : 'Belum dibayar' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Subtotal</div>
                    <div class="info-value">Rp {{ number_format((float) $transaction->subtotal, 0, ',', '.') }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Diskon</div>
                    <div class="info-value">Rp {{ number_format((float) $transaction->discount, 0, ',', '.') }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Total Dibayar</div>
                    <div class="info-value" style="color:#8A0014; font-weight:800;">
                        Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                    </div>
                </div>

                @if ($transaction->notes)
                    <div class="info-item full-span">
                        <div class="info-label">Catatan</div>
                        <div class="info-value">{{ $transaction->notes }}</div>
                    </div>
                @endif
            </div>
        </section>

        <section class="panel section-panel">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Rincian Sesi Pay-Per-Class</h2>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kelas &amp; Jadwal</th>
                            <th>Kode Tarif</th>
                            <th>Harga Snapshot</th>
                            <th>Status Absensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->details as $detail)
                            @php
                                $sched = $detail->classSchedule;
                                $usedCount = $detail->attendances->count();
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $sched?->studioClass?->name ?? $detail->notes }}</strong>
                                    @if ($sched)
                                        <div style="font-size:11px; color:#6B6670;">
                                            {{ $dayNames[(int) $sched->day_of_week] ?? '-' }},
                                            {{ substr((string) $sched->start_time, 0, 5) }}–{{ substr((string) $sched->end_time, 0, 5) }}
                                            · {{ $sched->instructor?->name ?? '—' }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $detail->classRate?->rate_code ?? '—' }}</td>
                                <td>Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}</td>
                                <td>
                                    @if ($usedCount > 0)
                                        <span class="status-pill status-paid">Sudah Digunakan ({{ $usedCount }}x)</span>
                                    @elseif ($transaction->status === 'paid')
                                        <span class="status-pill status-pending">Siap Digunakan</span>
                                    @else
                                        <span class="status-pill status-other">Belum Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

    </div>

@endsection
