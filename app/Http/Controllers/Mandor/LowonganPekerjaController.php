<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LowonganPekerjaController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pertanians = Pertanian::query()
            ->whereHas('memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->where('status', 'disetujui'))
            ->withCount([
                'memberships as pekerja_aktif_count' => fn ($query) => $query
                    ->where('status', 'disetujui')
                    ->whereHas('user', fn ($query) => $query->where('role', 'pekerja')),
            ])
            ->orderBy('nama_pertanian')
            ->get();

        return view('mandor.lowongan-pekerja.index', ['pertanians' => $pertanians]);
    }

    public function update(Request $request, Pertanian $pertanian): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless($pertanian->memberships()
            ->where('user_id', $request->user()->id)
            ->where('status', 'disetujui')
            ->exists(), 404);

        $settingsKey = 'settings.'.$pertanian->id;
        $validated = $request->validate([
            $settingsKey.'.menerima_pekerja' => ['required', 'boolean'],
            $settingsKey.'.kuota_pekerja' => ['nullable', 'integer', 'min:0', 'max:100000'],
            $settingsKey.'.usia_pekerja_min' => ['required', 'integer', 'min:18', 'max:100'],
            $settingsKey.'.usia_pekerja_max' => [
                'required',
                'integer',
                'min:18',
                'max:100',
                'gte:'.$settingsKey.'.usia_pekerja_min',
            ],
        ]);
        $settings = $validated['settings'][$pertanian->id];

        DB::transaction(function () use ($pertanian, $settings, $settingsKey): void {
            $pertanian = Pertanian::query()
                ->lockForUpdate()
                ->findOrFail($pertanian->id);

            if ($settings['kuota_pekerja'] !== null) {
                $pekerjaAktif = Membership::query()
                    ->where('pertanian_id', $pertanian->id)
                    ->where('status', 'disetujui')
                    ->whereHas('user', fn ($query) => $query->where('role', 'pekerja'))
                    ->count();

                if ($settings['kuota_pekerja'] < $pekerjaAktif) {
                    throw ValidationException::withMessages([
                        $settingsKey.'.kuota_pekerja' => 'Kuota tidak boleh kurang dari jumlah pekerja aktif ('.$pekerjaAktif.').',
                    ]);
                }
            }

            $pertanian->update([
                'menerima_pekerja' => (bool) $settings['menerima_pekerja'],
                'kuota_pekerja' => $settings['kuota_pekerja'] ?? null,
                'usia_pekerja_min' => $settings['usia_pekerja_min'],
                'usia_pekerja_max' => $settings['usia_pekerja_max'],
            ]);
        });

        return redirect()->route('mandor.lowongan-pekerja.index')
            ->with('success', 'Pengaturan lowongan pekerja berhasil disimpan.');
    }
}
