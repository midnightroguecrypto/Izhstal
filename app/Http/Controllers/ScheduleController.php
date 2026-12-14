<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Event;
use App\Models\EventCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $venues = Venue::all();
        $selectedVenueId = $request->input('venue_id', $venues->first()->id ?? null);
        
        $selectedDate = $request->input('date', now()->toDateString());
        $view = $request->input('view', 'week');
        
        $date = Carbon::parse($selectedDate);

        if ($view === 'day') {
            $startOfPeriod = $date->copy()->startOfDay();
            $endOfPeriod = $date->copy()->endOfDay();
        } elseif ($view === 'month') {
            $startOfPeriod = $date->copy()->startOfMonth();
            $endOfPeriod = $date->copy()->endOfMonth();
        } else {
            $startOfPeriod = $date->copy()->startOfWeek(Carbon::MONDAY);
            $endOfPeriod = $date->copy()->endOfWeek(Carbon::SUNDAY);
        }

        $events = Event::with('category')
            ->where('venue_id', $selectedVenueId)
            ->whereBetween('event_date', [$startOfPeriod->toDateString(), $endOfPeriod->toDateString()])
            ->orderBy('start_time')
            ->get();

        $eventsByDay = $events->groupBy(function($event) {
            return Carbon::parse($event->event_date)->toDateString();
        });

        $categories = EventCategory::all();

        if ($view === 'month') {
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();
            
            $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
            $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY);
            
            $weeks = [];
            $current = $startOfCalendar->copy();
            
            while ($current <= $endOfCalendar) {
                $week = [];
                for ($i = 0; $i < 7; $i++) {
                    $day = $current->copy();
                    $week[] = [
                        'date' => $day->toDateString(),
                        'day' => $day->format('d'),
                        'name' => $day->translatedFormat('D'),
                        'isToday' => $day->isToday(),
                        'isCurrentMonth' => $day->month === $date->month,
                    ];
                    $current->addDay();
                }
                $weeks[] = $week;
            }
            
            return view('schedule', compact(
                'venues', 'selectedVenueId', 'selectedDate', 'view',
                'weeks', 'eventsByDay', 'categories',
                'startOfPeriod', 'endOfPeriod'
            ));
        }

        $days = [];
        if ($view === 'day') {
            $days[] = [
                'date' => $date->toDateString(),
                'name' => $date->translatedFormat('D'),
                'day' => $date->format('d'),
                'month' => $date->translatedFormat('M'),
                'isToday' => $date->isToday(),
            ];
        } else {
            for ($i = 0; $i < 7; $i++) {
                $day = $startOfPeriod->copy()->addDays($i);
                $days[] = [
                    'date' => $day->toDateString(),
                    'name' => $day->translatedFormat('D'),
                    'day' => $day->format('d'),
                    'month' => $day->translatedFormat('M'),
                    'isToday' => $day->isToday(),
                ];
            }
        }

        return view('schedule', compact(
            'venues', 'selectedVenueId', 'selectedDate', 'view',
            'days', 'eventsByDay', 'categories',
            'startOfPeriod', 'endOfPeriod'
        ));
    }
}