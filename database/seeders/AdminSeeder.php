<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin (aman dijalankan berulang kali).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'adminbadminton@gmail.com'],
            [
                'name' => 'Admin',
                'password' => 'Admin00987',
                'role' => 'admin',
            ]
        );
    }
}
