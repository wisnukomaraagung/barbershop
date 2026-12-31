<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\LoyaltySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $setting = LoyaltySetting::getSetting();

        $query = Customer::with('user')
            ->withCount(['bookings as jumlah_selesai' => fn ($q) => $q->where('status', 'selesai')])
            ->withExists([
                'bookings as has_active_discounted_booking' => fn ($q) => $q
                    ->whereIn('status', ['menunggu_konfirmasi', 'terkonfirmasi'])
                    ->where('pakai_diskon', true),
            ])
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $cari = strtolower(trim($request->search));
            $query->where(function ($q) use ($cari) {
                $q->whereRaw('lower(coalesce(no_hp, \'\')) like ?', ["%{$cari}%"])
                    ->orWhereHas('user', fn ($sub) => $sub
                        ->whereRaw('lower(name) like ?', ["%{$cari}%"])
                        ->orWhereRaw('lower(email) like ?', ["%{$cari}%"])
                    );
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers', 'setting'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['user', 'bookings' => fn ($q) => $q
            ->with(['kapster', 'layanan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai'),
        ]);

        $setting = LoyaltySetting::getSetting();

        return view('admin.customers.show', compact('customer', 'setting'));
    }

    public function updateLoyaltySettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kelipatan_kunjungan' => ['required', 'integer', 'min:1', 'max:100'],
            'persen_diskon' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $setting = LoyaltySetting::getSetting();
        $setting->update($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Aturan program loyalitas berhasil diperbarui.');
    }

    public function claimLoyaltyReward(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'milestone' => ['required', 'integer', 'in:3,6,8'],
        ]);

        $milestone = (int) $data['milestone'];

        try {
            DB::transaction(function () use ($customer, $milestone) {
                $lockedCustomer = Customer::lockForUpdate()->findOrFail($customer->id);
                $stamps = (int) $lockedCustomer->loyalty_stamps;
                $claimed = $lockedCustomer->loyalty_claimed_milestones ?? [];

                if ($stamps < $milestone) {
                    throw new \RuntimeException('Jumlah cap belum mencapai hadiah ini.');
                }

                if (in_array($milestone, $claimed, true)) {
                    throw new \RuntimeException('Hadiah ini sudah diklaim.');
                }

                $claimed[] = $milestone;

                if ($milestone === 8) {
                    $lockedCustomer->loyalty_stamps = 0;
                    $lockedCustomer->loyalty_claimed_milestones = [];
                } else {
                    $lockedCustomer->loyalty_claimed_milestones = array_values(array_unique($claimed));
                }

                $lockedCustomer->save();
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Hadiah loyalitas cap ke-'.$milestone.' berhasil diklaim.');
    }
}
