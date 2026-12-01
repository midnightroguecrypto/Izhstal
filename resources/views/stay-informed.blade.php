@extends('layouts.app')


    <link rel="stylesheet" href="{{ asset('css/stay-informed.css') }}">


@section('title', 'Будь в курсе | Ледовый дворец «Ижсталь»')

@section('content')
<section class="stay-informed-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">СЛЕДИТЕ ЗА ЖИЗНЬЮ ДВОРЦА</span>
            <h1 class="page-title">Будь в курсе</h1>
        </div>

<div class="info-section" id="events">
    <h2 class="section-subtitle">Ближайшие события</h2>
    <div class="events-list">
        @forelse($events as $event)
            <div class="event-item" style="border-left-color: {{ $event->category->color ?? '#ccc' }}; ы}}20;">
                <div class="event-date">
                    {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}
                    @if($event->start_time)
                        <span class="event-time">{{ substr($event->start_time, 0, 5) }}</span>
                    @endif
                </div>
                <div class="event-info">
                    <h3>{{ $event->title }}</h3>
                    @if($event->venue)
                        <p class="event-venue">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            {{ $event->venue->name }}
                        </p>
                    @endif
                    @if($event->category)
                        <span class="event-category" style="color: {{ $event->category->color }};">
                            {{ $event->category->name }}
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <p style="text-align: center; color: #64758C;">Ближайших событий пока нет.</p>
        @endforelse
    </div>

     
    <div class="event-legend">
        <h3>Обозначения типов событий:</h3>
        <div class="legend-items">
            @foreach(\App\Models\EventCategory::all() as $cat)
                <span class="legend-item" style="border-color: {{ $cat->color }};">
                    <span class="legend-dot" style="background: {{ $cat->color }};"></span>
                    {{ $cat->name }}
                </span>
            @endforeach
        </div>
    </div>
</div>
         
        <div class="info-section" id="news">
            <h2 class="section-subtitle">Новости</h2>
            <div class="news-grid">
                @foreach($news as $item)
                    <div class="news-card">
                        @if($item->image)
                            <div class="news-image">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                            </div>
                        @endif
                        <div class="news-content">
                            <div class="news-date">{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}</div>
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->excerpt }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

         
        <div class="info-section" id="gallery">
            <h2 class="section-subtitle">Фотогалерея</h2>
            <div class="gallery-grid">
                @foreach($gallery as $item)
                    <div class="gallery-item">
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->caption ?? 'Фото' }}">
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hash = window.location.hash;
        if (hash) {
            const target = document.querySelector(hash);
            if (target) {
                setTimeout(() => {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            }
        }
    });
</script>
@endsection