<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'address', 'description', 'area',
        'spectator_capacity', 'arena_size', 'locker_rooms',
        'features', 'images', 'map_iframe'
    ];

     
    protected $casts = [
        'features' => 'array',
        'images'   => 'array',
        'spectator_capacity' => 'integer',
        'locker_rooms' => 'integer',
    ];

    public function venues()
    {
        return $this->hasMany(Venue::class);  
    }
}