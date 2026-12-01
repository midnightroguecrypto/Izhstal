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
        $selectedDate = $request->input('date', now()->toDateString());
        $date = Carbon::parse($selectedDate);

        $venues = Venue::orderBy('name')->get();
        $selectedVenueId = $request->input('venue_id', $venues->first()?->id);

        $dailyEvents = Event::where('event_date', $selectedDate)
            ->where('venue_id', $selectedVenueId)
            ->with('category')
            ->orderBy('start_time')
            ->get();

        $startOfMonth = $date->copy()->startOfMonth()->toDateString();
        $endOfMonth = $date->copy()->endOfMonth()->toDateString();

        $monthEvents = Event::where('venue_id', $selectedVenueId)
            ->whereBetween('event_date', [$startOfMonth, $endOfMonth])
            ->get();

        $categories = EventCategory::orderBy('name')->get();

        return view('admin.schedule', compact(
            'venues', 'selectedVenueId', 'selectedDate',
            'dailyEvents', 'monthEvents', 'date', 'categories'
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