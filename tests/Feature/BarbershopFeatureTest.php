<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Kapster;
use App\Models\Keuangan;
use App\Models\Layanan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BarbershopFeatureTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Database is already seeded
    }

    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('VINTAGE BLADE');
        $response->assertSee('Layanan Unggulan Kami');
    }

    public function test_pricelist_page_can_be_rendered(): void
    {
        $response = $this->get('/layanan-harga');
        $response->assertStatus(200);
        $response->assertSee('Layanan & Harga');
    }

    public function test_slots_availability_check(): void
    {
        $customerUser = User::where('email', 'customer@barbershop.com')->first();
        $layanan = Layanan::first();
        $date = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($customerUser)->postJson(route('customer.booking.slots'), [
            'date' => $date,
            'layanan_id' => $layanan->id,
            'kapster_id' => null,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'slots' => [
                '*' => ['time', 'label', 'is_available', 'reason'],
            ],
        ]);
    }

    public function test_customer_can_create_booking(): void
    {
        $customerUser = User::where('email', 'customer@barbershop.com')->first();
        $layanan = Layanan::first();
        $kapster = Kapster::first();
        $date = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($customerUser)->post(route('customer.booking.store'), [
            'layanan_id' => $layanan->id,
            'kapster_id' => $kapster->id,
            'booking_date' => $date,
            'booking_time' => '11:00',
            'notes' => 'Potongan rapi fade test.',
        ]);

        $response->assertRedirect(route('customer.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'customer_id' => $customerUser->customer->id,
            'layanan_id' => $layanan->id,
            'status' => 'Menunggu Konfirmasi',
        ]);
    }

    public function test_eligible_customer_receives_automatic_loyalty_discount(): void
    {
        $vipUser = User::where('email', 'vip@barbershop.com')->first();
        $vipUser->customer->update([
            'is_eligible_for_discount' => true,
            'visit_count' => 5,
        ]);

        $layanan = Layanan::where('price', 50000)->first();
        $date = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($vipUser)->post(route('customer.booking.store'), [
            'layanan_id' => $layanan->id,
            'kapster_id' => null,
            'booking_date' => $date,
            'booking_time' => '13:00',
        ]);

        $response->assertRedirect(route('customer.bookings.index'));

        $booking = Booking::where('customer_id', $vipUser->customer->id)
            ->orderBy('id', 'desc')
            ->first();

        $this->assertTrue((bool) $booking->discount_applied);
        $this->assertEquals(10000, (float) $booking->discount_amount); // 20% of 50.000 = 10.000
        $this->assertEquals(40000, (float) $booking->total_price);
    }

    public function test_admin_can_mark_booking_completed_and_triggers_cash_and_loyalty(): void
    {
        $admin = User::where('email', 'admin@barbershop.com')->first();
        $customerUser = User::where('email', 'customer@barbershop.com')->first();
        $customer = $customerUser->customer;
        $initialVisits = $customer->visit_count; // e.g. 4

        $layanan = Layanan::first();
        $date = Carbon::today()->toDateString();

        // Create booking
        $booking = Booking::create([
            'booking_code' => 'BOK-TEST-COMPL-001',
            'customer_id' => $customer->id,
            'kapster_id' => Kapster::first()->id,
            'layanan_id' => $layanan->id,
            'booking_date' => $date,
            'booking_time' => '10:00:00',
            'end_time' => '10:45:00',
            'original_price' => $layanan->price,
            'discount_amount' => 0,
            'total_price' => $layanan->price,
            'discount_applied' => false,
            'status' => 'Terkonfirmasi',
        ]);

        // Admin updates status to Selesai
        $response = $this->actingAs($admin)->patch(route('admin.bookings.status', $booking), [
            'status' => 'Selesai',
        ]);

        $response->assertSessionHas('success');

        // Verify booking status
        $booking->refresh();
        $this->assertEquals('Selesai', $booking->status);

        // Verify Keuangan recorded
        $this->assertDatabaseHas('keuangans', [
            'booking_id' => $booking->id,
            'type' => 'pemasukan',
            'amount' => $booking->total_price,
        ]);

        // Verify Customer visits incremented
        $customer->refresh();
        $this->assertEquals($initialVisits + 1, $customer->visit_count);

        // If visit reaches multiple of 5 (e.g. 4 + 1 = 5), customer becomes eligible for discount
        if ($customer->visit_count >= 5) {
            $this->assertTrue((bool) $customer->is_eligible_for_discount);
        }
    }

    public function test_admin_can_export_financial_pdf(): void
    {
        $admin = User::where('email', 'admin@barbershop.com')->first();

        $response = $this->actingAs($admin)->get(route('admin.keuangan.pdf'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }
}
