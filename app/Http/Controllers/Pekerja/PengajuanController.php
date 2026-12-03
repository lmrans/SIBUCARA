<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Pertanian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            ->whereDoesntHave('memberships', fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->whereIn('status', ['menunggu', 'disetujui']))
            ->orderBy('nama_pertanian')
            ->get(['id', 'nama_pertanian', 'lokasi']);

        $pertanianTerpilih = $pertanians->firstWhere('id', $request->integer('pertanian_id'));

        return view('pekerja.pengajuan.create', [
            'pertanians' => $pertanians,
            'pertanianTerpilih' => $pertanianTerpilih?->id,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPekerja(), 403);

        $validated = $request->validate([
            'pertanian_id' => ['required', Rule::exists('pertanians', 'id')],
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
            'status' => 'menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('pekerja.pengajuan.index')
            ->with('success', 'Pengajuan bergabung ke pertanian berhasil dikirim.');
    }
}
