<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update test client account
        $client = User::updateOrCreate(
            ['email' => 'client@wmp.com'],
            [
                'name' => 'Test Client',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'phone' => '+919876543212',
                'company' => 'Test Company Ltd',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Test Client account created/updated successfully!');
        $this->command->info('Email: client@wmp.com');
        $this->command->info('Password: password');
    }
}

