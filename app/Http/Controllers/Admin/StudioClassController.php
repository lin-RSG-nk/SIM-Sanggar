<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\StudioClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudioClassController extends Controller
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
     * Menampilkan daftar kelas.
     */
    public function index(Request $request): View
    {
        $classes = StudioClass::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10);

        $editClass = null;

        if ($request->filled('edit')) {
            $editClass = StudioClass::findOrFail(
                $request->integer('edit')
            );
        }

        return view(
            'admin.classes.index',
            compact('classes', 'editClass')
        );
    }

    /**
     * Menyimpan kelas baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('classes', 'name'),
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'duration_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:1440',
            ],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas tersebut sudah digunakan.',
            'name.max' => 'Nama kelas maksimal 100 karakter.',
            'duration_minutes.required' => 'Durasi kelas wajib diisi.',
            'duration_minutes.min' => 'Durasi minimal 1 menit.',
            'duration_minutes.max' => 'Durasi maksimal 1440 menit.',
        ]);

        DB::transaction(function () use ($validated) {
            StudioClass::create([
                'class_code' => $this->generateClassCode(),
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Memperbarui data kelas.
     */
    public function update(
        Request $request,
        StudioClass $studioClass
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('classes', 'name')->ignore($studioClass->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'duration_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:1440',
            ],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas tersebut sudah digunakan.',
            'name.max' => 'Nama kelas maksimal 100 karakter.',
            'duration_minutes.required' => 'Durasi kelas wajib diisi.',
            'duration_minutes.min' => 'Durasi minimal 1 menit.',
            'duration_minutes.max' => 'Durasi maksimal 1440 menit.',
        ]);

        $studioClass->update($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan kelas secara atomik.
     * Menolak penonaktifan jika masih ada jadwal kelas aktif.
     */
    public function toggleStatus(
        StudioClass $studioClass
    ): RedirectResponse {
        $blockingSchedules = [];
        $className = $studioClass->name;
        $newStatus = $studioClass->status;

        DB::transaction(function () use ($studioClass, &$blockingSchedules, &$className, &$newStatus) {
            // Kunci record kelas agar konsisten dengan locking pada ClassScheduleController::store/update.
            $lockedClass = StudioClass::query()
                ->whereKey($studioClass->id)
                ->lockForUpdate()
                ->firstOrFail();

            $className = $lockedClass->name;

            if ($lockedClass->status === 'active') {
                $activeSchedules = ClassSchedule::query()
                    ->with('instructor:id,name,status')
                    ->where('class_id', $lockedClass->id)
                    ->where('status', 'active')
                    ->orderBy('day_of_week')
                    ->orderBy('start_time')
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
                                'day_of_week' => (int) $schedule->day_of_week,
                                'day_name' => self::DAY_NAMES[(int) $schedule->day_of_week] ?? '-',
                                'start_time' => substr((string) $schedule->start_time, 0, 5),
                                'end_time' => substr((string) $schedule->end_time, 0, 5),
                                'instructor_name' => $schedule->instructor?->name ?? 'Instruktur tidak ditemukan',
                                'location' => $schedule->location,
                            ];
                        })
                        ->all();

                    return;
                }
            }

            $newStatus = $lockedClass->status === 'active'
                ? 'inactive'
                : 'active';

            $lockedClass->update([
                'status' => $newStatus,
            ]);
        });

        if ($blockingSchedules !== []) {
            return redirect()
                ->route('admin.classes.index')
                ->withErrors([
                    'status' => 'Kelas "' . $className . '" tidak dapat dinonaktifkan karena masih memiliki '
                        . count($blockingSchedules)
                        . ' jadwal kelas aktif. Nonaktifkan seluruh jadwal terkait terlebih dahulu.',
                ])
                ->with('blocking_schedules', $blockingSchedules)
                ->with('blocking_class_name', $className);
        }

        $message = $newStatus === 'active'
            ? 'Kelas berhasil diaktifkan kembali.'
            : 'Kelas berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.classes.index')
            ->with('success', $message);
    }

    /**
     * Membuat kode kelas otomatis dan unik.
     */
    private function generateClassCode(): string
    {
        do {
            $code = 'CLS-' . Str::upper(Str::random(8));
        } while (
            StudioClass::where('class_code', $code)->exists()
        );

        return $code;
    }
}