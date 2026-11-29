<?php

namespace App\Http\Controllers\Mandor;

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
        abort_unless($request->user()->isMandor(), 403);

        $pengajuans = Membership::query()
            ->where('user_id', $request->user()->id)
            ->with('pertanian')
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('mandor.pengajuan.index', [
            'pengajuans' => $pengajuans,
            'statuses' => Membership::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMandor(), 403);

        $pertanians = Pertanian::query()
            ->whereDoesntHave('memberships', fn ($q) => $q
                ->where('user_id', $request->user()->id)
                ->whereIn('status', ['menunggu', 'disetujui']))
            ->orderBy('nama_pertanian')
            ->get(['id', 'nama_pertanian', 'lokasi']);

        return view('mandor.pengajuan.create', ['pertanians' => $pertanians]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMandor(), 403);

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

        return redirect()->route('mandor.pengajuan.index')
            ->with('success', 'Pengajuan bergabung ke pertanian berhasil dikirim.');
    }
}
