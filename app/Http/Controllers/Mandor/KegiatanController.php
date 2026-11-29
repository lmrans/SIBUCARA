<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\KegiatanBudidaya;
use App\Models\Tanaman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class KegiatanController extends Controller
{
    /**
     * @return Collection<int, int>
     */
    private function pertanianIds(Request $request): Collection
    {
        return $request->user()->keanggotaan()
            ->where('status', 'disetujui')
            ->pluck('pertanian_id');
    }

    /**
     * Aturan validasi bersama untuk penyimpanan dan pembaruan kegiatan.
     *
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(Request $request): array
    {
        $tanamanIds = Tanaman::query()
            ->whereIn('pertanian_id', $this->pertanianIds($request))
            ->pluck('id')
            ->all();

        return [
            'tanaman_id' => ['required', Rule::exists('tanamen', 'id')->whereIn('id', $tanamanIds)],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(array_keys(KegiatanBudidaya::STATUSES))],
        ];
    }

    private function abortIfTidakDikelola(Request $request, KegiatanBudidaya $kegiatan): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertanianIds($request)->contains($kegiatan->tanaman?->pertanian_id),
            404
        );
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $kegiatans = KegiatanBudidaya::query()
            ->whereHas('tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with('tanaman.pertanian')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10);

        return view('mandor.kegiatan.index', [
            'kegiatans' => $kegiatans,
            'statuses' => KegiatanBudidaya::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        return view('mandor.kegiatan.create', [
            'statuses' => KegiatanBudidaya::STATUSES,
            'tanamans' => Tanaman::query()
                ->whereIn('pertanian_id', $this->pertanianIds($request))
                ->orderBy('nama_tanaman')
                ->get(['id', 'nama_tanaman']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        KegiatanBudidaya::create($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.kegiatan.index')
            ->with('success', 'Kegiatan budidaya berhasil ditambahkan.');
    }

    public function show(Request $request, KegiatanBudidaya $kegiatan): View
    {
        $this->abortIfTidakDikelola($request, $kegiatan);

        return view('mandor.kegiatan.show', [
            'kegiatan' => $kegiatan->load('tanaman.pertanian'),
            'statuses' => KegiatanBudidaya::STATUSES,
        ]);
    }

    public function edit(Request $request, KegiatanBudidaya $kegiatan): View
    {
        $this->abortIfTidakDikelola($request, $kegiatan);

        return view('mandor.kegiatan.edit', [
            'kegiatan' => $kegiatan->load('tanaman.pertanian'),
            'statuses' => KegiatanBudidaya::STATUSES,
            'tanamans' => Tanaman::query()
                ->whereIn('pertanian_id', $this->pertanianIds($request))
                ->orderBy('nama_tanaman')
                ->get(['id', 'nama_tanaman']),
        ]);
    }

    public function update(Request $request, KegiatanBudidaya $kegiatan): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $kegiatan);

        $kegiatan->update($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.kegiatan.index')
            ->with('success', 'Kegiatan budidaya berhasil diperbarui.');
    }

    public function destroy(Request $request, KegiatanBudidaya $kegiatan): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $kegiatan);

        $kegiatan->delete();

        return redirect()->route('mandor.kegiatan.index')
            ->with('success', 'Kegiatan budidaya berhasil dihapus.');
    }
}
