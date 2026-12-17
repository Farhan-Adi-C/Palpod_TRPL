<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the initial Super Admin account idempotently.
     */
    public function run(): void
    {
        $email = (string) config('palpod.admin.email', 'admin@palpod.id');
        $name = (string) config('palpod.admin.name', 'Super Admin Palpod');
        $password = (string) config('palpod.admin.password', 'password');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => UserRole::SuperAdmin,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
