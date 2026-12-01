<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
    'venue_id', 
    'event_date',
    'start_time',
    'end_time',
    'title',
    'type',
    'coach_name',
    'rank_category',
    'group_name',
    'description',
    'category_id',
    'is_closed_day'
];
protected $casts = [
    'event_date'  => 'date',
    'is_closed_day' => 'boolean',
];
public function venue()
{
    return $this->belongsTo(Venue::class);
}
public function category()
{
    return $this->belongsTo(EventCategory::class, 'category_id');
}
}