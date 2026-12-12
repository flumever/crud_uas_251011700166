<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Data Alat Musik Studio</title>
<style>
    @page { margin: 28px 34px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #2B1D14; }
    h1 { font-family: DejaVu Serif, serif; font-size: 20px; margin: 0; }
    .sub { color: #6E5340; margin: 3px 0 0; }
    .garis { border-top: 3px double #C4682A; margin: 10px 0 14px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #2B1D14; color: #F6EEDD; text-align: left; padding: 7px 6px; font-size: 9.5px; }
    td { padding: 6px; border-bottom: 1px solid #DCC9A4; vertical-align: middle; }
    tr:nth-child(even) td { background: #FCF7EA; }
    .c { text-align: center; }
    .ringkas { margin-top: 12px; color: #6E5340; }
    .ttd { margin-top: 26px; width: 100%; }
    .ttd td { border: 0; background: none; text-align: right; }
</style>
</head>
<body>
    <h1>The Resonance</h1>
    <p class="sub">Laporan Data Alat Musik Studio &middot; Dicetak {{ $dicetak }}</p>
    <div class="garis"></div>

    <table>
        <thead>
            <tr>
                <th class="c" width="26">No</th>
                <th width="48">ID Alat</th>
                <th class="c" width="46">Gambar</th>
                <th>Nama Alat</th>
                <th>Jenis</th>
                <th>Merk</th>
                <th>Kondisi</th>
                <th>Status</th><th>Harga</th>
                <th class="c" width="44">Tahun</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($alat as $a)
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td>{{ $a->kode }}</td>
                <td class="c">
                    @if ($a->gambar_path)
                        <img src="{{ $a->gambar_path }}" width="38" height="38">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $a->nama_alat }}</td>
                <td>{{ $a->jenis }}</td>
                <td>{{ $a->merk }}</td>
                <td>{{ $a->kondisi }}</td>
                <td>{{ $a->status }}</td><td>{{ $a->rupiah }}</td>
                <td class="c">{{ $a->tahun_beli ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="10" class="c">Belum ada data alat.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p class="ringkas">
        Total {{ $alat->count() }} alat &middot;
        Tersedia {{ $alat->where('status', 'Tersedia')->count() }} &middot;
        Dipakai {{ $alat->where('status', 'Dipakai')->count() }} &middot;
        Perawatan {{ $alat->where('status', 'Perawatan')->count() }}
    </p>

    <table class="ttd"><tr><td>Tangerang Selatan, {{ now()->translatedFormat('d F Y') }}<br><br><br><br>( Administrator )</td></tr></table>
</body>
</html>
