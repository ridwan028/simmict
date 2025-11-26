<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pemeliharaan extends Model
{
    protected $table = 'pemeliharaans';
    protected $fillable = [
        'manajemen_id',
        'tanggal_jadwal',
        'status',

    ];

    public function manajemen()
    {
        return $this->belongsTo(Manajemen::class,'manajemen_id');
    }
}
