<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'location',
        'event_date',
        'max_attendees',
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];

    // Calculate remaining attendee spots
    public function getRemainingAttendeesAttribute()
    {
        return $this->max_attendees;
    }

    // Get event status (past, today, future)
    public function getStatusAttribute()
    {
        $today = now()->startOfDay();
        $eventDate = $this->event_date->startOfDay();

        if ($eventDate < $today) {
            return 'past';
        } elseif ($eventDate->isSameDay($today)) {
            return 'today';
        } else {
            return 'future';
        }
    }
}
