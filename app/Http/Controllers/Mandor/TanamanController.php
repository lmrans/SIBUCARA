<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Pertanian;
use App\Models\Tanaman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class TanamanController extends Controller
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
            'nama_tanaman' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_tanam' => ['required', 'date'],
            'status' => ['required', Rule::in(array_keys(Tanaman::STATUSES))],
        ];
    }

    private function abortIfTidakDikelola(Request $request, Tanaman $tanaman): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless($this->pertanianIds($request)->contains($tanaman->pertanian_id), 404);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $tanamen = Tanaman::query()
            ->whereIn('pertanian_id', $this->pertanianIds($request))
            ->with('pertanian')
            ->orderBy('nama_tanaman')
            ->paginate(10);

        return view('mandor.tanaman.index', ['tanamen' => $tanamen]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pertanians = Pertanian::query()
            ->whereIn('id', $this->pertanianIds($request))
            ->orderBy('nama_pertanian')
            ->get(['id', 'nama_pertanian']);

        return view('mandor.tanaman.create', ['pertanians' => $pertanians]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        Tanaman::create($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.tanaman.index')
            ->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    public function show(Request $request, Tanaman $tanaman): View
    {
        $this->abortIfTidakDikelola($request, $tanaman);

        return view('mandor.tanaman.show', ['tanaman' => $tanaman->load('pertanian')]);
    }

    public function edit(Request $request, Tanaman $tanaman): View
    {
        $this->abortIfTidakDikelola($request, $tanaman);

        return view('mandor.tanaman.edit', [
            'tanaman' => $tanaman,
            'pertanians' => Pertanian::query()
                ->whereIn('id', $this->pertanianIds($request))
                ->orderBy('nama_pertanian')
                ->get(['id', 'nama_pertanian']),
        ]);
    }

    public function update(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $tanaman);

        $tanaman->update($request->validate($this->validationRules($request)));

        return redirect()->route('mandor.tanaman.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $tanaman);

        $tanaman->delete();

        return redirect()->route('mandor.tanaman.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }
}
