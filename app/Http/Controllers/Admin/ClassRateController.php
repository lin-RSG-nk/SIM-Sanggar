<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRate;
use App\Models\StudioClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassRateController extends Controller
{
    /**
     * Menampilkan daftar tarif Pay-Per-Class dengan filter kelas dan status.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'class_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $rates = ClassRate::query()
            ->with('studioClass:id,class_code,name,status')
            ->withCount('transactionDetails')
            ->when(
                isset($filters['class_id']),
                fn ($q) => $q->where('class_id', $filters['class_id'])
            )
            ->when(
                isset($filters['status']),
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->orderByRaw("CASE WHEN class_rates.status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('effective_from')
            ->paginate(10)
            ->withQueryString();

        $activeClasses = StudioClass::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $allClasses = StudioClass::query()
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        return view('admin.rates.index', [
            'rates' => $rates,
            'activeClasses' => $activeClasses,
            'allClasses' => $allClasses,
            'filters' => $filters,
        ]);
    }

    /**
     * Menyimpan tarif Pay-Per-Class baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRate($request);

        $error = null;
        $rate = null;

        DB::transaction(function () use ($validated, &$error, &$rate) {
            $class = StudioClass::where('id', $validated['class_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $class) {
                $error = 'Tarif baru hanya dapat dibuat untuk kelas yang berstatus aktif.';
                return;
            }

            $duplicateStart = ClassRate::where('class_id', $validated['class_id'])
                ->whereDate('effective_from', $validated['effective_from'])
                ->exists();

            if ($duplicateStart) {
                $error = 'Sudah terdapat tarif untuk kelas tersebut dengan tanggal mulai berlaku yang sama.';
                return;
            }

            $overlapError = $this->detectActivePeriodOverlap(
                (int) $validated['class_id'],
                $validated['effective_from'],
                $validated['effective_until'] ?? null,
            );

            if ($overlapError !== null) {
                $error = $overlapError;
                return;
            }

            $rate = ClassRate::create([
                'rate_code' => $this->generateRateCode(),
                'class_id' => $validated['class_id'],
                'price' => $validated['price'],
                'effective_from' => $validated['effective_from'],
                'effective_until' => $validated['effective_until'] ?? null,
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($error !== null) {
            return back()
                ->withErrors(['rate' => $error])
                ->withInput();
        }

        return redirect()
            ->route('admin.rates.show', $rate)
            ->with('success', 'Tarif Pay-Per-Class berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail tarif Pay-Per-Class.
     */
    public function show(Request $request, ClassRate $rate): View
    {
        $rate->load('studioClass:id,class_code,name,status')
            ->loadCount('transactionDetails');

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'class_id',
                'price',
                'effective_from',
                'effective_until',
                'notes',
                'rate',
            ]);

        $activeClasses = StudioClass::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.rates.show', [
            'rate' => $rate,
            'isEditing' => $isEditing,
            'activeClasses' => $activeClasses,
        ]);
    }

    /**
     * Memperbarui tarif Pay-Per-Class tanpa mengubah nilai transaksi terdahulu.
     */
    public function update(Request $request, ClassRate $rate): RedirectResponse
    {
        $validated = $this->validateRate($request, $rate);

        $error = null;

        DB::transaction(function () use ($rate, $validated, &$error) {
            $lockedRate = ClassRate::query()
                ->whereKey($rate->id)
                ->lockForUpdate()
                ->firstOrFail();

            $class = StudioClass::where('id', $validated['class_id'])
                ->lockForUpdate()
                ->first();

            if (! $class || ($lockedRate->status === 'active' && $class->status !== 'active')) {
                $error = 'Kelas yang dipilih tidak aktif atau tidak ditemukan.';
                return;
            }

            $duplicateStart = ClassRate::where('class_id', $validated['class_id'])
                ->whereDate('effective_from', $validated['effective_from'])
                ->where('id', '!=', $lockedRate->id)
                ->exists();

            if ($duplicateStart) {
                $error = 'Sudah terdapat tarif lain untuk kelas tersebut dengan tanggal mulai berlaku yang sama.';
                return;
            }

            if ($lockedRate->status === 'active') {
                $overlapError = $this->detectActivePeriodOverlap(
                    (int) $validated['class_id'],
                    $validated['effective_from'],
                    $validated['effective_until'] ?? null,
                    $lockedRate->id,
                );

                if ($overlapError !== null) {
                    $error = $overlapError;
                    return;
                }
            }

            $lockedRate->update([
                'class_id' => $validated['class_id'],
                'price' => $validated['price'],
                'effective_from' => $validated['effective_from'],
                'effective_until' => $validated['effective_until'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($error !== null) {
            return back()
                ->withErrors(['rate' => $error])
                ->withInput();
        }

        return redirect()
            ->route('admin.rates.show', $rate)
            ->with('success', 'Tarif Pay-Per-Class berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan tarif secara atomik.
     */
    public function toggleStatus(ClassRate $rate): RedirectResponse
    {
        $error = null;
        $newStatus = $rate->status;

        DB::transaction(function () use ($rate, &$error, &$newStatus) {
            $lockedRate = ClassRate::query()
                ->with('studioClass:id,name,status')
                ->whereKey($rate->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRate->status === 'inactive') {
                if ($lockedRate->studioClass?->status !== 'active') {
                    $error = 'Tarif tidak dapat diaktifkan kembali karena kelas induknya berstatus nonaktif.';
                    return;
                }

                $overlapError = $this->detectActivePeriodOverlap(
                    (int) $lockedRate->class_id,
                    $lockedRate->effective_from->format('Y-m-d'),
                    $lockedRate->effective_until?->format('Y-m-d'),
                    $lockedRate->id,
                );

                if ($overlapError !== null) {
                    $error = $overlapError;
                    return;
                }

                $newStatus = 'active';
            } else {
                $newStatus = 'inactive';
            }

            $lockedRate->update([
                'status' => $newStatus,
            ]);
        });

        if ($error !== null) {
            return redirect()
                ->route('admin.rates.show', $rate)
                ->withErrors(['rate' => $error]);
        }

        $message = $newStatus === 'active'
            ? 'Tarif Pay-Per-Class berhasil diaktifkan kembali.'
            : 'Tarif Pay-Per-Class berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.rates.show', $rate)
            ->with('success', $message);
    }

    /**
     * Validasi input tarif Pay-Per-Class.
     *
     * @return array<string, mixed>
     */
    private function validateRate(
        Request $request,
        ?ClassRate $rate = null
    ): array {
        return $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'effective_from' => ['required', 'date_format:Y-m-d'],
            'effective_until' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:effective_from'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas tidak ditemukan.',
            'price.required' => 'Harga tarif wajib diisi.',
            'price.numeric' => 'Harga tarif harus berupa angka.',
            'price.min' => 'Harga tarif tidak boleh negatif.',
            'price.max' => 'Harga tarif melebihi batas maksimal.',
            'effective_from.required' => 'Tanggal mulai berlaku wajib diisi.',
            'effective_from.date_format' => 'Format tanggal mulai berlaku harus YYYY-MM-DD.',
            'effective_until.date_format' => 'Format tanggal berakhir harus YYYY-MM-DD.',
            'effective_until.after_or_equal' => 'Tanggal berakhir harus sama dengan atau setelah tanggal mulai berlaku.',
            'notes.max' => 'Catatan maksimal 5000 karakter.',
        ]);
    }

    /**
     * Mencegah dua tarif aktif memiliki rentang periode berlaku yang tumpang tindih pada kelas sama.
     */
    private function detectActivePeriodOverlap(
        int $classId,
        string $effectiveFrom,
        ?string $effectiveUntil,
        ?int $excludeId = null,
    ): ?string {
        $query = ClassRate::query()
            ->where('class_id', $classId)
            ->where('status', 'active')
            ->where(function ($q) use ($effectiveFrom) {
                $q->whereNull('effective_until')
                    ->orWhereDate('effective_until', '>=', $effectiveFrom);
            });

        if ($effectiveUntil !== null) {
            $query->whereDate('effective_from', '<=', $effectiveUntil);
        }

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        $conflict = $query->first();

        if ($conflict !== null) {
            $start = $conflict->effective_from->format('d M Y');
            $end = $conflict->effective_until
                ? $conflict->effective_until->format('d M Y')
                : 'seterusnya';

            return "Periode tarif bertumpuk dengan tarif aktif {$conflict->rate_code} "
                . "({$start} – {$end}). Nonaktifkan tarif tersebut atau atur periode yang tidak tumpang tindih.";
        }

        return null;
    }

    /**
     * Membuat kode tarif otomatis dan unik.
     */
    private function generateRateCode(): string
    {
        do {
            $code = 'RTE-' . Str::upper(Str::random(8));
        } while (
            ClassRate::where('rate_code', $code)->exists()
        );

        return $code;
    }
}
