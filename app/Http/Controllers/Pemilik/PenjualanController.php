<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Panen;
use App\Models\Penjualan;
use App\Models\TransaksiKeuangan;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    /**
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(): array
    {
        return [
            'panen_id' => ['required', 'integer'],
            'tanggal_penjualan' => ['required', 'date'],
            'pembeli' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'harga_satuan' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999999.99'],
            'satuan' => ['sometimes', 'required', 'string', 'max:30'],
        ];
    }

    private function abortIfNotOwned(Request $request, Penjualan $penjualan): void
    {
        abort_unless($request->user()->isPemilik(), 403);
        abort_unless(
            $penjualan->panen?->tanaman?->pertanian?->pemilik_id === $request->user()->id,
            404
        );
    }

    /**
     * @return Collection<int, Panen>
     */
    private function panenOptions(int $pemilikId): Collection
    {
        return Panen::whereHas('tanaman.pertanian', fn ($q) => $q->where('pemilik_id', $pemilikId))
            ->with('tanaman:id,nama_tanaman,pertanian_id', 'tanaman.pertanian:id,nama_pertanian')
            ->select(['id', 'tanaman_id', 'tanggal_panen', 'jumlah', 'satuan'])
            ->withSum('penjualans as jumlah_terjual', 'jumlah')
            ->orderByDesc('tanggal_panen')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function dataPenjualan(array $validated): array
    {
        $total = BigDecimal::of((string) $validated['jumlah'])
            ->multipliedBy((string) $validated['harga_satuan'])
            ->toScale(2, RoundingMode::HalfUp);

        if ($total->isGreaterThan('9999999999999.99')) {
            throw ValidationException::withMessages([
                'harga_satuan' => 'Total harga tidak boleh melebihi Rp9.999.999.999.999,99.',
            ]);
        }

        return [
            'panen_id' => $validated['panen_id'],
            'tanggal_penjualan' => $validated['tanggal_penjualan'],
            'pembeli' => $validated['pembeli'],
            'jumlah' => $validated['jumlah'],
            'harga_satuan' => $validated['harga_satuan'],
            'total_harga' => (string) $total,
        ];
    }

    /** @param array<string, mixed> $validated */
    private function simpanPenjualan(Request $request, array $validated, ?Penjualan $penjualan = null): void
    {
        DB::transaction(function () use ($request, $validated, $penjualan): void {
            if ($penjualan !== null) {
                $penjualan = Penjualan::query()->lockForUpdate()->findOrFail($penjualan->id);
            }

            $panenId = (int) $validated['panen_id'];
            $panens = Panen::query()
                ->whereKey(array_unique([$panenId, $penjualan?->panen_id ?? $panenId]))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $panen = $panens->get($panenId);

            if ($panen?->tanaman?->pertanian?->pemilik_id !== $request->user()->id) {
                throw ValidationException::withMessages(['panen_id' => 'Pilih hasil panen milik Anda.']);
            }

            $panenLama = $penjualan ? $panens->get($penjualan->panen_id) : null;
            abort_if($panenLama && $panenLama->tanaman?->pertanian?->pemilik_id !== $request->user()->id, 404);

            if (($validated['satuan'] ?? $panen->satuan) !== $panen->satuan
                || ($panenLama && $panenLama->satuan !== $panen->satuan)) {
                throw ValidationException::withMessages([
                    'panen_id' => 'Jumlah penjualan harus memakai satuan yang sama dengan hasil panen.',
                ]);
            }

            $tersedia = round((float) $panen->jumlah - $panen->jumlahTerjualTerkunci($penjualan), 2);
            if ((float) $validated['jumlah'] > $tersedia) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tersedia '.number_format(max(0, $tersedia), 2, ',', '.').' '.$panen->satuan.'. Kurangi jumlah penjualan.',
                ]);
            }

            $penjualan ??= new Penjualan;
            $penjualan->fill($this->dataPenjualan($validated))->save();
            $penjualan->setRelation('panen', $panen);
            $this->syncTransaksiKeuangan($penjualan, $validated, $request);
        }, attempts: 5);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function syncTransaksiKeuangan(Penjualan $penjualan, array $validated, Request $request): void
    {
        $transaksi = $penjualan->transaksiKeuangans()->first();
        $data = [
            'pertanian_id' => $penjualan->panen->tanaman->pertanian_id,
            'user_id' => $request->user()->id,
            'penjualan_id' => $penjualan->id,
            'jenis' => 'pemasukan',
            'kategori' => 'Penjualan hasil panen',
            'jumlah' => $penjualan->total_harga,
            'tanggal_transaksi' => $validated['tanggal_penjualan'],
            'keterangan' => 'Penjualan hasil panen kepada '.$validated['pembeli'],
        ];

        if ($transaksi) {
            $transaksi->update($data);

            return;
        }

        TransaksiKeuangan::create($data);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $penjualans = Penjualan::query()
            ->whereHas('panen.tanaman.pertanian', fn ($q) => $q->where('pemilik_id', $request->user()->id))
            ->with('panen.tanaman.pertanian')
            ->filter($filters)
            ->latest('tanggal_penjualan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.penjualan.index', ['penjualans' => $penjualans, 'filters' => $filters]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isPemilik(), 403);

        return view('pemilik.penjualan.create', [
            'panens' => $this->panenOptions($request->user()->id),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPemilik(), 403);

        $this->simpanPenjualan($request, $request->validate($this->validationRules()));

        return redirect()->route('pemilik.penjualan.index')
            ->with('success', 'Data penjualan berhasil ditambahkan.');
    }

    public function show(Request $request, Penjualan $penjualan): View
    {
        $this->abortIfNotOwned($request, $penjualan);

        return view('pemilik.penjualan.show', [
            'penjualan' => $penjualan->load('panen.tanaman.pertanian'),
        ]);
    }

    public function edit(Request $request, Penjualan $penjualan): View
    {
        $this->abortIfNotOwned($request, $penjualan);

        return view('pemilik.penjualan.edit', [
            'penjualan' => $penjualan,
            'panens' => $this->panenOptions($request->user()->id),
        ]);
    }

    public function update(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $this->abortIfNotOwned($request, $penjualan);

        $this->simpanPenjualan($request, $request->validate($this->validationRules()), $penjualan);

        return redirect()->route('pemilik.penjualan.index')
            ->with('success', 'Data penjualan berhasil diperbarui.');
    }

    public function destroy(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $this->abortIfNotOwned($request, $penjualan);

        DB::transaction(function () use ($request, $penjualan): void {
            $penjualan = Penjualan::query()->lockForUpdate()->findOrFail($penjualan->id);
            $panen = Panen::query()->lockForUpdate()->findOrFail($penjualan->panen_id);
            $penjualan->setRelation('panen', $panen);
            $this->abortIfNotOwned($request, $penjualan);

            $penjualan->transaksiKeuangans()->delete();
            $penjualan->delete();
        }, attempts: 5);

        return redirect()->route('pemilik.penjualan.index')
            ->with('success', 'Penjualan dan transaksi keuangan terkait berhasil dihapus.');
    }
}
