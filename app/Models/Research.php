<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Research extends Model
{
    protected $table = 'researches';

    protected $fillable = [
        'lecturer_id',
        'judul',
        'skema',
        'sumber_dana',
        'jumlah_dana',
        'tahun',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_dana' => 'decimal:2',
        ];
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
