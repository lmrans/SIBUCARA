<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Lahan;
use App\Models\Penjualan;
use App\Models\Pertanian;
use App\Models\Tanaman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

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

        $filters = $request->validate([
            'pertanian_id' => [
                'nullable',
                'integer',
                Rule::exists('pertanians', 'id')->where('pemilik_id', $request->user()->id),
            ],
        ]);
        $pertanianId = isset($filters['pertanian_id']) ? (int) $filters['pertanian_id'] : null;
        $pertanians = Pertanian::query()
            ->where('pemilik_id', $request->user()->id)
            ->orderBy('nama_pertanian')
            ->get(['id', 'nama_pertanian']);

        $tanamen = Tanaman::query()
            ->whereHas('pertanian', fn ($q) => $q->where('pemilik_id', $request->user()->id))
            ->when($pertanianId !== null, fn ($query) => $query->where('pertanian_id', $pertanianId))
            ->with(['pertanian', 'lahan'])
            ->orderBy('nama_tanaman')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.tanaman.index', [
            'tanamen' => $tanamen,
            'pertanians' => $pertanians,
            'pertanianId' => $pertanianId,
        ]);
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
        $hapusFoto = $request->boolean('hapus_foto');
        unset($validated['foto']);

        try {
            $fotoLama = DB::transaction(function () use ($validated, $tanaman, $fotoPath, $hapusFoto): ?string {
                $tanaman = Tanaman::query()->lockForUpdate()->findOrFail($tanaman->id);
                $fotoLama = $tanaman->foto;
                $lahanLama = $tanaman->lahan;

                if ($tanaman->pertanian_id !== (int) $validated['pertanian_id']) {
                    $this->pastikanTidakAdaPenjualan($tanaman, 'pertanian_id', 'Tanaman dengan penjualan tidak dapat dipindahkan ke pertanian lain.');
                }

                if ($fotoPath !== null || $hapusFoto) {
                    $validated['foto'] = $fotoPath;
                }

                $tanaman->update($this->dataDenganLahan($validated));
                if ($lahanLama !== null && ! $lahanLama->tanamen()->exists()) {
                    $lahanLama->delete();
                }

                return $fotoLama;
            }, attempts: 5);
        } catch (Throwable $exception) {
            if ($fotoPath !== null) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $exception;
        }
        if (($fotoPath !== null || $hapusFoto) && $fotoLama !== null) {
            $this->hapusFoto($fotoLama);
        }

        return redirect()->route('pemilik.tanaman.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $this->abortIfNotOwned($request, $tanaman);

        $foto = DB::transaction(function () use ($tanaman): ?string {
            $tanaman = Tanaman::query()->lockForUpdate()->findOrFail($tanaman->id);
            $this->pastikanTidakAdaPenjualan($tanaman, 'tanaman_id', 'Tanaman tidak dapat dihapus selama hasil panennya memiliki penjualan.');
            $lahan = $tanaman->lahan;
            $tanaman->delete();

            if ($lahan !== null && ! $lahan->tanamen()->exists()) {
                $lahan->delete();
            }

            return $tanaman->foto;
        }, attempts: 5);

        if ($foto !== null) {
            $this->hapusFoto($foto);
        }

        return redirect()->route('pemilik.tanaman.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }

    private function pastikanTidakAdaPenjualan(Tanaman $tanaman, string $kolom, string $pesan): void
    {
        $panenIds = $tanaman->panens()->orderBy('id')->lockForUpdate()->pluck('id');

        if (Penjualan::whereIn('panen_id', $panenIds)->lockForUpdate()->first(['id']) !== null) {
            throw ValidationException::withMessages([$kolom => $pesan]);
        }
    }
}
