<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateKasirUser extends Command
{
    protected $signature = 'sim-sanggar:create-kasir';

    protected $description = 'Membuat akun Kasir untuk SIM-Sanggar';

    public function handle(): int
    {
        $role = Role::where('slug', 'kasir')->first();

        if (! $role) {
            $this->error('Role Kasir belum tersedia.');
            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama lengkap Kasir'));
        $username = strtolower(trim((string) $this->ask('Username Kasir')));

        if ($name === '') {
            $this->error('Nama wajib diisi.');
            return self::FAILURE;
        }

        if (! preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            $this->error('Format username tidak valid.');
            return self::FAILURE;
        }

        if (User::where('username', $username)->exists()) {
            $this->error('Username sudah digunakan.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi (minimal 8 karakter)');

        if (strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');
            return self::FAILURE;
        }

        $confirmation = (string) $this->secret('Ulangi kata sandi');

        if ($password !== $confirmation) {
            $this->error('Konfirmasi kata sandi tidak cocok.');
            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $username, $password, $role) {
            User::create([
                'name' => $name,
                'username' => $username,
                'email' => null,
                'password' => $password,
                'role_id' => $role->id,
            ]);
        });

        $this->info('Akun Kasir berhasil dibuat.');
        $this->line("Nama     : {$name}");
        $this->line("Username : {$username}");
        $this->line('Role     : Kasir');

        return self::SUCCESS;
    }
}