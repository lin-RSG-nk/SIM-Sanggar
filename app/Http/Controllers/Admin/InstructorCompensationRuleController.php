<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\InstructorCompensationRule;
use App\Models\StudioClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstructorCompensationRuleController extends Controller
{
    private const REVENUE_BASES = [
        'pay_per_class' => 'Pendapatan Pay-Per-Class',
        'membership_allocation' => 'Alokasi Pendapatan Membership',
        'combined' => 'Gabungan (PPC + Alokasi Membership)',
    ];

    /**
     * Menampilkan daftar aturan kompensasi instruktur beserta filter dan form tambah.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'instructor_id' => ['nullable', 'integer'],
            'class_scope' => ['nullable', 'string', 'max:20'],
            'calculation_type' => ['nullable', Rule::in(['per_session', 'percentage'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $search = trim($filters['q'] ?? '');

        $rules = InstructorCompensationRule::query()
            ->with([
                'instructor:id,instructor_code,name,status',
                'studioClass:id,class_code,name,status',
            ])
            ->withCount('feeRecords')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('instructor', function ($iq) use ($search) {
                    $iq->where('name', 'like', "%{$search}%")
                        ->orWhere('instructor_code', 'like', "%{$search}%");
                });
            })
            ->when(
                isset($filters['instructor_id']),
                fn ($q) => $q->where('instructor_id', $filters['instructor_id'])
            )
            ->when(isset($filters['class_scope']) && $filters['class_scope'] !== '', function ($q) use ($filters) {
                if ($filters['class_scope'] === 'general') {
                    $q->whereNull('class_id');
                } elseif (ctype_digit($filters['class_scope'])) {
                    $q->where('class_id', (int) $filters['class_scope']);
                }
            })
            ->when(
                isset($filters['calculation_type']),
                fn ($q) => $q->where('calculation_type', $filters['calculation_type'])
            )
            ->when(
                isset($filters['status']),
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->orderByRaw("CASE WHEN instructor_compensation_rules.status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $activeInstructors = Instructor::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'instructor_code', 'name']);

        $allInstructors = Instructor::query()
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        $activeClasses = StudioClass::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'class_code', 'name']);

        $allClasses = StudioClass::query()
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        return view('admin.compensation-rules.index', [
            'rules' => $rules,
            'activeInstructors' => $activeInstructors,
            'allInstructors' => $allInstructors,
            'activeClasses' => $activeClasses,
            'allClasses' => $allClasses,
            'revenueBases' => self::REVENUE_BASES,
            'filters' => $filters,
            'search' => $search,
        ]);
    }

    /**
     * Menyimpan aturan kompensasi baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRule($request);

        $error = null;
        $rule = null;

        DB::transaction(function () use ($validated, &$error, &$rule) {
            // Kunci record instruktur untuk menserialisasi pengecekan periode aktif pada instruktur sama.
            $instructor = Instructor::query()
                ->whereKey($validated['instructor_id'])
                ->lockForUpdate()
                ->first();

            if (! $instructor || $instructor->status !== 'active') {
                $error = 'Instruktur tidak aktif atau tidak ditemukan.';
                return;
            }

            $classId = ! empty($validated['class_id']) ? (int) $validated['class_id'] : null;

            if ($classId !== null) {
                $studioClass = StudioClass::query()
                    ->whereKey($classId)
                    ->lockForUpdate()
                    ->first();

                if (! $studioClass || $studioClass->status !== 'active') {
                    $error = 'Kelas yang dipilih tidak aktif atau tidak ditemukan.';
                    return;
                }
            }

            $overlapError = $this->detectActiveOverlap(
                $instructor->id,
                $classId,
                $validated['effective_from'],
                $validated['effective_until'] ?? null,
            );

            if ($overlapError !== null) {
                $error = $overlapError;
                return;
            }

            $isPerSession = $validated['calculation_type'] === 'per_session';

            $rule = InstructorCompensationRule::create([
                'instructor_id' => $instructor->id,
                'class_id' => $classId,
                'calculation_type' => $validated['calculation_type'],
                'fixed_amount' => $isPerSession ? $validated['fixed_amount'] : null,
                'percentage' => $isPerSession ? null : $validated['percentage'],
                'revenue_basis' => $isPerSession ? null : $validated['revenue_basis'],
                'effective_from' => $validated['effective_from'],
                'effective_until' => $validated['effective_until'] ?? null,
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($error !== null) {
            return back()
                ->withErrors(['rule' => $error])
                ->withInput();
        }

        return redirect()
            ->route('admin.compensation-rules.show', $rule)
            ->with('success', 'Aturan kompensasi instruktur berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail aturan kompensasi.
     */
    public function show(Request $request, InstructorCompensationRule $rule): View
    {
        $rule->load([
            'instructor:id,instructor_code,name,status',
            'studioClass:id,class_code,name,status',
        ])->loadCount('feeRecords');

        $isUsed = $rule->fee_records_count > 0;

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'instructor_id',
                'class_id',
                'calculation_type',
                'fixed_amount',
                'percentage',
                'revenue_basis',
                'effective_from',
                'effective_until',
                'notes',
                'rule',
            ]);

        $activeInstructors = Instructor::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'instructor_code', 'name']);

        $activeClasses = StudioClass::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'class_code', 'name']);

        return view('admin.compensation-rules.show', [
            'rule' => $rule,
            'isUsed' => $isUsed,
            'isEditing' => $isEditing,
            'activeInstructors' => $activeInstructors,
            'activeClasses' => $activeClasses,
            'revenueBases' => self::REVENUE_BASES,
        ]);
    }

    /**
     * Memperbarui aturan kompensasi dengan perlindungan riwayat honor.
     */
    public function update(
        Request $request,
        InstructorCompensationRule $rule
    ): RedirectResponse {
        $validated = $this->validateRule($request);

        $error = null;

        DB::transaction(function () use ($rule, $validated, &$error) {
            $lockedRule = InstructorCompensationRule::query()
                ->whereKey($rule->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isUsed = $lockedRule->feeRecords()->exists();

            $newClassId = ! empty($validated['class_id']) ? (int) $validated['class_id'] : null;
            $isPerSession = $validated['calculation_type'] === 'per_session';
            $newFixed = $isPerSession ? round((float) $validated['fixed_amount'], 2) : null;
            $newPct = $isPerSession ? null : round((float) $validated['percentage'], 2);
            $newBasis = $isPerSession ? null : $validated['revenue_basis'];
            $newFrom = $validated['effective_from'];
            $newUntil = $validated['effective_until'] ?? null;

            if ($isUsed) {
                $oldFixed = $lockedRule->fixed_amount !== null ? round((float) $lockedRule->fixed_amount, 2) : null;
                $oldPct = $lockedRule->percentage !== null ? round((float) $lockedRule->percentage, 2) : null;

                $coreChanged = (int) $lockedRule->instructor_id !== (int) $validated['instructor_id']
                    || $lockedRule->class_id !== $newClassId
                    || $lockedRule->calculation_type !== $validated['calculation_type']
                    || $oldFixed !== $newFixed
                    || $oldPct !== $newPct
                    || $lockedRule->revenue_basis !== $newBasis
                    || $lockedRule->effective_from->format('Y-m-d') !== $newFrom
                    || $lockedRule->effective_until?->format('Y-m-d') !== $newUntil;

                if ($coreChanged) {
                    $error = 'Aturan ini sudah digunakan pada pencatatan honor instruktur sehingga nilai perhitungan, '
                        . 'instruktur, kelas, dan periode berlakunya tidak dapat diubah. '
                        . 'Buat aturan baru dengan periode berlaku baru untuk mengubah kebijakan.';
                    return;
                }

                $lockedRule->update([
                    'notes' => $validated['notes'] ?? null,
                ]);

                return;
            }

            // Kunci instruktur untuk mencegah overlap konkuren.
            $instructor = Instructor::query()
                ->whereKey($validated['instructor_id'])
                ->lockForUpdate()
                ->first();

            if (! $instructor || ($lockedRule->status === 'active' && $instructor->status !== 'active')) {
                $error = 'Instruktur tidak aktif atau tidak ditemukan.';
                return;
            }

            if ($newClassId !== null) {
                $studioClass = StudioClass::query()
                    ->whereKey($newClassId)
                    ->lockForUpdate()
                    ->first();

                if (! $studioClass || ($lockedRule->status === 'active' && $studioClass->status !== 'active')) {
                    $error = 'Kelas yang dipilih tidak aktif atau tidak ditemukan.';
                    return;
                }
            }

            if ($lockedRule->status === 'active') {
                $overlapError = $this->detectActiveOverlap(
                    $instructor->id,
                    $newClassId,
                    $newFrom,
                    $newUntil,
                    $lockedRule->id,
                );

                if ($overlapError !== null) {
                    $error = $overlapError;
                    return;
                }
            }

            $lockedRule->update([
                'instructor_id' => $instructor->id,
                'class_id' => $newClassId,
                'calculation_type' => $validated['calculation_type'],
                'fixed_amount' => $newFixed,
                'percentage' => $newPct,
                'revenue_basis' => $newBasis,
                'effective_from' => $newFrom,
                'effective_until' => $newUntil,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($error !== null) {
            return back()
                ->withErrors(['rule' => $error])
                ->withInput();
        }

        return redirect()
            ->route('admin.compensation-rules.show', $rule)
            ->with('success', 'Aturan kompensasi berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan aturan kompensasi secara atomik.
     */
    public function toggleStatus(InstructorCompensationRule $rule): RedirectResponse
    {
        $error = null;
        $newStatus = $rule->status;

        DB::transaction(function () use ($rule, &$error, &$newStatus) {
            $lockedRule = InstructorCompensationRule::query()
                ->with(['instructor:id,name,status', 'studioClass:id,name,status'])
                ->whereKey($rule->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRule->status === 'inactive') {
                Instructor::query()->whereKey($lockedRule->instructor_id)->lockForUpdate()->first();

                if ($lockedRule->instructor?->status !== 'active') {
                    $error = 'Aturan tidak dapat diaktifkan kembali karena instruktur berstatus nonaktif.';
                    return;
                }

                if ($lockedRule->class_id !== null && $lockedRule->studioClass?->status !== 'active') {
                    $error = 'Aturan tidak dapat diaktifkan kembali karena kelas terkait berstatus nonaktif.';
                    return;
                }

                $overlapError = $this->detectActiveOverlap(
                    (int) $lockedRule->instructor_id,
                    $lockedRule->class_id !== null ? (int) $lockedRule->class_id : null,
                    $lockedRule->effective_from->format('Y-m-d'),
                    $lockedRule->effective_until?->format('Y-m-d'),
                    $lockedRule->id,
                );

                if ($overlapError !== null) {
                    $error = $overlapError;
                    return;
                }

                $newStatus = 'active';
            } else {
                $newStatus = 'inactive';
            }

            $lockedRule->update([
                'status' => $newStatus,
            ]);
        });

        if ($error !== null) {
            return redirect()
                ->route('admin.compensation-rules.show', $rule)
                ->withErrors(['rule' => $error]);
        }

        $message = $newStatus === 'active'
            ? 'Aturan kompensasi berhasil diaktifkan kembali.'
            : 'Aturan kompensasi berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.compensation-rules.show', $rule)
            ->with('success', $message);
    }

    /**
     * Validasi input aturan kompensasi.
     *
     * @return array<string, mixed>
     */
    private function validateRule(Request $request): array
    {
        $isPerSession = $request->input('calculation_type') === 'per_session';
        $isPercentage = $request->input('calculation_type') === 'percentage';

        return $request->validate([
            'instructor_id' => ['required', 'integer', 'exists:instructors,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'calculation_type' => ['required', Rule::in(['per_session', 'percentage'])],
            'fixed_amount' => [
                Rule::excludeIf(fn () => ! $isPerSession),
                Rule::requiredIf(fn () => $isPerSession),
                'nullable',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],
            'percentage' => [
                Rule::excludeIf(fn () => ! $isPercentage),
                Rule::requiredIf(fn () => $isPercentage),
                'nullable',
                'numeric',
                'min:0.01',
                'max:100',
            ],
            'revenue_basis' => [
                Rule::excludeIf(fn () => ! $isPercentage),
                Rule::requiredIf(fn () => $isPercentage),
                'nullable',
                Rule::in(array_keys(self::REVENUE_BASES)),
            ],
            'effective_from' => ['required', 'date_format:Y-m-d'],
            'effective_until' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:effective_from'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'instructor_id.required' => 'Instruktur wajib dipilih.',
            'instructor_id.exists' => 'Instruktur tidak ditemukan.',
            'class_id.exists' => 'Kelas tidak ditemukan.',
            'calculation_type.required' => 'Metode perhitungan wajib dipilih.',
            'calculation_type.in' => 'Metode perhitungan harus Per Pertemuan atau Persentase.',
            'fixed_amount.required' => 'Nominal honor per pertemuan wajib diisi.',
            'fixed_amount.numeric' => 'Nominal honor harus berupa angka.',
            'fixed_amount.min' => 'Nominal honor harus lebih besar dari 0.',
            'percentage.required' => 'Persentase honor wajib diisi.',
            'percentage.numeric' => 'Persentase harus berupa angka.',
            'percentage.min' => 'Persentase minimal 0,01%.',
            'percentage.max' => 'Persentase maksimal 100%.',
            'revenue_basis.required' => 'Basis pendapatan wajib dipilih untuk metode persentase.',
            'revenue_basis.in' => 'Basis pendapatan tidak valid.',
            'effective_from.required' => 'Tanggal mulai berlaku wajib diisi.',
            'effective_from.date_format' => 'Format tanggal mulai berlaku harus YYYY-MM-DD.',
            'effective_until.date_format' => 'Format tanggal berakhir harus YYYY-MM-DD.',
            'effective_until.after_or_equal' => 'Tanggal berakhir harus sama dengan atau setelah tanggal mulai berlaku.',
            'notes.max' => 'Catatan maksimal 5000 karakter.',
        ]);
    }

    /**
     * Deteksi benturan aturan aktif pada instruktur dan scope kelas (umum atau spesifik) yang sama.
     */
    private function detectActiveOverlap(
        int $instructorId,
        ?int $classId,
        string $effectiveFrom,
        ?string $effectiveUntil,
        ?int $excludeId = null,
    ): ?string {
        $query = InstructorCompensationRule::query()
            ->where('instructor_id', $instructorId)
            ->where('status', 'active')
            ->when(
                $classId === null,
                fn ($q) => $q->whereNull('class_id'),
                fn ($q) => $q->where('class_id', $classId)
            )
            ->where(function ($q) use ($effectiveFrom) {
                $q->whereNull('effective_until')
                    ->orWhereDate('effective_until', '>=', $effectiveFrom);
            })
            ->lockForUpdate();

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
            $scopeLabel = $classId === null ? 'Aturan Umum' : 'kelas yang sama';

            return "Sudah ada aturan aktif untuk instruktur pada {$scopeLabel} "
                . "dengan periode yang bertumpuk ({$start} – {$end}). "
                . 'Nonaktifkan aturan tersebut atau gunakan periode yang tidak tumpang tindih.';
        }

        return null;
    }
}
