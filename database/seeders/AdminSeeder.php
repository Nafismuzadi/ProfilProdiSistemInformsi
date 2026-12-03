<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name' => 'Administrator',
                // Jangan pernah pakai password default. Set ADMIN_PASSWORD di
                // dashboard Vercel sebelum seeding; kalau kosong, akun dibuat
                // dengan password acak yang tidak diketahui siapa pun.
                'password' => Hash::make(env('ADMIN_PASSWORD') ?: Str::random(32)),
                'role' => 'admin',
                'is_active' => true,
            ],
        );
    }
}
