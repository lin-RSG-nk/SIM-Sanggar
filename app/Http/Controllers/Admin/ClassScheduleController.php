<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Instructor;
use App\Models\StudioClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassScheduleController extends Controller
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
     * Menampilkan daftar jadwal kelas dengan filter.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'day' => ['nullable', 'integer', 'min:1', 'max:7'],
            'class_id' => ['nullable', 'integer'],
            'instructor_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $schedules = ClassSchedule::query()
            ->with([
                'studioClass:id,class_code,name,status',
                'instructor:id,instructor_code,name,status',
            ])
            ->when(
                isset($filters['day']),
                fn ($q) => $q->where('day_of_week', $filters['day'])
            )
            ->when(
                isset($filters['class_id']),
                fn ($q) => $q->where('class_id', $filters['class_id'])
            )
            ->when(
                isset($filters['instructor_id']),
                fn ($q) => $q->where('instructor_id', $filters['instructor_id'])
            )
            ->when(
                isset($filters['status']),
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->orderByRaw("CASE WHEN class_schedules.status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        $classes = StudioClass::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $instructors = Instructor::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        // Daftar seluruh kelas dan instruktur untuk dropdown filter
        // (termasuk nonaktif agar filter bisa menampilkan jadwal lama).
        $allClasses = StudioClass::query()
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        $allInstructors = Instructor::query()
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'classes' => $classes,
            'instructors' => $instructors,
            'allClasses' => $allClasses,
            'allInstructors' => $allInstructors,
            'dayNames' => self::DAY_NAMES,
            'filters' => $filters,
        ]);
    }

    /**
     * Menyimpan jadwal kelas baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        $conflict = null;

        DB::transaction(function () use ($validated, &$conflict) {
            // Pastikan kelas dan instruktur aktif.
            $class = StudioClass::where('id', $validated['class_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $class) {
                $conflict = 'Kelas yang dipilih tidak aktif atau tidak ditemukan.';
                return;
            }

            $instructor = Instructor::where('id', $validated['instructor_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $instructor) {
                $conflict = 'Instruktur yang dipilih tidak aktif atau tidak ditemukan.';
                return;
            }

            // Deteksi konflik jadwal instruktur.
            $instructorConflict = $this->detectInstructorConflict(
                $validated['instructor_id'],
                $validated['day_of_week'],
                $validated['start_time'],
                $validated['end_time'],
            );

            if ($instructorConflict) {
                $conflict = $instructorConflict;
                return;
            }

            // Deteksi konflik lokasi (jika diisi).
            if (! empty($validated['location'])) {
                $locationConflict = $this->detectLocationConflict(
                    $validated['location'],
                    $validated['day_of_week'],
                    $validated['start_time'],
                    $validated['end_time'],
                );

                if ($locationConflict) {
                    $conflict = $locationConflict;
                    return;
                }
            }

            ClassSchedule::create([
                'class_id' => $validated['class_id'],
                'instructor_id' => $validated['instructor_id'],
                'day_of_week' => $validated['day_of_week'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'capacity' => $validated['capacity'],
                'location' => $validated['location'] ?? null,
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($conflict) {
            return back()
                ->withErrors(['schedule' => $conflict])
                ->withInput();
        }

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal kelas berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail jadwal kelas.
     */
    public function show(Request $request, ClassSchedule $schedule): View
    {
        $schedule->load([
            'studioClass:id,class_code,name,status,duration_minutes',
            'instructor:id,instructor_code,name,status',
        ]);

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'class_id',
                'instructor_id',
                'day_of_week',
                'start_time',
                'end_time',
                'capacity',
                'location',
                'notes',
                'schedule',
            ]);

        $classes = StudioClass::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $instructors = Instructor::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        // Hitung jumlah catatan absensi yang terhubung.
        $attendanceCount = $schedule->attendances()->count();

        return view('admin.schedules.show', [
            'schedule' => $schedule,
            'isEditing' => $isEditing,
            'classes' => $classes,
            'instructors' => $instructors,
            'dayNames' => self::DAY_NAMES,
            'attendanceCount' => $attendanceCount,
        ]);
    }

    /**
     * Memperbarui data jadwal kelas.
     */
    public function update(
        Request $request,
        ClassSchedule $schedule
    ): RedirectResponse {
        $validated = $this->validateSchedule($request, $schedule);

        $conflict = null;

        DB::transaction(function () use ($schedule, $validated, &$conflict) {
            $lockedSchedule = ClassSchedule::query()
                ->whereKey($schedule->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan kelas dan instruktur aktif.
            $class = StudioClass::where('id', $validated['class_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $class) {
                $conflict = 'Kelas yang dipilih tidak aktif atau tidak ditemukan.';
                return;
            }

            $instructor = Instructor::where('id', $validated['instructor_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $instructor) {
                $conflict = 'Instruktur yang dipilih tidak aktif atau tidak ditemukan.';
                return;
            }

            // Proteksi perubahan instruktur jika sudah ada riwayat absensi.
            if (
                (int) $lockedSchedule->instructor_id !== (int) $validated['instructor_id']
                && $lockedSchedule->attendances()->exists()
            ) {
                $conflict = 'Instruktur pada jadwal ini tidak dapat diganti karena sudah terdapat riwayat absensi. '
                    . 'Nonaktifkan jadwal ini dan buat jadwal baru dengan instruktur berbeda.';
                return;
            }

            // Deteksi konflik jadwal instruktur.
            $instructorConflict = $this->detectInstructorConflict(
                $validated['instructor_id'],
                $validated['day_of_week'],
                $validated['start_time'],
                $validated['end_time'],
                $lockedSchedule->id,
            );

            if ($instructorConflict) {
                $conflict = $instructorConflict;
                return;
            }

            // Deteksi konflik lokasi (jika diisi).
            if (! empty($validated['location'])) {
                $locationConflict = $this->detectLocationConflict(
                    $validated['location'],
                    $validated['day_of_week'],
                    $validated['start_time'],
                    $validated['end_time'],
                    $lockedSchedule->id,
                );

                if ($locationConflict) {
                    $conflict = $locationConflict;
                    return;
                }
            }

            $lockedSchedule->update([
                'class_id' => $validated['class_id'],
                'instructor_id' => $validated['instructor_id'],
                'day_of_week' => $validated['day_of_week'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'capacity' => $validated['capacity'],
                'location' => $validated['location'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($conflict) {
            return back()
                ->withErrors(['schedule' => $conflict])
                ->withInput();
        }

        return redirect()
            ->route('admin.schedules.show', $schedule)
            ->with('success', 'Data jadwal berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan jadwal kelas secara atomik.
     */
    public function toggleStatus(ClassSchedule $schedule): RedirectResponse
    {
        $newStatus = $schedule->status;

        DB::transaction(function () use ($schedule, &$newStatus) {
            $lockedSchedule = ClassSchedule::query()
                ->whereKey($schedule->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $lockedSchedule->status === 'active'
                ? 'inactive'
                : 'active';

            $lockedSchedule->update([
                'status' => $newStatus,
            ]);
        });

        $message = $newStatus === 'active'
            ? 'Jadwal kelas berhasil diaktifkan kembali.'
            : 'Jadwal kelas berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.schedules.show', $schedule)
            ->with('success', $message);
    }

    /**
     * Validasi input data jadwal kelas.
     *
     * @return array<string, mixed>
     */
    private function validateSchedule(
        Request $request,
        ?ClassSchedule $schedule = null
    ): array {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'instructor_id' => ['required', 'integer', 'exists:instructors,id'],
            'day_of_week' => ['required', 'integer', 'min:1', 'max:7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacity' => ['required', 'integer', 'min:1', 'max:999'],
            'location' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas tidak ditemukan.',
            'instructor_id.required' => 'Instruktur wajib dipilih.',
            'instructor_id.exists' => 'Instruktur tidak ditemukan.',
            'day_of_week.required' => 'Hari wajib dipilih.',
            'day_of_week.min' => 'Hari tidak valid.',
            'day_of_week.max' => 'Hari tidak valid.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Format jam mulai harus HH:MM.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.date_format' => 'Format jam selesai harus HH:MM.',
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'capacity.min' => 'Kapasitas minimal 1.',
            'capacity.max' => 'Kapasitas maksimal 999.',
            'location.max' => 'Lokasi maksimal 100 karakter.',
            'notes.max' => 'Catatan maksimal 5000 karakter.',
        ]);

        return $validated;
    }

    /**
     * Deteksi konflik jadwal instruktur pada hari dan waktu yang sama.
     *
     * Dua jadwal dianggap bentrok jika:
     *   existing.start_time < new.end_time AND existing.end_time > new.start_time
     */
    private function detectInstructorConflict(
        int $instructorId,
        int $dayOfWeek,
        string $startTime,
        string $endTime,
        ?int $excludeId = null,
    ): ?string {
        $query = ClassSchedule::query()
            ->with('studioClass:id,name')
            ->where('instructor_id', $instructorId)
            ->where('day_of_week', $dayOfWeek)
            ->where('status', 'active')
            ->whereRaw('start_time < ?', [$endTime])
            ->whereRaw('end_time > ?', [$startTime]);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        $existing = $query->first();

        if ($existing) {
            $dayName = self::DAY_NAMES[$dayOfWeek] ?? $dayOfWeek;
            $className = $existing->studioClass?->name ?? 'Tidak diketahui';
            $time = substr((string) $existing->start_time, 0, 5) . '–'
                . substr((string) $existing->end_time, 0, 5);

            return "Instruktur sudah memiliki jadwal aktif yang bentrok pada hari {$dayName}: "
                . "{$className} ({$time}). Pilih waktu lain atau instruktur lain.";
        }

        return null;
    }

    /**
     * Deteksi konflik lokasi pada hari dan waktu yang sama.
     */
    private function detectLocationConflict(
        string $location,
        int $dayOfWeek,
        string $startTime,
        string $endTime,
        ?int $excludeId = null,
    ): ?string {
        $query = ClassSchedule::query()
            ->with(['studioClass:id,name', 'instructor:id,name'])
            ->where('location', $location)
            ->where('day_of_week', $dayOfWeek)
            ->where('status', 'active')
            ->whereRaw('start_time < ?', [$endTime])
            ->whereRaw('end_time > ?', [$startTime]);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        $existing = $query->first();

        if ($existing) {
            $dayName = self::DAY_NAMES[$dayOfWeek] ?? $dayOfWeek;
            $className = $existing->studioClass?->name ?? 'Tidak diketahui';
            $instructorName = $existing->instructor?->name ?? 'Tidak diketahui';
            $time = substr((string) $existing->start_time, 0, 5) . '–'
                . substr((string) $existing->end_time, 0, 5);

            return "Lokasi \"{$location}\" sudah digunakan pada hari {$dayName} pukul {$time} "
                . "oleh {$className} ({$instructorName}). Pilih waktu atau lokasi lain.";
        }

        return null;
    }
}
