<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            // Jika kolom nomor_wa masih ada, rename ke nomor_kontak
            if (Schema::hasColumn('guests', 'nomor_wa')) {
                $table->renameColumn('nomor_wa', 'nomor_kontak');
            }
            // Jika tidak ada, buat kolom baru
            elseif (!Schema::hasColumn('guests', 'nomor_kontak')) {
                $table->string('nomor_kontak')->nullable()->after('nama');
            }
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            if (Schema::hasColumn('guests', 'nomor_kontak')) {
                $table->renameColumn('nomor_kontak', 'nomor_wa');
            }
        });
    }
};
