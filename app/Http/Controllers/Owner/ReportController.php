<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    private const PERIOD_LABELS = [
        'today' => 'Hari Ini',
        'last_7_days' => '7 Hari Terakhir',
        'this_month' => 'Bulan Ini',
        'last_month' => 'Bulan Sebelumnya',
        'custom' => 'Rentang Tanggal Khusus',
    ];

    /**
     * Menampilkan laporan operasional dan transaksi untuk Owner.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'period' => ['nullable', Rule::in(array_keys(self::PERIOD_LABELS))],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $tz = 'Asia/Jakarta';
        $now = now($tz);
        $today = $now->toDateString();
        $period = $validated['period'] ?? 'this_month';

        [$startDate, $endDate] = $this->resolveDateRange(
            $period,
            $validated['start_date'] ?? null,
            $validated['end_date'] ?? null,
            $now,
        );

        $startDateTime = Carbon::createFromFormat('Y-m-d', $startDate, $tz)->startOfDay();
        $endDateTime = Carbon::createFromFormat('Y-m-d', $endDate, $tz)->endOfDay();

        // 1. Ringkasan Pendapatan Transaksi (menggunakan total_amount = setelah diskon)
        $txSummaryRows = Transaction::query()
            ->whereBetween('transaction_date', [$startDateTime, $endDateTime])
            ->selectRaw('transaction_type, status, COUNT(*) as tx_count, COALESCE(SUM(subtotal), 0) as sum_subtotal, COALESCE(SUM(discount), 0) as sum_discount, COALESCE(SUM(total_amount), 0) as sum_total')
            ->groupBy('transaction_type', 'status')
            ->get();

        $paidMembershipRevenue = 0.0;
        $paidMembershipCount = 0;
        $paidPpcRevenue = 0.0;
        $paidPpcCount = 0;
        $paidSubtotal = 0.0;
        $paidDiscount = 0.0;
        $paidTotalRevenue = 0.0;
        $paidCount = 0;
        $pendingCount = 0;
        $pendingAmount = 0.0;
        $cancelledCount = 0;
        $cancelledAmount = 0.0;
        $refundedCount = 0;
        $refundedAmount = 0.0;

        foreach ($txSummaryRows as $row) {
            $cnt = (int) $row->tx_count;
            $tot = (float) $row->sum_total;

            if ($row->status === 'paid') {
                $paidCount += $cnt;
                $paidSubtotal += (float) $row->sum_subtotal;
                $paidDiscount += (float) $row->sum_discount;
                $paidTotalRevenue += $tot;

                if ($row->transaction_type === 'membership') {
                    $paidMembershipCount += $cnt;
                    $paidMembershipRevenue += $tot;
                } elseif ($row->transaction_type === 'pay_per_class') {
                    $paidPpcCount += $cnt;
                    $paidPpcRevenue += $tot;
                }
            } elseif ($row->status === 'pending') {
                $pendingCount += $cnt;
                $pendingAmount += $tot;
            } elseif ($row->status === 'cancelled') {
                $cancelledCount += $cnt;
                $cancelledAmount += $tot;
            } elseif ($row->status === 'refunded') {
                $refundedCount += $cnt;
                $refundedAmount += $tot;
            }
        }

        // 2. Laporan Membership (kondisi aktif saat ini + pembelian periode)
        $activeMembersCount = Member::where('status', 'active')->count();

        $validMembershipBase = Membership::query()
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today);

        $validMembershipsCount = (clone $validMembershipBase)->count();
        $validLimitedCount = (clone $validMembershipBase)->whereNotNull('total_quota')->count();
        $validUnlimitedCount = (clone $validMembershipBase)->whereNull('total_quota')->count();

        // 3. Laporan Pay-Per-Class (setiap transaction_detail dihitung satu kali)
        $ppcDetailsQuery = TransactionDetail::query()
            ->where('item_type', 'pay_per_class')
            ->whereHas('transaction', function ($q) use ($startDateTime, $endDateTime) {
                $q->where('transaction_type', 'pay_per_class')
                    ->where('status', 'paid')
                    ->whereBetween('transaction_date', [$startDateTime, $endDateTime]);
            });

        $ppcTicketsTotal = (clone $ppcDetailsQuery)->count();
        $ppcTicketsUsed = (clone $ppcDetailsQuery)->whereHas('attendances')->count();
        $ppcTicketsUnused = max(0, $ppcTicketsTotal - $ppcTicketsUsed);

        // 4. Laporan Absensi (berdasarkan attendance_date)
        $attendanceStatusCounts = Attendance::query()
            ->whereDate('attendance_date', '>=', $startDate)
            ->whereDate('attendance_date', '<=', $endDate)
            ->selectRaw('attendance_status, COUNT(*) as total')
            ->groupBy('attendance_status')
            ->pluck('total', 'attendance_status');

        $presentCount = (int) ($attendanceStatusCounts['present'] ?? 0);
        $excusedCount = (int) ($attendanceStatusCounts['excused'] ?? 0);

        // 5. Analitik Kelas (agregasi efisien tanpa N+1)
        $classAnalytics = DB::table('attendances')
            ->join('class_schedules', 'class_schedules.id', '=', 'attendances.class_schedule_id')
            ->join('classes', 'classes.id', '=', 'class_schedules.class_id')
            ->whereDate('attendances.attendance_date', '>=', $startDate)
            ->whereDate('attendances.attendance_date', '<=', $endDate)
            ->selectRaw("
                classes.id,
                classes.class_code,
                classes.name as class_name,
                SUM(CASE WHEN attendances.attendance_status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN attendances.attendance_status = 'excused' THEN 1 ELSE 0 END) as excused_count,
                COUNT(attendances.id) as total_attendance,
                COUNT(DISTINCT attendances.class_schedule_id) as schedule_count
            ")
            ->groupBy('classes.id', 'classes.class_code', 'classes.name')
            ->orderByDesc('present_count')
            ->orderBy('classes.name')
            ->get();

        // Aktivitas kehadiran per instruktur rutin (bukan perhitungan honor)
        $instructorActivity = DB::table('attendances')
            ->join('class_schedules', 'class_schedules.id', '=', 'attendances.class_schedule_id')
            ->join('instructors', 'instructors.id', '=', 'class_schedules.instructor_id')
            ->whereDate('attendances.attendance_date', '>=', $startDate)
            ->whereDate('attendances.attendance_date', '<=', $endDate)
            ->selectRaw("
                instructors.id,
                instructors.instructor_code,
                instructors.name as instructor_name,
                SUM(CASE WHEN attendances.attendance_status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN attendances.attendance_status = 'excused' THEN 1 ELSE 0 END) as excused_count,
                COUNT(DISTINCT CONCAT(attendances.class_schedule_id, '|', attendances.attendance_date)) as session_count
            ")
            ->groupBy('instructors.id', 'instructors.instructor_code', 'instructors.name')
            ->orderByDesc('present_count')
            ->orderBy('instructors.name')
            ->get();

        // Sesi dengan peserta hadir terbanyak pada periode terpilih
        $topSessions = DB::table('attendances')
            ->join('class_schedules', 'class_schedules.id', '=', 'attendances.class_schedule_id')
            ->join('classes', 'classes.id', '=', 'class_schedules.class_id')
            ->join('instructors', 'instructors.id', '=', 'class_schedules.instructor_id')
            ->where('attendances.attendance_status', 'present')
            ->whereDate('attendances.attendance_date', '>=', $startDate)
            ->whereDate('attendances.attendance_date', '<=', $endDate)
            ->selectRaw('
                attendances.attendance_date,
                classes.name as class_name,
                instructors.name as instructor_name,
                class_schedules.start_time,
                class_schedules.end_time,
                class_schedules.capacity,
                COUNT(attendances.id) as present_count
            ')
            ->groupBy(
                'attendances.class_schedule_id',
                'attendances.attendance_date',
                'classes.name',
                'instructors.name',
                'class_schedules.start_time',
                'class_schedules.end_time',
                'class_schedules.capacity'
            )
            ->orderByDesc('present_count')
            ->orderByDesc('attendances.attendance_date')
            ->limit(5)
            ->get();

        return view('owner.reports.index', [
            'period' => $period,
            'periodLabels' => self::PERIOD_LABELS,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'today' => $today,
            'paidMembershipRevenue' => $paidMembershipRevenue,
            'paidMembershipCount' => $paidMembershipCount,
            'paidPpcRevenue' => $paidPpcRevenue,
            'paidPpcCount' => $paidPpcCount,
            'paidSubtotal' => $paidSubtotal,
            'paidDiscount' => $paidDiscount,
            'paidTotalRevenue' => $paidTotalRevenue,
            'paidCount' => $paidCount,
            'pendingCount' => $pendingCount,
            'pendingAmount' => $pendingAmount,
            'cancelledCount' => $cancelledCount,
            'cancelledAmount' => $cancelledAmount,
            'refundedCount' => $refundedCount,
            'refundedAmount' => $refundedAmount,
            'activeMembersCount' => $activeMembersCount,
            'validMembershipsCount' => $validMembershipsCount,
            'validLimitedCount' => $validLimitedCount,
            'validUnlimitedCount' => $validUnlimitedCount,
            'ppcTicketsTotal' => $ppcTicketsTotal,
            'ppcTicketsUsed' => $ppcTicketsUsed,
            'ppcTicketsUnused' => $ppcTicketsUnused,
            'presentCount' => $presentCount,
            'excusedCount' => $excusedCount,
            'classAnalytics' => $classAnalytics,
            'instructorActivity' => $instructorActivity,
            'topSessions' => $topSessions,
        ]);
    }

    /**
     * Menentukan rentang tanggal mulai dan selesai berdasarkan filter periode.
     *
     * @return array{0: string, 1: string}
     */
    private function resolveDateRange(
        string $period,
        ?string $customStart,
        ?string $customEnd,
        Carbon $now,
    ): array {
        return match ($period) {
            'today' => [$now->toDateString(), $now->toDateString()],
            'last_7_days' => [$now->copy()->subDays(6)->toDateString(), $now->toDateString()],
            'last_month' => [
                $now->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(),
                $now->copy()->subMonthNoOverflow()->endOfMonth()->toDateString(),
            ],
            'custom' => [
                $customStart ?? $now->copy()->startOfMonth()->toDateString(),
                $customEnd ?? $now->toDateString(),
            ],
            default => [
                $now->copy()->startOfMonth()->toDateString(),
                $now->toDateString(),
            ],
        };
    }
}
