<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranKasKelas extends Model
{
    protected $table = 'pembayaran_kas_kelas';

    public const STATUS_BELUM = 'Belum Bayar';
    public const STATUS_SUDAH = 'Sudah Bayar';

    protected $fillable = [
        'periode_kas_id', 'kelas_id', 'status', 'tanggal_bayar',
        'nominal', 'catatan', 'transaksi_keuangan_id', 'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal' => 'integer',
    ];

    public function periodeKas(): BelongsTo
    {
        return $this->belongsTo(PeriodeKas::class, 'periode_kas_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function transaksiKeuangan(): BelongsTo
    {
        return $this->belongsTo(TransaksiKeuangan::class, 'transaksi_keuangan_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'dicatat_oleh');
    }
}
