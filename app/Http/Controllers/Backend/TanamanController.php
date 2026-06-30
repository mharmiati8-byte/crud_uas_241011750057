<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TanamanKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TanamanController extends Controller
{
    /**
     * Menampilkan daftar semua tanaman kebun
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

        $tanaman = $query->paginate(10)->withQueryString();
        $jenis_list = TanamanKebun::distinct()->pluck('jenis');
        $lokasi_list = TanamanKebun::distinct()->pluck('lokasi_penanaman');

        return view('backend.tanaman.index', [
            'tanaman' => $tanaman,
            'jenis_list' => $jenis_list,
            'lokasi_list' => $lokasi_list,
            'search' => $request->search,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
        ]);
    }

    /**
     * Menampilkan form create tanaman kebun baru
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.tanaman.create');
    }

    /**
     * Menyimpan tanaman kebun baru ke database
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tanaman' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'umur' => 'required|integer|min:0|max:500',
            'lokasi_penanaman' => 'required|string|max:100',
            'jenis_perawatan' => 'required|string|max:100',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable|string|max:1000',
        ], [
            'nama_tanaman.required' => 'Nama tanaman harus diisi',
            'nama_tanaman.max' => 'Nama tanaman maksimal 100 karakter',
            'jenis.required' => 'Jenis tanaman harus diisi',
            'umur.required' => 'Umur tanaman harus diisi',
            'umur.integer' => 'Umur harus berupa angka',
            'umur.min' => 'Umur tidak boleh negatif',
            'lokasi_penanaman.required' => 'Lokasi penanaman harus diisi',
            'jenis_perawatan.required' => 'Jenis perawatan harus diisi',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('tanaman', 'public');
        }

        TanamanKebun::create($validated);

        return redirect()->route('tanaman.index')
            ->with('success', 'Tanaman kebun berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail tanaman kebun
     *
     * @param TanamanKebun $tanamanKebun
     * @return \Illuminate\View\View
     */
    public function show(TanamanKebun $tanaman)
    {
        return view('backend.tanaman.show', [
            'tanaman' => $tanaman,
        ]);
    }

    /**
     * Menampilkan form edit tanaman kebun
     *
     * @param TanamanKebun $tanaman
     * @return \Illuminate\View\View
     */
    public function edit(TanamanKebun $tanaman)
    {
        return view('backend.tanaman.edit', [
            'tanaman' => $tanaman,
        ]);
    }

    /**
     * Memperbarui data tanaman kebun
     *
     * @param Request $request
     * @param TanamanKebun $tanaman
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, TanamanKebun $tanaman)
    {
        $validated = $request->validate([
            'nama_tanaman' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'umur' => 'required|integer|min:0|max:500',
            'lokasi_penanaman' => 'required|string|max:100',
            'jenis_perawatan' => 'required|string|max:100',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable|string|max:1000',
        ], [
            'nama_tanaman.required' => 'Nama tanaman harus diisi',
            'nama_tanaman.max' => 'Nama tanaman maksimal 100 karakter',
            'jenis.required' => 'Jenis tanaman harus diisi',
            'umur.required' => 'Umur tanaman harus diisi',
            'umur.integer' => 'Umur harus berupa angka',
            'umur.min' => 'Umur tidak boleh negatif',
            'lokasi_penanaman.required' => 'Lokasi penanaman harus diisi',
            'jenis_perawatan.required' => 'Jenis perawatan harus diisi',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        if ($request->hasFile('gambar')) {
            if ($tanaman->gambar) {
                Storage::disk('public')->delete($tanaman->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('tanaman', 'public');
        }

        $tanaman->update($validated);

        return redirect()->route('tanaman.index')
            ->with('success', 'Data tanaman kebun berhasil diperbarui!');
    }

    /**
     * Menghapus tanaman kebun
     *
     * @param TanamanKebun $tanaman
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(TanamanKebun $tanaman)
    {
        if ($tanaman->gambar) {
            Storage::disk('public')->delete($tanaman->gambar);
        }

        $tanaman->delete();

        return redirect()->route('tanaman.index')
            ->with('success', 'Data tanaman kebun berhasil dihapus!');
    }

    /**
     * Export data tanaman ke PDF
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function exportPDF(Request $request)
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

        $tanaman = $query->get();

        $pdf = Pdf::loadView('backend.tanaman.pdf', [
            'tanaman' => $tanaman,
        ]);

        return $pdf->stream('data-tanaman-kebun.pdf');
    }
}
