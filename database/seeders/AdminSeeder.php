<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update initial admin user (idempotent)
        $admin = User::updateOrCreate(
            ['email' => 'admin@wmp.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'), // Change this in production
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin user ensured.');
        $this->command->warn('Email: admin@wmp.com');
        $this->command->warn('Password: password');
    }
}
