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
            'jumlah' => ['required', 'numeric', 'min:0.01'],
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
            ->get(['id', 'nama_tanaman']);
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

        return view('mandor.panen.create', ['tanamen' => $this->tanamanOptions($request)]);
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

        return view('mandor.panen.edit', [
            'panen' => $panen,
            'tanamen' => $this->tanamanOptions($request),
        ]);
    }

    public function update(Request $request, Panen $panen): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $panen);

        $panen->update($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.panen.index')
            ->with('success', 'Data panen berhasil diperbarui.');
    }

    public function destroy(Request $request, Panen $panen): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $panen);

        $panen->delete();

        return redirect()->route('mandor.panen.index')
            ->with('success', 'Data panen berhasil dihapus.');
    }
}
