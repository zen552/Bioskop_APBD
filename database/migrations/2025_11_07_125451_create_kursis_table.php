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
        Schema::create('kursis', function (Blueprint $table) {
            $table->id('id_kursi'); // [cite: 569]
            $table->foreignId('id_studio')->constrained('studios', 'id_studio'); // [cite: 577]
            $table->string('no_kursi', 10); // [cite: 586, 588]
            // Kolom 'status'  sengaja dihilangkan sesuai diskusi 
            // karena ketersediaan dihitung dari tabel 'tiket'.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kursis');
    }
};