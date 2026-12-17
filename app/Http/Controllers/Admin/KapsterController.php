<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kapster;
use App\Models\KapsterSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KapsterController extends Controller
{
    public function index(): View
    {
        $kapsters = Kapster::with(['schedules' => function ($q) {
            $q->orderBy('day_of_week', 'asc');
        }])
            ->withCount('bookings')
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('admin.kapsters.index', compact('kapsters'));
    }

    public function create(): View
    {
        return view('admin.kapsters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('kapsters', 'public');
            $validated['photo'] = $path;
        }

        $kapster = Kapster::create($validated);

        // Generate standard schedules for 7 days
        for ($day = 0; $day <= 6; $day++) {
            KapsterSchedule::create([
                'kapster_id' => $kapster->id,
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '21:00:00',
                'is_off' => false,
            ]);
        }

        return redirect()->route('admin.kapsters.index')->with('success', 'Kapster berhasil ditambahkan bersama jadwal standar.');
    }

    public function edit(Kapster $kapster): View
    {
        return view('admin.kapsters.edit', compact('kapster'));
    }

    public function update(Request $request, Kapster $kapster): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            if ($kapster->photo && Storage::disk('public')->exists($kapster->photo)) {
                Storage::disk('public')->delete($kapster->photo);
            }
            $path = $request->file('photo')->store('kapsters', 'public');
            $validated['photo'] = $path;
        }

        $kapster->update($validated);

        return redirect()->route('admin.kapsters.index')->with('success', 'Data kapster berhasil diperbarui.');
    }

    public function destroy(Kapster $kapster): RedirectResponse
    {
        if ($kapster->bookings()->exists()) {
            $kapster->update(['is_active' => false]);

            return redirect()->route('admin.kapsters.index')->with('success', 'Kapster memiliki riwayat booking, status diubah menjadi Non-Aktif.');
        }

        if ($kapster->photo && Storage::disk('public')->exists($kapster->photo)) {
            Storage::disk('public')->delete($kapster->photo);
        }

        $kapster->delete();

        return redirect()->route('admin.kapsters.index')->with('success', 'Data kapster berhasil dihapus.');
    }

    public function editSchedule(Kapster $kapster): View
    {
        $days = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        // Ensure all days exist
        for ($day = 0; $day <= 6; $day++) {
            KapsterSchedule::firstOrCreate(
                ['kapster_id' => $kapster->id, 'day_of_week' => $day],
                ['start_time' => '09:00:00', 'end_time' => '21:00:00', 'is_off' => false]
            );
        }

        $schedules = $kapster->schedules()->orderBy('day_of_week', 'asc')->get();

        return view('admin.kapsters.schedule', compact('kapster', 'schedules', 'days'));
    }

    public function updateSchedule(Request $request, Kapster $kapster): RedirectResponse
    {
        $data = $request->validate([
            'schedules' => ['required', 'array'],
            'schedules.*.start_time' => ['required'],
            'schedules.*.end_time' => ['required'],
        ]);

        foreach ($data['schedules'] as $scheduleId => $row) {
            $isOff = isset($row['is_off']);
            KapsterSchedule::where('id', $scheduleId)
                ->where('kapster_id', $kapster->id)
                ->update([
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'is_off' => $isOff,
                ]);
        }

        return redirect()->route('admin.kapsters.index')->with('success', "Jadwal kerja untuk {$kapster->name} berhasil diperbarui.");
    }
}
