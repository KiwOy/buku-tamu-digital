<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom baru di tabel events
        Schema::table('events', function (Blueprint $table) {
            // Cek apakah kolom user_id sudah ada
            if (!Schema::hasColumn('events', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            }
            
            // Cek apakah kolom client_id sudah ada
            if (!Schema::hasColumn('events', 'client_id')) {
                $table->foreignId('client_id')->nullable()->after('user_id')->constrained('users')->onDelete('cascade');
            }
        });

        // 2. Copy data dari admin_id ke user_id (jika ada admin_id)
        if (Schema::hasColumn('events', 'admin_id')) {
            DB::statement('UPDATE events SET user_id = admin_id WHERE user_id IS NULL');
        }

        // 3. Tambah kolom waktu_scan di tabel guests
        Schema::table('guests', function (Blueprint $table) {
            if (!Schema::hasColumn('guests', 'waktu_scan')) {
                $table->timestamp('waktu_scan')->nullable()->after('status_kehadiran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            if (Schema::hasColumn('events', 'client_id')) {
                $table->dropForeign(['client_id']);
                $table->dropColumn('client_id');
            }
        });

        Schema::table('guests', function (Blueprint $table) {
            if (Schema::hasColumn('guests', 'waktu_scan')) {
                $table->dropColumn('waktu_scan');
            }
        });
    }
};
