<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Manajemen;

class DaftarLaporan extends Model
{
    protected $table = 'daftar_laporan';
    protected $fillable = [
        'user_id',
        'manajemen_id',
        'jenis_barang',
        'deskripsi',
        'foto',
        'status',
        'tanggal_laporan',
        'slug',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function manajemen()
    {
        return $this->belongsTo(Manajemen::class, 'manajemen_id');
    }
}
