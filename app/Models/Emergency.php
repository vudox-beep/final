<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emergency extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'latitude',
        'longitude',
        'accuracy',
        'description',
        'audio_path',
        'is_live',
    ];

    protected $casts = [
        'is_live' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'accuracy' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
