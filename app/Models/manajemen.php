<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manajemen extends Model
{
    protected $table = 'manajemens';

    protected $fillable = [
        'barang_id',
        'kode_barang',
        'status',
        'foto',
        'slug'
    ];

    // relation to the aset (single aset record referenced by barang_id)
    public function aset()
    {
        return $this->belongsTo(tabel_aset_dasboard::class, 'barang_id');
    }

    public function pemeliharaans()
    {
        return $this->hasMany(Pemeliharaan::class, 'manajemen_id');
    }

    public function daftarLaporan()
    {
        return $this->hasMany(DaftarLaporan::class, 'manajemen_id');
    }

    // Backwards-compatible virtual attributes so older views that reference
    // nama_barang or kategori_barang will still work (proxied to related aset)
    public function getNamaBarangAttribute()
    {
        return $this->aset ? $this->aset->nama_barang : null;
    }

    public function getKategoriBarangAttribute()
    {
        return $this->aset ? $this->aset->kategori : null;
    }

}
