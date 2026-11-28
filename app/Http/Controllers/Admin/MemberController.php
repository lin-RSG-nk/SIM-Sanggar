<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesMembers;
use App\Http\Controllers\Controller;
use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MemberController extends Controller
{
    use ManagesMembers;

    /**
     * Menampilkan daftar member.
     */
    public function index(Request $request): View
    {
        return view('admin.members.index', $this->getMemberListing($request));
    }

    /**
     * Menyimpan member baru.
     */
    public function store(MemberRequest $request): RedirectResponse
    {
        $member = $this->createMember($request);

        return redirect()
            ->route('admin.members.show', $member)
            ->with('success', 'Member berhasil ditambahkan dengan kode ' . $member->member_code . '.');
    }

    /**
     * Menampilkan detail member beserta riwayatnya.
     */
    public function show(Request $request, Member $member): View
    {
        return view('admin.members.show', $this->loadMemberDetail($request, $member));
    }

    /**
     * Memperbarui data member.
     */
    public function update(MemberRequest $request, Member $member): RedirectResponse
    {
        $member->update($request->validated());

        return redirect()
            ->route('admin.members.show', $member)
            ->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan member secara atomik.
     */
    public function toggleStatus(Member $member): RedirectResponse
    {
        $newStatus = $member->status;

        DB::transaction(function () use ($member, &$newStatus) {
            $lockedMember = Member::query()
                ->whereKey($member->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $lockedMember->status === 'active'
                ? 'inactive'
                : 'active';

            $lockedMember->update([
                'status' => $newStatus,
            ]);
        });

        $message = $newStatus === 'active'
            ? 'Member berhasil diaktifkan kembali.'
            : 'Member berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.members.show', $member)
            ->with('success', $message);
    }
}
