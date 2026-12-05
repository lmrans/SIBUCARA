<?php

namespace App\Providers;

use App\Models\Membership;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ViewFacade::composer('layouts.app', function (View $view): void {
            $user = Auth::user();
            $pengajuanMandorBelumDilihat = collect();
            $jumlahPengajuanMandorBelumDilihat = 0;
            $notifikasisBelumDibaca = collect();
            $jumlahNotifikasiBelumDibaca = 0;

            if ($user?->isPemilik()) {
                $query = Membership::query()
                    ->where('status', 'menunggu')
                    ->whereNull('dilihat_pemilik_pada')
                    ->whereHas('user', fn ($query) => $query->where('role', 'mandor'))
                    ->whereHas('pertanian', fn ($query) => $query->where('pemilik_id', $user->id));

                $jumlahPengajuanMandorBelumDilihat = (clone $query)->count();
                $pengajuanMandorBelumDilihat = $query
                    ->with(['user:id,name', 'pertanian:id,nama_pertanian'])
                    ->orderByDesc('tanggal_pengajuan')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();
            } elseif ($user?->isMandor() || $user?->isPekerja()) {
                $query = Notifikasi::query()
                    ->where('user_id', $user->id)
                    ->where('status_baca', 'belum_dibaca');

                $jumlahNotifikasiBelumDibaca = (clone $query)->count();
                $notifikasisBelumDibaca = $query
                    ->latest('id')
                    ->limit(5)
                    ->get();
            }

            $view->with([
                'pengajuanMandorBelumDilihat' => $pengajuanMandorBelumDilihat,
                'jumlahPengajuanMandorBelumDilihat' => $jumlahPengajuanMandorBelumDilihat,
                'notifikasisBelumDibaca' => $notifikasisBelumDibaca,
                'jumlahNotifikasiBelumDibaca' => $jumlahNotifikasiBelumDibaca,
            ]);
        });
    }
}
