<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah user admin sudah ada
        if (!User::where('email', 'admin@wastemanagement.id')->exists()) {
            User::create([
                'name' => 'Admin Waste Management',
                'email' => 'admin@wastemanagement.id',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('User admin berhasil dibuat!');
            $this->command->info('Email: admin@wastemanagement.id');
            $this->command->info('Password: password123');
        } else {
            $this->command->info('User admin sudah ada!');
        }
    }
}