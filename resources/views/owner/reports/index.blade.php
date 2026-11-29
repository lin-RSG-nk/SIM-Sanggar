@extends('layouts.owner')

@section('title', 'Laporan & Analitik Owner')
@section('page-heading', 'Laporan Operasional & Transaksi')
@section('page-description', 'Ringkasan pendapatan terealisasi, keanggotaan, tiket PPC, dan kehadiran peserta')

@push('styles')
<style>
    .report-stack {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .filter-panel {
        padding: 0 0 16px;
        border-bottom: 1px solid #E2E5EA;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: minmax(180px, 1.1fr) repeat(2, minmax(150px, .85fr)) auto;
        gap: 12px;
        align-items: end;
    }

    .form-label {
        display: block;
        margin-bottom: 6px;
        color: var(--text);
        font-size: 12px;
        font-weight: 700;
    }

    .form-control {
        display: block;
        width: 100%;
        min-height: 39px;
        padding: 8px 11px;
        border: 1px solid var(--border);
        border-radius: 9px;
        outline: none;
        background: #FFFFFF;
        color: var(--text);
        font-family: inherit;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(138, 0, 20, .12);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 39px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--primary);
        color: #FFFFFF;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
    }

    .btn-outline {
        border-color: var(--border);
        background: #FFFFFF;
        color: var(--text);
    }

    .period-banner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #E2E5EA;
        font-size: 12px;
        color: var(--muted);
    }

    .period-badge {
        padding: 5px 11px;
        border-radius: 999px;
        background: #FCE8EB;
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
    }

    .metric-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .metric-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .metric-card {
        padding: 18px;
        border-top: 3px solid var(--primary);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .metric-card.muted-border {
        border-top-color: var(--border);
    }

    .metric-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
    }

    .metric-value {
        font-size: 24px;
        font-weight: 800;
        color: var(--text);
        line-height: 1.15;
    }

    .metric-caption {
        margin: 0;
        font-size: 11px;
        color: var(--muted);
        line-height: 1.45;
    }

    .section-flat {
        min-width: 0;
        padding: 18px 20px;
        border: 1px solid #E2E5EA;
        border-radius: 12px;
        background: #FFFFFF;
    }

    .section-panel {
        min-width: 0;
        padding: 20px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #E2E5EA;
    }

    .section-title {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: var(--text);
    }

    .section-subtitle {
        margin: 4px 0 0;
        font-size: 11px;
        color: var(--muted);
    }

    .two-col-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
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
        padding: 11px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .data-table th:first-child {
        border-radius: 8px 0 0 8px;
    }

    .data-table th:last-child {
        border-radius: 0 8px 8px 0;
    }

    .data-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
    }

    .data-table tbody tr:nth-child(even) {
        background: #F8FAFC;
    }

    .empty-state {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 24px 12px;
        text-align: center;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .info-note {
        padding: 12px 14px;
        border: 1px dashed #e6cd91;
        border-radius: 10px;
        background: #fff8e8;
        color: #704d16;
        font-size: 11px;
        line-height: 1.55;
    }

    .alert-error {
        padding: 12px 15px;
        border: 1px solid #efcaca;
        border-radius: 9px;
        background: #fff0f0;
        color: #9e4242;
        font-size: 12px;
    }

    @media (max-width: 1100px) {
        .filter-grid,
        .metric-grid-4,
        .two-col-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .filter-grid,
        .metric-grid-4,
        .metric-grid-3,
        .two-col-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .data-table {
            min-width: 520px;
        }

        .data-table:has(.empty-state) {
            min-width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="report-stack">

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Filter periode laporan --}}
    <section class="filter-panel">
        <form method="GET" action="{{ route('owner.reports.index') }}" class="filter-grid">
            <div>
                <label for="period" class="form-label">Periode Laporan</label>
                <select name="period" id="period" class="form-control">
                    @foreach ($periodLabels as $key => $label)
                        <option value="{{ $key }}" {{ $period === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    class="form-control"
                    value="{{ $startDate }}"
                >
            </div>

            <div>
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    class="form-control"
                    value="{{ $endDate }}"
                >
            </div>

            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('owner.reports.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>

        <div class="period-banner">
            <span>
                Menampilkan data periode
                <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong>
                s/d
                <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong>
                (WIB / Asia/Jakarta).
            </span>
            <span class="period-badge">{{ $periodLabels[$period] ?? 'Periode' }}</span>
        </div>
    </section>

    {{-- 1. Ringkasan Pendapatan Transaksi --}}
    <section>
        <div class="metric-grid-4">
            <article class="panel metric-card">
                <span class="metric-label">Total Pendapatan Lunas</span>
                <div class="metric-value">Rp {{ number_format($paidTotalRevenue, 0, ',', '.') }}</div>
                <p class="metric-caption">
                    {{ $paidCount }} transaksi lunas (`paid`). Nilai bersih setelah diskon
                    (Subtotal Rp {{ number_format($paidSubtotal, 0, ',', '.') }}, Diskon Rp {{ number_format($paidDiscount, 0, ',', '.') }}).
                </p>
            </article>

            <article class="panel metric-card">
                <span class="metric-label">Pendapatan Membership</span>
                <div class="metric-value">Rp {{ number_format($paidMembershipRevenue, 0, ',', '.') }}</div>
                <p class="metric-caption">
                    Dari {{ $paidMembershipCount }} transaksi membership berstatus `paid` berdasarkan `transaction_date`.
                </p>
            </article>

            <article class="panel metric-card">
                <span class="metric-label">Pendapatan Pay-Per-Class</span>
                <div class="metric-value">Rp {{ number_format($paidPpcRevenue, 0, ',', '.') }}</div>
                <p class="metric-caption">
                    Dari {{ $paidPpcCount }} transaksi PPC berstatus `paid` berdasarkan `transaction_date`.
                </p>
            </article>

            <article class="panel metric-card muted-border">
                <span class="metric-label">Pending / Batal / Refund</span>
                <div class="metric-value" style="font-size:18px;">
                    {{ $pendingCount }} Pending
                </div>
                <p class="metric-caption">
                    Pending: Rp {{ number_format($pendingAmount, 0, ',', '.') }} ·
                    Batal: {{ $cancelledCount }} (Rp {{ number_format($cancelledAmount, 0, ',', '.') }}) ·
                    Refund: {{ $refundedCount }} (Rp {{ number_format($refundedAmount, 0, ',', '.') }}).
                    Tidak dihitung sebagai pendapatan terealisasi.
                </p>
            </article>
        </div>
    </section>

    {{-- 2 & 3. Laporan Membership dan Pay-Per-Class --}}
    <section class="two-col-grid">
        <article class="section-flat">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Laporan Keanggotaan (Membership)</h2>
                    <p class="section-subtitle">
                        Status aktif divalidasi berdasarkan status, start_date, dan end_date per {{ \Carbon\Carbon::parse($today)->format('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="metric-grid-3">
                <div>
                    <div class="metric-label">Member Aktif</div>
                    <div class="metric-value" style="font-size:22px;">{{ number_format($activeMembersCount, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="metric-label">Membership Berlaku</div>
                    <div class="metric-value" style="font-size:22px;">{{ number_format($validMembershipsCount, 0, ',', '.') }}</div>
                    <p class="metric-caption">{{ $validLimitedCount }} terbatas · {{ $validUnlimitedCount }} unlimited</p>
                </div>
                <div>
                    <div class="metric-label">Pembelian Periode</div>
                    <div class="metric-value" style="font-size:22px;">{{ number_format($paidMembershipCount, 0, ',', '.') }}</div>
                    <p class="metric-caption">Transaksi lunas pada periode</p>
                </div>
            </div>
        </article>

        <article class="section-flat">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Laporan Tiket Pay-Per-Class (PPC)</h2>
                    <p class="section-subtitle">
                        Dihitung per detail transaksi PPC lunas pada periode terpilih (tanpa duplikasi)
                    </p>
                </div>
            </div>

            <div class="metric-grid-3">
                <div>
                    <div class="metric-label">Tiket PPC Lunas</div>
                    <div class="metric-value" style="font-size:22px;">{{ number_format($ppcTicketsTotal, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="metric-label">Sudah Digunakan</div>
                    <div class="metric-value" style="font-size:22px;">{{ number_format($ppcTicketsUsed, 0, ',', '.') }}</div>
                    <p class="metric-caption">Tercatat pada absensi</p>
                </div>
                <div>
                    <div class="metric-label">Belum Digunakan</div>
                    <div class="metric-value" style="font-size:22px;">{{ number_format($ppcTicketsUnused, 0, ',', '.') }}</div>
                    <p class="metric-caption">Menunggu kehadiran</p>
                </div>
            </div>
        </article>
    </section>

    {{-- 4 & 5. Laporan Absensi & Analitik Kelas --}}
    <section class="section-flat">
        <div class="section-header">
            <div>
                <h2 class="section-title">Ringkasan Absensi &amp; Analitik Kelas</h2>
                <p class="section-subtitle">
                    Berdasarkan `attendance_date` pada periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                </p>
            </div>
            <div style="font-size:12px; font-weight:700; color:var(--primary);">
                Hadir (Present): {{ number_format($presentCount, 0, ',', '.') }} ·
                Izin (Excused): {{ number_format($excusedCount, 0, ',', '.') }}
            </div>
        </div>

        <div class="two-col-grid">
            <div class="table-wrapper">
                <h3 style="margin:0 0 10px; font-size:13px; font-weight:800;">Kehadiran per Kelas</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Jadwal Terpakai</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classAnalytics as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->class_name }}</strong>
                                    <div style="font-size:10px; color:var(--muted);">{{ $row->class_code }}</div>
                                </td>
                                <td>{{ $row->schedule_count }} jadwal</td>
                                <td><strong>{{ $row->present_count }}</strong></td>
                                <td>{{ $row->excused_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">Belum ada data kehadiran pada periode ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-wrapper">
                <h3 style="margin:0 0 10px; font-size:13px; font-weight:800;">
                    Aktivitas Kehadiran per Instruktur Rutin
                </h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Instruktur</th>
                            <th>Sesi Terlaksana</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($instructorActivity as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->instructor_name }}</strong>
                                    <div style="font-size:10px; color:var(--muted);">{{ $row->instructor_code }}</div>
                                </td>
                                <td>{{ $row->session_count }} sesi</td>
                                <td><strong>{{ $row->present_count }}</strong></td>
                                <td>{{ $row->excused_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">Belum ada aktivitas instruktur pada periode ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Sesi Teramai --}}
    <section class="panel section-panel">
        <div class="section-header">
            <div>
                <h2 class="section-title">Sesi dengan Peserta Hadir Terbanyak (Top 5)</h2>
                <p class="section-subtitle">Diurutkan berdasarkan jumlah peserta berstatus `present`</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kelas</th>
                        <th>Instruktur</th>
                        <th>Jam</th>
                        <th>Hadir / Kapasitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topSessions as $sess)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($sess->attendance_date)->format('d M Y') }}</td>
                            <td><strong>{{ $sess->class_name }}</strong></td>
                            <td>{{ $sess->instructor_name }}</td>
                            <td>{{ substr((string) $sess->start_time, 0, 5) }} – {{ substr((string) $sess->end_time, 0, 5) }}</td>
                            <td><strong>{{ $sess->present_count }}</strong> / {{ $sess->capacity }} org</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">Belum ada data sesi kehadiran pada periode ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="info-note">
        <strong>Catatan Definisi Metrik:</strong>
        Pendapatan dihitung hanya dari transaksi berstatus <code>paid</code> berdasarkan <code>transaction_date</code> (nilai <code>total_amount</code> setelah diskon).
        Transaksi <code>pending</code>, <code>cancelled</code>, dan <code>refunded</code> tidak dihitung sebagai pendapatan terealisasi.
        Data aktivitas instruktur di atas murni merupakan ringkasan kehadiran operasional dan <strong>bukan perhitungan honor instruktur</strong>.
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function () {
        const periodSelect = document.getElementById('period');
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');

        function syncCustomMode() {
            if (!periodSelect || !startInput || !endInput) return;
            const isCustom = periodSelect.value === 'custom';
            startInput.readOnly = !isCustom;
            endInput.readOnly = !isCustom;
        }

        if (periodSelect) {
            periodSelect.addEventListener('change', syncCustomMode);
            syncCustomMode();
        }
    })();
</script>
@endpush
