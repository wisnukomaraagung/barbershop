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
        $layanans = Layanan::withCount('bookings')->orderBy('id')->paginate(15);

        return view('admin.layanans.index', compact('layanans'));
    }

    public function create(): View
    {
        return view('admin.layanans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:480'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif');
        Layanan::create($data);

        return redirect()->route('admin.layanans.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('admin.layanans.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:480'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif');
        $layanan->update($data);

        return redirect()->route('admin.layanans.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function toggleAktif(Layanan $layanan): RedirectResponse
    {
        $layanan->update(['aktif' => ! $layanan->aktif]);

        $label = $layanan->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.layanans.index')
            ->with('success', "Layanan \"{$layanan->nama}\" berhasil {$label}.");
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        if ($layanan->bookings()->exists()) {
            $layanan->update(['aktif' => false]);

            return redirect()->route('admin.layanans.index')
                ->with('success', 'Layanan memiliki riwayat booking; status diubah menjadi Non-Aktif.');
        }

        $layanan->delete();

        return redirect()->route('admin.layanans.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
