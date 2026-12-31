<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Informasi Barbershop Edo Paras
    |--------------------------------------------------------------------------
    | Ubah nilai di bawah sesuai data barbershop yang sebenarnya.
    */

    'nama' => 'Barbershop Edo Paras',
    'tagline' => 'Potongan Terbaik, Tampil Percaya Diri',
    'alamat' => 'Jl. Teratai Raya Kav Liga Bumi No.122 F, Rancaekek Wetan, Kec. Rancaekek, Kabupaten Bandung, Jawa Barat 40394',
    'jam_buka' => 'Senin – Sabtu: 10:00 – 21:00 WIB',
    'maps_url' => env('BARBERSHOP_MAPS_URL', 'https://share.google/WHqVLAxGByP6Vo9VO'),

    /*
     * Ganti 62XXXXXXXXXX dengan nomor WhatsApp tanpa tanda + (contoh: 6281234567890)
     */
    'whatsapp' => env('BARBERSHOP_WHATSAPP', '62XXXXXXXXXX'),

    /*
     * Username Instagram barbershop tanpa simbol @
     */
    'instagram' => ltrim((string) env('BARBERSHOP_INSTAGRAM', 'edpa.barber'), '@'),

    /*
     * URL embed Google Maps:
     * Buka maps.google.com → cari lokasi → Share → Embed a map → salin URL src iframe
     */
    'maps_embed' => env(
        'BARBERSHOP_MAPS_EMBED',
        'https://www.google.com/maps?q=Edpa+barberhouse,+Jl.+Teratai+Raya+Kav+Liga+Bumi+No.122+F,+Rancaekek+Wetan,+Kec.+Rancaekek,+Kabupaten+Bandung,+Jawa+Barat+40394&output=embed'
    ),

    /*
     * Diskon loyalitas default – bisa diatur melalui halaman admin
     */
    'loyalty_default_interval' => 5,
    'loyalty_default_persen' => 20,
];
