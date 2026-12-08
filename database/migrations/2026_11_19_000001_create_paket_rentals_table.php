<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_rentals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket', 100);
            $table->string('kategori', 30); // Lepas Kunci, All-in, Luar Kota
            $table->integer('durasi_jam');
            $table->integer('biaya_tambahan')->default(0);
            $table->text('ketentuan');
            $table->string('status', 20)->default('Aktif'); // Aktif, Nonaktif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_rentals');
    }
};
