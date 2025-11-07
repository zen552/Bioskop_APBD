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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id('id_jadwal'); // [cite: 425] (id() adalah BIGINT)
            $table->foreignId('id_film')->constrained('films', 'id_film'); // [cite: 434]
            $table->foreignId('id_studio')->constrained('studios', 'id_studio'); // [cite: 441]
            $table->date('tanggal_penayangan'); // [cite: 448]
            $table->time('jam_mulai'); // [cite: 451]
            $table->time('jam_selesai'); // [cite: 456]
            $table->decimal('harga', 10, 2); // [cite: 470, 472]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};