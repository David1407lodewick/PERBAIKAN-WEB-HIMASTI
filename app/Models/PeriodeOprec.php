<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class PeriodeOprec extends Model
{
    protected $table = 'periode_oprec';

    protected $fillable = ['periode_id', 'nama', 'tanggal_buka', 'tanggal_tutup'];

    protected $casts = [
        'tanggal_buka' => 'date',
        'tanggal_tutup' => 'date',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(PendaftarOprec::class, 'periode_oprec_id');
    }

    public function sedangDibuka(): bool
    {
        $today = Carbon::today();
        return $this->tanggal_buka && $this->tanggal_tutup
            && $today->betweenIncluded($this->tanggal_buka, $this->tanggal_tutup);
    }
}
