<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            // Cek apakah kolom ada sebelum drop
            if (Schema::hasColumn('guests', 'umur')) {
                $table->dropColumn('umur');
            }
            if (Schema::hasColumn('guests', 'jenis_kelamin')) {
                $table->dropColumn('jenis_kelamin');
            }
            if (Schema::hasColumn('guests', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('guests', 'nomor_whatsapp')) {
                $table->dropColumn('nomor_whatsapp');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->integer('umur')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('email')->nullable();
            $table->string('nomor_whatsapp')->nullable();
        });
    }
};
