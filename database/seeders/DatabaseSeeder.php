<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\SuperAdmin;
use App\Models\Admin;
use App\Models\Client;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Seed Super Admin
        SuperAdmin::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@admin.com',
            'password' => Hash::make('password123'),
        ]);

        // ✅ Seed Admin (Event Organizer)
        Admin::create([
            'name' => 'Event Organizer',
            'email' => 'eo@admin.com',
            'password' => Hash::make('password123'),
            'company' => 'PT Event Keren',
            'is_active' => false, // ✅ TAMBAHKAN INI (default inactive)
        ]);

        Admin::create([
            'name' => 'Admin Kedua',
            'email' => 'admin2@admin.com',
            'password' => Hash::make('password123'),
            'company' => 'CV Acara Mantap',
            'is_active' => false, // ✅ TAMBAHKAN INI
        ]);

        // ✅ Seed Client
        Client::create([
            'name' => 'Client Pertama',
            'email' => 'client@admin.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'company' => 'PT Client Satu', // ✅ SEKARANG BISA PAKAI COMPANY
            'is_active' => true, // ✅ TAMBAHKAN INI
        ]);

        Client::create([
            'name' => 'Client Kedua',
            'email' => 'client2@admin.com',
            'password' => Hash::make('password123'),
            'phone' => '08987654321',
            'company' => 'CV Client Dua', // ✅ SEKARANG BISA PAKAI COMPANY
            'is_active' => true, // ✅ TAMBAHKAN INI
        ]);
    }
}
