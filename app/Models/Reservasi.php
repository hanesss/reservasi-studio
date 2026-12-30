<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $fillable = [
        'id_reservasi',
        'studio_id',
        'pelanggan_id',
        'tanggal',
        'jam_mulai',
        'durasi',
        'total_biaya',
        'status_reservasi',
    ];

    // Setiap satu reservasi dimiliki oleh satu studio dan satu pelanggan
    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
