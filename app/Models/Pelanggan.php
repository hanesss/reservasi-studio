<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = [
        'id_pelanggan',
        'nama_pelanggan',
        'no_hp',
    ];

    // Satu pelanggan bisa melakukan banyak reservasi
    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}
