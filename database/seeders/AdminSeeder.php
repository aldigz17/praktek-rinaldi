<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nip' => '1987654321'],
            [
                'name' => 'Admin Guru',
                'email' => null,
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}