<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('kapster_id')->constrained('kapsters')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            // Status: menunggu_konfirmasi | terkonfirmasi | selesai | dibatalkan
            $table->string('status')->default('menunggu_konfirmasi');
            // Harga
            $table->integer('harga_awal');
            $table->boolean('pakai_diskon')->default(false);
            $table->decimal('diskon_persen', 5, 2)->default(0);
            $table->integer('diskon_nominal')->default(0);
            $table->integer('harga_akhir');
            // Timestamps status
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamp('dibatalkan_at')->nullable();
            $table->timestamps();

            // Index untuk performa cek bentrok
            $table->index(['kapster_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
