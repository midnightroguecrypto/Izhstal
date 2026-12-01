@extends('layouts.app')

    <link rel="stylesheet" href="{{ asset('css/sport.css') }}">


@section('title', 'Спорт | Ледовый дворец «Ижсталь»')

@section('content')
<section class="sport-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">СПОРТИВНАЯ ЖИЗНЬ</span>
            <h1 class="page-title">Спорт</h1>
            <p class="venue-name">Клубы и школы, которые базируются в Ледовом дворце «Ижсталь».</p>
        </div>

         
        <div class="sport-block" id="hockey">
            <div class="sport-image">
                <img src="{{ asset('img/Izhstal.png') }}" alt="ХК Ижсталь">
            </div>
            <div class="sport-content">
                <h2 class="sport-title">Хоккейный клуб «Ижсталь»</h2>
                <p class="sport-subtitle">Основан в 1958 году. С 2010 года выступает в ВХЛ.</p>
                
                <div class="sport-info">
                    <div class="info-row">
                        <span class="info-label">Исполнительный директор:</span>
                        <span class="info-value">Лойферман Евгений Михайлович</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Заместитель исполнительного директора по хоккейным операциям:</span>
                        <span class="info-value">Семенихин Александр Геннадьевич</span>
                    </div>
                </div>

                <div class="sport-contacts">
                    <a href="mailto:izhstal@mail.ru" class="contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        izhstal@mail.ru
                    </a>
                    <a href="tel:+73412572062" class="contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        57-20-62 (доб. 1)
                    </a>
                    <a href="http://hcizhstal.ru/" target="_blank" class="contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                        hcizhstal.ru
                    </a>
                </div>
            </div>
        </div>

         
        <div class="sport-block reverse" id="school">
            <div class="sport-image">
                <img src="{{ asset('img/школа хк.jpg') }}" alt="Школа хоккея Ижсталь">
            </div>
            <div class="sport-content">
                <h2 class="sport-title">Школа хоккея «Ижсталь»</h2>
                <p class="sport-subtitle">Бюджетное учреждение дополнительного образования Удмуртской Республики «Спортивная школа по хоккею». С 1995 года регулярно присваивается статус школы олимпийского резерва.</p>
                <p class="sport-desc">Первая Детская спортивная школа хоккея в Ижевске открыта в 1971 году. Школа была основана при спортивном клубе «Ижсталь» производственного объединения «Ижсталь».</p>

                <div class="sport-info">
                    <div class="info-row">
                        <span class="info-label">Директор:</span>
                        <span class="info-value">—</span>
                    </div>
                </div>

                <div class="sport-contacts">
                    <a href="tel:+73412572062" class="contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        57-20-62 (доб. 2)
                    </a>
                    <a href="https://хоккейижевск.рф" target="_blank" class="contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                        хоккейижевск.рф
                    </a>
                    <a href="mailto:mail@hockey.udmr.ru" class="contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        mail@hockey.udmr.ru
                    </a>
                </div>
            </div>
        </div>

         
        <div class="sport-block" id="curling">
            <div class="sport-image">
                <img src="{{ asset('img/curling.jpg') }}" alt="Федерация кёрлинга">
            </div>
            <div class="sport-content">
                <h2 class="sport-title">Федерация кёрлинга</h2>
                <p class="sport-subtitle">Информация скоро появится.</p>
            </div>
        </div>

         
        <div class="sport-block reverse" id="sledge">
            <div class="sport-image">
                <img src="{{ asset('img/sledge-hockey.jpg') }}" alt="Следж-хоккей">
            </div>
            <div class="sport-content">
                <h2 class="sport-title">Следж-хоккей</h2>
                <p class="sport-subtitle">Информация скоро появится.</p>
            </div>
        </div>

    </div>
</section>
@endsection