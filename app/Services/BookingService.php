<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Kapster;
use App\Models\KapsterSchedule;
use App\Models\Keuangan;
use App\Models\Layanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(
        protected LoyaltyService $loyaltyService
    ) {}

    /**
     * Check if a kapster is available on date and time window.
     */
    public function isKapsterAvailable(int $kapsterId, string $date, string $startTime, string $endTime, ?int $ignoreBookingId = null): bool
    {
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = $carbonDate->dayOfWeek; // 0 = Sunday, 1 = Monday, ..., 6 = Saturday

        // Check working schedule
        $schedule = KapsterSchedule::query()
            ->where('kapster_id', $kapsterId)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (! $schedule || $schedule->is_off) {
            return false;
        }

        $schedStart = Carbon::parse($schedule->start_time)->format('H:i:s');
        $schedEnd = Carbon::parse($schedule->end_time)->format('H:i:s');
        $checkStart = Carbon::parse($startTime)->format('H:i:s');
        $checkEnd = Carbon::parse($endTime)->format('H:i:s');

        if ($checkStart < $schedStart || $checkEnd > $schedEnd) {
            return false;
        }

        // Check overlapping bookings
        $query = Booking::query()
            ->where('kapster_id', $kapsterId)
            ->where('booking_date', $date)
            ->whereIn('status', ['Menunggu Konfirmasi', 'Terkonfirmasi', 'Selesai'])
            ->where(function ($q) use ($checkStart, $checkEnd) {
                // Overlap: existing booking starts before our end, and ends after our start
                $q->where('booking_time', '<', $checkEnd)
                    ->where('end_time', '>', $checkStart);
            });

        if ($ignoreBookingId) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        return ! $query->exists();
    }

    /**
     * Find an available kapster for a time window, or return null if none available.
     */
    public function findAvailableKapster(string $date, string $startTime, string $endTime): ?Kapster
    {
        $activeKapsters = Kapster::query()->where('is_active', true)->get();

        foreach ($activeKapsters as $kapster) {
            if ($this->isKapsterAvailable($kapster->id, $date, $startTime, $endTime)) {
                return $kapster;
            }
        }

        return null;
    }

    /**
     * Generate available time slots for a given date, duration, and kapster choice.
     *
     * @return array<array{time: string, label: string, is_available: bool}>
     */
    public function getAvailableSlots(string $date, int $durationMinutes, ?int $kapsterId = null): array
    {
        $carbonDate = Carbon::parse($date);
        $today = Carbon::today();
        $isToday = $carbonDate->isToday();
        $currentTime = Carbon::now()->format('H:i:s');

        // Business hours: 09:00 to 20:30 (slots spaced every 30 mins)
        $slots = [];
        $slotStart = Carbon::parse('09:00:00');
        $closingTime = Carbon::parse('21:00:00');

        while ($slotStart->copy()->addMinutes($durationMinutes)->lte($closingTime)) {
            $timeStr = $slotStart->format('H:i:s');
            $endTimeStr = $slotStart->copy()->addMinutes($durationMinutes)->format('H:i:s');
            $label = $slotStart->format('H:i').' - '.$slotStart->copy()->addMinutes($durationMinutes)->format('H:i');

            // If today and time has passed, slot is not available
            if ($isToday && $timeStr <= $currentTime) {
                $slots[] = [
                    'time' => $slotStart->format('H:i'),
                    'label' => $label,
                    'is_available' => false,
                    'reason' => 'Waktu telah berlalu',
                ];
                $slotStart->addMinutes(30);

                continue;
            }

            $available = false;
            if ($kapsterId) {
                $available = $this->isKapsterAvailable($kapsterId, $date, $timeStr, $endTimeStr);
            } else {
                $available = ($this->findAvailableKapster($date, $timeStr, $endTimeStr) !== null);
            }

            $slots[] = [
                'time' => $slotStart->format('H:i'),
                'label' => $label,
                'is_available' => $available,
                'reason' => $available ? 'Tersedia' : 'Penuh / Libur',
            ];

            $slotStart->addMinutes(30);
        }

        return $slots;
    }

    /**
     * Create a booking with loyalty discount computation.
     */
    public function createBooking(Customer $customer, Layanan $layanan, string $date, string $startTime, ?int $kapsterId = null, ?string $notes = null): Booking
    {
        $duration = $layanan->duration_minutes;
        $endTime = Carbon::parse($startTime)->addMinutes($duration)->format('H:i:s');

        // Determine Kapster
        $assignedKapsterId = $kapsterId;
        if (! $assignedKapsterId) {
            $available = $this->findAvailableKapster($date, $startTime, $endTime);
            if (! $available) {
                throw new \InvalidArgumentException('Maaf, tidak ada kapster yang tersedia pada jam dan tanggal tersebut.');
            }
            $assignedKapsterId = $available->id;
        } else {
            if (! $this->isKapsterAvailable($assignedKapsterId, $date, $startTime, $endTime)) {
                throw new \InvalidArgumentException('Maaf, kapster yang dipilih tidak tersedia pada jadwal tersebut (bentrok / libur).');
            }
        }

        // Calculate Pricing & Loyalty Discount
        $discountInfo = $this->loyaltyService->calculateDiscount($customer, (float) $layanan->price);

        // Generate Booking Code
        $code = 'BOK-'.Carbon::parse($date)->format('Ymd').'-'.strtoupper(Str::random(4));

        return Booking::create([
            'booking_code' => $code,
            'customer_id' => $customer->id,
            'kapster_id' => $assignedKapsterId,
            'layanan_id' => $layanan->id,
            'booking_date' => $date,
            'booking_time' => Carbon::parse($startTime)->format('H:i:s'),
            'end_time' => $endTime,
            'original_price' => $layanan->price,
            'discount_amount' => $discountInfo['discount_amount'],
            'total_price' => $discountInfo['total_price'],
            'discount_applied' => $discountInfo['discount_applied'],
            'status' => 'Menunggu Konfirmasi',
            'notes' => $notes,
        ]);
    }

    /**
     * Complete a booking:
     * - Record income in Keuangan
     * - Increment customer visit count & check loyalty eligibility
     * - Reset loyalty counter if discount was applied
     */
    public function markAsCompleted(Booking $booking, int $adminUserId): void
    {
        if ($booking->status === 'Selesai') {
            return;
        }

        DB::transaction(function () use ($booking, $adminUserId) {
            // Update Booking status
            $booking->status = 'Selesai';
            $booking->save();

            // Record Keuangan (Income)
            Keuangan::create([
                'booking_id' => $booking->id,
                'type' => 'pemasukan',
                'category' => 'Booking Barbershop',
                'amount' => $booking->total_price,
                'transaction_date' => Carbon::today()->toDateString(),
                'description' => 'Pembayaran booking '.$booking->booking_code.' ('.$booking->layanan->name.')',
                'created_by' => $adminUserId,
            ]);

            // Update Customer Loyalty
            $customer = $booking->customer;
            $this->loyaltyService->recordCompletedBooking($customer, (bool) $booking->discount_applied);
        });
    }
}
