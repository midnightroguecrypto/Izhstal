<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\News;
use App\Models\GalleryItem;

class StayInformedController extends Controller
{
  public function index()
{
$events = Event::with(['venue', 'category'])
    ->where('event_date', '>=', now()->format('Y-m-d'))
    ->orderBy('event_date', 'asc')
    ->take(5)
    ->get();
    $news = News::orderBy('published_at', 'desc')->take(6)->get();
    $gallery = GalleryItem::orderBy('id', 'desc')->take(8)->get();

    return view('stay-informed', compact('events', 'news', 'gallery'));
}
}