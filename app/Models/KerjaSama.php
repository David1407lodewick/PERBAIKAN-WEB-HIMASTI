<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KerjaSama extends Model
{
    protected $table = 'kerja_sama';

    protected $fillable = ['nama', 'email', 'instansi', 'jenis', 'pesan', 'status', 'catatan'];
}
