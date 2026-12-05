<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ __('Catatan Kerja Pekerja') }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #172033; }
        h1 { margin: 0 0 4px; font-size: 18px; color: #14532d; }
        h2 { margin: 18px 0 8px; font-size: 11px; }
        p { margin: 0 0 5px; }
        .muted { color: #64748b; }
        .summary { width: 100%; margin: 14px 0; border-collapse: separate; border-spacing: 8px 0; }
        .summary td { width: 25%; padding: 9px; border: 1px solid #dbe5dd; border-radius: 5px; background: #f8fafc; }
        .summary strong { display: block; margin-bottom: 4px; color: #475569; font-size: 7px; text-transform: uppercase; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .data th, .data td { padding: 5px; border: 1px solid #d1d5db; text-align: left; vertical-align: top; overflow-wrap: break-word; }
        .data th { background: #ecfdf5; color: #14532d; }
        .data tr:nth-child(even) td { background: #f8fafc; }
        .small { font-size: 7px; }
        .footer { margin-top: 12px; color: #64748b; font-size: 7px; }
    </style>
</head>
<body>
    <h1>{{ __('Catatan Kerja Pekerja') }}</h1>
    <p><strong>{{ __('Pertanian') }}:</strong> {{ $pertanian->nama_pertanian }} — {{ $pertanian->lokasi }}</p>
    <p class="muted">
        {{ __('Periode laporan') }}:
        {{ $periode['dari'] ? \Illuminate\Support\Carbon::parse($periode['dari'])->format('d/m/Y') : __('Semua tanggal') }}
        {{ __('sampai') }}
        {{ $periode['sampai'] ? \Illuminate\Support\Carbon::parse($periode['sampai'])->format('d/m/Y') : __('Semua tanggal') }}
    </p>
    <p class="muted">{{ __('Dibuat pada') }}: {{ now()->format('d/m/Y H:i') }}</p>

    <table class="summary">
        <tr>
            <td><strong>{{ __('Jumlah laporan') }}</strong>{{ $jumlahLaporan }}</td>
            <td><strong>{{ __('Pekerja dengan laporan') }}</strong>{{ $jumlahPekerja }}</td>
            <td><strong>{{ __('Pekerja aktif saat ini') }}</strong>{{ $jumlahPekerjaAktif }}</td>
            <td><strong>{{ __('Catatan') }}</strong>{{ __('Aktif berarti keanggotaan disetujui saat PDF dibuat.') }}</td>
        </tr>
    </table>

    <h2>{{ __('Rincian Pekerjaan') }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 12%">{{ __('Pekerja / HP') }}</th>
                <th style="width: 8%">{{ __('Status pekerja') }}</th>
                <th style="width: 12%">{{ __('Tugas') }}</th>
                <th style="width: 12%">{{ __('Tanaman / kegiatan') }}</th>
                <th style="width: 7%">{{ __('Tanggal') }}</th>
                <th style="width: 9%">{{ __('Status laporan') }}</th>
                <th style="width: 16%">{{ __('Hasil pekerjaan') }}</th>
                <th style="width: 13%">{{ __('Catatan mandor') }}</th>
                <th style="width: 11%">{{ __('Nama bukti') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $barisan)
                <tr>
                    <td>{{ $barisan['pekerja'] }}<br><span class="small muted">{{ $barisan['no_hp'] }}</span></td>
                    <td>{{ $barisan['status_pekerja'] }}</td>
                    <td>{{ $barisan['tugas'] }}</td>
                    <td>{{ $barisan['tanaman'] }}<br><span class="small muted">{{ $barisan['jenis_tanaman'] }} · {{ $barisan['kegiatan'] }}</span></td>
                    <td>{{ $barisan['tanggal'] }}</td>
                    <td>{{ $barisan['status_laporan'] }}</td>
                    <td>{{ $barisan['deskripsi'] }}</td>
                    <td>{{ $barisan['catatan'] }}</td>
                    <td>{{ $barisan['bukti'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">{{ __('Tidak ada laporan yang cocok dengan filter ini.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">{{ __('Dokumen internal pertanian. Status pekerja menunjukkan keanggotaan terbaru dalam pertanian ini.') }}</p>
</body>
</html>
