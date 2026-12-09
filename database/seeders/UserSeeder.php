<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sdncikokol1.com'],
            [
                'name' => 'Administrator SDN Cikokol 1',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}