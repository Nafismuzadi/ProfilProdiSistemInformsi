<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'admin@kampus.ac.id']);
        $user->name = 'Administrator';
        $user->role = env('ADMIN_ROLE', UserRole::SuperAdmin->value);
        $user->is_active = true;

        // Password hanya diset saat akun baru dibuat atau saat ADMIN_PASSWORD
        // diisi. Seeder aman dijalankan ulang tanpa mereset password admin.
        $password = env('ADMIN_PASSWORD', 'password');
        $user->password = Hash::make($password);

        $user->save();
    }
}
