<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'name',
        'slug',
        'description',
        'features',
        'gallery',
    ];

    protected $casts = [
        'features' => 'array',
        'gallery' => 'array',
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
}