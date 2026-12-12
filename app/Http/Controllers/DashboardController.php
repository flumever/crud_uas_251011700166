<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Alat::count();
        $perStatus = Alat::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');
        $perKondisi = Alat::select('kondisi', DB::raw('count(*) as total'))
            ->groupBy('kondisi')->pluck('total', 'kondisi');
        $perJenis = Alat::select('jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis')->orderByDesc('total')->pluck('total', 'jenis');
        $terbaru = Alat::latest('id_alat')->take(5)->get();

        return view('admin.dashboard', compact('total', 'perStatus', 'perKondisi', 'perJenis', 'terbaru'));
    }
}
