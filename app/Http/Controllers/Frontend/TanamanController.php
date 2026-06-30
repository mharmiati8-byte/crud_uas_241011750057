<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TanamanKebun;
use Illuminate\Http\Request;

class TanamanController extends Controller
{
    /**
     * Menampilkan daftar semua tanaman (halaman publik)
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = TanamanKebun::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('jenis')) {
            $query->filterByJenis($request->jenis);
        }

        if ($request->filled('lokasi')) {
            $query->filterByLokasi($request->lokasi);
        }

        $tanaman = $query->paginate(12)->withQueryString();
        $jenis_list = TanamanKebun::distinct()->pluck('jenis');
        $lokasi_list = TanamanKebun::distinct()->pluck('lokasi_penanaman');

        return view('frontend.tanaman', [
            'tanaman' => $tanaman,
            'jenis_list' => $jenis_list,
            'lokasi_list' => $lokasi_list,
            'search' => $request->search,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
        ]);
    }

    /**
     * Menampilkan detail tanaman secara publik
     *
     * @param TanamanKebun $tanamanKebun
     * @return \Illuminate\View\View
     */
    public function show(TanamanKebun $tanamanKebun)
    {
        $tanaman_terkait = TanamanKebun::where('jenis', $tanamanKebun->jenis)
            ->where('id', '!=', $tanamanKebun->id)
            ->take(4)
            ->get();

        return view('frontend.tanaman-detail', [
            'tanaman' => $tanamanKebun,
            'tanaman_terkait' => $tanaman_terkait,
        ]);
    }
}
