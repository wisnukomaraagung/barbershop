<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('tipe'); // pemasukan | pengeluaran
            $table->string('kategori');
            $table->text('keterangan')->nullable();
            $table->integer('jumlah'); // dalam Rupiah, integer
            $table->string('sumber')->default('manual'); // reservasi | manual
            // booking_id unik: satu reservasi hanya boleh satu entri pemasukan otomatis
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->unique('booking_id'); // mencegah duplikat per reservasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangans');
    }
};
