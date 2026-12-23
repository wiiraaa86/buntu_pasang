<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketWisata extends Model
{
    protected $table = 'paket_wisatas';

    protected $guarded = [];

    public function reservasiPengunjungs(): HasMany
    {
        return $this->hasMany(ReservasiPengunjung::class, 'paket_wisata_id');
    }
}
