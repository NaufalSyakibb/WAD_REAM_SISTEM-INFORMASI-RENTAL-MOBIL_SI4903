<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bengkels', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bengkel', 120);
            $table->text('lokasi');
            $table->string('kontak', 30);
            $table->string('jenis_layanan', 120);
            $table->string('status_mitra', 20)->default('Aktif'); // Aktif, Nonaktif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bengkels');
    }
};
