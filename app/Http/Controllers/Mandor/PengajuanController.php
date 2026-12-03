<?php

namespace App\Http\Controllers\Mandor;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    /**
     * Pertanian yang masih bisa diajukan oleh mandor.
     *
     * @return Collection<int, Pertanian>
     */
    private function pertanianTersedia(Request $request): Collection
    {
        return Pertanian::query()
            ->whereDoesntHave('memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->whereIn('status', ['menunggu', 'disetujui']))
            ->with('pemilik:id,name')
            ->orderBy('nama_pertanian')
            ->get(['id', 'pemilik_id', 'nama_pertanian', 'lokasi', 'luas_lahan', 'satuan_luas', 'deskripsi']);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pengajuans = Membership::query()
            ->where('user_id', $request->user()->id)
            ->with('pertanian')
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('mandor.pengajuan.index', [
            'pengajuans' => $pengajuans,
            'statuses' => Membership::STATUSES,
            'pertanianTersedia' => $this->pertanianTersedia($request),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        return view('mandor.pengajuan.create', [
            'pertanians' => $this->pertanianTersedia($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

        $validated = $request->validate([
            'pertanian_id' => ['required', Rule::exists('pertanians', 'id')],
            'no_hp' => ['required', 'string', 'max:20'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'riwayat_pendidikan' => ['required', 'string', 'max:2000'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:4096'],
            'pengalaman_kerja' => ['nullable', 'string', 'max:2000'],
            'alamat' => ['required', 'string', 'max:1000'],
        ]);

        $sudahMengajukan = Membership::query()
            ->where('user_id', $request->user()->id)
            ->where('pertanian_id', $validated['pertanian_id'])
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        abort_if($sudahMengajukan, 409);

        Membership::create([
            'pertanian_id' => $validated['pertanian_id'],
            'user_id' => $request->user()->id,
            'no_hp' => $validated['no_hp'],
            'foto' => $request->file('foto')?->store('pengajuan-mandor/foto', 'public'),
            'riwayat_pendidikan' => $validated['riwayat_pendidikan'],
            'cv' => $request->file('cv')?->store('pengajuan-mandor/cv', 'public'),
            'pengalaman_kerja' => $validated['pengalaman_kerja'] ?? null,
            'alamat' => $validated['alamat'],
            'status' => 'menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('mandor.pengajuan.index')
            ->with('success', 'Pengajuan bergabung ke pertanian berhasil dikirim.');
    }
}
