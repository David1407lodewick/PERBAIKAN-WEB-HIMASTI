<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Pemira extends Model
{
    protected $table = 'pemira';

    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'hasil_diumumkan'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'hasil_diumumkan' => 'boolean',
    ];

    public function kandidat(): HasMany
    {
        return $this->hasMany(Kandidat::class, 'pemira_id')->orderBy('nomor_urut');
    }

    /**
     * BR-13: Hasil Pemira hanya dapat diumumkan setelah tanggal selesai Pemira.
     */
    public function bolehUmumkanHasil(): bool
    {
        return $this->tanggal_selesai !== null && $this->tanggal_selesai->endOfDay()->isPast();
    }
}
