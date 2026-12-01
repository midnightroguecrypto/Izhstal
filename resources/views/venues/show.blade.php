@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/venue-page.css') }}">

 
<section class="venue-hero">
    <div class="venue-hero-image" style="background-image: url('{{ asset($building->images[0] ?? 'img/placeholder.jpg') }}');"></div>
    <div class="hero-overlay"></div>

    <div class="container hero-content-wrapper">
         
        <a href="{{ url()->previous() }}" class="back-link">← Назад</a>

         
        <div class="hero-bottom-content">
            <h1 class="hero-title">{{ $building->name }}</h1>
            <div class="hero-actions">
                <a href="#map-section" class="btn-hero">Посмотреть маршрут</a>
                <a href="#contacts-section" class="btn-hero">Контакты</a>
            </div>
        </div>
    </div>
</section>

 
 
<section class="info-numbers">
    <div class="container numbers-grid">
        
         
        <div class="number-item">
            <div class="number-val">
                {{ $building->spectator_capacity ? number_format($building->spectator_capacity, 0, ',', ' ') : '—' }}
            </div>
            <div class="number-label">человек<br>вместимость трибун</div>
        </div>

         
        <div class="number-item">
            <div class="number-val">{{ $halls->count() }}</div>
            <div class="number-label">залов<br>на объекте</div>
        </div>

         
        <div class="number-item">
            <div class="number-val">{{ $building->arena_size ?? '—' }}</div>
            <div class="number-label">размер<br>ледовой арены</div>
        </div>

         
        <div class="number-item">
            <div class="number-val">{{ $building->locker_rooms ?? '—' }}</div>
            <div class="number-label">раздевалок<br>для команд</div>
        </div>

    </div>
</section>

 
<section class="venue-gallery">
    <div class="container">
        <div class="gallery-slider" id="mainGallery">
            @forelse($building->images as $index => $image)
                <div class="slide-item {{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ asset($image) }}" alt="{{ $building->name }} - Фото {{ $index + 1 }}">
                </div>
            @empty
                <div class="slide-item active"><img src="{{ asset('img/placeholder.jpg') }}" alt="Нет фото"></div>
            @endforelse

             
            <div class="gallery-controls">
                <span class="gallery-count" id="galleryCounter">01 / 01</span>
                <button type="button" class="gallery-btn prev" id="btnPrev" aria-label="Назад">←</button>
                <button type="button" class="gallery-btn next" id="btnNext" aria-label="Вперёд">→</button>
            </div>
        </div>
    </div>
</section>

 
<section class="venue-description-section">
    <div class="container">
        <div class="description-text">
            <p>{{ $building->description }}</p>
            @if(isset($building->features) && is_array($building->features))
                <div class="features-list-wrapper">
                    @foreach($building->features as $feature)<p>{{ $feature }}</p>@endforeach
                </div>
            @endif
        </div>
    </div>
</section>

 
<section class="map-section" id="map-section">
    <div class="container">
        <h2 class="section-title-map">Посмотреть маршрут</h2>

        @if($building->map_iframe)
            <div class="map-container map-iframe-wrapper">
                {!! $building->map_iframe !!}
            </div>
        @else
            <div class="map-container">
                <div class="map-placeholder">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Карта пока не добавлена</span>
                </div>
            </div>
        @endif
    </div>
</section>

 
<section class="contacts-section" id="contacts-section">
    <div class="container">
        <h2 class="contacts-title">Контакты</h2>
        <div class="contacts-row">
            <div class="contact-item"><span class="contact-label">Телефон:</span><a href="tel:+73412572051" class="contact-value">+7 (3412) 57-20-51</a></div>
            <div class="contact-item"><span class="contact-label">Адрес:</span><span class="contact-value">{{ $building->address ?? 'Адрес не указан' }}</span></div>
        </div>
        <div class="share-block"><span>Поделиться:</span><div class="share-icons"><a href="#" title="VK">VK</a><a href="#" title="Telegram">TG</a></div></div>
    </div>
</section>


<script>
(function () {
    function init() {
        const slider = document.getElementById('mainGallery');
        if (!slider) return;

        const slides = slider.querySelectorAll('.slide-item');
        const counter = document.getElementById('galleryCounter');
        const btnPrev = document.getElementById('btnPrev');
        const btnNext = document.getElementById('btnNext');

        if (!slides.length || !btnPrev || !btnNext) return;

        let current = 0;
        const total = slides.length;
        let isAnimating = false;

         
        function preloadImages() {
            slides.forEach(slide => {
                const img = slide.querySelector('img');
                if (img && img.src) {
                    new Image().src = img.src;
                }
            });
        }
        preloadImages();

         
        function render(direction) {
            slides.forEach((slide, index) => {
                slide.classList.remove('active', 'prev', 'next', 'hidden');

                if (index === current) {
                    slide.classList.add('active');
                } else if (direction === 'next') {
                     
                    if (index < current) {
                        slide.classList.add('prev');
                    } else {
                        slide.classList.add(index === current + 1 ? 'next' : 'hidden');
                    }
                } else if (direction === 'prev') {
                     
                    if (index > current) {
                        slide.classList.add('next');
                    } else {
                        slide.classList.add(index === current - 1 ? 'prev' : 'hidden');
                    }
                } else {
                     
                    slide.classList.add(index < current ? 'prev' : (index === current + 1 ? 'next' : 'hidden'));
                }
            });

            if (counter) {
                counter.textContent =
                    String(current + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
            }
        }

         
        function goNext() {
            if (isAnimating) return;
            isAnimating = true;
            slider.classList.add('animating');

            current = (current + 1) % total;
            render('next');

            setTimeout(() => {
                isAnimating = false;
                slider.classList.remove('animating');
            }, 700);  
        }

         
        function goPrev() {
            if (isAnimating) return;
            isAnimating = true;
            slider.classList.add('animating');

            current = (current - 1 + total) % total;
            render('prev');

            setTimeout(() => {
                isAnimating = false;
                slider.classList.remove('animating');
            }, 700);
        }

        btnNext.addEventListener('click', goNext);
        btnPrev.addEventListener('click', goPrev);

         
        let touchStartX = 0;
        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });

        slider.addEventListener('touchend', (e) => {
            const touchEndX = e.changedTouches[0].clientX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 50) {
                if (diff > 0) goNext();
                else goPrev();
            }
        }, { passive: true });

         
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') goNext();
            if (e.key === 'ArrowLeft') goPrev();
        });

         
        render('init');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>

@endsection