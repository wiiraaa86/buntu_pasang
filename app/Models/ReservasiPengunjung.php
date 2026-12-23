<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReservasiPengunjung extends Model
{
    protected $table = 'reservasi_pengunjungs';

    protected $guarded = [];

    public function paketWisata(): BelongsTo
    {
        return $this->belongsTo(PaketWisata::class, 'paket_wisata_id');
    }

    public function kuotaHarian(): BelongsTo
    {
        return $this->belongsTo(KuotaHarian::class, 'kuota_harian_id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'reservasi_id');
    }

    public function verifikasiTiket(): HasOne
    {
        return $this->hasOne(VerifikasiTiket::class, 'reservasi_id');
    }
}
