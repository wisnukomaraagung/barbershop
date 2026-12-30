<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // jadwal_kapster: kapster_id, hari (0=Minggu..6=Sabtu), jam_mulai, jam_selesai, aktif
        Schema::create('jadwal_kapster', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kapster_id')->constrained('kapsters')->cascadeOnDelete();
            $table->tinyInteger('hari'); // 0=Minggu, 1=Senin, ..., 6=Sabtu
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->boolean('aktif')->default(true); // false = libur
            $table->timestamps();

            $table->unique(['kapster_id', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kapster');
    }
};
