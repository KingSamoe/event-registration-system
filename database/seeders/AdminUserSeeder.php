<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = (string) env('ADMIN_NAME', 'Event Administrator');
        $email = strtolower(trim((string) env('ADMIN_EMAIL', '')));
        $password = (string) env('ADMIN_PASSWORD', '');

        if ($email === '' || $password === '' || strlen($password) < 14) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD (at least 14 characters) in .env before seeding the administrator.');
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password), 'is_admin' => true, 'email_verified_at' => now()]
        );
    }
}
