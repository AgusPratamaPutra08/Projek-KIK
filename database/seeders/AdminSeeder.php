<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@kisulsel.go.id',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        User::updateOrCreate(
            ['email' => 'Admin@go.id'],
            [
                'name' => 'Admin KI',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );
    }
} 