<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if admin user already exists
        $adminEmail = env('ADMIN_EMAIL', 'admin@drbs.local');
        
        $existingAdmin = User::where('email', $adminEmail)->first();
        
        if ($existingAdmin) {
            $this->command->info('Admin user already exists: ' . $adminEmail);
            return;
        }

        // Get admin credentials from environment
        $adminPassword = env('ADMIN_PASSWORD');
        
        if (!$adminPassword) {
            $this->command->error('ADMIN_PASSWORD not set in .env file!');
            $this->command->error('Please add ADMIN_PASSWORD to your .env file and run this seeder again.');
            return;
        }

        // Create admin user
        User::create([
            'name' => env('ADMIN_NAME', 'DRBS Administrator'),
            'email' => $adminEmail,
            'password' => Hash::make($adminPassword),
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: ' . $adminEmail);
        $this->command->warn('Password: (set from ADMIN_PASSWORD in .env)');
        $this->command->warn('Please keep your credentials secure!');
    }
}
