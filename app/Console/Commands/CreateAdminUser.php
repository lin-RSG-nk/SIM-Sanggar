<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateAdminUser extends Command
{
    protected $signature = 'sim-sanggar:create-admin';

    protected $description = 'Membuat akun Administrator SIM-Sanggar';

    public function handle(): int
    {
        // Pastikan role Admin tersedia.
        $adminRole = Role::where('slug', 'admin')->first();

        if (! $adminRole) {
            $this->error('Role Admin belum tersedia.');
            $this->line('Jalankan: php artisan db:seed --class=RoleSeeder');

            return self::FAILURE;
        }

        // Meminta nama Admin.
        $name = trim((string) $this->ask('Nama lengkap Admin'));

        if ($name === '') {
            $this->error('Nama tidak boleh kosong.');

            return self::FAILURE;
        }

        // Meminta username.
        $username = strtolower(
            trim((string) $this->ask('Username Admin'))
        );

        if (! preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            $this->error(
                'Username harus 3–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.'
            );

            return self::FAILURE;
        }

        if (User::where('username', $username)->exists()) {
            $this->error('Username sudah digunakan.');

            return self::FAILURE;
        }

        // Meminta password secara tersembunyi.
        $password = (string) $this->secret('Kata sandi Admin (minimal 8 karakter)');

        if (strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $passwordConfirmation = (string) $this->secret(
            'Ulangi kata sandi Admin'
        );

        if ($password !== $passwordConfirmation) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        // Simpan akun Admin.
        DB::transaction(function () use ($name, $username, $password, $adminRole) {
            User::create([
                'name' => $name,
                'username' => $username,
                'email' => null,
                'password' => $password,
                'role_id' => $adminRole->id,
            ]);
        });

        $this->newLine();
        $this->info('Akun Administrator berhasil dibuat.');
        $this->line("Nama     : {$name}");
        $this->line("Username : {$username}");
        $this->line('Role     : Admin');
        $this->line('Password : Tersimpan dalam bentuk hash.');

        return self::SUCCESS;
    }
}