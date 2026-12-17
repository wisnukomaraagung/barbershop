<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\LoyaltySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::with('user')
            ->withCount(['bookings as completed_bookings_count' => function ($q) {
                $q->where('status', 'Selesai');
            }])
            ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'ilike', "%{$search}%")
                    ->orWhereHas('user', function ($sub) use ($search) {
                        $sub->where('name', 'ilike', "%{$search}%")
                            ->orWhere('email', 'ilike', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'eligible') {
                $query->where('is_eligible_for_discount', true);
            } elseif ($request->status === 'not_eligible') {
                $query->where('is_eligible_for_discount', false);
            }
        }

        $customers = $query->paginate(15)->withQueryString();
        $loyaltySetting = LoyaltySetting::current();

        return view('admin.customers.index', compact('customers', 'loyaltySetting'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['user', 'bookings' => function ($q) {
            $q->with(['kapster', 'layanan'])->orderBy('booking_date', 'desc')->orderBy('booking_time', 'desc');
        }]);

        $loyaltySetting = LoyaltySetting::current();

        return view('admin.customers.show', compact('customer', 'loyaltySetting'));
    }

    public function updateLoyaltySettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visit_interval' => ['required', 'integer', 'min:1', 'max:100'],
            'discount_percentage' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $setting = LoyaltySetting::current();
        $setting->update($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Aturan program loyalty berhasil diperbarui.');
    }
}
