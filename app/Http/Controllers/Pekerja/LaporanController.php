<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\LaporanPekerjaan;
use App\Models\Tugas;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    /**
     * @return Collection<int, Tugas>
     */
    private function tugasOptions(Request $request): Collection
    {
        return Tugas::query()
            ->where('ditugaskan_ke', $request->user()->id)
            ->whereHas('budidaya.tanaman.pertanian.memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->where('status', 'disetujui'))
            ->with('budidaya.tanaman')
            ->orderBy('judul_tugas')
            ->get(['id', 'judul_tugas', 'budidaya_id']);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(Request $request): array
    {
        $tugasIds = $this->tugasOptions($request)->pluck('id')->all();

        return [
            'tugas_id' => ['required', Rule::exists('tugas', 'id')->whereIn('id', $tugasIds)],
            'tanggal_laporan' => ['required', 'date'],
            'deskripsi' => ['required', 'string'],
            'bukti' => ['nullable', 'array'],
            'bukti.*' => [
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ];
    }

    private function abortIfBukanMilikSaya(Request $request, LaporanPekerjaan $laporan): void
    {
        abort_unless($request->user()->isPekerja(), 403);
        abort_unless($laporan->pekerja_id === $request->user()->id, 404);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.laporan.index', [
            'laporans' => LaporanPekerjaan::query()
                ->where('pekerja_id', $request->user()->id)
                ->with(['tugas.budidaya.tanaman'])
                ->latest('tanggal_laporan')
                ->paginate(10),
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isPekerja(), 403);

        return view('pekerja.laporan.create', [
            'tugasOptions' => $this->tugasOptions($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPekerja(), 403);

        $validated = $request->validate($this->validationRules($request));

        $laporan = DB::transaction(function () use ($validated, $request): LaporanPekerjaan {
            $laporan = LaporanPekerjaan::create([
                'tugas_id' => $validated['tugas_id'],
                'pekerja_id' => $request->user()->id,
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            foreach ($request->file('bukti', []) as $bukti) {
                $path = $bukti->store('bukti-pekerjaan', 'public');

                $laporan->buktiPekerjaans()->create([
                    'nama_file' => $bukti->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $bukti->getClientMimeType(),
                ]);
            }

            return $laporan;
        });

        return redirect()->route('pekerja.laporan.show', $laporan)
            ->with('success', 'Laporan hasil pekerjaan berhasil dikirim.');
    }

    public function show(Request $request, LaporanPekerjaan $laporan): View
    {
        $this->abortIfBukanMilikSaya($request, $laporan);

        return view('pekerja.laporan.show', [
            'laporan' => $laporan->load([
                'tugas.budidaya.tanaman',
                'buktiPekerjaans',
                'divalidasiOleh',
            ]),
            'statuses' => LaporanPekerjaan::STATUS_VALIDASI,
        ]);
    }
}
