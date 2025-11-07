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
        Schema::create('tikets', function (Blueprint $table) {
            $table->id('id_tiket'); // [cite: 1025]
            $table->foreignId('id_reservasi')->constrained('reservasis', 'id_reservasi'); // [cite: 1034]
            $table->foreignId('id_jadwal')->constrained('jadwals', 'id_jadwal'); // [cite: 1043]
            $table->foreignId('id_kursi')->constrained('kursis', 'id_kursi'); // [cite: 1051]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};