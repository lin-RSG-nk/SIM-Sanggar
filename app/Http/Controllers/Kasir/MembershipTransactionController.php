<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Support\MemberDuplicateChecker;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipTransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi membership dan form transaksi baru.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'paid', 'cancelled', 'refunded'])],
        ]);

        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? null;

        $transactions = Transaction::query()
            ->with([
                'member:id,member_code,name',
                'user:id,name',
                'details.membershipPackage:id,package_code,name',
            ])
            ->where('transaction_type', 'membership')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('transaction_code', 'like', "%{$search}%")
                        ->orWhereHas('member', function ($mq) use ($search) {
                            $mq->where('name', 'like', "%{$search}%")
                                ->orWhere('member_code', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status !== null, fn ($q) => $q->where('status', $status))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $activeMembers = Member::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'member_code', 'name', 'phone']);

        $activePackages = MembershipPackage::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'package_code', 'name', 'price', 'validity_days', 'class_quota']);

        return view('kasir.transactions.membership.index', [
            'transactions' => $transactions,
            'activeMembers' => $activeMembers,
            'activePackages' => $activePackages,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Menyimpan transaksi pembelian/perpanjangan membership.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_mode' => ['required', Rule::in(['existing', 'new'])],
            'member_id' => [
                Rule::requiredIf(fn () => $request->input('member_mode') === 'existing'),
                'nullable',
                'integer',
                'exists:members,id',
            ],
            'new_member_name' => [
                Rule::requiredIf(fn () => $request->input('member_mode') === 'new'),
                'nullable',
                'string',
                'max:100',
            ],
            'new_member_phone' => ['nullable', 'string', 'max:20'],
            'new_member_email' => ['nullable', 'string', 'email', 'max:100', Rule::unique('members', 'email')],
            'new_member_gender' => ['nullable', 'string', Rule::in(['male', 'female'])],
            'membership_package_id' => ['required', 'integer', 'exists:membership_packages,id'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'payment_method' => ['required', Rule::in(['cash', 'transfer'])],
            'payment_action' => ['required', Rule::in(['paid', 'pending'])],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'member_mode.required' => 'Mode pemilihan member wajib dipilih.',
            'member_id.required' => 'Member wajib dipilih.',
            'member_id.exists' => 'Member tidak ditemukan.',
            'new_member_name.required' => 'Nama member baru wajib diisi.',
            'new_member_email.email' => 'Format email member baru tidak valid.',
            'new_member_email.unique' => 'Email sudah terdaftar pada member lain. Silakan pilih member yang sudah ada.',
            'membership_package_id.required' => 'Paket membership wajib dipilih.',
            'membership_package_id.exists' => 'Paket membership tidak ditemukan.',
            'discount.numeric' => 'Diskon harus berupa angka.',
            'discount.min' => 'Diskon tidak boleh negatif.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran harus Tunai atau Transfer Bank.',
            'payment_action.required' => 'Status pembayaran wajib dipilih.',
        ]);

        if ($validated['member_mode'] === 'new') {
            $candidates = MemberDuplicateChecker::checkConfirmationRequired(
                $request,
                $validated['new_member_name'],
                $validated['new_member_phone'] ?? null,
                'kasir.transactions.membership.store'
            );

            if ($candidates !== []) {
                return back()
                    ->withInput()
                    ->withErrors(['duplicate_member' => 'Ditemukan profil member dengan nomor telepon yang sama. Gunakan member terdaftar atau centang konfirmasi jika memang member berbeda.'])
                    ->with('duplicate_candidates', $candidates)
                    ->with('duplicate_check_token', MemberDuplicateChecker::makeSignature(
                        $validated['new_member_name'],
                        $validated['new_member_phone'] ?? null,
                        'kasir.transactions.membership.store'
                    ));
            }
        }

        $error = null;
        $transaction = null;

        DB::transaction(function () use ($validated, $request, &$error, &$transaction) {
            // 1. Tentukan atau buat member
            if ($validated['member_mode'] === 'existing') {
                $member = Member::query()
                    ->whereKey($validated['member_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $member || $member->status !== 'active') {
                    $error = 'Member tidak aktif atau tidak ditemukan.';
                    return;
                }
            } else {
                $member = Member::create([
                    'member_code' => $this->generateCode('MBR', Member::class, 'member_code'),
                    'name' => $validated['new_member_name'],
                    'gender' => $validated['new_member_gender'] ?? null,
                    'phone' => $validated['new_member_phone'] ?? null,
                    'email' => $validated['new_member_email'] ?? null,
                    'registered_at' => today()->toDateString(),
                    'status' => 'active',
                ]);
            }

            // 2. Kunci & validasi paket membership
            $package = MembershipPackage::query()
                ->whereKey($validated['membership_package_id'])
                ->lockForUpdate()
                ->first();

            if (! $package || $package->status !== 'active') {
                $error = 'Paket membership tidak aktif atau tidak ditemukan.';
                return;
            }

            // 3. Hitung subtotal, diskon, dan total secara server-side
            $subtotal = round((float) $package->price, 2);
            $discount = round((float) ($validated['discount'] ?? 0), 2);

            if ($discount > $subtotal) {
                $error = 'Diskon tidak boleh melebihi harga paket.';
                return;
            }

            $totalAmount = round($subtotal - $discount, 2);
            $isPaid = $validated['payment_action'] === 'paid';
            $now = now();

            // 4. Insert Transaction
            $transaction = Transaction::create([
                'transaction_code' => $this->generateCode('TRX', Transaction::class, 'transaction_code'),
                'member_id' => $member->id,
                'user_id' => $request->user()->id,
                'transaction_type' => 'membership',
                'transaction_date' => $now,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'status' => $isPaid ? 'paid' : 'pending',
                'paid_at' => $isPaid ? $now : null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // 5. Insert TransactionDetail (snapshot harga paket)
            $detail = TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'item_type' => 'membership',
                'membership_package_id' => $package->id,
                'class_rate_id' => null,
                'class_schedule_id' => null,
                'quantity' => 1,
                'unit_price' => $subtotal,
                'subtotal' => $subtotal,
                'notes' => $package->name,
            ]);

            // 6. Jika langsung lunas, terbitkan Membership (lolos trigger trg_membership_purchase_before_insert)
            if ($isPaid) {
                $this->issueMembershipForDetail($member, $package, $transaction, $detail);
            }
        });

        if ($error !== null) {
            return back()
                ->withErrors(['transaction' => $error])
                ->withInput();
        }

        $message = $transaction->status === 'paid'
            ? 'Transaksi lunas dan membership berhasil diaktifkan.'
            : 'Transaksi disimpan dengan status Pending. Membership belum diaktifkan sebelum pembayaran dikonfirmasi.';

        return redirect()
            ->route('kasir.transactions.membership.show', $transaction)
            ->with('success', $message);
    }

    /**
     * Menampilkan detail dan bukti transaksi membership.
     */
    public function show(Transaction $transaction): View
    {
        abort_unless($transaction->transaction_type === 'membership', 404);

        $transaction->load([
            'member:id,member_code,name,phone,email,status',
            'user:id,name',
            'details.membershipPackage:id,package_code,name,validity_days,class_quota',
            'memberships.membershipPackage:id,package_code,name',
        ]);

        return view('kasir.transactions.membership.show', [
            'transaction' => $transaction,
        ]);
    }

    /**
     * Mengonfirmasi pembayaran transaksi pending dan menerbitkan membership satu kali.
     */
    public function confirmPayment(Request $request, Transaction $transaction): RedirectResponse
    {
        $error = null;

        DB::transaction(function () use ($transaction, &$error) {
            $lockedTx = Transaction::query()
                ->whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTx->transaction_type !== 'membership') {
                $error = 'Jenis transaksi tidak valid.';
                return;
            }

            if ($lockedTx->status !== 'pending') {
                $error = 'Transaksi ini sudah diproses sebelumnya dan tidak dapat dikonfirmasi ulang.';
                return;
            }

            $detail = TransactionDetail::query()
                ->where('transaction_id', $lockedTx->id)
                ->where('item_type', 'membership')
                ->lockForUpdate()
                ->first();

            if (! $detail) {
                $error = 'Detail transaksi membership tidak ditemukan.';
                return;
            }

            $alreadyIssued = Membership::query()
                ->where('transaction_detail_id', $detail->id)
                ->exists();

            if ($alreadyIssued) {
                $error = 'Membership untuk transaksi ini sudah diterbitkan sebelumnya.';
                return;
            }

            $member = Member::query()
                ->whereKey($lockedTx->member_id)
                ->lockForUpdate()
                ->first();

            if (! $member || $member->status !== 'active') {
                $error = 'Member tidak aktif atau tidak ditemukan.';
                return;
            }

            $package = MembershipPackage::query()
                ->whereKey($detail->membership_package_id)
                ->lockForUpdate()
                ->first();

            if (! $package) {
                $error = 'Paket membership tidak ditemukan.';
                return;
            }

            $lockedTx->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $this->issueMembershipForDetail($member, $package, $lockedTx, $detail);
        });

        if ($error !== null) {
            return redirect()
                ->route('kasir.transactions.membership.show', $transaction)
                ->withErrors(['transaction' => $error]);
        }

        return redirect()
            ->route('kasir.transactions.membership.show', $transaction)
            ->with('success', 'Pembayaran berhasil dikonfirmasi dan membership telah diaktifkan.');
    }

    /**
     * Menerbitkan record Membership dengan memperhitungkan aturan perpanjangan awal.
     */
    private function issueMembershipForDetail(
        Member $member,
        MembershipPackage $package,
        Transaction $transaction,
        TransactionDetail $detail,
    ): Membership {
        $today = today();

        // Cek membership aktif yang masih berlaku untuk aturan perpanjangan lebih awal
        $latestActive = Membership::query()
            ->where('member_id', $member->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', $today->toDateString())
            ->orderByDesc('end_date')
            ->lockForUpdate()
            ->first();

        $startDate = $latestActive
            ? $latestActive->end_date->copy()->addDay()
            : $today->copy();

        $endDate = $startDate->copy()->addDays(max(0, (int) $package->validity_days - 1));

        return Membership::create([
            'membership_code' => $this->generateCode('MEM', Membership::class, 'membership_code'),
            'member_id' => $member->id,
            'membership_package_id' => $package->id,
            'transaction_id' => $transaction->id,
            'transaction_detail_id' => $detail->id,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'total_quota' => $package->class_quota,
            'remaining_quota' => $package->class_quota,
            'status' => 'active',
            'notes' => $latestActive
                ? 'Perpanjangan dari ' . $latestActive->membership_code
                : null,
        ]);
    }

    /**
     * Membuat kode unik dengan prefix tertentu.
     */
    private function generateCode(string $prefix, string $modelClass, string $column): string
    {
        do {
            $code = $prefix . '-' . Str::upper(Str::random(8));
        } while (
            $modelClass::where($column, $code)->exists()
        );

        return $code;
    }
}
