<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasPublicImage;

    protected $table = 'anggota';

    protected string $imageAttribute = 'foto';

    protected $appends = ['image_url'];

    public const STATUS_AKTIF = 'Aktif';
    public const STATUS_TIDAK_AKTIF = 'Tidak Aktif';
    public const STATUS_ALUMNI = 'Alumni';

    public const STATUS_LIST = [
        self::STATUS_AKTIF,
        self::STATUS_TIDAK_AKTIF,
        self::STATUS_ALUMNI,
    ];

    protected $fillable = [
        'nim', 'nama', 'angkatan', 'kelas_id', 'program_studi', 'email',
        'no_hp', 'foto', 'bio', 'status', 'terakhir_login',
    ];

    protected $casts = [
        'angkatan' => 'integer',
        'terakhir_login' => 'datetime',
    ];

    public function adalahAktif(): bool
    {
        return ($this->status ?? self::STATUS_AKTIF) === self::STATUS_AKTIF;
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pendaftaranEvents(): HasMany
    {
        return $this->hasMany(PendaftaranEvent::class, 'anggota_id');
    }

    public function aspirasi(): HasMany
    {
        return $this->hasMany(Aspirasi::class, 'anggota_id');
    }

    public function pendaftarOprec(): HasMany
    {
        return $this->hasMany(PendaftarOprec::class, 'anggota_id');
    }

    public function permintaanTutor(): HasMany
    {
        return $this->hasMany(PermintaanTutor::class, 'anggota_id');
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class, 'anggota_id');
    }
}
