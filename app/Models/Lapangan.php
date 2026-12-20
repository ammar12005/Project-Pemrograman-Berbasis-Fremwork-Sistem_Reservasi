<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    protected $fillable = [
        'nama',
        'lantai',
        'harga',
        'deskripsi',
        'gambar',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
