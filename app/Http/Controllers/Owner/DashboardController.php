<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Instructor;
use App\Models\Member;
use App\Models\Membership;
use App\Models\StudioClass;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan operasional sanggar untuk Owner.
     */
    public function index(): View
    {
        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $monthStart = $now->copy()->startOfMonth()->startOfDay();
        $monthEnd = $now->copy()->endOfDay();

        $activeMembersCount = Member::where('status', 'active')->count();
        $activeInstructorsCount = Instructor::where('status', 'active')->count();
        $activeClassesCount = StudioClass::where('status', 'active')->count();
        $activeMembershipsCount = Membership::where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $monthPaidRevenue = (float) Transaction::where('status', 'paid')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('total_amount');

        $todayPresentCount = Attendance::whereDate('attendance_date', $today)
            ->where('attendance_status', 'present')
            ->count();

        return view('owner.dashboard', compact(
            'activeMembersCount',
            'activeInstructorsCount',
            'activeClassesCount',
            'activeMembershipsCount',
            'monthPaidRevenue',
            'todayPresentCount',
            'today',
        ));
    }
}
