<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel booking servis bengkel (integrasi dari modul web-bengkel)
        Schema::create('bengkel_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('telepon', 25);
            $table->string('cabang', 60);
            $table->string('layanan', 80);
            $table->date('tanggal');
            $table->string('waktu', 20);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bengkel_bookings');
    }
};
