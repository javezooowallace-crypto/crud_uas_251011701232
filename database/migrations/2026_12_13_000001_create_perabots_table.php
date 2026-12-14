<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perabots', function (Blueprint $table) {
            $table->id('id_perabot');                    // ID Perabot
            $table->string('gambar')->nullable();        // Gambar
            $table->string('nama_perabot', 100);         // Nama Perabot
            $table->string('bahan', 100);                // Bahan
            $table->string('ukuran', 50);                // Ukuran
            $table->unsignedBigInteger('harga');         // Harga
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perabots');
    }
};
