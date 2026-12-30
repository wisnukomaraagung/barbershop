<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidationValidator;
use Illuminate\View\View;

class KapsterController extends Controller
{
    public function index(): View
    {
        $kapsters = Kapster::with(['jadwalKapster' => fn ($q) => $q->orderBy('hari')])
            ->withCount('bookings')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.kapsters.index', compact('kapsters'));
    }

    public function create(): View
    {
        return view('admin.kapsters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesialisasi' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kapsters', 'public');
        }

        $kapster = Kapster::create($data);

        // Buat jadwal default semua hari (Senin–Sabtu aktif, Minggu libur)
        for ($hari = 0; $hari <= 6; $hari++) {
            JadwalKapster::create([
                'kapster_id' => $kapster->id,
                'hari' => $hari,
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '21:00:00',
                'aktif' => $hari !== 0,
            ]);
        }

        return redirect()->route('admin.kapsters.index')
            ->with('success', 'Kapster berhasil ditambahkan beserta jadwal default.');
    }

    public function edit(Kapster $kapster): View
    {
        return view('admin.kapsters.edit', compact('kapster'));
    }

    public function update(Request $request, Kapster $kapster): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesialisasi' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('foto')) {
            if ($kapster->foto && Storage::disk('public')->exists($kapster->foto)) {
                Storage::disk('public')->delete($kapster->foto);
            }
            $data['foto'] = $request->file('foto')->store('kapsters', 'public');
        }

        $kapster->update($data);

        return redirect()->route('admin.kapsters.index')
            ->with('success', 'Data kapster berhasil diperbarui.');
    }

    public function destroy(Kapster $kapster): RedirectResponse
    {
        if ($kapster->bookings()->exists()) {
            $kapster->update(['aktif' => false]);

            return redirect()->route('admin.kapsters.index')
                ->with('success', 'Kapster memiliki riwayat booking; status diubah menjadi Non-Aktif.');
        }

        if ($kapster->foto && Storage::disk('public')->exists($kapster->foto)) {
            Storage::disk('public')->delete($kapster->foto);
        }

        $kapster->delete();

        return redirect()->route('admin.kapsters.index')
            ->with('success', 'Data kapster berhasil dihapus.');
    }

    public function editSchedule(Kapster $kapster): View
    {
        // Pastikan semua 7 hari ada
        for ($hari = 0; $hari <= 6; $hari++) {
            JadwalKapster::firstOrCreate(
                ['kapster_id' => $kapster->id, 'hari' => $hari],
                ['jam_mulai' => '10:00:00', 'jam_selesai' => '21:00:00', 'aktif' => $hari !== 0]
            );
        }

        $jadwals = $kapster->jadwalKapster()->orderBy('hari')->get();

        return view('admin.kapsters.schedule', compact('kapster', 'jadwals'));
    }

    public function updateSchedule(Request $request, Kapster $kapster): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'jadwal' => ['required', 'array'],
            'jadwal.*.jam_mulai' => ['required', 'date_format:H:i'],
            'jadwal.*.jam_selesai' => ['required', 'date_format:H:i'],
            'jadwal.*.aktif' => ['nullable', 'boolean'],
        ]);

        $validator->after(function (ValidationValidator $validator) use ($request): void {
            foreach ((array) $request->input('jadwal') as $jadwalId => $row) {
                if (! isset($row['jam_mulai'], $row['jam_selesai'])) {
                    continue;
                }

                if ($row['jam_selesai'] <= $row['jam_mulai']) {
                    $validator->errors()->add(
                        'jadwal.'.$jadwalId.'.jam_selesai',
                        'Jam selesai harus lebih besar dari jam mulai.'
                    );
                }
            }
        });

        $validated = $validator->validate();

        DB::transaction(function () use ($validated, $kapster): void {
            foreach ($validated['jadwal'] as $jadwalId => $row) {
                $aktif = ! empty($row['aktif']);
                JadwalKapster::where('id', $jadwalId)
                    ->where('kapster_id', $kapster->id)
                    ->update([
                        'jam_mulai' => $row['jam_mulai'],
                        'jam_selesai' => $row['jam_selesai'],
                        'aktif' => $aktif,
                    ]);
            }
        });

        return redirect()->route('admin.kapsters.index')
            ->with('success', "Jadwal kerja {$kapster->nama} berhasil diperbarui.");
    }
}
