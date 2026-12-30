<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Kode booking unik: EP-YYYYMMDD-XXXX
            $table->string('kode_booking', 20)->nullable()->after('id')->unique();
        });

        // Isi kode untuk booking lama yang belum punya kode
        foreach (DB::table('bookings')->whereNull('kode_booking')->get() as $booking) {
            $kode = 'EP-'.Carbon::parse($booking->tanggal)->format('Ymd').'-'.strtoupper(Str::random(4));

            // Pastikan unik terhadap baris lain yang sudah terisi
            while (DB::table('bookings')->where('kode_booking', $kode)->exists()) {
                $kode = 'EP-'.Carbon::parse($booking->tanggal)->format('Ymd').'-'.strtoupper(Str::random(4));
            }

            DB::table('bookings')->where('id', $booking->id)->update(['kode_booking' => $kode]);
        }
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['kode_booking']);
            $table->dropColumn('kode_booking');
        });
    }
};
