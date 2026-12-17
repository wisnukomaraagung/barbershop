<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltySetting;

class LoyaltyService
{
    /**
     * Get active loyalty setting.
     */
    public function getSetting(): LoyaltySetting
    {
        return LoyaltySetting::current();
    }

    /**
     * Check discount details for a customer.
     *
     * @return array{is_eligible: bool, percentage: float, interval: int, current_visits: int, visits_needed: int, progress_percentage: float}
     */
    public function getCustomerLoyaltyStatus(Customer $customer): array
    {
        $setting = $this->getSetting();
        $interval = max(1, $setting->visit_interval);
        $percentage = (float) $setting->discount_percentage;
        $visits = $customer->visit_count;
        $isEligible = (bool) $customer->is_eligible_for_discount;

        $visitsNeeded = $isEligible ? 0 : ($interval - ($visits % $interval));
        $progress = $isEligible ? 100 : min(100, round((($visits % $interval) / $interval) * 100));

        return [
            'is_eligible' => $isEligible,
            'percentage' => $percentage,
            'interval' => $interval,
            'current_visits' => $visits,
            'visits_needed' => $visitsNeeded,
            'progress_percentage' => $progress,
        ];
    }

    /**
     * Calculate discount amount for a given price and customer.
     *
     * @return array{discount_amount: float, total_price: float, discount_applied: bool}
     */
    public function calculateDiscount(Customer $customer, float $originalPrice): array
    {
        $status = $this->getCustomerLoyaltyStatus($customer);

        if ($status['is_eligible']) {
            $discountAmount = round(($originalPrice * $status['percentage']) / 100, 2);
            $totalPrice = max(0, $originalPrice - $discountAmount);

            return [
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'discount_applied' => true,
            ];
        }

        return [
            'discount_amount' => 0.0,
            'total_price' => $originalPrice,
            'discount_applied' => false,
        ];
    }

    /**
     * Process loyalty after a booking is marked as 'Selesai'.
     *
     * Logic:
     * - If discount was applied on this booking:
     *   Reset counter visit_count = 0 and is_eligible_for_discount = false.
     * - If discount was NOT applied:
     *   visit_count += 1
     *   If visit_count reaches or exceeds a multiple of visit_interval:
     *   set is_eligible_for_discount = true.
     */
    public function recordCompletedBooking(Customer $customer, bool $discountWasApplied): void
    {
        $setting = $this->getSetting();
        $interval = max(1, $setting->visit_interval);

        if ($discountWasApplied) {
            // Setelah diskon terpakai pada satu booking, counter kunjungan customer direset ke 0
            $customer->visit_count = 0;
            $customer->is_eligible_for_discount = false;
        } else {
            // Tambah counter kunjungan customer sebanyak 1
            $customer->visit_count += 1;

            // Jika counter kunjungan mencapai kelipatan yang ditentukan admin, set status eligible diskon
            if ($customer->visit_count >= $interval && ($customer->visit_count % $interval === 0)) {
                $customer->is_eligible_for_discount = true;
            }
        }

        $customer->save();
    }
}
