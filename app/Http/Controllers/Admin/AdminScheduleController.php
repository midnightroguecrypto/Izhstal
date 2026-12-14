<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminScheduleController extends Controller
{
   public function index(Request $request)
{
    $venues = Venue::orderBy('name')->get();
    $selectedVenueId = $request->input('venue_id', $venues->first()?->id);

    $selectedDate = $request->input('date', now()->toDateString());
    $view = $request->input('view', 'week');

    $date = Carbon::parse($selectedDate);

    if ($view === 'day') {
        $startOfPeriod = $date->copy()->startOfDay();
        $endOfPeriod   = $date->copy()->endOfDay();
    } elseif ($view === 'month') {
        $startOfPeriod = $date->copy()->startOfMonth();
        $endOfPeriod   = $date->copy()->endOfMonth();
    } else {
        $startOfPeriod = $date->copy()->startOfWeek(Carbon::MONDAY);
        $endOfPeriod   = $date->copy()->endOfWeek(Carbon::SUNDAY);
    }

    $events = Event::with('category')
        ->where('venue_id', $selectedVenueId)
        ->whereBetween('event_date', [$startOfPeriod->toDateString(), $endOfPeriod->toDateString()])
        ->orderBy('start_time')
        ->get();

    $eventsByDay = $events->groupBy(function ($event) {
        return Carbon::parse($event->event_date)->toDateString();
    });

    $categories = EventCategory::orderBy('name')->get();

    // Для режима "месяц"
    $weeks = [];
    if ($view === 'month') {
        $startOfCalendar = $startOfPeriod->copy()->startOfWeek(Carbon::MONDAY);
        $endOfCalendar   = $endOfPeriod->copy()->endOfWeek(Carbon::SUNDAY);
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
    }

    // Для режима "день/неделя"
    $days = [];
    if ($view === 'day') {
        $days[] = [
            'date' => $date->toDateString(),
            'name' => $date->translatedFormat('D'),
            'day' => $date->format('d'),
            'month' => $date->translatedFormat('M'),
            'isToday' => $date->isToday(),
        ];
    } elseif ($view === 'week') {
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

    // Для сайдбара/календаря (если оставляете старую часть)
    $dailyEvents = $events->filter(function ($e) use ($selectedDate) {
        return Carbon::parse($e->event_date)->toDateString() === $selectedDate;
    })->values();

    $monthEvents = $events->filter(function ($e) use ($date) {
        return Carbon::parse($e->event_date)->month === $date->month
            && Carbon::parse($e->event_date)->year === $date->year;
    })->values();

    return view('admin.schedule', compact(
        'venues', 'selectedVenueId', 'selectedDate', 'view',
        'days', 'weeks', 'eventsByDay', 'categories',
        'startOfPeriod', 'endOfPeriod',
        'dailyEvents', 'monthEvents', 'date'
    ));
}
    public function storeSlot(Request $request)
    {
        $validated = $request->validate([
            'venue_id'      => 'required|exists:venues,id',
            'event_date'    => 'required|date',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'title'         => 'required|string|max:255',
            'category_id'   => 'required|exists:event_categories,id',
            'coach_name'    => 'nullable|string|max:255',
            'rank_category' => 'nullable|string|max:255',
            'group_name'    => 'nullable|string|max:255',
        ]);

         
        $overlap = Event::where('venue_id', $validated['venue_id'])
            ->where('event_date', $validated['event_date'])
            ->whereTime('start_time', '<', $validated['end_time'])
            ->whereTime('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Время пересекается с другим событием'], 422);
            }
            return back()->with('error', 'Время пересекается с другим событием')->withInput();
        }

        if (empty($validated['category_id'])) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Выберите категорию события'], 422);
            }
            return back()->with('error', 'Выберите категорию события')->withInput();
        }

         
        $validated['status'] = $request->has('is_booked') ? 'booked' : 'active';

        Event::create($validated);

        if ($request->ajax()) {
            session()->flash('success', 'Слот добавлен');
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Слот добавлен');
    }

    public function updateSlot(Request $request, Event $event)
    {
        $validated = $request->validate([
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'title'         => 'required|string|max:255',
            'category_id'   => 'required|exists:event_categories,id',
            'coach_name'    => 'nullable|string|max:255',
            'rank_category' => 'nullable|string|max:255',
            'group_name'    => 'nullable|string|max:255',
        ]);

         
        $overlap = Event::where('venue_id', $event->venue_id)
            ->where('event_date', $event->event_date)
            ->where('id', '!=', $event->id)
            ->whereTime('start_time', '<', $validated['end_time'])
            ->whereTime('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Время пересекается с другим событием'], 422);
            }
            return back()->with('error', 'Время пересекается с другим событием')->withInput();
        }

         
        $validated['status'] = $request->has('is_booked') ? 'booked' : 'active';

        $event->update($validated);

        if ($request->ajax()) {
            session()->flash('success', 'Слот обновлён');
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Слот обновлён');
    }

    public function destroySlot(Event $event)
    {
        $event->delete();

        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Слот удалён');
    }
    public function toggleDay(Request $request)
    {
         
        $validated = $request->validate([
            'date' => 'required|date',
            'venue_id' => 'required|exists:venues,id'
        ]);

        $date = $validated['date'];
        $venueId = $validated['venue_id'];

         
        $events = Event::where('event_date', $date)
            ->where('venue_id', $venueId)
            ->get();

        if ($events->isEmpty()) {
            return back()->with('error', 'На этот день нет событий для изменения статуса');
        }

         
        $allBooked = $events->every(fn($e) => $e->status === 'booked');

         
        $newStatus = $allBooked ? 'active' : 'booked';

         
        Event::where('event_date', $date)
             ->where('venue_id', $venueId)
             ->update(['status' => $newStatus]);

        $message = $allBooked 
            ? 'День разблокирован' 
            : 'День заблокирован';

        return back()->with('success', $message);
    }
}