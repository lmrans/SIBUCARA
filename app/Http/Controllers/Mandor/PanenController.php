<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Panen;
use App\Models\Tanaman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class PanenController extends Controller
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
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(Request $request): array
    {
        return [
            'tanaman_id' => ['required', Rule::exists('tanamen', 'id')->whereIn('pertanian_id', $this->pertanianIds($request))],
            'tanggal_panen' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'satuan' => ['required', 'string', 'max:30'],
            'kualitas' => ['required', 'string', 'max:30'],
        ];
    }

    private function abortIfTidakDikelola(Request $request, Panen $panen): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless($this->pertanianIds($request)->contains($panen->tanaman?->pertanian_id), 404);
    }

    /**
     * @return Collection<int, Tanaman>
     */
    private function tanamanOptions(Request $request): Collection
    {
        return Tanaman::query()
            ->whereIn('pertanian_id', $this->pertanianIds($request))
            ->orderBy('nama_tanaman')
            ->orderBy('jenis')
            ->with(['pertanian:id,nama_pertanian', 'lahan:id,kode_lahan'])
            ->get([
                'id',
                'pertanian_id',
                'lahan_id',
                'nama_tanaman',
                'jenis',
                'jumlah',
                'tanggal_tanam',
                'status',
                'tahap_pertumbuhan',
                'kondisi_tanaman',
            ]);
    }

    /**
     * @param  Collection<int, Tanaman>  $tanamen
     * @return array<string, array{nama: string, jenis: string, pertanian: string, lahan: string, jumlah: string, tanggal_tanam: string, status: string, tahap: string, kondisi: string}>
     */
    private function detailTanaman(Collection $tanamen): array
    {
        return $tanamen->mapWithKeys(fn (Tanaman $tanaman): array => [
            (string) $tanaman->id => [
                'nama' => $tanaman->nama_tanaman,
                'jenis' => $tanaman->jenis ?: 'Jenis belum dicatat',
                'pertanian' => $tanaman->pertanian?->nama_pertanian ?? 'Pertanian tidak diketahui',
                'lahan' => $tanaman->lahan?->kode_lahan ?? 'Tanpa kode lahan',
                'jumlah' => number_format((float) $tanaman->jumlah, 0, ',', '.').' tanaman',
                'tanggal_tanam' => $tanaman->tanggal_tanam?->format('d M Y') ?? 'Belum dicatat',
                'status' => Tanaman::STATUSES[$tanaman->status] ?? $tanaman->status,
                'tahap' => $tanaman->tahap_pertumbuhan
                    ? (Tanaman::GROWTH_STAGES[$tanaman->tahap_pertumbuhan] ?? $tanaman->tahap_pertumbuhan)
                    : 'Belum dicatat',
                'kondisi' => $tanaman->kondisi_tanaman ?: 'Belum ada catatan kondisi.',
            ],
        ])->all();
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $panens = Panen::query()
            ->whereHas('tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with('tanaman.pertanian')
            ->latest('tanggal_panen')
            ->paginate(10);

        return view('mandor.panen.index', ['panens' => $panens]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $tanamen = $this->tanamanOptions($request);

        return view('mandor.panen.create', [
            'tanamen' => $tanamen,
            'detailTanaman' => $this->detailTanaman($tanamen),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        Panen::create($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.panen.index')
            ->with('success', 'Data panen berhasil ditambahkan.');
    }

    public function show(Request $request, Panen $panen): View
    {
        $this->abortIfTidakDikelola($request, $panen);

        return view('mandor.panen.show', ['panen' => $panen->load('tanaman.pertanian')]);
    }

    public function edit(Request $request, Panen $panen): View
    {
        $this->abortIfTidakDikelola($request, $panen);
        $tanamen = $this->tanamanOptions($request);

        return view('mandor.panen.edit', [
            'panen' => $panen,
            'tanamen' => $tanamen,
            'detailTanaman' => $this->detailTanaman($tanamen),
        ]);
    }

    public function update(Request $request, Panen $panen): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $panen);

        $panen->perbaruiHasilPanen($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.panen.index')
            ->with('success', 'Data panen berhasil diperbarui.');
    }

    public function destroy(Request $request, Panen $panen): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $panen);

        $panen->hapusJikaBelumTerjual();

        return redirect()->route('mandor.panen.index')
            ->with('success', 'Data panen berhasil dihapus.');
    }
}
