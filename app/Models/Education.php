<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'lecturer_id',
        'jenjang',
        'institusi',
        'jurusan',
        'tahun_mulai',
        'tahun_selesai',
        'gelar',
        'sort_order',
    ];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
