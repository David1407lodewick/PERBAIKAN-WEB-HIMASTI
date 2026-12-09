<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

/**
 * BR-16: Log aktivitas tidak dapat diubah atau dihapus oleh siapa pun.
 */
class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    public $timestamps = false;

    protected $fillable = ['akun_id', 'modul', 'aktivitas', 'keterangan', 'waktu'];

    protected $casts = ['waktu' => 'datetime'];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new RuntimeException('Log aktivitas bersifat hanya-baca dan tidak dapat diubah.');
        });
        static::deleting(function () {
            throw new RuntimeException('Log aktivitas bersifat hanya-baca dan tidak dapat dihapus.');
        });
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'akun_id');
    }
}
