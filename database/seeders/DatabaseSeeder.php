<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Rahul Admin',
            'email' => 'rahul@admin.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Worker User',
            'email' => 'worker@worker.com',
            'password' => \Illuminate\Support\Facades\Hash::make('worker123'),
            'role' => 'worker',
        ]);

        User::create([
            'name' => 'General User',
            'email' => 'user@user.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
