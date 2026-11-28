<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSchedule;
use App\Models\Member;
use App\Models\Membership;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Menampilkan jadwal dan pencarian member beserta sumber pembayaran yang valid.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'schedule_id' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();

        $dayOfWeek = Carbon::createFromFormat('Y-m-d', $date)
            ->dayOfWeekIso;

        // Jadwal rutin yang aktif pada tanggal pilihan.
        $schedules = ClassSchedule::query()
            ->with([
                'studioClass:id,name,status',
                'instructor:id,name,status',
            ])
            ->withCount([
                'attendances as present_count' => function ($query) use ($date) {
                    $query->whereDate('attendance_date', $date)
                        ->where('attendance_status', 'present');
                },
            ])
            ->where('day_of_week', $dayOfWeek)
            ->where('status', 'active')
            ->whereHas('studioClass', function ($query) {
                $query->where('status', 'active');
            })
            ->whereHas('instructor', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('start_time')
            ->get();

        $selectedSchedule = null;

        if (! empty($validated['schedule_id'])) {
            $selectedSchedule = $schedules->firstWhere(
                'id',
                (int) $validated['schedule_id']
            );
        }

        $members = collect();
        $ppcDetailsByMember = collect();
        $search = trim($validated['q'] ?? '');

        // Cari member hanya setelah jadwal dipilih.
        if ($selectedSchedule && $search !== '') {
            $members = Member::query()
                ->where('status', 'active')
                ->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('member_code', 'like', "%{$search}%");
                })
                ->with([
                    'memberships' => function ($query) use ($date) {
                        $query->with('membershipPackage:id,package_code,name')
                            ->where('status', 'active')
                            ->whereDate('start_date', '<=', $date)
                            ->whereDate('end_date', '>=', $date)
                            ->orderByDesc('end_date');
                    },
                ])
                ->orderBy('name')
                ->limit(20)
                ->get();

            if ($members->isNotEmpty()) {
                $memberIds = $members->pluck('id')->all();

                // Ambil detail transaksi PPC lunas yang belum dipakai untuk jadwal terpilih.
                $ppcDetails = TransactionDetail::query()
                    ->with([
                        'transaction:id,transaction_code,member_id,transaction_type,transaction_date,status',
                        'classRate:id,rate_code,class_id,price,effective_from,effective_until',
                    ])
                    ->where('item_type', 'pay_per_class')
                    ->where('class_schedule_id', $selectedSchedule->id)
                    ->whereDoesntHave('attendances')
                    ->whereHas('transaction', function ($query) use ($memberIds) {
                        $query->whereIn('member_id', $memberIds)
                            ->where('transaction_type', 'pay_per_class')
                            ->where('status', 'paid');
                    })
                    ->whereHas('classRate', function ($query) use ($selectedSchedule) {
                        $query->where('class_id', $selectedSchedule->class_id);
                    })
                    ->orderByDesc('id')
                    ->get()
                    ->filter(function (TransactionDetail $detail) {
                        $txDate = $detail->transaction?->transaction_date?->toDateString();
                        $rate = $detail->classRate;

                        if (! $txDate || ! $rate) {
                            return false;
                        }

                        if ($txDate < $rate->effective_from->toDateString()) {
                            return false;
                        }

                        if ($rate->effective_until !== null && $txDate > $rate->effective_until->toDateString()) {
                            return false;
                        }

                        return true;
                    });

                $ppcDetailsByMember = $ppcDetails->groupBy(
                    fn (TransactionDetail $detail) => $detail->transaction->member_id
                );
            }
        }

        return view('kasir.attendance.index', [
            'schedules' => $schedules,
            'selectedSchedule' => $selectedSchedule,
            'members' => $members,
            'ppcDetailsByMember' => $ppcDetailsByMember,
            'search' => $search,
            'date' => $date,
            'isToday' => $date === today()->toDateString(),
        ]);
    }

    /**
     * Mencatat kehadiran menggunakan membership (terbatas / unlimited) atau Pay-Per-Class.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'membership_id' => ['nullable', 'integer', 'exists:memberships,id'],
            'transaction_detail_id' => ['nullable', 'integer', 'exists:transaction_details,id'],
            'schedule_id' => ['required', 'integer', 'exists:class_schedules,id'],
            'attendance_date' => ['required', 'date_format:Y-m-d'],
            'attendance_status' => ['nullable', Rule::in(['present', 'excused'])],
            'allow_over_capacity' => ['nullable', 'boolean'],
        ]);

        $hasMembership = ! empty($validated['membership_id']);
        $hasPpc = ! empty($validated['transaction_detail_id']);

        if ($hasMembership === $hasPpc) {
            throw ValidationException::withMessages([
                'attendance' => 'Pilih tepat satu sumber pembayaran (Membership atau Pay-Per-Class).',
            ]);
        }

        $date = $validated['attendance_date'];
        $attendanceStatus = $validated['attendance_status'] ?? 'present';

        // Absensi hanya boleh dicatat untuk tanggal hari ini.
        if ($date !== today()->toDateString()) {
            throw ValidationException::withMessages([
                'attendance' => 'Absensi hanya dapat dicatat untuk tanggal hari ini.',
            ]);
        }

        try {
            DB::transaction(function () use ($validated, $date, $attendanceStatus, $hasMembership, $request) {

                // Kunci jadwal agar pemeriksaan kapasitas lebih aman.
                $schedule = ClassSchedule::query()
                    ->with(['studioClass', 'instructor'])
                    ->whereKey($validated['schedule_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $schedule
                    || $schedule->status !== 'active'
                    || $schedule->studioClass?->status !== 'active'
                    || $schedule->instructor?->status !== 'active'
                ) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Jadwal, kelas, atau instruktur tidak aktif.',
                    ]);
                }

                // Pastikan jadwal sesuai dengan hari aktual.
                $dayOfWeek = Carbon::createFromFormat('Y-m-d', $date)
                    ->dayOfWeekIso;

                if ((int) $schedule->day_of_week !== $dayOfWeek) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Jadwal tersebut tidak tersedia pada tanggal yang dipilih.',
                    ]);
                }

                // Periksa status member.
                $member = Member::query()
                    ->whereKey($validated['member_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $member || $member->status !== 'active') {
                    throw ValidationException::withMessages([
                        'attendance' => 'Member tidak aktif atau tidak ditemukan.',
                    ]);
                }

                $membershipId = null;
                $transactionDetailId = null;

                if ($hasMembership) {
                    $membership = Membership::query()
                        ->whereKey($validated['membership_id'])
                        ->where('member_id', $member->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $membership || $membership->status !== 'active') {
                        throw ValidationException::withMessages([
                            'attendance' => 'Membership tidak aktif atau bukan milik member tersebut.',
                        ]);
                    }

                    if ($date < $membership->start_date->toDateString()
                        || $date > $membership->end_date->toDateString()) {
                        throw ValidationException::withMessages([
                            'attendance' => 'Membership belum berlaku atau sudah kedaluwarsa.',
                        ]);
                    }

                    // Untuk membership terbatas, pastikan kuota tersisa masih ada.
                    // Untuk unlimited (total_quota === null), tidak ada pengurangan kuota.
                    if ($membership->total_quota !== null) {
                        if ($membership->remaining_quota === null || $membership->remaining_quota < 1) {
                            throw ValidationException::withMessages([
                                'attendance' => 'Kuota membership sudah habis.',
                            ]);
                        }
                    }

                    $membershipId = $membership->id;
                } else {
                    // Validasi sumber pembayaran Pay-Per-Class.
                    $detail = TransactionDetail::query()
                        ->with(['transaction', 'classRate'])
                        ->whereKey($validated['transaction_detail_id'])
                        ->lockForUpdate()
                        ->first();

                    if (
                        ! $detail
                        || $detail->item_type !== 'pay_per_class'
                        || ! $detail->transaction
                        || $detail->transaction->transaction_type !== 'pay_per_class'
                        || (int) $detail->transaction->member_id !== (int) $member->id
                    ) {
                        throw ValidationException::withMessages([
                            'attendance' => 'Detail pembayaran Pay-Per-Class tidak valid atau bukan milik member tersebut.',
                        ]);
                    }

                    if ($detail->transaction->status !== 'paid') {
                        throw ValidationException::withMessages([
                            'attendance' => 'Pembayaran Pay-Per-Class belum berstatus lunas.',
                        ]);
                    }

                    if ((int) $detail->class_schedule_id !== (int) $schedule->id) {
                        throw ValidationException::withMessages([
                            'attendance' => 'Pembayaran Pay-Per-Class tidak sesuai dengan jadwal kelas yang dipilih.',
                        ]);
                    }

                    $txDate = $detail->transaction->transaction_date?->toDateString();
                    $rate = $detail->classRate;

                    if (
                        ! $rate
                        || (int) $rate->class_id !== (int) $schedule->class_id
                        || ! $txDate
                        || $txDate < $rate->effective_from->toDateString()
                        || ($rate->effective_until !== null && $txDate > $rate->effective_until->toDateString())
                    ) {
                        throw ValidationException::withMessages([
                            'attendance' => 'Tarif Pay-Per-Class tidak sesuai atau tidak berlaku pada tanggal transaksi.',
                        ]);
                    }

                    // Pastikan detail transaksi PPC hanya dipakai satu kali.
                    $alreadyUsed = Attendance::query()
                        ->where('transaction_detail_id', $detail->id)
                        ->exists();

                    if ($alreadyUsed) {
                        throw ValidationException::withMessages([
                            'attendance' => 'Pembayaran Pay-Per-Class ini sudah pernah digunakan untuk absensi.',
                        ]);
                    }

                    $transactionDetailId = $detail->id;
                }

                // Cegah absensi ganda pada jadwal dan tanggal yang sama.
                $alreadyRecorded = Attendance::query()
                    ->where('member_id', $member->id)
                    ->where('class_schedule_id', $schedule->id)
                    ->whereDate('attendance_date', $date)
                    ->exists();

                if ($alreadyRecorded) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Member sudah tercatat hadir pada sesi kelas ini.',
                    ]);
                }

                // Hitung peserta yang sudah hadir.
                $presentCount = Attendance::query()
                    ->where('class_schedule_id', $schedule->id)
                    ->whereDate('attendance_date', $date)
                    ->where('attendance_status', 'present')
                    ->count();

                $overCapacity = $attendanceStatus === 'present'
                    && $presentCount >= $schedule->capacity;

                if (
                    $overCapacity
                    && ! $request->boolean('allow_over_capacity')
                ) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Kapasitas kelas sudah penuh. Kasir harus memberikan konfirmasi tambahan.',
                    ]);
                }

                $notes = $overCapacity
                    ? 'Izin melebihi kapasitas disetujui oleh Kasir: '
                        . $request->user()->name
                    : null;

                // Trigger database menangani validasi dan pengurangan kuota (jika terbatas).
                Attendance::create([
                    'member_id' => $member->id,
                    'class_schedule_id' => $schedule->id,
                    'membership_id' => $membershipId,
                    'transaction_detail_id' => $transactionDetailId,
                    'recorded_by' => $request->user()->id,
                    'attendance_date' => $date,
                    'attendance_status' => $attendanceStatus,
                    'check_in_method' => 'manual',
                    'check_in_at' => now(),
                    'notes' => $notes,
                ]);
            });
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withErrors([
                    'attendance' => 'Database menolak pencatatan absensi. Periksa kembali status pembayaran, kuota, dan kemungkinan absensi ganda.',
                ])
                ->withInput();
        }

        return redirect()
            ->route('kasir.attendance.index', [
                'date' => $date,
                'schedule_id' => $validated['schedule_id'],
            ])
            ->with('success', 'Kehadiran berhasil dicatat.');
    }
}
