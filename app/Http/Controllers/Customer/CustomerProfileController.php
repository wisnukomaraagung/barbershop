<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerProfileController extends Controller
{
    public function edit(): View
    {
        $user = auth()->user();
        $customer = Customer::firstOrCreate(
            ['user_id' => $user->id],
            ['no_hp' => null, 'total_kunjungan' => 0, 'progres_kunjungan' => 0]
        );

        return view('customer.profile.edit', compact('user', 'customer'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $customer = Customer::firstOrCreate(['user_id' => $user->id]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $customer->no_hp = $data['no_hp'] ?? null;
        $customer->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
