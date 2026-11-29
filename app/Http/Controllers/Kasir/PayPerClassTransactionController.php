<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ClassRate;
use App\Models\ClassSchedule;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Support\MemberDuplicateChecker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PayPerClassTransactionController extends Controller
{
    private const DAY_NAMES = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    /**
     * Menampilkan daftar transaksi Pay-Per-Class dan form transaksi baru.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'paid', 'cancelled', 'refunded'])],
        ]);

        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? null;
        $today = today()->toDateString();

        $transactions = Transaction::query()
            ->with([
                'member:id,member_code,name',
                'user:id,name',
                'details.classRate:id,rate_code,class_id,price',
                'details.classSchedule.studioClass:id,name',
                'details.classSchedule.instructor:id,name',
            ])
            ->where('transaction_type', 'pay_per_class')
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

        // Ambil jadwal aktif beserta tarif PPC aktif yang berlaku hari ini
        $activeRatesByClass = ClassRate::query()
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('effective_until')
                    ->orWhereDate('effective_until', '>=', $today);
            })
            ->get(['id', 'rate_code', 'class_id', 'price'])
            ->keyBy('class_id');

        $activeSchedules = ClassSchedule::query()
            ->with([
                'studioClass:id,name,status',
                'instructor:id,name,status',
            ])
            ->where('status', 'active')
            ->whereHas('studioClass', fn ($q) => $q->where('status', 'active'))
            ->whereHas('instructor', fn ($q) => $q->where('status', 'active'))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('kasir.transactions.ppc.index', [
            'transactions' => $transactions,
            'activeMembers' => $activeMembers,
            'activeSchedules' => $activeSchedules,
            'activeRatesByClass' => $activeRatesByClass,
            'dayNames' => self::DAY_NAMES,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Menyimpan transaksi Pay-Per-Class baru.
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
            'class_schedule_id' => ['required', 'integer', 'exists:class_schedules,id'],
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
            'class_schedule_id.required' => 'Jadwal kelas wajib dipilih.',
            'class_schedule_id.exists' => 'Jadwal kelas tidak ditemukan.',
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
                'kasir.transactions.ppc.store'
            );

            if ($candidates !== []) {
                return back()
                    ->withInput()
                    ->withErrors(['duplicate_member' => 'Ditemukan profil member dengan nomor telepon yang sama. Gunakan member terdaftar atau centang konfirmasi jika memang member berbeda.'])
                    ->with('duplicate_candidates', $candidates)
                    ->with('duplicate_check_token', MemberDuplicateChecker::makeSignature(
                        $validated['new_member_name'],
                        $validated['new_member_phone'] ?? null,
                        'kasir.transactions.ppc.store'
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

            // 2. Kunci & validasi jadwal, kelas, dan instruktur
            $schedule = ClassSchedule::query()
                ->with(['studioClass', 'instructor'])
                ->whereKey($validated['class_schedule_id'])
                ->lockForUpdate()
                ->first();

            if (
                ! $schedule
                || $schedule->status !== 'active'
                || $schedule->studioClass?->status !== 'active'
                || $schedule->instructor?->status !== 'active'
            ) {
                $error = 'Jadwal, kelas, atau instruktur tidak aktif atau tidak ditemukan.';
                return;
            }

            $now = now();
            $txDate = $now->toDateString();

            // 3. Cari tarif PPC aktif yang berlaku pada tanggal transaksi
            $rate = ClassRate::query()
                ->where('class_id', $schedule->class_id)
                ->where('status', 'active')
                ->whereDate('effective_from', '<=', $txDate)
                ->where(function ($q) use ($txDate) {
                    $q->whereNull('effective_until')
                        ->orWhereDate('effective_until', '>=', $txDate);
                })
                ->orderByDesc('effective_from')
                ->lockForUpdate()
                ->first();

            if (! $rate) {
                $error = 'Tarif Pay-Per-Class aktif yang berlaku untuk kelas ini belum tersedia.';
                return;
            }

            // 4. Hitung subtotal, diskon, dan total secara server-side
            $subtotal = round((float) $rate->price, 2);
            $discount = round((float) ($validated['discount'] ?? 0), 2);

            if ($discount > $subtotal) {
                $error = 'Diskon tidak boleh melebihi tarif kelas.';
                return;
            }

            $totalAmount = round($subtotal - $discount, 2);
            $isPaid = $validated['payment_action'] === 'paid';

            // 5. Insert Transaction
            $transaction = Transaction::create([
                'transaction_code' => $this->generateCode('TRX', Transaction::class, 'transaction_code'),
                'member_id' => $member->id,
                'user_id' => $request->user()->id,
                'transaction_type' => 'pay_per_class',
                'transaction_date' => $now,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'status' => $isPaid ? 'paid' : 'pending',
                'paid_at' => $isPaid ? $now : null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // 6. Insert TransactionDetail (snapshot harga tarif)
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'item_type' => 'pay_per_class',
                'membership_package_id' => null,
                'class_rate_id' => $rate->id,
                'class_schedule_id' => $schedule->id,
                'quantity' => 1,
                'unit_price' => $subtotal,
                'subtotal' => $subtotal,
                'notes' => $schedule->studioClass->name,
            ]);
        });

        if ($error !== null) {
            return back()
                ->withErrors(['transaction' => $error])
                ->withInput();
        }

        $message = $transaction->status === 'paid'
            ? 'Transaksi Pay-Per-Class lunas dan siap digunakan untuk absensi.'
            : 'Transaksi Pay-Per-Class disimpan dengan status Pending.';

        return redirect()
            ->route('kasir.transactions.ppc.show', $transaction)
            ->with('success', $message);
    }

    /**
     * Menampilkan detail dan bukti transaksi Pay-Per-Class.
     */
    public function show(Transaction $transaction): View
    {
        abort_unless($transaction->transaction_type === 'pay_per_class', 404);

        $transaction->load([
            'member:id,member_code,name,phone,email,status',
            'user:id,name',
            'details.classRate:id,rate_code,price,effective_from,effective_until',
            'details.classSchedule.studioClass:id,class_code,name',
            'details.classSchedule.instructor:id,name',
            'details.attendances',
        ]);

        return view('kasir.transactions.ppc.show', [
            'transaction' => $transaction,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    /**
     * Mengonfirmasi pembayaran transaksi PPC pending satu kali.
     */
    public function confirmPayment(Transaction $transaction): RedirectResponse
    {
        $error = null;

        DB::transaction(function () use ($transaction, &$error) {
            $lockedTx = Transaction::query()
                ->whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTx->transaction_type !== 'pay_per_class') {
                $error = 'Jenis transaksi tidak valid.';
                return;
            }

            if ($lockedTx->status !== 'pending') {
                $error = 'Transaksi ini sudah diproses sebelumnya dan tidak dapat dikonfirmasi ulang.';
                return;
            }

            $lockedTx->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });

        if ($error !== null) {
            return redirect()
                ->route('kasir.transactions.ppc.show', $transaction)
                ->withErrors(['transaction' => $error]);
        }

        return redirect()
            ->route('kasir.transactions.ppc.show', $transaction)
            ->with('success', 'Pembayaran Pay-Per-Class berhasil dikonfirmasi.');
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
