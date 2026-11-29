<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\LaporanPekerjaan;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    /**
     * @return Builder<Tugas>
     */
    private function tugasSaya(Request $request): Builder
    {
        return Tugas::query()
            ->where('ditugaskan_ke', $request->user()->id)
            ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->where('status', 'disetujui'));
    }

    private function abortIfBukanMilikSaya(Request $request, Tugas $tugas): void
    {
        abort_unless($request->user()->isPekerja(), 403);
        abort_unless($this->tugasSaya($request)->whereKey($tugas->id)->exists(), 404);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.tugas.index', [
            'tugas' => $this->tugasSaya($request)
                ->with(['budidaya.tanaman', 'jadwalPekerjaans'])
                ->latest()
                ->paginate(10),
            'statusLabels' => Tugas::STATUSES,
            'prioritasLabels' => Tugas::PRIORITAS,
        ]);
    }

    public function show(Request $request, Tugas $tugas): View
    {
        $this->abortIfBukanMilikSaya($request, $tugas);

        return view('pekerja.tugas.show', [
            'tugas' => $tugas->load([
                'budidaya.tanaman',
                'ditugaskanKe',
                'jadwalPekerjaans',
                'laporanPekerjaans',
            ]),
            'statusLabels' => Tugas::STATUSES,
            'prioritasLabels' => Tugas::PRIORITAS,
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }

    public function updateStatus(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->abortIfBukanMilikSaya($request, $tugas);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['berlangsung', 'selesai'])],
        ]);

        $tugas->update(['status' => $validated['status']]);

        return redirect()->route('pekerja.tugas.show', $tugas)
            ->with('success', 'Status tugas berhasil diperbarui.');
    }
}
