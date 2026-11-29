
@extends('layouts.kasir')

@section('title', 'Catat Absensi')
@section('page-heading', 'Catat Absensi Peserta')
@section('page-description', 'Pencatatan kehadiran peserta pada sesi kelas')

@push('styles')
<style>
    .filter-panel {
        padding: 0 0 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid #E2E5EA;
    }

    .capacity-strip {
        padding: 14px 16px;
        margin-bottom: 16px;
        border: 1px solid #E2E5EA;
        border-radius: 12px;
        background: #FFFFFF;
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 180px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #405057;
    }

    .form-control {
        width: 100%;
        min-height: 41px;
        padding: 10px 12px;
        border: 1px solid #d5dfdc;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #344247;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(138, 0, 20, .12);
    }

    .session-panel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 18px 20px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .session-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .session-label {
        font-weight: 800;
        font-size: 13px;
    }

    .session-tag {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        background: #ffe8d5;
        color: #a75d27;
        font-size: 11px;
        font-weight: 700;
    }

    .session-time {
        background: #e8efff;
        color: #4766a3;
    }

    .instructor-info {
        color: #68777b;
        font-size: 12px;
    }

    .instructor-info strong {
        color: #253c42;
    }

    .search-panel {
        padding: 0 0 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid #E2E5EA;
    }

    .search-form {
        display: flex;
        gap: 10px;
    }

    .search-form input {
        flex: 1;
        min-width: 0;
    }

    .member-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .member-card {
        padding: 18px;
    }

    .member-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .member-identity {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .member-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #ff9346;
        color: #573719;
        font-weight: 800;
        font-size: 15px;
    }

    .member-name {
        margin: 0 0 5px;
        font-size: 14px;
        font-weight: 800;
    }

    .member-code {
        color: #849196;
        font-size: 11px;
    }

    .membership-box {
        padding: 14px;
        border-radius: 10px;
        background: #f1f7f5;
    }

    .membership-heading {
        margin-bottom: 12px;
        font-size: 12px;
        font-weight: 800;
    }

    .membership-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .detail-label {
        margin-bottom: 5px;
        color: #7b898c;
        font-size: 10px;
    }

    .detail-value {
        color: #304248;
        font-size: 12px;
        font-weight: 700;
    }

    .quota-bar {
        height: 6px;
        overflow: hidden;
        margin-top: 12px;
        border-radius: 10px;
        background: #dce9e5;
    }

    .quota-progress {
        height: 100%;
        border-radius: 10px;
        background: var(--primary);
    }

    .status-pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-active {
        background: #d9f3e8;
        color: #18734f;
    }

    .status-inactive {
        background: #fce5e5;
        color: #a04444;
    }

    .membership-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .attendance-confirm {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: #755a24;
    }

    .attendance-confirm input {
        width: 16px;
        height: 16px;
        accent-color: var(--primary);
    }

    .capacity-alert {
        margin-bottom: 16px;
        padding: 13px 15px;
        border: 1px dashed #e6cd91;
        border-radius: 9px;
        background: #fff8e8;
        color: #806329;
        font-size: 12px;
        line-height: 1.5;
    }

    .success-info {
        margin-bottom: 15px;
        padding: 11px 13px;
        border: 1px solid #bde5cf;
        border-radius: 9px;
        background: #e9f8ef;
        color: #176b48;
        font-size: 12px;
    }

    .empty-state {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 30px 15px;
        border: 1px dashed #C0C5CD;
        border-radius: 12px;
        background: #FFFFFF;
        color: #6B6670;
        text-align: center;
        font-size: 12px;
        line-height: 1.6;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .error-text {
        margin-top: 12px;
        color: #a04444;
        font-size: 11px;
    }

    .membership-section + .membership-section {
        border-top: 1px solid #e4ece8;
        margin-top: 14px;
        padding-top: 14px;
    }

    /* Daftar pilihan sesi */
    .schedule-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .schedule-card {
        display: flex;
        flex-direction: column;
        gap: 16px;
        padding: 18px;
    }

    .schedule-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }

    .schedule-title {
        margin: 0;
        color: var(--text);
        font-size: 16px;
        font-weight: 800;
    }

    .schedule-caption {
        margin-top: 5px;
        color: var(--muted);
        font-size: 11px;
    }

    .schedule-time {
        flex-shrink: 0;
        padding: 7px 10px;
        border-radius: 8px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 700;
    }

    .schedule-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .schedule-detail {
        padding: 11px;
        border-radius: 9px;
        background: #F8FAFC;
    }

    .schedule-detail-label {
        margin-bottom: 5px;
        color: #6B6670;
        font-size: 10px;
    }

    .schedule-detail-value {
        color: #241A1D;
        font-size: 12px;
        font-weight: 700;
    }

    .schedule-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 13px;
        border-top: 1px solid #E2E5EA;
    }

    .schedule-attendance-count {
        color: #6B6670;
        font-size: 11px;
    }

    .schedule-card-footer .btn {
        white-space: nowrap;
    }

    @media (max-width: 650px) {
        .membership-details {
            grid-template-columns: 1fr 1fr;
        }

        .session-panel {
            align-items: flex-start;
            flex-direction: column;
        }

        .search-form {
            flex-direction: column;
        }

        .filter-group {
            min-width: 100%;
        }
    }
