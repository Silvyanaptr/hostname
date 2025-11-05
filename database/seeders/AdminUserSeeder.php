<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus user lama jika ada untuk memastikan user baru selalu dibuat
        DB::table('users')->where('email', 'admin@hostname.test')->delete(); 

        DB::table('users')->insert([
            'name' => 'Admin Utama',
            'email' => 'admin@hostname.test',
            // Password: password
            'password' => Hash::make('password'), 
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $this->command->info('Admin user created successfully! (Email: admin@hostname.test, Password: password)');
    }
}