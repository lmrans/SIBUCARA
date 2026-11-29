<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Pertanian;
use App\Models\Stok;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class StokController extends Controller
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
            'pertanian_id' => ['required', Rule::exists('pertanians', 'id')->whereIn('id', $this->pertanianIds($request))],
            'nama_barang' => ['required', 'string', 'max:100'],
            'jenis_barang' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_masuk' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    private function abortIfTidakDikelola(Request $request, Stok $stok): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless($this->pertanianIds($request)->contains($stok->pertanian_id), 404);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $stoks = Stok::query()
            ->whereIn('pertanian_id', $this->pertanianIds($request))
            ->with('pertanian')
            ->orderBy('nama_barang')
            ->paginate(10);

        return view('mandor.stok.index', ['stoks' => $stoks]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        return view('mandor.stok.create', [
            'pertanians' => Pertanian::query()
                ->whereIn('id', $this->pertanianIds($request))
                ->orderBy('nama_pertanian')
                ->get(['id', 'nama_pertanian']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        Stok::create($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.stok.index')
            ->with('success', 'Data stok berhasil ditambahkan.');
    }

    public function show(Request $request, Stok $stok): View
    {
        $this->abortIfTidakDikelola($request, $stok);

        return view('mandor.stok.show', ['stok' => $stok->load('pertanian')]);
    }

    public function edit(Request $request, Stok $stok): View
    {
        $this->abortIfTidakDikelola($request, $stok);

        return view('mandor.stok.edit', [
            'stok' => $stok,
            'pertanians' => Pertanian::query()
                ->whereIn('id', $this->pertanianIds($request))
                ->orderBy('nama_pertanian')
                ->get(['id', 'nama_pertanian']),
        ]);
    }

    public function update(Request $request, Stok $stok): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $stok);

        $stok->update($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.stok.index')
            ->with('success', 'Data stok berhasil diperbarui.');
    }

    public function destroy(Request $request, Stok $stok): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $stok);

        $stok->delete();

        return redirect()->route('mandor.stok.index')
            ->with('success', 'Data stok berhasil dihapus.');
    }
}
