<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@smkn1tering.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
        
        // Create content editor user
        User::create([
            'name' => 'Editor Konten',
            'email' => 'editor@smkn1tering.com',
            'password' => Hash::make('editor123'),
            'email_verified_at' => now(),
        ]);
        
        // Create test users using factory
        User::factory()->count(18)->create();
    }
}
