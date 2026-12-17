<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        $layanans = Layanan::withCount('bookings')
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('admin.layanans.index', compact('layanans'));
    }

    public function create(): View
    {
        return view('admin.layanans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Layanan::create($validated);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('admin.layanans.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $layanan->update($validated);

        return redirect()->route('admin.layanans.index')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        if ($layanan->bookings()->exists()) {
            // Soft deactivate rather than hard delete if it has bookings
            $layanan->update(['is_active' => false]);

            return redirect()->route('admin.layanans.index')->with('success', 'Layanan memiliki riwayat booking, status diubah menjadi Non-Aktif.');
        }

        $layanan->delete();

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
