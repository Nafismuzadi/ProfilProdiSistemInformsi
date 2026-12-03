<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    protected $fillable = [
        'lecturer_id',
        'judul',
        'penulis',
        'jurnal',
        'tahun',
        'jenis',
        'doi',
        'url',
        'indeks',
    ];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
