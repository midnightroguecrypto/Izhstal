@extends('layouts.app')

@section('content')

    {{-- ================= СЛАЙДЕР ================= --}}
    <section class="hero-slider-custom">
        <div class="slider-container" id="customSlider">

            <div class="slide active" style="background-image: url('{{ asset('img/1 хоккей вхл.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Хоккейный клуб «Ижсталь»</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide1">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/2 фигурное катание.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Фигурное катание</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide3">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/3 детский хоккей.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Детский хоккей</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide4">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/4 керлинг 2.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Керлинг</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide5">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/5 следж - хоккей.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Следж-хоккей</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide6">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/6-1 плавание.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Плавание</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide7">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/7-1 тренажерный зал.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Тренажёрный зал</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide8">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/8 командные виды спорта.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Командные виды спорта</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide9">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>

            <div class="slide" style="background-image: url('{{ asset('img/11 массовое катание.jpg') }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content container">
                    <h1 class="hero-title">Массовое катание</h1>
                    <div class="hero-actions">
                        <button class="btn-primary open-modal" data-id="slide10">Подробнее</button>
                        <a href="{{ route('contacts') }}" class="btn-outline">Задать вопрос</a>
                    </div>
                </div>
            </div>
        </div>

        <button class="slider-arrow left" id="prevSlide">‹</button>
        <button class="slider-arrow right" id="nextSlide">›</button>

        <div class="slider-dots" id="sliderDots"></div>
    </section>

    {{-- ================= СТАТИСТИКА ================= --}}
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div class="stat-number">65+</div>
                    <div class="stat-label">Лет истории клуба</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                        </svg>
                    </div>
                    <div class="stat-number">9</div>
                    <div class="stat-label">Видов спорта</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Воспитанников</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                            <path d="m8 10 1.5-3 1.5 3"/>
                            <path d="m13 10 1.5-3 1.5 3"/>
                        </svg>
                    </div>
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Наград и титулов</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= СЕКЦИИ ================= --}}
    <section class="sports-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Наши секции и направления</h2>
                <p class="section-subtitle">Выберите вид спорта, который подходит именно вам</p>
            </div>

            <div class="sports-grid">
                <div class="sport-card">
                    <div class="sport-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                            <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                            <line x1="9" y1="9" x2="9.01" y2="9"/>
                            <line x1="15" y1="9" x2="15.01" y2="9"/>
                        </svg>
                    </div>
                    <h3 class="sport-title">Хоккей</h3>
                    <p class="sport-desc">ВХЛ, детский хоккей, следж-хоккей. Тренировки для всех уровней подготовки.</p>
                </div>

                <div class="sport-card">
                    <div class="sport-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <h3 class="sport-title">Фигурное катание</h3>
                    <p class="sport-desc">Школа фигурного катания. Набор детей с 6 лет. Профессиональные тренеры.</p>
                </div>

                <div class="sport-card">
                    <div class="sport-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="12" r="6"/>
                            <circle cx="12" cy="12" r="2"/>
                        </svg>
                    </div>
                    <h3 class="sport-title">Керлинг</h3>
                    <p class="sport-desc">Командная игра на льду. Подходит для любого возраста и уровня подготовки.</p>
                </div>

                <div class="sport-card">
                    <div class="sport-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                            <path d="M2 16c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                            <path d="M7 8c0-1.1.9-2 2-2s2 .9 2 2"/>
                            <path d="M13 8c0-1.1.9-2 2-2s2 .9 2 2"/>
                        </svg>
                    </div>
                    <h3 class="sport-title">Плавание</h3>
                    <p class="sport-desc">Бассейн с комфортной температурой. Свободное плавание и занятия с тренером.</p>
                </div>

                <div class="sport-card">
                    <div class="sport-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 5v14"/>
                            <path d="M18 5v14"/>
                            <path d="M6 12h12"/>
                            <rect x="2" y="7" width="4" height="10" rx="1"/>
                            <rect x="18" y="7" width="4" height="10" rx="1"/>
                        </svg>
                    </div>
                    <h3 class="sport-title">Тренажёрный зал</h3>
                    <p class="sport-desc">Современное оборудование, опытные инструкторы, индивидуальные программы.</p>
                </div>

                <div class="sport-card">
                    <div class="sport-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                            <path d="M2 12h20"/>
                        </svg>
                    </div>
                    <h3 class="sport-title">Командные виды</h3>
                    <p class="sport-desc">Волейбол, баскетбол, мини-футбол. Аренда залов для команд и турниров.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ПОЧЕМУ ВЫБИРАЮТ ================= --}}
    <section class="why-us-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Почему выбирают «Ижсталь»</h2>
                <p class="section-subtitle">Мы создаём комфортные условия для спорта и отдыха</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <h3>Профессиональные тренеры</h3>
                    <p>Наши специалисты — мастера спорта и заслуженные тренеры России с многолетним опытом.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <h3>Удобное расписание</h3>
                    <p>Занятия утром, днём и вечером. Подберём время, которое подходит именно вам.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </div>
                    <h3>Современная инфраструктура</h3>
                    <p>Ледовая арена, бассейн, тренажёрные залы — всё оборудование соответствует международным стандартам.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3>Для всей семьи</h3>
                    <p>Секции для детей от 6 лет, взрослых и пожилых. Массовые катания и семейный отдых.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <h3>Доступные цены</h3>
                    <p>Гибкая система абонементов, льготы для многодетных семей и пенсионеров.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <h3>Удобное расположение</h3>
                    <p>Центр Ижевска, хорошая транспортная доступность, бесплатная парковка.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Готовы начать тренировки?</h2>
                <p class="cta-text">Запишитесь на пробное занятие или получите консультацию по любому направлению</p>
                <div class="cta-buttons">
                    <a href="{{ route('contacts') }}" class="btn-primary btn-large">Записаться на занятие</a>
                    <a href="{{ route('schedule') }}" class="btn-outline btn-large">Посмотреть расписание</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ПАРТНЁРЫ ================= --}}
    <section class="partners-section">
        <div class="container">
            <h2 class="section-title" style="text-align: center; margin-bottom: 40px;">Наши партнёры и учредители</h2>
            <div class="partners-grid">
                <a href="https://udmr.ru" target="_blank" class="partner-logo-wrapper">
                    <img src="{{ asset('img/8421745.png') }}" alt="Правительство Удмуртии" class="partner-img" loading="lazy">
                    <span class="partner-name">Правительство УР</span>
                </a>
                <a href="https://vhlru.ru" target="_blank" class="partner-logo-wrapper">
                    <img src="{{ asset('img/Pari_Logo_Backing.png') }}" alt="ВХЛ Кубок Шелкового пути" class="partner-img" loading="lazy">
                    <span class="partner-name">PARI ВХЛ</span>
                </a>
                <a href="https://fhr.ru" target="_blank" class="partner-logo-wrapper">
                    <img src="{{ asset('img/Лого_ФХР.png') }}" alt="Федерация хоккея России" class="partner-img" loading="lazy">
                    <span class="partner-name">ФХР</span>
                </a>
                <a href="https://izh.ru" target="_blank" class="partner-logo-wrapper">
                    <img src="{{ asset('img/Coat_of_Arms_of_Izhevsk_(Udmurtia).svg.webp') }}" alt="Администрация Ижевска" class="partner-img" loading="lazy">
                    <span class="partner-name">Администрация Ижевска</span>
                </a>
                <a href="#" class="partner-logo-wrapper">
                    <img src="{{ asset('img/441.png') }}" alt="АО Ижсталь" class="partner-img" loading="lazy">
                    <span class="partner-name">АО «Ижсталь»</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= НОВОСТИ ================= --}}
    <section class="news-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Новости</h2>
                <p class="section-subtitle">Актуальные события ледового дворца «Ижсталь»</p>
            </div>

            <div class="news-grid">
                @forelse($news ?? [] as $item)
                    <article class="news-card">
                        @if(!empty($item->image))
                            <div class="news-image">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" loading="lazy">
                            </div>
                        @endif
                        <div class="news-body">
                            <div class="news-meta">
                                <span class="news-date">{{ optional($item->published_at)->format('d.m.Y') }}</span>
                            </div>
                            <h3 class="news-title">{{ $item->title }}</h3>
                            <p class="news-excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt ?: strip_tags($item->content), 120) }}</p>
                            <button class="news-more open-news" data-news-index="{{ $loop->index }}">Читать далее</button>
                        </div>
                    </article>
                @empty
                    <p class="news-empty">Пока новостей нет. Загляните позже.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Модальное окно новости --}}
    <div class="modal-overlay" id="newsModalOverlay">
        <div class="modal-content news-modal-content">
            <button class="modal-close" id="closeNewsModal">✕</button>
            <img id="newsModalImage" class="news-modal-image" src="" alt="" style="display:none;">
            <h2 class="modal-title" id="newsModalTitle">Новость</h2>
            <div class="news-modal-date" id="newsModalDate"></div>
            <div class="modal-body" id="newsModalBody"></div>
        </div>
    </div>

    {{-- Модальное окно слайдера --}}
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-content">
            <button class="modal-close" id="closeModal">✕</button>
            <h2 class="modal-title" id="modalTitle">Заголовок</h2>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>

  {{-- Данные новостей для JS --}}
