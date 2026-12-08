<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
<<<<<<< HEAD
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

=======
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('armadas', function (Blueprint $table) {
        $table->id();
        $table->string('unit', 100);
        $table->string('gambar');
        $table->string('plat', 15)->unique();
        $table->string('merk', 30);
        $table->string('tipe', 20);
        $table->year('tahun');
        $table->string('transmisi', 20);
        $table->unsignedInteger('harga')->default(0);
        $table->enum('status', ['Tersedia', 'Disewa'])->default('Tersedia');
        $table->text('catatan');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    public function down(): void
    {
        Schema::dropIfExists('armadas');
    }
};
