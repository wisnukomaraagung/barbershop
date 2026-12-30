<?php

namespace Database\Seeders;

use App\Models\LoyaltySetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('ADMIN_PASSWORD');

        if (app()->environment('production') && blank($adminPassword)) {
            throw new \RuntimeException('ADMIN_PASSWORD wajib diisi sebelum menjalankan seeder di production.');
        }

        // ── 1. ROLES ──────────────────────────────────────────────────────────
        $roleAdmin = Role::firstOrCreate(['name' => 'admin',    'guard_name' => 'web']);
        $rolePelanggan = Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);

        // ── 2. ADMIN (email & password dari .env) ─────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@edoparas.com')],
            [
                'name' => env('ADMIN_NAME', 'Admin Edo Paras'),
                'password' => Hash::make($adminPassword ?: 'change-this-local-password'),
            ]
        );
        $admin->syncRoles([$roleAdmin]);

        // ── 3. LOYALTY SETTINGS DEFAULT ───────────────────────────────────────
        LoyaltySetting::firstOrCreate([], [
            'kelipatan_kunjungan' => 5,
            'persen_diskon' => 20,
        ]);

        // ── 4. KATALOG LAYANAN DAN KAPSTER ──────────────────────────────────
        $this->call(BarbershopCatalogSeeder::class);
    }
}
