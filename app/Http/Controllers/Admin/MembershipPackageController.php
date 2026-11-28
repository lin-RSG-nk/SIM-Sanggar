<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipPackageController extends Controller
{
    /**
     * Menampilkan daftar paket membership dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? null;

        $packages = MembershipPackage::query()
            ->withCount('memberships')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('package_code', 'like', "%{$search}%");
                });
            })
            ->when($status !== null, fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.packages.index', [
            'packages' => $packages,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Menyimpan paket membership baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        $package = DB::transaction(function () use ($validated) {
            return MembershipPackage::create([
                'package_code' => $this->generatePackageCode(),
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'validity_days' => $validated['validity_days'],
                'class_quota' => $validated['package_type'] === 'unlimited'
                    ? null
                    : (int) $validated['class_quota'],
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('admin.packages.show', $package)
            ->with('success', 'Paket membership berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail paket membership.
     */
    public function show(Request $request, MembershipPackage $package): View
    {
        $package->loadCount('memberships');

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'name',
                'description',
                'price',
                'validity_days',
                'package_type',
                'class_quota',
            ]);

        return view('admin.packages.show', [
            'package' => $package,
            'isEditing' => $isEditing,
        ]);
    }

    /**
     * Memperbarui data paket membership tanpa mengubah histori transaksi/membership.
     */
    public function update(
        Request $request,
        MembershipPackage $package
    ): RedirectResponse {
        $validated = $this->validatePackage($request, $package);

        $package->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'validity_days' => $validated['validity_days'],
            'class_quota' => $validated['package_type'] === 'unlimited'
                ? null
                : (int) $validated['class_quota'],
        ]);

        return redirect()
            ->route('admin.packages.show', $package)
            ->with('success', 'Data paket membership berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan paket membership secara atomik.
     */
    public function toggleStatus(MembershipPackage $package): RedirectResponse
    {
        $newStatus = $package->status;

        DB::transaction(function () use ($package, &$newStatus) {
            $lockedPackage = MembershipPackage::query()
                ->whereKey($package->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $lockedPackage->status === 'active'
                ? 'inactive'
                : 'active';

            $lockedPackage->update([
                'status' => $newStatus,
            ]);
        });

        $message = $newStatus === 'active'
            ? 'Paket membership berhasil diaktifkan kembali.'
            : 'Paket membership berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.packages.show', $package)
            ->with('success', $message);
    }

    /**
     * Validasi input paket membership.
     *
     * @return array<string, mixed>
     */
    private function validatePackage(
        Request $request,
        ?MembershipPackage $package = null
    ): array {
        $nameUniqueRule = Rule::unique('membership_packages', 'name');
        if ($package !== null) {
            $nameUniqueRule->ignore($package->id);
        }

        $rules = [
            'name' => ['required', 'string', 'max:100', $nameUniqueRule],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'validity_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'package_type' => ['required', Rule::in(['limited', 'unlimited'])],
            'class_quota' => [
                Rule::excludeIf(fn () => $request->input('package_type') === 'unlimited'),
                Rule::requiredIf(fn () => $request->input('package_type') === 'limited'),
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
        ];

        return $request->validate($rules, [
            'name.required' => 'Nama paket wajib diisi.',
            'name.max' => 'Nama paket maksimal 100 karakter.',
            'name.unique' => 'Nama paket tersebut sudah digunakan.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.numeric' => 'Harga paket harus berupa angka.',
            'price.min' => 'Harga paket tidak boleh negatif.',
            'price.max' => 'Harga paket melebihi batas maksimal.',
            'validity_days.required' => 'Masa berlaku (hari) wajib diisi.',
            'validity_days.integer' => 'Masa berlaku harus berupa bilangan bulat.',
            'validity_days.min' => 'Masa berlaku minimal 1 hari.',
            'validity_days.max' => 'Masa berlaku maksimal 3650 hari.',
            'package_type.required' => 'Jenis paket wajib dipilih.',
            'package_type.in' => 'Jenis paket harus Terbatas atau Unlimited.',
            'class_quota.required' => 'Kuota kelas wajib diisi untuk paket terbatas.',
            'class_quota.integer' => 'Kuota kelas harus berupa bilangan bulat.',
            'class_quota.min' => 'Kuota kelas minimal 1 sesi.',
            'class_quota.max' => 'Kuota kelas maksimal 65535 sesi.',
        ]);
    }

    /**
     * Membuat kode paket otomatis dan unik.
     */
    private function generatePackageCode(): string
    {
        do {
            $code = 'PKG-' . Str::upper(Str::random(8));
        } while (
            MembershipPackage::where('package_code', $code)->exists()
        );

        return $code;
    }
}
