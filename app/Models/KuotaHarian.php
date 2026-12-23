<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KuotaHarian extends Model
{
    protected $table = 'kuota_harians';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function reservasiPengunjungs(): HasMany
    {
        return $this->hasMany(ReservasiPengunjung::class, 'kuota_harian_id');
    }
}
