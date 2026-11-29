<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\JadwalPekerjaan;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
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
        $tugasIds = $this->tugasOptions($request)->pluck('id')->all();

        return [
            'tugas_id' => ['required', Rule::exists('tugas', 'id')->whereIn('id', $tugasIds)],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    private function abortIfTidakDikelola(Request $request, JadwalPekerjaan $jadwal): void
    {
        abort_unless($request->user()->isMandor(), 403);
        abort_unless(
            $this->pertanianIds($request)->contains($jadwal->tugas?->budidaya?->tanaman?->pertanian_id),
            404
        );
    }

    /**
     * @return Collection<int, Tugas>
     */
    private function tugasOptions(Request $request): Collection
    {
        return Tugas::query()
            ->whereHas('budidaya.tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with('budidaya.tanaman.pertanian')
            ->orderBy('judul_tugas')
            ->get(['id', 'judul_tugas', 'budidaya_id']);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function dataJadwal(array $validated): array
    {
        $data = [
            'tugas_id' => $validated['tugas_id'],
            'tanggal' => $validated['tanggal'],
            'waktu_mulai' => $validated['waktu_mulai'].':00',
            'waktu_selesai' => filled($validated['waktu_selesai'] ?? null)
                ? $validated['waktu_selesai'].':00'
                : null,
        ];

        if (array_key_exists('keterangan', $validated)) {
            $data['keterangan'] = $validated['keterangan'];
        }

        return $data;
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $jadwals = JadwalPekerjaan::query()
            ->whereHas('tugas.budidaya.tanaman', fn ($q) => $q->whereIn('pertanian_id', $this->pertanianIds($request)))
            ->with('tugas.budidaya.tanaman.pertanian')
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->paginate(10);

        return view('mandor.jadwal.index', ['jadwals' => $jadwals]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        return view('mandor.jadwal.create', [
            'tugasOptions' => $this->tugasOptions($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        JadwalPekerjaan::create($this->dataJadwal($request->validate($this->validationRules($request))));

        return redirect()->route('mandor.jadwal.index')
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function show(Request $request, JadwalPekerjaan $jadwal): View
    {
        $this->abortIfTidakDikelola($request, $jadwal);

        return view('mandor.jadwal.show', [
            'jadwal' => $jadwal->load('tugas.budidaya.tanaman.pertanian'),
        ]);
    }

    public function edit(Request $request, JadwalPekerjaan $jadwal): View
    {
        $this->abortIfTidakDikelola($request, $jadwal);

        return view('mandor.jadwal.edit', [
            'jadwal' => $jadwal,
            'tugasOptions' => $this->tugasOptions($request),
        ]);
    }

    public function update(Request $request, JadwalPekerjaan $jadwal): RedirectResponse
    {
        $this->abortIfTidakDikelola($request, $jadwal);

        $jadwal->update($this->dataJadwal($request->validate($this->validationRules($request))));

        return redirect()->route('mandor.jadwal.index')
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }
}
