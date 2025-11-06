<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Insert admin user if not exists
        $exists = DB::table('users')->where('email', 'admin@ticketokay.com')->exists();
        
        if (!$exists) {
            DB::table('users')->insert([
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@ticketokay.com',
                'password' => Hash::make('admin123'), // Password: admin123
                'phone' => '+8801700000000',
                'user_type' => 'B2B',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@ticketokay.com');
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}

