<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Instructor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstructorController extends Controller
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
     * Menampilkan daftar instruktur.
     */
    public function index(): View
    {
        $instructors = Instructor::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10);

        return view('admin.instructors.index', compact('instructors'));
    }

    /**
     * Menyimpan instruktur baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInstructor($request);

        DB::transaction(function () use ($validated) {
            Instructor::create([
                'instructor_code' => $this->generateInstructorCode(),
                'name' => $validated['name'],
                'gender' => $validated['gender'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.instructors.index')
            ->with('success', 'Instruktur berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail instruktur beserta daftar jadwalnya.
     */
    public function show(Request $request, Instructor $instructor): View
    {
        $instructor->load([
            'schedules' => function ($query) {
                $query->with('studioClass:id,class_code,name,status')
                    ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
                    ->orderBy('day_of_week')
                    ->orderBy('start_time');
            },
        ]);

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'name',
                'gender',
                'phone',
                'email',
                'address',
                'hire_date',
                'notes',
            ]);

        return view('admin.instructors.show', [
            'instructor' => $instructor,
            'isEditing' => $isEditing,
            'dayNames' => self::DAY_NAMES,
        ]);
    }

    /**
     * Memperbarui data instruktur.
     */
    public function update(
        Request $request,
        Instructor $instructor
    ): RedirectResponse {
        $validated = $this->validateInstructor($request, $instructor);

        $instructor->update($validated);

        return redirect()
            ->route('admin.instructors.show', $instructor)
            ->with('success', 'Data instruktur berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan instruktur secara atomik.
     */
    public function toggleStatus(
        Request $request,
        Instructor $instructor
    ): RedirectResponse {
        $blockingSchedules = [];
        $newStatus = $instructor->status;

        DB::transaction(function () use (
            $instructor,
            &$blockingSchedules,
            &$newStatus
        ) {
            $lockedInstructor = Instructor::query()
                ->whereKey($instructor->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInstructor->status === 'active') {
                // Tetap blokir jika jadwal aktif ada, meski kelas induknya nonaktif.
                $activeSchedules = ClassSchedule::query()
                    ->with('studioClass:id,name,status')
                    ->where('instructor_id', $lockedInstructor->id)
                    ->where('status', 'active')
                    ->orderBy('day_of_week')
                    ->orderBy('start_time')
                    ->lockForUpdate()
                    ->get([
                        'id',
                        'class_id',
                        'instructor_id',
                        'day_of_week',
                        'start_time',
                        'end_time',
                        'location',
                        'status',
                    ]);

                if ($activeSchedules->isNotEmpty()) {
                    $blockingSchedules = $activeSchedules
                        ->map(function (ClassSchedule $schedule): array {
                            return [
                                'id' => $schedule->id,
                                'class_name' => $schedule->studioClass?->name ?? 'Kelas tidak ditemukan',
                                'class_status' => $schedule->studioClass?->status ?? 'inactive',
                                'day_of_week' => (int) $schedule->day_of_week,
                                'day_name' => self::DAY_NAMES[(int) $schedule->day_of_week] ?? '-',
                                'start_time' => substr((string) $schedule->start_time, 0, 5),
                                'end_time' => substr((string) $schedule->end_time, 0, 5),
                                'location' => $schedule->location,
                            ];
                        })
                        ->all();

                    return;
                }
            }

            $newStatus = $lockedInstructor->status === 'active'
                ? 'inactive'
                : 'active';

            $lockedInstructor->update([
                'status' => $newStatus,
            ]);
        });

        if ($blockingSchedules !== []) {
            return redirect()
                ->route('admin.instructors.show', $instructor)
                ->withErrors([
                    'status' => 'Instruktur tidak dapat dinonaktifkan karena masih memiliki '
                        . count($blockingSchedules)
                        . ' jadwal kelas aktif. Nonaktifkan atau ganti instruktur pada setiap jadwal terlebih dahulu.',
                ])
                ->with('blocking_schedules', $blockingSchedules);
        }

        $message = $newStatus === 'active'
            ? 'Instruktur berhasil diaktifkan kembali.'
            : 'Instruktur berhasil dinonaktifkan.';

        $redirectRoute = $request->input('redirect_to') === 'index'
            ? route('admin.instructors.index')
            : route('admin.instructors.show', $instructor);

        return redirect($redirectRoute)->with('success', $message);
    }

    /**
     * Memvalidasi input data instruktur untuk store dan update.
     *
     * @return array<string, mixed>
     */
    private function validateInstructor(
        Request $request,
        ?Instructor $instructor = null
    ): array {
        $emailUniqueRule = Rule::unique('instructors', 'email');

        if ($instructor !== null) {
            $emailUniqueRule->ignore($instructor->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', 'string', Rule::in(['male', 'female'])],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:100', $emailUniqueRule],
            'address' => ['nullable', 'string', 'max:5000'],
            'hire_date' => ['nullable', 'date_format:Y-m-d'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'name.required' => 'Nama instruktur wajib diisi.',
            'name.max' => 'Nama instruktur maksimal 100 karakter.',
            'gender.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah digunakan instruktur lain.',
            'address.max' => 'Alamat maksimal 5000 karakter.',
            'hire_date.date_format' => 'Format tanggal mulai kerja harus YYYY-MM-DD.',
            'notes.max' => 'Catatan maksimal 5000 karakter.',
        ]);
    }

    /**
     * Membuat kode instruktur otomatis dan unik.
     */
    private function generateInstructorCode(): string
    {
        do {
            $code = 'INS-' . Str::upper(Str::random(8));
        } while (
            Instructor::where('instructor_code', $code)->exists()
        );

        return $code;
    }
}
