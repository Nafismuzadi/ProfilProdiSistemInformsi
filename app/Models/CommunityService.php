<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityService extends Model
{
    protected $fillable = [
        'lecturer_id',
        'judul',
        'lokasi',
        'tahun',
        'sumber_dana',
    ];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
