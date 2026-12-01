<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
public function index(Request $request)
{
    $venues = Venue::all();
    $selectedVenueId = $request->input('venue_id', $venues->first()->id ?? null);
    $selectedDate = $request->input('date', '2026-11-16');

    $selectedVenue = Venue::find($selectedVenueId);

    $dailyEvents = Event::with('category')
        ->where('venue_id', $selectedVenueId)
        ->where('event_date', $selectedDate)
        ->orderBy('start_time')
        ->get();

    $date = \Carbon\Carbon::parse($selectedDate);
    
     
    $startOfMonth = $date->copy()->startOfMonth()->toDateString();
    $endOfMonth = $date->copy()->endOfMonth()->toDateString();

    $monthEvents = Event::where('venue_id', $selectedVenueId)
        ->whereBetween('event_date', [$startOfMonth, $endOfMonth])
        ->get();

    $categories = \App\Models\EventCategory::all();

     
    if ($request->ajax()) {
        return view('partials.events-block', compact(
            'venues', 'selectedVenueId', 'selectedDate', 
            'dailyEvents', 'monthEvents', 'categories', 'selectedVenue'
        ));
    }

    return view('schedule', compact(
        'venues', 'selectedVenueId', 'selectedDate', 
        'dailyEvents', 'monthEvents', 'categories', 'selectedVenue'
    ));
}
}