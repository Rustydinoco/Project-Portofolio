<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RadarReaction extends Model
{
    protected $primaryKey = 'slug';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'slug',
        'insightful_count',
    ];

    protected function casts(): array
    {
        return [
            'insightful_count' => 'integer',
        ];
    }
}
