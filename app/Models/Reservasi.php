<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    protected $fillable = [
        'kode',
        'user_id',
        'lapangan_id',
        'nama',
        'phone',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'total',
        'status',
        'catatan',
        // kolom pembayaran (Midtrans)
        'status_bayar',
        'order_id',
        'snap_token',
        'metode_bayar',
        'dibayar_pada',
    ];

    protected $casts = [
        'tanggal'      => 'date',
        'dibayar_pada' => 'datetime',
    ];

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
