<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Member;
use App\Models\Membership;
use App\Models\StudioClass;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan operasional sanggar untuk Owner.
     */
    public function index(): View
    {
        $today = now('Asia/Jakarta')->toDateString();

        $activeMembersCount = Member::where('status', 'active')->count();
        $activeInstructorsCount = Instructor::where('status', 'active')->count();
        $activeClassesCount = StudioClass::where('status', 'active')->count();
        $activeMembershipsCount = Membership::where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        return view('owner.dashboard', compact(
            'activeMembersCount',
            'activeInstructorsCount',
            'activeClassesCount',
            'activeMembershipsCount',
            'today',
        ));
    }
}
