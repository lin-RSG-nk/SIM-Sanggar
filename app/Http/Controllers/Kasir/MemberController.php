<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Concerns\ManagesMembers;
use App\Http\Controllers\Controller;
use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    use ManagesMembers;

    /**
     * Menampilkan daftar member untuk operasional Kasir.
     */
    public function index(Request $request): View
    {
        return view('kasir.members.index', $this->getMemberListing($request));
    }

    /**
     * Menyimpan member baru dari meja Kasir.
     */
    public function store(MemberRequest $request): RedirectResponse
    {
        $member = $this->createMember($request);

        return redirect()
            ->route('kasir.members.show', $member)
            ->with('success', 'Member berhasil didaftarkan dengan kode ' . $member->member_code . '.');
    }

    /**
     * Menampilkan detail member beserta riwayatnya.
     */
    public function show(Request $request, Member $member): View
    {
        return view('kasir.members.show', $this->loadMemberDetail($request, $member));
    }

    /**
     * Memperbarui informasi profil & kontak member.
     */
    public function update(MemberRequest $request, Member $member): RedirectResponse
    {
        $member->update($request->validated());

        return redirect()
            ->route('kasir.members.show', $member)
            ->with('success', 'Data member berhasil diperbarui.');
    }
}
