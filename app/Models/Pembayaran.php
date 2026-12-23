<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'batas_waktu_1jam' => 'datetime',
            'waktu_bayar' => 'datetime',
        ];
    }

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(ReservasiPengunjung::class, 'reservasi_id');
    }
}
