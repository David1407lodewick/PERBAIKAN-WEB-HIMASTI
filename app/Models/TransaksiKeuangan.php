<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiKeuangan extends Model
{
    protected $table = 'transaksi_keuangan';

    protected $fillable = [
        'tanggal', 'jenis', 'kategori', 'nominal', 'keterangan', 'bukti', 'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'integer',
    ];

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'dicatat_oleh');
    }
}
