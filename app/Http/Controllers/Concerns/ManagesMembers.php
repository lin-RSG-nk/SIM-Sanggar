<?php

namespace App\Http\Controllers\Concerns;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

trait ManagesMembers
{
    /**
     * Mengambil daftar member dengan pencarian kode/nama dan filter status.
     *
     * @return array{members: \Illuminate\Contracts\Pagination\LengthAwarePaginator, search: string, status: ?string}
     */
    protected function getMemberListing(Request $request): array
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? null;

        $members = Member::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('member_code', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status !== null, fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return [
            'members' => $members,
            'search' => $search,
            'status' => $status,
        ];
    }

    /**
     * Menyimpan member baru dengan kode unik otomatis.
     */
    protected function createMember(MemberRequest $request): Member
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($validated) {
            return Member::create([
                'member_code' => $this->generateMemberCode(),
                'name' => $validated['name'],
                'gender' => $validated['gender'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'registered_at' => $validated['registered_at'] ?? today()->toDateString(),
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);
        });
    }

    /**
     * Memuat detail member beserta riwayat membership, transaksi, dan absensi.
     *
     * @return array{member: Member, isEditing: bool}
     */
    protected function loadMemberDetail(Request $request, Member $member): array
    {
        $member->load([
            'memberships' => function ($query) {
                $query->with('membershipPackage:id,package_code,name')
                    ->orderByDesc('end_date')
                    ->orderByDesc('id');
            },
            'transactions' => function ($query) {
                $query->orderByDesc('transaction_date')
                    ->orderByDesc('id')
                    ->limit(30);
            },
            'attendances' => function ($query) {
                $query->with([
                    'classSchedule.studioClass:id,name',
                    'classSchedule.instructor:id,name',
                ])
                    ->orderByDesc('attendance_date')
                    ->orderByDesc('id')
                    ->limit(30);
            },
        ]);

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'name',
                'gender',
                'birth_date',
                'phone',
                'email',
                'address',
                'registered_at',
                'notes',
            ]);

        return [
            'member' => $member,
            'isEditing' => $isEditing,
        ];
    }

    /**
     * Membuat kode member otomatis dan unik.
     */
    protected function generateMemberCode(): string
    {
        do {
            $code = 'MBR-' . Str::upper(Str::random(8));
        } while (
            Member::where('member_code', $code)->exists()
        );

        return $code;
    }
}
