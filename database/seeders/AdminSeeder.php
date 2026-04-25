<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        $adminExists = User::where('email', 'admin@clinic.com')->exists();
        
        if (!$adminExists) {
            // Create default admin user
            $admin = User::create([
                'name' => 'System Administrator',
                'email' => 'admin@clinic.com',
                'phone' => '+966500000000',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);

            $this->command->info('Default admin user created successfully!');
            $this->command->info('Email: admin@clinic.com');
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Admin user already exists!');
        }

        // Create additional admin users for testing
        $additionalAdmins = [
            [
                'name' => 'Ahmed Mohamed',
                'email' => 'ahmed.admin@clinic.com',
                'phone' => '+966511111111',
                'password' => 'admin123',
            ],
            [
                'name' => 'Sarah Abdullah',
                'email' => 'sarah.admin@clinic.com',
                'phone' => '+966522222222',
                'password' => 'admin123',
            ],
        ];

        foreach ($additionalAdmins as $adminData) {
            $userExists = User::where('email', $adminData['email'])->exists();
            
            if (!$userExists) {
                User::create([
                    'name' => $adminData['name'],
                    'email' => $adminData['email'],
                    'phone' => $adminData['phone'],
                    'password' => Hash::make($adminData['password']),
                    'role' => 'admin',
                ]);
                
                $this->command->info("Admin user '{$adminData['name']}' created successfully!");
            }
        }

        $this->command->info('Admin seeding completed!');
    }
}
