<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Notifikasi;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.pengajuan.index', [
            'pengajuans' => Membership::query()
                ->where('user_id', $request->user()->id)
                ->with('pertanian')
                ->latest('tanggal_pengajuan')
                ->paginate(10),
            'statuses' => Membership::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        $pertanians = Pertanian::query()
            ->where('menerima_pekerja', true)
            ->whereDoesntHave('memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->whereIn('status', ['menunggu', 'disetujui']))
            ->withCount([
                'memberships as pekerja_aktif_count' => fn ($query) => $query
                    ->where('status', 'disetujui')
                    ->whereHas('user', fn ($query) => $query->where('role', 'pekerja')),
            ])
            ->orderBy('nama_pertanian')
            ->get()
            ->filter(fn (Pertanian $pertanian): bool => $pertanian->kuota_pekerja === null
                || $pertanian->pekerja_aktif_count < $pertanian->kuota_pekerja)
            ->values();

        $pertanianTerpilih = $pertanians->firstWhere('id', $request->integer('pertanian_id'));

        return view('pekerja.pengajuan.create', [
            'pertanians' => $pertanians,
            'pertanianTerpilih' => $pertanianTerpilih?->id,
            'genders' => Membership::GENDERS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPekerja(), 403);

        $selection = $request->validate([
            'pertanian_id' => [
                'required',
                Rule::exists('pertanians', 'id')->where('menerima_pekerja', true),
            ],
        ], [
            'pertanian_id.exists' => 'Pertanian ini tidak sedang membuka lowongan Pekerja.',
        ]);
        $pertanian = Pertanian::query()->findOrFail($selection['pertanian_id']);
        $validated = $request->validate([
            'gender' => ['required', Rule::in(array_keys(Membership::GENDERS))],
            'usia' => [
                'required',
                'integer',
                'min:'.$pertanian->usia_pekerja_min,
                'max:'.$pertanian->usia_pekerja_max,
            ],
            'no_hp' => ['required', 'string', 'max:20'],
            'pengalaman_kerja' => ['required', 'string', 'max:2000'],
            'alamat' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'usia.min' => 'Usia Anda di bawah rentang yang diterima pertanian ini.',
            'usia.max' => 'Usia Anda melebihi rentang yang diterima pertanian ini.',
        ]);

        DB::transaction(function () use ($request, $selection, $validated): void {
            $pertanian = Pertanian::query()
                ->lockForUpdate()
                ->findOrFail($selection['pertanian_id']);

            if (! $pertanian->menerima_pekerja) {
                throw ValidationException::withMessages([
                    'pertanian_id' => 'Pertanian ini sudah menutup lowongan Pekerja.',
                ]);
            }

            if ($validated['usia'] < $pertanian->usia_pekerja_min
                || $validated['usia'] > $pertanian->usia_pekerja_max) {
                throw ValidationException::withMessages([
                    'usia' => 'Usia Anda tidak sesuai rentang yang diterima pertanian ini.',
                ]);
            }

            $sudahMengajukan = Membership::query()
                ->where('user_id', $request->user()->id)
                ->where('pertanian_id', $pertanian->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists();

            abort_if($sudahMengajukan, 409);

            $pekerjaAktif = Membership::query()
                ->where('pertanian_id', $pertanian->id)
                ->where('status', 'disetujui')
                ->whereHas('user', fn ($query) => $query->where('role', 'pekerja'))
                ->count();

            if ($pertanian->kuota_pekerja !== null && $pekerjaAktif >= $pertanian->kuota_pekerja) {
                throw ValidationException::withMessages([
                    'pertanian_id' => 'Kuota pekerja pertanian ini sudah penuh.',
                ]);
            }

            $fotoPath = $request->file('foto')?->store('pengajuan-pekerja/foto', 'public');

            if ($request->hasFile('foto') && ! is_string($fotoPath)) {
                throw new RuntimeException('Pas foto pengajuan pekerja gagal disimpan.');
            }

            Membership::create([
                'pertanian_id' => $pertanian->id,
                'user_id' => $request->user()->id,
                'gender' => $validated['gender'],
                'usia' => $validated['usia'],
                'no_hp' => $validated['no_hp'],
                'foto' => $fotoPath,
                'pengalaman_kerja' => $validated['pengalaman_kerja'] ?? null,
                'alamat' => $validated['alamat'],
                'status' => 'menunggu',
                'tanggal_pengajuan' => now(),
            ]);

            $mandorIds = Membership::query()
                ->where('pertanian_id', $pertanian->id)
                ->where('status', 'disetujui')
                ->whereHas('user', fn ($query) => $query->where('role', 'mandor'))
                ->distinct()
                ->pluck('user_id');

            foreach ($mandorIds as $mandorId) {
                Notifikasi::create([
                    'user_id' => $mandorId,
                    'judul' => 'Pengajuan Pekerja Baru',
                    'pesan' => $request->user()->name.' mengajukan bergabung ke pertanian '.$pertanian->nama_pertanian.'.',
                    'jenis' => 'pengajuan_pekerja_baru',
                    'status_baca' => 'belum_dibaca',
                ]);
            }
        });

        return redirect()->route('pekerja.pengajuan.index')
            ->with('success', 'Pengajuan bergabung ke pertanian berhasil dikirim.');
    }
}
