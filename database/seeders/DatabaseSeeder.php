<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Channel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Kirim Akun Admin untuk Login
        User::updateOrCreate(
            ['email' => 'admin@momiasi.com'], // Email untuk login
            [
                'name' => 'Admin Momiasi',
                'password' => Hash::make('admin123'), // Password untuk login
            ]
        );

        // 2. Kirim Data Master Platform (Shopee & TikTok)
        Channel::updateOrCreate(['name' => 'Shopee']);
        Channel::updateOrCreate(['name' => 'TikTok']);
    }
}