<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sitecarhub.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin@123'),
                'is_admin' => true
            ]
        );
    }
}
