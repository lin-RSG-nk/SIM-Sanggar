<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSchedule;
use App\Models\Member;
use App\Models\Membership;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Menampilkan jadwal dan pencarian member.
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
                        $query->where('status', 'active')
                            ->whereDate('start_date', '<=', $date)
                            ->whereDate('end_date', '>=', $date)
                            ->orderByDesc('end_date');
                    },
                ])
                ->orderBy('name')
                ->limit(20)
                ->get();
        }

        return view('kasir.attendance.index', [
            'schedules' => $schedules,
            'selectedSchedule' => $selectedSchedule,
            'members' => $members,
            'search' => $search,
            'date' => $date,
            'isToday' => $date === today()->toDateString(),
        ]);
    }

    /**
     * Mencatat kehadiran menggunakan membership terbatas.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'membership_id' => ['required', 'integer', 'exists:memberships,id'],
            'schedule_id' => ['required', 'integer', 'exists:class_schedules,id'],
            'attendance_date' => ['required', 'date_format:Y-m-d'],
            'allow_over_capacity' => ['nullable', 'boolean'],
        ]);

        $date = $validated['attendance_date'];

        // Absensi hanya boleh dicatat untuk tanggal hari ini.
        if ($date !== today()->toDateString()) {
            throw ValidationException::withMessages([
                'attendance' => 'Absensi hanya dapat dicatat untuk tanggal hari ini.',
            ]);
        }

        try {
            DB::transaction(function () use ($validated, $date, $request) {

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

                // Membership harus dimiliki oleh member yang dipilih.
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

                // Versi awal hanya memproses membership dengan kuota terbatas.
                if (
                    $membership->total_quota === null
                    || $membership->remaining_quota === null
                ) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Membership unlimited belum tersedia pada versi awal absensi.',
                    ]);
                }

                if ($membership->remaining_quota < 1) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Kuota membership sudah habis.',
                    ]);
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

                $overCapacity = $presentCount >= $schedule->capacity;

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

                // Trigger database akan mengurangi kuota.
                Attendance::create([
                    'member_id' => $member->id,
                    'class_schedule_id' => $schedule->id,
                    'membership_id' => $membership->id,
                    'transaction_detail_id' => null,
                    'recorded_by' => $request->user()->id,
                    'attendance_date' => $date,
                    'attendance_status' => 'present',
                    'check_in_method' => 'manual',
                    'check_in_at' => now(),
                    'notes' => $notes,
                ]);
            });
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withErrors([
                    'attendance' => 'Database menolak pencatatan absensi. Periksa kembali status membership, kuota, dan kemungkinan absensi ganda.',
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
