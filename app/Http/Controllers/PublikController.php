<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class PublikController extends Controller
{
    public function beranda()
    {
        $stat = [
            'total'    => Alat::count(),
            'tersedia' => Alat::where('status', 'Tersedia')->count(),
            'merk'     => Alat::distinct()->count('merk'),
        ];
        $terbaru = Alat::latest('id_alat')->take(8)->get();

        return view('publik.beranda', compact('stat', 'terbaru'));
    }

    public function katalog(Request $request)
    {
        $alat = Alat::query()
            ->cari($request->q)
            ->when($request->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest('id_alat')
            ->paginate(12)
            ->withQueryString();

        $daftarJenis = Alat::select('jenis')->distinct()->orderBy('jenis')->pluck('jenis');

        return view('publik.katalog', compact('alat', 'daftarJenis'));
    }

    public function detail(Alat $alat)
    {
        $serupa = Alat::where('jenis', $alat->jenis)
            ->where('id_alat', '!=', $alat->id_alat)
            ->take(3)->get();

        return view('publik.detail', compact('alat', 'serupa'));
    }
}
