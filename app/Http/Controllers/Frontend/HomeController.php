<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TanamanKebun;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (homepage)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $tanaman_terbaru = TanamanKebun::latest()->take(6)->get();
        $total_tanaman = TanamanKebun::count();
        $jenis_count = TanamanKebun::distinct()->count('jenis');

        return view('frontend.home', [
            'tanaman_terbaru' => $tanaman_terbaru,
            'total_tanaman' => $total_tanaman,
            'jenis_count' => $jenis_count,
        ]);
    }
}
