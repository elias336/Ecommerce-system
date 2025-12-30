<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    // The defined list of 5 reliable administrators
    private array $admins = [
        [
            'name' => 'Super Admin',
            'email' => 'super@app.com',       // New, unique, easy email
            'password' => 'Super@123',
            'role' => 'admin',
        ],
        [
            'name' => 'Tadese',
            'email' => 'tadese@app.com',
            'password' => 'Tadese@123',
            'role' => 'admin',
        ],
        [
            'name' => 'Elias',
            'email' => 'elias@app.com',
            'password' => 'Elias@123',
            'role' => 'admin',
        ],
        [
            'name' => 'Victor',
            'email' => 'victor@app.com',
            'password' => 'Victor@123',
            'role' => 'admin',
        ],
        [
            'name' => 'Content Manager',
            'email' => 'manager@app.com',
            'password' => 'Manager@123',
            'role' => 'manager', // Example of a different role
        ],
    ];

    public function run(): void
    {
        $this->command->info('Starting Admin Seeder...');

        // OPTIONAL: Delete all existing admins before seeding to ensure a clean slate
        // Admin::truncate();

        foreach ($this->admins as $data) {
            // Ensure necessary fields are set before updating/creating
            $defaultData = [
                'phone' => null,
                'address' => null,
                'avatar' => null,
                'is_active' => true,
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ];

            // CRITICAL FIX: Hash the password using Hash::make() before storing
            $passwordHashed = Hash::make($data['password']);

            Admin::updateOrCreate(
                ['email' => $data['email']],
                array_merge($defaultData, [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'password' => $passwordHashed, // Use the hashed password
                ])
            );

            $this->command->info("Admin created/updated: {$data['email']}");
        }
        $this->command->info('Admin Seeder finished.');
    }
}