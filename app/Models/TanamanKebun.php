<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TanamanKebun extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'tanaman_kebun';

    /**
     * Mass assignable attributes
     * Kolom yang boleh di-isi secara langsung melalui create() atau update()
     *
     * @var array
     */
    protected $fillable = [
        'nama_tanaman',
        'jenis',
        'umur',
        'lokasi_penanaman',
        'jenis_perawatan',
        'gambar',
        'deskripsi',
    ];

    /**
     * Casts untuk mengkonversi tipe data
     *
     * @var array<string,string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'umur' => 'integer',
    ];

    /**
     * Accessor untuk mendapatkan URL gambar
     * Penggunaan: $tanaman->gambar_url
     *
     * @return string
     */
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return asset('images/no-image.png');
    }

    /**
     * Scope untuk filter berdasarkan jenis
     * Penggunaan: TanamanKebun::filterByJenis('Bunga')->get()
     *
     * @param $query
     * @param $jenis
     * @return mixed
     */
    public function scopeFilterByJenis($query, $jenis)
    {
        if ($jenis) {
            return $query->where('jenis', $jenis);
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan lokasi penanaman
     * Penggunaan: TanamanKebun::filterByLokasi('Taman A')->get()
     *
     * @param $query
     * @param $lokasi
     * @return mixed
     */
    public function scopeFilterByLokasi($query, $lokasi)
    {
        if ($lokasi) {
            return $query->where('lokasi_penanaman', $lokasi);
        }
        return $query;
    }

    /**
     * Scope untuk pencarian berdasarkan nama
     * Penggunaan: TanamanKebun::search('mawar')->get()
     *
     * @param $query
     * @param $search
     * @return mixed
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where('nama_tanaman', 'like', '%' . $search . '%')
                        ->orWhere('jenis', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%');
        }
        return $query;
    }
}
