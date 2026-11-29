<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kiafresh.com'],
            [
                'name' => 'Admin Kiafresh',
                'password' => Hash::make('admin123'),
                'role' => 'Admin',
            ]
        );
    }
}
