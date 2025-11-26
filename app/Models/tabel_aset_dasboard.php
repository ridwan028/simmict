<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tabel_aset_dasboard extends Model
{
    protected $table = 'aset_tabel';

    protected $fillable = [
        'nama_barang',
        'asal_aset',
        'kategori ',
        'aktif',
        'rusak',
        'maintenance',
        'total',
    ];

    public function manajemen()
    {
        return $this->hasMany(Manajemen::class,'barang_id');
    }
}