</style>
@endpush

@section('content')

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="success-info">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Absensi belum dapat diproses.</strong>
            <ul style="margin: 7px 0 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filter tanggal --}}
    <section class="filter-panel">

        <form
            method="GET"
            action="{{ route('kasir.attendance.index') }}"
            class="filter-form"
        >

            <div class="filter-group">
                <label for="date" class="form-label">
                    Tanggal absensi
                </label>

                <input
                    type="date"
                    name="date"
                    id="date"
                    class="form-control"
                    value="{{ $date }}"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Tampilkan Jadwal
            </button>

        </form>

    </section>

   {{-- Daftar seluruh sesi kelas --}}
    @if ($schedules->isEmpty())

        <section class="empty-state">
            <strong>Tidak ada jadwal kelas aktif.</strong>
            <br>
            Tidak ditemukan jadwal rutin untuk tanggal
            {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}.
            <br>
            Silakan pilih tanggal lain atau periksa pengaturan jadwal kelas.
        </section>

    @elseif (! $selectedSchedule)

        <section class="schedule-grid">

            @foreach ($schedules as $schedule)

                <article class="panel schedule-card">

                    <div class="schedule-card-header">

                        <div>
                            <h3 class="schedule-title">
                                {{ $schedule->studioClass->name }}
                            </h3>

                            <div class="schedule-caption">
                                Instruktur:
                                {{ $schedule->instructor->name }}
                            </div>
                        </div>

                        <span class="schedule-time">
                            {{ substr($schedule->start_time, 0, 5) }}
                            –
                            {{ substr($schedule->end_time, 0, 5) }}
                        </span>

                    </div>

                    <div class="schedule-details">

                        <div class="schedule-detail">
                            <div class="schedule-detail-label">
                                Kapasitas
                            </div>

                            <div class="schedule-detail-value">
                                {{ $schedule->capacity }} orang
                            </div>
                        </div>

                        <div class="schedule-detail">
                            <div class="schedule-detail-label">
                                Sudah hadir
                            </div>

                            <div class="schedule-detail-value">
                                {{ $schedule->present_count }} orang
                            </div>
                        </div>

                    </div>

                    <div class="schedule-card-footer">

                        <span class="schedule-attendance-count">
                            {{ max(0, $schedule->capacity - $schedule->present_count) }}
                            tempat tersisa
                        </span>

                        <a
                            href="{{ route('kasir.attendance.index', [
                                'date' => $date,
                                'schedule_id' => $schedule->id,
                            ]) }}"
                            class="btn btn-primary"
                        >
                            Pilih Sesi
                        </a>

                    </div>

                </article>

            @endforeach

        </section>

    @endif

    {{-- Detail sesi terpilih --}}
    @if ($selectedSchedule)

        <section class="panel session-panel">

            <div class="session-info">

                <span class="session-label">Sesi:</span>

                <span class="session-tag">
                    {{ $selectedSchedule->studioClass->name }}
                </span>

                <span class="session-tag session-time">
                    {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                </span>

                <span class="session-tag session-time">
                    {{ substr($selectedSchedule->start_time, 0, 5) }}
                    –
                    {{ substr($selectedSchedule->end_time, 0, 5) }}
                </span>

            </div>

            <div class="instructor-info">
                Instruktur:
                <strong>{{ $selectedSchedule->instructor->name }}</strong>
            </div>
            <a
                href="{{ route('kasir.attendance.index', ['date' => $date]) }}"
                class="btn btn-outline"
            >
                Kembali ke Daftar Sesi
            </a>

        </section>

        {{-- Informasi kapasitas --}}
        @php
            $isOverCapacity =
                $selectedSchedule->present_count >= $selectedSchedule->capacity;
        @endphp

        <section class="capacity-strip">

            <div class="membership-details">

                <div>
                    <div class="detail-label">Kapasitas kelas</div>
                    <div class="detail-value">
                        {{ $selectedSchedule->capacity }} orang
                    </div>
                </div>

                <div>
                    <div class="detail-label">Sudah hadir</div>
                    <div class="detail-value">
                        {{ $selectedSchedule->present_count }} orang
                    </div>
                </div>

                <div>
                    <div class="detail-label">Sisa kapasitas</div>
                    <div class="detail-value">
                        {{ max(0, $selectedSchedule->capacity - $selectedSchedule->present_count) }}
                        tempat
                    </div>
                </div>

            </div>

            @if ($isOverCapacity)
                <div class="capacity-alert" style="margin-top:14px; margin-bottom:0;">
                    ⚠ Kapasitas kelas sudah penuh.
                    Kasir tetap dapat memberikan izin tambahan apabila kondisi
                    ruangan memungkinkan. Persetujuan akan dicatat dalam riwayat absensi.
                </div>
            @endif

        </section>

        {{-- Pencarian member --}}
        <section class="search-panel">

            <form
                method="GET"
                action="{{ route('kasir.attendance.index') }}"
                class="search-form"
            >

                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">

                <input
                    type="text"
                    name="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Cari nama atau ID member"
                >

                <button type="submit" class="btn btn-primary">
                    Cari Member
                </button>

            </form>

        </section>

        {{-- Daftar hasil pencarian --}}
        @if ($search !== '')

            @if ($members->isEmpty())

                <section class="empty-state">
                    Member tidak ditemukan atau statusnya tidak aktif.
                </section>

            @else

                <div class="member-list">

                    @foreach ($members as $member)

                        <article class="panel member-card">

                            <div class="member-header">

                                <div class="member-identity">

                                    <div class="member-avatar">
                                        {{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <h3 class="member-name">
                                            {{ $member->name }}
                                        </h3>

                                        <span class="member-code">
                                            {{ $member->member_code }}
                                            @if ($member->phone)
                                                · {{ $member->phone }}
                                            @endif
                                        </span>
                                    </div>

                                </div>

                                <span class="status-pill status-active">
                                    Member aktif
                                </span>

                            </div>

                            @php
                                $memberPpcDetails = ($ppcDetailsByMember ?? collect())->get($member->id, collect());
                            @endphp

                            @if ($member->memberships->isEmpty() && $memberPpcDetails->isEmpty())

                                <div class="alert alert-error" style="margin:0;">
                                    Member ini tidak memiliki membership berlaku maupun pembayaran
                                    Pay-Per-Class yang siap digunakan pada sesi yang dipilih.
                                </div>

                            @else

                                @foreach ($member->memberships as $membership)

                                    <div class="membership-section">

                                        <div class="membership-box">

                                            <div class="membership-heading">
                                                Membership: {{ $membership->membershipPackage?->name ?? 'Paket' }}
                                                ({{ $membership->membership_code }})
                                            </div>

                                            <div class="membership-details">

                                                <div>
                                                    <div class="detail-label">
                                                        Status
                                                    </div>
                                                    <div class="detail-value">
                                                        <span class="status-pill status-active">
                                                            Aktif
                                                        </span>
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="detail-label">
                                                        Sisa kuota
                                                    </div>
                                                    <div class="detail-value">
                                                        @if ($membership->total_quota === null)
                                                            Unlimited
                                                        @else
                                                            {{ $membership->remaining_quota }}
                                                            dari
                                                            {{ $membership->total_quota }}
                                                        @endif
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="detail-label">
                                                        Berlaku sampai
                                                    </div>
                                                    <div class="detail-value">
                                                        {{ $membership->end_date->format('d M Y') }}
                                                    </div>
                                                </div>

                                            </div>

                                            @if (
                                                $membership->total_quota !== null
                                                && $membership->total_quota > 0
                                            )

                                                @php
                                                    $progress = (
                                                        $membership->remaining_quota /
                                                        $membership->total_quota
                                                    ) * 100;
                                                @endphp

                                                <div class="quota-bar">
                                                    <div
                                                        class="quota-progress"
                                                        style="width: {{ max(0, min(100, $progress)) }}%"
                                                    ></div>
                                                </div>

                                            @endif

                                        </div>

                                        @if ($membership->total_quota !== null && ($membership->remaining_quota === null || $membership->remaining_quota < 1))

                                            <div class="alert alert-error" style="margin:12px 0 0;">
                                                Kuota membership sudah habis.
                                            </div>

                                        @else

                                            <form
                                                method="POST"
                                                action="{{ route('kasir.attendance.store') }}"
                                                class="membership-actions"
                                                onsubmit="return confirm('Konfirmasi kehadiran {{ $member->name }} untuk sesi {{ $selectedSchedule->studioClass->name }}?')"
                                            >

                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="member_id"
                                                    value="{{ $member->id }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="membership_id"
                                                    value="{{ $membership->id }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="schedule_id"
                                                    value="{{ $selectedSchedule->id }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="attendance_date"
                                                    value="{{ $date }}"
                                                >

                                                @if ($isOverCapacity)

                                                    <label class="attendance-confirm">
                                                        <input
                                                            type="checkbox"
                                                            name="allow_over_capacity"
                                                            value="1"
                                                            required
                                                        >
                                                        Saya mengizinkan peserta masuk
                                                        meskipun kapasitas penuh.
                                                    </label>

                                                @endif

                                                <button
                                                    type="submit"
                                                    class="btn btn-primary"
                                                    {{ ! $isToday ? 'disabled' : '' }}
                                                    style="{{ ! $isToday ? 'opacity:.5; cursor:not-allowed;' : '' }}"
                                                >
                                                    ✓ Konfirmasi Masuk ({{ $membership->total_quota === null ? 'Unlimited' : 'Membership' }})
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                @endforeach

                                @foreach ($memberPpcDetails as $ppcDetail)

                                    <div class="membership-section">

                                        <div class="membership-box" style="background:#fdf5f6;">

                                            <div class="membership-heading">
                                                Tiket Pay-Per-Class:
                                                {{ $ppcDetail->transaction?->transaction_code }}
                                            </div>

                                            <div class="membership-details">

                                                <div>
                                                    <div class="detail-label">
                                                        Status Pembayaran
                                                    </div>
                                                    <div class="detail-value">
                                                        <span class="status-pill status-active">
                                                            Lunas
                                                        </span>
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="detail-label">
                                                        Tarif
                                                    </div>
                                                    <div class="detail-value">
                                                        Rp {{ number_format((float) $ppcDetail->unit_price, 0, ',', '.') }}
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="detail-label">
                                                        Tanggal Beli
                                                    </div>
                                                    <div class="detail-value">
                                                        {{ $ppcDetail->transaction?->transaction_date?->format('d M Y') }}
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <form
                                            method="POST"
                                            action="{{ route('kasir.attendance.store') }}"
                                            class="membership-actions"
                                            onsubmit="return confirm('Konfirmasi kehadiran PPC {{ $member->name }} untuk sesi {{ $selectedSchedule->studioClass->name }}?')"
                                        >

                                            @csrf

                                            <input type="hidden" name="member_id" value="{{ $member->id }}">
                                            <input type="hidden" name="transaction_detail_id" value="{{ $ppcDetail->id }}">
                                            <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">
                                            <input type="hidden" name="attendance_date" value="{{ $date }}">

                                            @if ($isOverCapacity)
                                                <label class="attendance-confirm">
                                                    <input type="checkbox" name="allow_over_capacity" value="1" required>
                                                    Saya mengizinkan peserta masuk meskipun kapasitas penuh.
                                                </label>
                                            @endif

                                            <button
                                                type="submit"
                                                class="btn btn-primary"
                                                {{ ! $isToday ? 'disabled' : '' }}
                                                style="{{ ! $isToday ? 'opacity:.5; cursor:not-allowed;' : '' }}"
                                            >
                                                ✓ Konfirmasi Masuk (Pay-Per-Class)
                                            </button>

                                        </form>

                                    </div>

                                @endforeach

                            @endif

                        </article>

                    @endforeach

                </div>

            @endif

        @else

            <section class="empty-state">
                Masukkan nama atau kode member untuk memeriksa
                membership dan mencatat kehadiran.
            </section>

        @endif

        <div class="alert" style="margin-top:16px; border-color:#e6cd91; background:#fff8e8; color:#806329;">
            ⚠ Kehadiran ganda ditolak. Member wajib memiliki
            membership yang berlaku dan kuota tersedia.
            Kuota berkurang satu kali saat absensi berhasil disimpan.
        </div>

        @if (! $isToday)
            <div class="alert" style="border-color:#bfd2ed; background:#eef5ff; color:#4766a3;">
                ℹ Tanggal ini dapat digunakan untuk melihat jadwal dan
                memeriksa data member, tetapi pencatatan kehadiran hanya
                dapat dilakukan untuk tanggal hari ini.
            </div>
        @endif

    @endif

@endsection
