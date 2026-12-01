<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'address', 'description', 'features', 'gallery', 'map_link',
    ];

    protected $casts = [
        'features' => 'array',
        'gallery' => 'array',
    ];

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function halls()
    {
        return $this->hasMany(Hall::class);
    }
}