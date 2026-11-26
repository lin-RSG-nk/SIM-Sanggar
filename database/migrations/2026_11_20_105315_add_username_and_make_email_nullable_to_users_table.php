<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)
                ->nullable()
                ->unique()
                ->after('name');

            $table->string('email')->nullable()->change();
        });

        // Memberikan username untuk akun lama berdasarkan ID.
        DB::table('users')
            ->whereNull('username')
            ->orderBy('id')
            ->get(['id'])
            ->each(function (object $user): void {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'username' => 'user' . $user->id,
                    ]);
            });

        // Setelah akun lama memiliki username, jadikan wajib diisi.
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)
                ->nullable(false)
                ->change();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->whereNull('email')->exists()) {
            throw new RuntimeException(
                'Rollback dibatalkan karena terdapat akun tanpa email.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_username_unique');
            $table->dropColumn('username');

            $table->string('email')->nullable(false)->change();
        });
    }
};