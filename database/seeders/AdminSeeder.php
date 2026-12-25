<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) Config::get('admin.email');
        $password = (string) Config::get('admin.password');

        if ($email === '' || $password === '') {
            throw new \RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di .env sebelum menjalankan seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) Config::get('admin.name'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );
    }
}
