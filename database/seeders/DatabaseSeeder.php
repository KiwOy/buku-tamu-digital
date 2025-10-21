<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Event;
use App\Models\Guest;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@bukutamu.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '081234567890',
            'company' => 'Buku Tamu Digital',
            'is_active' => true,
        ]);

        // 2. Event Organizer (EO)
        $eo1 = User::create([
            'name' => 'Wedding Organizer Pro',
            'email' => 'eo@wedding.com',
            'password' => Hash::make('password'),
            'role' => 'event_organizer',
            'phone' => '081234567891',
            'company' => 'WO Pro Wedding',
            'is_active' => true,
        ]);

        $eo2 = User::create([
            'name' => 'Event Manager Elite',
            'email' => 'eo@elite.com',
            'password' => Hash::make('password'),
            'role' => 'event_organizer',
            'phone' => '081234567892',
            'company' => 'Elite Event Management',
            'is_active' => true,
        ]);

        // 3. Client (Pemilik Acara)
        $client1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '081234567893',
            'company' => 'PT Maju Jaya',
            'is_active' => true,
        ]);

        $client2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '081234567894',
            'is_active' => true,
        ]);

        // 4. Buat Event
        $event1 = Event::create([
            'user_id' => $eo1->id, // Dibuat oleh EO
            'client_id' => $client1->id, // Milik Client
            'nama_event' => 'Pernikahan Budi & Ani',
            'tanggal' => now()->addDays(7),
            'waktu_mulai' => now()->addDays(7)->setTime(10, 0),
            'waktu_selesai' => now()->addDays(7)->setTime(14, 0),
            'lokasi' => 'Grand Ballroom Hotel Mulia',
            'deskripsi' => 'Acara pernikahan Budi & Ani',
            'status' => 'aktif',
        ]);

        $event2 = Event::create([
            'user_id' => $eo2->id,
            'client_id' => $client2->id,
            'nama_event' => 'Seminar Nasional IT 2025',
            'tanggal' => now()->addDays(14),
            'waktu_mulai' => now()->addDays(14)->setTime(9, 0),
            'waktu_selesai' => now()->addDays(14)->setTime(17, 0),
            'lokasi' => 'Auditorium Universitas Indonesia',
            'deskripsi' => 'Seminar teknologi informasi tingkat nasional',
            'status' => 'tidak_aktif',
        ]);

        // 5. Buat Guests untuk Event 1
        $guests = [
            ['nama' => 'Ahmad Fadli', 'email' => 'ahmad@example.com', 'nomor_kontak' => '081111111111'],
            ['nama' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'nomor_kontak' => '081222222222'],
            ['nama' => 'Rudi Hermawan', 'email' => 'rudi@example.com', 'nomor_kontak' => '081333333333'],
            ['nama' => 'Sari Indah', 'email' => 'sari@example.com', 'nomor_kontak' => '081444444444'],
            ['nama' => 'Bambang Suryanto', 'email' => 'bambang@example.com', 'nomor_kontak' => '081555555555'],
        ];

        foreach ($guests as $index => $guestData) {
            Guest::create([
                'event_id' => $event1->id,
                'nama' => $guestData['nama'],
                'email' => $guestData['email'],
                'nomor_kontak' => $guestData['nomor_kontak'],
                'qr_code' => 'QR' . strtoupper(uniqid()),
                'status' => $index < 2 ? 'hadir' : 'belum_hadir',
                'status_kehadiran' => $index < 2 ? 'hadir' : 'belum_hadir',
                'waktu_scan' => $index < 2 ? now()->subHours($index + 1) : null,
            ]);
        }

        // 6. Buat Guests untuk Event 2
        for ($i = 1; $i <= 3; $i++) {
            Guest::create([
                'event_id' => $event2->id,
                'nama' => 'Peserta ' . $i,
                'email' => 'peserta' . $i . '@example.com',
                'nomor_kontak' => '0815555555' . $i,
                'qr_code' => 'QR' . strtoupper(uniqid()),
                'status' => 'belum_hadir',
                'status_kehadiran' => 'belum_hadir',
            ]);
        }

        $this->command->info('✅ Seeding completed successfully!');
        $this->command->info('');
        $this->command->info('🔐 Login Credentials:');
        $this->command->info('Super Admin: superadmin@bukutamu.com / password');
        $this->command->info('EO 1: eo@wedding.com / password');
        $this->command->info('EO 2: eo@elite.com / password');
        $this->command->info('Client 1: budi@example.com / password');
        $this->command->info('Client 2: siti@example.com / password');
    }
}