@php
    $newsForJs = ($news ?? collect())->map(function ($n) {
        return [
            'title'   => $n->title,
            'date'    => optional($n->published_at)->format('d.m.Y'),
            'image'   => $n->image ? asset($n->image) : '',
            'excerpt' => $n->excerpt,
            'content' => $n->content,
        ];
    })->values();
@endphp

<script>
    window.__news = @json($newsForJs);
</script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ===== СЛАЙДЕР ===== */
        const slides = document.querySelectorAll('.slide');
        const dotsContainer = document.getElementById('sliderDots');
        const prevBtn = document.getElementById('prevSlide');
        const nextBtn = document.getElementById('nextSlide');

        let currentIndex = 0;
        const totalSlides = slides.length;

        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }

        const dots = document.querySelectorAll('.dot');

        function goToSlide(index) {
            slides[currentIndex].classList.remove('active');
            dots[currentIndex].classList.remove('active');
            currentIndex = index;
            slides[currentIndex].classList.add('active');
            dots[currentIndex].classList.add('active');
        }

        nextBtn.addEventListener('click', () => {
            goToSlide((currentIndex + 1) % totalSlides);
        });

        prevBtn.addEventListener('click', () => {
            goToSlide((currentIndex - 1 + totalSlides) % totalSlides);
        });

        setInterval(() => {
            goToSlide((currentIndex + 1) % totalSlides);
        }, 5000);

        /* ===== МОДАЛКА СЛАЙДОВ ===== */
        const modalOverlay = document.getElementById('modalOverlay');
        const closeModalBtn = document.getElementById('closeModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');
        const openButtons = document.querySelectorAll('.open-modal');

        const modalData = {
            'slide1': {
                title: 'Хоккейный клуб «Ижсталь»',
                text: `<p><strong>Команда основана в 1958 году</strong> и представляет Удмуртскую Республику.</p>
                       <p>Название «Ижсталь» берет свои истоки от крупнейшего металлургического предприятия ПО «Ижсталь», которое на протяжении многих лет являлось учредителем клуба.</p>
                       <p>В настоящее время КК «Олимпиец» является домашней ареной для проведения домашних матчей Чемпионата <em>«PARI Всероссийская хоккейная лига – Кубок Шелкового пути»</em>.</p>`
            },
            'slide3': {
                title: 'Фигурное катание',
                text: `<p><strong>Спортивная школа по фигурному катанию на коньках</strong> создана как структурное подразделение автономного учреждения «Ледовый дворец «Ижсталь» <strong>в сентябре 2013 года</strong>.</p>
                       <p><strong>Гордость школы — Алина Загитова</strong> (Заслуженный мастер спорта России по фигурному катанию на коньках (2018), Мастер спорта России международного класса (2017), Мастер спорта России (2016)).</p>
                       <p>В её активе:</p>
                       <ul class="modal-list">
                           <li>Призер и победитель Чемпионата и Первенства России;</li>
                           <li>Золотая медаль на чемпионате Европы в Москве;</li>
                           <li>Серебро в командном турнире и золото в индивидуальных соревнованиях Олимпиады 2018 г.;</li>
                           <li>Чемпион мира (2019).</li>
                       </ul>
                       <p>Алина Загитова тренировалась в ДЮСШ г. Ижевск в группе Антипиной Н.А. и Санининой Л.Г. до 2015 г.</p>
                       <div class="modal-highlight"><p><strong>Набор в подготовительную группу</strong> детей в школу фигурного катания в Ижевске ведется <strong>с 6 лет</strong>.</p></div>`
            },
            'slide4': { title: 'Детский хоккей', text: '<p>Секция детского хоккея открыта для мальчиков и девочек. Занятия проходят под руководством профессионалов.</p>' },
            'slide5': { title: 'Керлинг', text: '<p>Керлинг — захватывающий командный вид спорта. Попробуйте себя на льду нашего дворца!</p>' },
            'slide6': { title: 'Следж-хоккей', text: '<p>Следж-хоккей — это паралимпийский вид спорта. У нас тренируются команды, показывающие высокие результаты.</p>' },
            'slide7': { title: 'Плавание', text: '<p>Бассейн предлагает сеансы свободного плавания и занятия с инструктором. Вода всегда чистая и комфортной температуры.</p>' },
            'slide8': { title: 'Тренажёрный зал', text: '<p>Современные тренажёры, опытные инструкторы и уютная атмосфера для эффективных тренировок.</p>' },
            'slide9': { title: 'Командные виды спорта', text: '<p>Наши залы подходят для волейбола, баскетбола и мини-футбола. Арендуйте зал для своей команды.</p>' },
            'slide10': { title: 'Массовое катание', text: '<p>Прокат коньков и весёлое времяпровождение для всей семьи. Приходите на массовые катания!</p>' }
        };

        openButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const data = modalData[id];
                if (data) {
                    modalTitle.textContent = data.title;
                    modalBody.innerHTML = data.text;
                }
                modalOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        closeModalBtn.addEventListener('click', () => {
            modalOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });

        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                modalOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        /* ===== МОДАЛКА НОВОСТЕЙ ===== */
        const newsOverlay = document.getElementById('newsModalOverlay');
        const closeNewsModal = document.getElementById('closeNewsModal');
        const newsModalTitle = document.getElementById('newsModalTitle');
        const newsModalDate = document.getElementById('newsModalDate');
        const newsModalBody = document.getElementById('newsModalBody');
        const newsModalImage = document.getElementById('newsModalImage');

        document.querySelectorAll('.open-news').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = this.dataset.newsIndex;
                const item = window.__news && window.__news[idx];
                if (!item) return;

                newsModalTitle.textContent = item.title || 'Новость';
                newsModalDate.textContent = item.date || '';

                if (item.image) {
                    newsModalImage.src = item.image;
                    newsModalImage.alt = item.title;
                    newsModalImage.style.display = 'block';
                } else {
                    newsModalImage.style.display = 'none';
                    newsModalImage.src = '';
                }

                let html = '';
                if (item.content && item.content.trim() !== '') {
                    html = item.content;
                } else if (item.excerpt && item.excerpt.trim() !== '') {
                    html = `<p>${item.excerpt}</p>
                            <p>Полная версия материала будет опубликована в ближайшее время. Следите за обновлениями на сайте ледового дворца «Ижсталь».</p>`;
                } else {
                    html = '<p>Подробная информация появится позже. Следите за новостями на сайте.</p>';
                }
                newsModalBody.innerHTML = html;

                newsOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        closeNewsModal?.addEventListener('click', () => {
            newsOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });

        newsOverlay?.addEventListener('click', (e) => {
            if (e.target === newsOverlay) {
                newsOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

    });
    </script>
@endsection