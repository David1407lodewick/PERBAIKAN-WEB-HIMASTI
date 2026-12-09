<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kandidat extends Model
{
    use HasPublicImage;

    protected $table = 'kandidat';

    protected string $imageAttribute = 'foto';

    protected $appends = ['image_url'];

    protected $fillable = [
        'pemira_id', 'nomor_urut', 'nama', 'foto', 'visi', 'misi', 'perolehan_suara',
    ];

    protected $casts = [
        'nomor_urut' => 'integer',
        'perolehan_suara' => 'integer',
    ];

    public function pemira(): BelongsTo
    {
        return $this->belongsTo(Pemira::class, 'pemira_id');
    }
}
