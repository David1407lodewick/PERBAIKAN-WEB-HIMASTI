<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodeKas extends Model
{
    protected $table = 'periode_kas';

    protected $fillable = ['nama', 'bulan', 'tahun', 'nominal_per_kelas', 'tenggat_bayar'];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'nominal_per_kelas' => 'integer',
        'tenggat_bayar' => 'date',
    ];

    public const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranKasKelas::class, 'periode_kas_id');
    }

    public static function formatNama(int $bulan, int $tahun): string
    {
        return (self::NAMA_BULAN[$bulan] ?? "Bulan {$bulan}") . ' ' . $tahun;
    }
}
