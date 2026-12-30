<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $fillable = [
        'id_studio',
        'nama_studio',
        'tipe_ruangan',
        'harga_per_jam',
        'tersedia',
    ];

    // Satu studio bisa muncul di banyak transaksi reservasi    
    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}
