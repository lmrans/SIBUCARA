<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Lahan;
use App\Models\Pertanian;
use App\Models\Tanaman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class TanamanController extends Controller
{
    /**
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(int $pemilikId): array
    {
        return [
            'pertanian_id' => ['required', Rule::exists('pertanians', 'id')->where('pemilik_id', $pemilikId)],
            'nama_tanaman' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_tanam' => ['required', 'date'],
            'status' => ['required', Rule::in(array_keys(Tanaman::STATUSES))],
            'kode_lahan' => ['nullable', 'string', 'max:100'],
            'tahap_pertumbuhan' => ['nullable', Rule::in(array_keys(Tanaman::GROWTH_STAGES))],
            'kondisi_tanaman' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_foto' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function dataDenganLahan(array $validated): array
    {
        $kodeLahan = trim($validated['kode_lahan'] ?? '');
        unset($validated['kode_lahan'], $validated['hapus_foto']);

        $validated['lahan_id'] = $kodeLahan === ''
            ? null
            : Lahan::firstOrCreate([
                'pertanian_id' => $validated['pertanian_id'],
                'kode_lahan' => $kodeLahan,
            ])->id;

        return $validated;
    }

    private function simpanFoto(Request $request): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        $path = $request->file('foto')->store('tanaman', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Foto tanaman gagal disimpan.');
        }

        return $path;
    }

    private function hapusFoto(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Foto tanaman gagal dihapus.');
        }
    }

    private function abortIfNotOwned(Request $request, Tanaman $tanaman): void
    {
        abort_unless($request->user()->isPemilik(), 403);
        abort_unless($tanaman->pertanian?->pemilik_id === $request->user()->id, 404);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        $tanamen = Tanaman::query()
            ->whereHas('pertanian', fn ($q) => $q->where('pemilik_id', $request->user()->id))
            ->with(['pertanian', 'lahan'])
            ->orderBy('nama_tanaman')
            ->paginate(10);

        return view('pemilik.tanaman.index', ['tanamen' => $tanamen]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        $pertanians = Pertanian::where('pemilik_id', $request->user()->id)
            ->orderBy('nama_pertanian')
            ->get(['id', 'nama_pertanian']);

        return view('pemilik.tanaman.create', ['pertanians' => $pertanians]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPemilik(), 403);

        $validated = $request->validate($this->validationRules($request->user()->id));
        $fotoPath = $this->simpanFoto($request);
        unset($validated['foto']);

        if ($fotoPath !== null) {
            $validated['foto'] = $fotoPath;
        }

        DB::transaction(fn () => Tanaman::create($this->dataDenganLahan($validated)));

        return redirect()->route('pemilik.tanaman.index')
            ->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    public function show(Request $request, Tanaman $tanaman): View
    {
        $this->abortIfNotOwned($request, $tanaman);

        return view('pemilik.tanaman.show', [
            'tanaman' => $tanaman->load([
                'pertanian',
                'lahan',
                'kegiatanBudidayas' => fn ($query) => $query
                    ->orderBy('tanggal')
                    ->orderBy('id'),
                'panens' => fn ($query) => $query
                    ->orderBy('tanggal_panen')
                    ->orderBy('id'),
            ]),
        ]);
    }

    public function edit(Request $request, Tanaman $tanaman): View
    {
        $this->abortIfNotOwned($request, $tanaman);

        return view('pemilik.tanaman.edit', [
            'tanaman' => $tanaman->load('lahan'),
            'pertanians' => Pertanian::where('pemilik_id', $request->user()->id)
                ->orderBy('nama_pertanian')
                ->get(['id', 'nama_pertanian']),
        ]);
    }

    public function update(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $this->abortIfNotOwned($request, $tanaman);

        $validated = $request->validate($this->validationRules($request->user()->id));
        $fotoPath = $this->simpanFoto($request);
        $fotoLama = $tanaman->foto;
        $lahanLama = $tanaman->lahan;
        $hapusFoto = $request->boolean('hapus_foto');
        unset($validated['foto']);

        if ($fotoPath !== null) {
            $validated['foto'] = $fotoPath;
        } elseif ($hapusFoto) {
            $validated['foto'] = null;
        }

        DB::transaction(function () use ($validated, $tanaman, $lahanLama): void {
            $tanaman->update($this->dataDenganLahan($validated));

            if ($lahanLama !== null && ! $lahanLama->tanamen()->exists()) {
                $lahanLama->delete();
            }
        });

        if (($fotoPath !== null || $hapusFoto) && $fotoLama !== null) {
            $this->hapusFoto($fotoLama);
        }

        return redirect()->route('pemilik.tanaman.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $this->abortIfNotOwned($request, $tanaman);

        $foto = $tanaman->foto;
        $lahan = $tanaman->lahan;

        DB::transaction(function () use ($tanaman, $lahan): void {
            $tanaman->delete();

            if ($lahan !== null && ! $lahan->tanamen()->exists()) {
                $lahan->delete();
            }
        });

        if ($foto !== null) {
            $this->hapusFoto($foto);
        }

        return redirect()->route('pemilik.tanaman.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }
}
