<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun administrator dari variabel lingkungan ADMIN_*.
     * Tidak ada kata sandi tetap yang ditulis di dalam kode.
     */
    public function run(): void
    {
        $name = (string) env('ADMIN_NAME', 'Administrator Portal');
        $email = (string) env('ADMIN_EMAIL', 'admin@politeknikciptateknologi.ac.id');
        $password = env('ADMIN_PASSWORD');
        $generated = false;

        if (blank($password)) {
            $password = Str::password(16, symbols: false);
            $generated = true;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => (string) $password,
                'is_admin' => true,
            ]
        );

        if ($generated && $this->command !== null) {
            $this->command->warn('ADMIN_PASSWORD belum diset di .env. Kata sandi sementara administrator: '.$password);
        }
    }
}
