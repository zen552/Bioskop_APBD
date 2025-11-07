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
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id('id_reservasi'); // [cite: 803]
            // Menghubungkan ke tabel 'users' (pengganti 'customer')
            $table->foreignId('user_id')->constrained('users', 'id'); // [cite: 808]
            $table->date('tanggal_reservasi'); // [cite: 813]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};