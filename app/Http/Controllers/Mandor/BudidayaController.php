<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\KegiatanBudidaya;
use App\Models\Pertanian;
use App\Models\Tanaman;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class BudidayaController extends Controller
{
    /**
     * @return Collection<int, Pertanian>
     */
    private function pertaniansForMandor(Request $request): Collection
    {
        return $request->user()->keanggotaan()
            ->where('status', 'disetujui')
            ->with('pertanian:id,nama_pertanian,lokasi,luas_lahan,satuan_luas')
            ->get()
            ->pluck('pertanian')
            ->filter()
            ->unique('id')
            ->sortBy('nama_pertanian')
            ->values();
    }

    /**
     * @param  Collection<int, Pertanian>  $pertanians
     */
    private function selectedPertanian(Collection $pertanians, ?int $pertanianId): ?Pertanian
    {
        if ($pertanianId !== null) {
            $pertanian = $pertanians->firstWhere('id', $pertanianId);

            abort_unless($pertanian instanceof Pertanian, 404);

            return $pertanian;
        }

        return $pertanians->count() === 1 ? $pertanians->first() : null;
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $filters = $request->validate([
            'pertanian_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Tanaman::STATUSES))],
        ]);

        $pertanians = $this->pertaniansForMandor($request);
        $selectedPertanian = $this->selectedPertanian(
            $pertanians,
            isset($filters['pertanian_id']) ? (int) $filters['pertanian_id'] : null
        );
        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? null;
        $ringkasan = ['total' => 0, 'aktif' => 0];
        $tanamen = collect();

        if ($selectedPertanian !== null) {
            $tanamanQuery = Tanaman::query()
                ->where('pertanian_id', $selectedPertanian->id);

            $ringkasan = [
                'total' => (clone $tanamanQuery)->count(),
                'aktif' => (clone $tanamanQuery)->where('status', 'aktif')->count(),
            ];

            $tanamen = (clone $tanamanQuery)
                ->when($status !== null, fn (Builder $query) => $query->where('status', $status))
                ->when($search !== '', fn (Builder $query) => $query->where('nama_tanaman', 'like', '%'.$search.'%'))
                ->with([
                    'pertanian:id,nama_pertanian,lokasi,luas_lahan,satuan_luas',
                    'lahan:id,kode_lahan',
                ])
                ->orderBy('nama_tanaman')
                ->orderBy('id')
                ->paginate(12)
                ->withQueryString();
        }

        return view('mandor.budidaya.index', [
            'pertanians' => $pertanians,
            'selectedPertanian' => $selectedPertanian,
            'ringkasan' => $ringkasan,
            'tanamen' => $tanamen,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(Request $request, Tanaman $tanaman): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $filters = $request->validate([
            'pertanian_id' => ['required', 'integer'],
        ]);

        $selectedPertanian = $this->selectedPertanian(
            $this->pertaniansForMandor($request),
            (int) $filters['pertanian_id']
        );

        abort_unless($selectedPertanian instanceof Pertanian, 404);
        abort_unless($tanaman->pertanian_id === $selectedPertanian->id, 404);

        $tanaman->load([
            'pertanian:id,nama_pertanian,lokasi,luas_lahan,satuan_luas',
            'lahan:id,kode_lahan',
            'kegiatanBudidayas' => fn ($query) => $query
                ->with([
                    'tugas' => fn ($query) => $query
                        ->with([
                            'ditugaskanKe:id,name',
                            'jadwalPekerjaans' => fn ($query) => $query
                                ->orderBy('tanggal')
                                ->orderBy('id'),
                        ])
                        ->orderBy('id'),
                ])
                ->orderByDesc('tanggal')
                ->orderByDesc('id'),
            'panens' => fn ($query) => $query
                ->orderByDesc('tanggal_panen')
                ->orderByDesc('id'),
        ]);

        return view('mandor.budidaya.show', [
            'tanaman' => $tanaman,
            'selectedPertanian' => $selectedPertanian,
            'statusKegiatan' => KegiatanBudidaya::STATUSES,
            'statusTanaman' => Tanaman::STATUSES,
        ]);
    }
}
