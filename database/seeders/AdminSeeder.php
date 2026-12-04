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
        $user = User::firstOrNew(['email' => 'admin@kampus.ac.id']);
        $user->name = 'Administrator';
        $user->role = 'admin';
        $user->is_active = true;

        // Password hanya diset saat akun baru dibuat atau saat ADMIN_PASSWORD
        // diisi. Seeder aman dijalankan ulang tanpa mereset password admin.
        $password = env('ADMIN_PASSWORD');

        if (! $user->exists || $password) {
            $user->password = Hash::make($password ?: Str::random(32));
        }

        $user->save();
    }
}
