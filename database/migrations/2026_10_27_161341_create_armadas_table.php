<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armadas', function (Blueprint $table) {
            $table->id();
            $table->string('unit', 100);
            $table->string('gambar')->default('mobil2.png');
            $table->string('plat', 15)->unique();
            $table->string('merk', 30);
            $table->string('tipe', 20);
            $table->unsignedSmallInteger('tahun');
            $table->string('transmisi', 20);
            $table->unsignedInteger('harga')->default(0);
            $table->enum('status', ['Tersedia', 'Disewa'])->default('Tersedia');
            $table->text('catatan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armadas');
    }
};
