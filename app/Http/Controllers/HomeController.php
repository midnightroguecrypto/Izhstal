<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Venue;
use App\Models\News;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $venues = Venue::all();
        $selectedVenueId = $request->input('venue_id', $venues->first()->id ?? null);
        $selectedDate = $request->input('date', Carbon::now('Europe/Samara')->toDateString());
        $carbonDate = Carbon::parse($selectedDate);

        $query = Event::query();
        if ($selectedVenueId) {
            $query->where('venue_id', $selectedVenueId);
        }

        $dailyEvents = $query->clone()->whereDate('event_date', $selectedDate)->orderBy('start_time')->get();

        $startOfMonth = $carbonDate->copy()->startOfMonth()->toDateString();
        $endOfMonth = $carbonDate->copy()->endOfMonth()->toDateString();
        $monthEvents = $query->clone()->whereBetween('event_date', [$startOfMonth, $endOfMonth])->get();

        // Новости: последние 6 опубликованных
        $news = News::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(6)
            ->get();

        if ($request->ajax()) {
            return view('partials.events-block', compact('dailyEvents', 'monthEvents', 'selectedDate', 'venues', 'selectedVenueId'));
        }

        return view('welcome', compact('dailyEvents', 'monthEvents', 'selectedDate', 'venues', 'selectedVenueId', 'news'));
    }
}