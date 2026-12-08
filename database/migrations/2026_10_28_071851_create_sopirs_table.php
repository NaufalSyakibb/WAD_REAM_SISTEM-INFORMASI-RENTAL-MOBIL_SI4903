<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sopirs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_sim');
            $table->string('kontak');
            $table->string('status_sopir')->default('Aktif');
            $table->string('status_tugas')->default('Tersedia');
            $table->string('bisa_ambil_order')->default('Ya');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sopirs');
    }
};
