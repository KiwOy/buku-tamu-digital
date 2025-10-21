<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained()->onDelete('cascade');
            $table->string('nama_event');
            $table->text('deskripsi')->nullable();
            $table->string('lokasi');
            $table->datetime('waktu_mulai');  // Ubah ke datetime
            $table->datetime('waktu_selesai')->nullable();  // Ubah ke datetime
            $table->enum('status', ['aktif', 'selesai', 'draft'])->default('draft');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('events');
    }
};
