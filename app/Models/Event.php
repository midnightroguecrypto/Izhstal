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
/**
 * Событие на весь день: начинается не позже начала видимой сетки (06:00)
 * и заканчивается не раньше 23:00 (сетка заканчивается в 24:00).
 * end_time 00:00 считается концом дня (24:00).
 */
public function isAllDay(): bool
{
    if ($this->is_closed_day) {
        return true;
    }

    if (!$this->start_time || !$this->end_time) {
        return false;
    }

    $startTotal = (int) substr((string) $this->start_time, 0, 2) * 60
        + (int) substr((string) $this->start_time, 3, 2);
    $endTotal = (int) substr((string) $this->end_time, 0, 2) * 60
        + (int) substr((string) $this->end_time, 3, 2);

    if ($endTotal <= $startTotal) {
        $endTotal += 24 * 60;
    }

    return $startTotal <= 6 * 60 && $endTotal >= 23 * 60;
}

public function venue()
{
    return $this->belongsTo(Venue::class);
}
public function category()
{
    return $this->belongsTo(EventCategory::class, 'category_id');
}
}