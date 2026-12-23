<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiTiket extends Model
{
    protected $table = 'verifikasi_tikets';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'waktu_scan' => 'datetime',
        ];
    }

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(ReservasiPengunjung::class, 'reservasi_id');
    }

    public function penjaga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penjaga_id');
    }
}
