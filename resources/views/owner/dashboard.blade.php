@extends('layouts.owner')

@section('title', 'Dashboard Owner')
@section('page-heading', 'Dashboard Owner')
@section('page-description', 'Ringkasan operasional Sanggar Senam Taka Studio')

@push('styles')
<style>
    .welcome-panel {
        padding: 14px 18px;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        background: #FFFFFF;
        border: 1px solid #E2E5EA;
        border-left: 4px solid var(--primary);
        border-radius: 10px;
    }

    .welcome-title {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 800;
        color: var(--text);
    }

    .welcome-subtitle {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .date-badge {
        padding: 7px 12px;
        border-radius: 999px;
        background: #FCE8EB;
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
        border-top: 3px solid var(--primary);
    }

    .summary-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .summary-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
    }

    .summary-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #FCE8EB;
        color: var(--primary);
        font-size: 14px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .summary-value {
        font-size: 30px;
        font-weight: 800;
        color: var(--text);
        line-height: 1.1;
        letter-spacing: -.5px;
    }

    .summary-caption {
        margin: 0;
        font-size: 11px;
        color: var(--muted);
        line-height: 1.5;
    }

    @media (max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .summary-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endpush

@section('content')

    <section class="welcome-panel">
        <div>
            <h2 class="welcome-title">
                Selamat datang, {{ auth()->user()->name }}
            </h2>
            <p class="welcome-subtitle">
                Berikut ringkasan kondisi operasional aktif Sanggar Senam Taka Studio per hari ini.
            </p>
        </div>

        <span class="date-badge">
            {{ \Carbon\Carbon::parse($today)->format('d M Y') }} (WIB)
        </span>
    </section>

    <section class="summary-grid" aria-label="Ringkasan operasional">

        <article class="panel summary-card">
            <div class="summary-header">
                <span class="summary-label">Member Aktif</span>
                <span class="summary-badge" aria-hidden="true">♙</span>
            </div>

            <div class="summary-value">
                {{ number_format($activeMembersCount, 0, ',', '.') }}
            </div>

            <p class="summary-caption">
                Jumlah member yang berstatus aktif di sanggar.
            </p>
        </article>

        <article class="panel summary-card">
            <div class="summary-header">
                <span class="summary-label">Instruktur Aktif</span>
                <span class="summary-badge" aria-hidden="true">♧</span>
            </div>

            <div class="summary-value">
                {{ number_format($activeInstructorsCount, 0, ',', '.') }}
            </div>

            <p class="summary-caption">
                Jumlah instruktur berstatus aktif yang tersedia.
            </p>
        </article>

        <article class="panel summary-card">
            <div class="summary-header">
                <span class="summary-label">Kelas Aktif</span>
                <span class="summary-badge" aria-hidden="true">▱</span>
            </div>

            <div class="summary-value">
                {{ number_format($activeClassesCount, 0, ',', '.') }}
            </div>

            <p class="summary-caption">
                Jumlah kelas senam yang aktif diselenggarakan.
            </p>
        </article>

        <article class="panel summary-card">
            <div class="summary-header">
                <span class="summary-label">Membership Aktif</span>
                <span class="summary-badge" aria-hidden="true">▣</span>
            </div>

            <div class="summary-value">
                {{ number_format($activeMembershipsCount, 0, ',', '.') }}
            </div>

            <p class="summary-caption">
                Membership berstatus aktif dan masih berlaku hari ini.
            </p>
        </article>

    </section>

    <section class="summary-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 16px;" aria-label="Ringkasan aktivitas dan pendapatan">
        <article class="panel summary-card">
            <div class="summary-header">
                <span class="summary-label">Pendapatan Lunas Bulan Ini</span>
                <span class="summary-badge" aria-hidden="true">Rp</span>
            </div>

            <div class="summary-value" style="font-size: 24px;">
                Rp {{ number_format($monthPaidRevenue, 0, ',', '.') }}
            </div>

            <p class="summary-caption">
                Total transaksi berstatus <code>paid</code> bulan berjalan (setelah diskon).
                <a href="{{ route('owner.reports.index') }}" style="color:var(--primary); font-weight:700; text-decoration:none; margin-left:4px;">
                    Lihat Laporan →
                </a>
            </p>
        </article>

        <article class="panel summary-card">
            <div class="summary-header">
                <span class="summary-label">Kehadiran Hari Ini</span>
                <span class="summary-badge" aria-hidden="true">✓</span>
            </div>

            <div class="summary-value" style="font-size: 24px;">
                {{ number_format($todayPresentCount, 0, ',', '.') }} peserta
            </div>

            <p class="summary-caption">
                Jumlah peserta berstatus hadir (<code>present</code>) pada tanggal {{ \Carbon\Carbon::parse($today)->format('d M Y') }}.
            </p>
        </article>
    </section>

@endsection
