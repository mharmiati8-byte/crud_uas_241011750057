<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TanamanKebun;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $total_tanaman = TanamanKebun::count();

        $tanaman_by_jenis = TanamanKebun::groupBy('jenis')
            ->selectRaw('jenis, COUNT(*) as count')
            ->get();

        $tanaman_by_lokasi = TanamanKebun::groupBy('lokasi_penanaman')
            ->selectRaw('lokasi_penanaman, COUNT(*) as count')
            ->get();

        $tanaman_terbaru = TanamanKebun::latest()->take(5)->get();

        return view('backend.dashboard', [
            'total_tanaman' => $total_tanaman,
            'tanaman_by_jenis' => $tanaman_by_jenis,
            'tanaman_by_lokasi' => $tanaman_by_lokasi,
            'tanaman_terbaru' => $tanaman_terbaru,
        ]);
    }
}
