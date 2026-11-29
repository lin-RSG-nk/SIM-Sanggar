<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna dengan pencarian, filter role, dan pagination.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role_id' => ['nullable', 'integer'],
        ]);

        $search = trim($filters['q'] ?? '');
        $roleId = $filters['role_id'] ?? null;

        $users = User::query()
            ->with('role:id,name,slug')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($roleId !== null, fn ($q) => $q->where('role_id', $roleId))
            ->orderBy('role_id')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $roles = Role::query()
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);

        return view('admin.users.index', [
            'users' => $users,
            'roles' => $roles,
            'search' => $search,
            'roleId' => $roleId,
        ]);
    }

    /**
     * Menyimpan akun pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')],
            'email' => ['nullable', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan pengguna lain.',
            'role_id.required' => 'Role pengguna wajib dipilih.',
            'role_id.exists' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            return User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'role_id' => $validated['role_id'],
                'password' => $validated['password'],
            ]);
        });

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengguna beserta form edit dan reset password.
     */
    public function show(Request $request, User $user): View
    {
        $user->load('role:id,name,slug');

        $roles = Role::query()
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);

        $isEditing = $request->boolean('edit')
            || $request->session()->has('errors')
            && session('errors')->hasAny([
                'name',
                'username',
                'email',
                'role_id',
                'user',
            ]);

        return view('admin.users.show', [
            'user' => $user,
            'roles' => $roles,
            'isEditing' => $isEditing,
        ]);
    }

    /**
     * Memperbarui data dan role pengguna dengan perlindungan akses Admin.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan pengguna lain.',
            'role_id.required' => 'Role pengguna wajib dipilih.',
            'role_id.exists' => 'Role yang dipilih tidak valid.',
        ]);

        $error = null;

        DB::transaction(function () use ($request, $user, $validated, &$error) {
            $lockedUser = User::query()
                ->with('role:id,slug')
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newRoleId = (int) $validated['role_id'];
            $roleChanged = (int) $lockedUser->role_id !== $newRoleId;

            if ($roleChanged) {
                if ((int) $request->user()->id === (int) $lockedUser->id) {
                    $error = 'Anda tidak diperbolehkan mengubah role akun Anda sendiri.';
                    return;
                }

                $adminRoleId = Role::where('slug', 'admin')->value('id');

                if (
                    $adminRoleId !== null
                    && (int) $lockedUser->role_id === (int) $adminRoleId
                    && $newRoleId !== (int) $adminRoleId
                ) {
                    $remainingAdmins = User::query()
                        ->where('role_id', $adminRoleId)
                        ->where('id', '!=', $lockedUser->id)
                        ->lockForUpdate()
                        ->count();

                    if ($remainingAdmins < 1) {
                        $error = 'Role Admin tidak dapat diubah karena sistem harus memiliki minimal satu akun Admin.';
                        return;
                    }
                }
            }

            $lockedUser->update([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'role_id' => $newRoleId,
            ]);
        });

        if ($error !== null) {
            return back()
                ->withErrors(['user' => $error])
                ->withInput();
        }

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Mereset password pengguna oleh Admin.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        DB::transaction(function () use ($user, $validated) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->update([
                'password' => $validated['password'],
            ]);
        });

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Password pengguna berhasil direset.');
    }
}
