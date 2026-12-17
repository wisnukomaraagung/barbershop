<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Kapster;
use App\Models\KapsterSchedule;
use App\Models\Keuangan;
use App\Models\Layanan;
use App\Models\LoyaltySetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // 2. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@barbershop.com'],
            [
                'name' => 'Owner Barbershop',
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles([$adminRole]);

        // 3. Customer Users
        $customerUser1 = User::firstOrCreate(
            ['email' => 'customer@barbershop.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
            ]
        );
        $customerUser1->syncRoles([$customerRole]);

        $customer1 = Customer::firstOrCreate(
            ['user_id' => $customerUser1->id],
            [
                'phone' => '081234567890',
                'visit_count' => 4,
                'is_eligible_for_discount' => false,
            ]
        );

        $customerUser2 = User::firstOrCreate(
            ['email' => 'vip@barbershop.com'],
            [
                'name' => 'Ahmad Dani',
                'password' => Hash::make('password'),
            ]
        );
        $customerUser2->syncRoles([$customerRole]);

        $customer2 = Customer::firstOrCreate(
            ['user_id' => $customerUser2->id],
            [
                'phone' => '081987654321',
                'visit_count' => 5,
                'is_eligible_for_discount' => true,
            ]
        );

        // 4. Loyalty Settings
        LoyaltySetting::firstOrCreate(
            ['id' => 1],
            [
                'visit_interval' => 5,
                'discount_percentage' => 20.00,
                'is_active' => true,
            ]
        );

        // 5. Kapsters
        $kapstersData = [
            [
                'name' => 'Rian Pratama',
                'specialization' => 'Fade Master, Pompadour, Beard Sculpting',
                'photo' => null,
            ],
            [
                'name' => 'Doni Saputra',
                'specialization' => 'Classic Cuts, Undercut, Hot Towel Shave',
                'photo' => null,
            ],
            [
                'name' => 'Bayu Wicaksono',
                'specialization' => 'Modern Textures, Hair Coloring, Kids Styling',
                'photo' => null,
            ],
        ];

        $kapsters = [];
        foreach ($kapstersData as $kd) {
            $kapster = Kapster::firstOrCreate(
                ['name' => $kd['name']],
                [
                    'specialization' => $kd['specialization'],
                    'photo' => $kd['photo'],
                    'is_active' => true,
                ]
            );
            $kapsters[] = $kapster;

            // Generate schedule for all 7 days (0 to 6)
            for ($day = 0; $day <= 6; $day++) {
                KapsterSchedule::firstOrCreate(
                    [
                        'kapster_id' => $kapster->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'start_time' => '09:00:00',
                        'end_time' => '21:00:00',
                        // Off day example: Bayu off Monday (1), Doni off Tuesday (2)
                        'is_off' => ($kd['name'] === 'Bayu Wicaksono' && $day === 1) || ($kd['name'] === 'Doni Saputra' && $day === 2),
                    ]
                );
            }
        }

        // 6. Layanans
        $layananList = [
            [
                'name' => 'Gentleman Haircut',
                'description' => 'Potong rambut rapi berkelas, cuci rambut dengan shampo premium, pijat kepala ringan, dan styling pomade.',
                'price' => 50000,
                'duration_minutes' => 45,
            ],
            [
                'name' => 'Beard Trim & Hot Towel Shave',
                'description' => 'Rapikan janggut dan kumis dengan razor tajam higienis disertai relaksasi handuk hangat.',
                'price' => 35000,
                'duration_minutes' => 30,
            ],
            [
                'name' => 'Haircut + Beard Combo',
                'description' => 'Paket komplit potong rambut dan cukur janggut dengan sensasi segar dan styling maksimal.',
                'price' => 75000,
                'duration_minutes' => 60,
            ],
            [
                'name' => 'Kids Haircut',
                'description' => 'Potong rambut khusus anak-anak dengan pendekatan sabar, ramah, dan hasil modis.',
                'price' => 40000,
                'duration_minutes' => 30,
            ],
            [
                'name' => 'Hair Coloring / Highlight',
                'description' => 'Pewarnaan rambut trendi atau bleaching dengan produk cat berkualitas tidak merusak rambut.',
                'price' => 150000,
                'duration_minutes' => 90,
            ],
            [
                'name' => 'Hair Spa & Scalp Treatment',
                'description' => 'Perawatan intensif kulit kepala dan rambut, menghilangkan ketombe, dan pijat relaksasi pundak.',
                'price' => 65000,
                'duration_minutes' => 45,
            ],
        ];

        $layanans = [];
        foreach ($layananList as $item) {
            $layanans[] = Layanan::firstOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'duration_minutes' => $item['duration_minutes'],
                    'is_active' => true,
                ]
            );
        }

        // 7. Seed Sample Bookings
        $today = Carbon::today();

        // Booking 1: Selesai (kemarin)
        $booking1 = Booking::firstOrCreate(
            ['booking_code' => 'BOK-'.$today->copy()->subDay()->format('Ymd').'-001'],
            [
                'customer_id' => $customer1->id,
                'kapster_id' => $kapsters[0]->id,
                'layanan_id' => $layanans[0]->id,
                'booking_date' => $today->copy()->subDay()->toDateString(),
                'booking_time' => '10:00:00',
                'end_time' => '10:45:00',
                'original_price' => 50000,
                'discount_amount' => 0,
                'total_price' => 50000,
                'discount_applied' => false,
                'status' => 'Selesai',
                'notes' => 'Potong undercut rapi.',
            ]
        );

        Keuangan::firstOrCreate(
            ['booking_id' => $booking1->id],
            [
                'type' => 'pemasukan',
                'category' => 'Booking Barbershop',
                'amount' => 50000,
                'transaction_date' => $today->copy()->subDay()->toDateString(),
                'description' => 'Pembayaran booking '.$booking1->booking_code.' ('.$layanans[0]->name.')',
                'created_by' => $admin->id,
            ]
        );

        // Booking 2: Hari ini - Menunggu Konfirmasi
        Booking::firstOrCreate(
            ['booking_code' => 'BOK-'.$today->format('Ymd').'-002'],
            [
                'customer_id' => $customer1->id,
                'kapster_id' => $kapsters[1]->id,
                'layanan_id' => $layanans[2]->id,
                'booking_date' => $today->toDateString(),
                'booking_time' => '14:00:00',
                'end_time' => '15:00:00',
                'original_price' => 75000,
                'discount_amount' => 0,
                'total_price' => 75000,
                'discount_applied' => false,
                'status' => 'Menunggu Konfirmasi',
                'notes' => 'Mohon dikonfirmasi ya.',
            ]
        );

        // Booking 3: Hari ini - Terkonfirmasi (dengan diskon loyalty dari VIP customer)
        Booking::firstOrCreate(
            ['booking_code' => 'BOK-'.$today->format('Ymd').'-003'],
            [
                'customer_id' => $customer2->id,
                'kapster_id' => $kapsters[0]->id,
                'layanan_id' => $layanans[4]->id,
                'booking_date' => $today->toDateString(),
                'booking_time' => '16:00:00',
                'end_time' => '17:30:00',
                'original_price' => 150000,
                'discount_amount' => 30000,
                'total_price' => 120000,
                'discount_applied' => true,
                'status' => 'Terkonfirmasi',
                'notes' => 'Diskon loyalty 20% otomatis diaplikasikan.',
            ]
        );

        // Additional Keuangan: Operational expenses
        Keuangan::firstOrCreate(
            ['description' => 'Beli Pomade & Blade Supply Bulanan'],
            [
                'booking_id' => null,
                'type' => 'pengeluaran',
                'category' => 'Beli Alat',
                'amount' => 450000,
                'transaction_date' => $today->copy()->subDays(3)->toDateString(),
                'created_by' => $admin->id,
            ]
        );

        Keuangan::firstOrCreate(
            ['description' => 'Bayar Listrik & Internet Barbershop'],
            [
                'booking_id' => null,
                'type' => 'pengeluaran',
                'category' => 'Operasional',
                'amount' => 350000,
                'transaction_date' => $today->copy()->subDays(5)->toDateString(),
                'created_by' => $admin->id,
            ]
        );
    }
}
