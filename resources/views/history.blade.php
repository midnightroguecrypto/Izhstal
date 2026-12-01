@extends('layouts.app')


    <link rel="stylesheet" href="{{ asset('css/history.css') }}">


@section('title', 'История | Ледовый дворец «Ижсталь»')

@section('content')
<section class="history-page">
    <div class="container">
        
         
        <div class="history-header">
            <span class="section-label">О ЛЕДОВОМ ДВОРЦЕ</span>
            <h1 class="history-title">История учреждения</h1>
            <p class="history-subtitle">От инициативы директора завода до главной арены Удмуртии.</p>
        </div>

         
        <div class="history-hero-image">
            <img src="{{ asset('img/фотот ледовый дворец Ижсталь-70.jpg') }}" alt="Ледовый дворец Ижсталь, 1971 год">
            <div class="image-caption">Открытие арены состоялось 27 сентября 1971 года</div>
        </div>

         
        <div class="history-block">
            <div class="history-text">
                <p>Ледовый дворец «Ижсталь» был построен по инициативе и под руководством руководителя завода «Ижсталь», инициатора создания одноимённой хоккейной команды <strong>Василия Семеновича Тарасова</strong>. Первым директором Ледового дворца «Ижсталь» был назначен <strong>Сергей Григорьевич Лещинский</strong>.</p>
            </div>
            <div class="history-visual">
                <div class="accent-card photo-card">
                    <img src="https://thumb.wikimedia.org/wikipedia/ru/thumb/5/52/Tarasov_VS.jpg/330px-Tarasov_VS.jpg" alt="Василий Семенович Тарасов" class="card-bg-image">
                </div>
            </div>
        </div>


 
 
<div class="history-timeline">
    <div class="timeline-line"></div>

     
    <div class="timeline-item top">
        <div class="timeline-content">
            <div class="timeline-image">
                <img src="{{ asset('img/TCOyNz38GDfoIjdeUYjWh9zupbW4Dm0mNOsvrNMJ7ZX5TLwOulaaGr0Yh-wbwQu3EqmCMWsTOAAp1pv8xOTzN_wQ.jpg') }}" alt="1971">
            </div>
            <div class="timeline-year">1971</div>
            <div class="timeline-desc">Открытие арены и основание детской школы хоккея</div>
        </div>
        <div class="timeline-dot"></div>
    </div>

     
    <div class="timeline-item bottom">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
            <div class="timeline-year">1978</div>
            <div class="timeline-desc">Первый турнир на приз клуба «Золотая шайба»</div>
            <div class="timeline-image">
                <img src="{{ asset('img/decemb248.jpg') }}" alt="1978">
            </div>
        </div>
    </div>

     
    <div class="timeline-item top">
        <div class="timeline-content">
            <div class="timeline-image">
                <img src="{{ asset('img/image.png') }}" alt="1979">
            </div>
            <div class="timeline-year">1979</div>
            <div class="timeline-desc">Выход команды в Высшую лигу</div>
        </div>
        <div class="timeline-dot"></div>
    </div>

     
    <div class="timeline-item bottom">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
            <div class="timeline-year">2022</div>
            <div class="timeline-desc">Начало масштабной реконструкции</div>
            <div class="timeline-image">
                <img src="{{ asset('img/wr-960.webp') }}" alt="2022">
            </div>
        </div>
    </div>
</div>
         
        <div class="history-block">
            <div class="history-text">
                <h2 class="history-subheading">Фурор и народная любовь</h2>
                <p>В 1979 году команда «Ижсталь» вышла в Высшую лигу. Тогда это произвело настоящий фурор: люди всю ночь стояли, чтобы купить билеты, записывались в тетрадку, а в одни руки давали не больше 4 билетов.</p>
                <p>Под крышей арены проходили новогодние елки, выступали звезды эстрады. Концерты проходили до десяти в месяц. Выступали все звезды: Магомаев с Синявской, Кобзон, Лещенко, Высоцкий, Золотухин, София Ротару, «Машина времени» и другие.</p>
            </div>
            <div class="history-visual">
                <blockquote class="history-quote">
                    «Ижевский Ледовый дворец – был не только местом проведения хоккейных матчей, но и развлекательных мероприятий».
                </blockquote>
            </div>
        </div>

         
        <div class="history-block reverse">
            <div class="history-text">
                <h2 class="history-subheading">Спортивные достижения</h2>
                <p>В Ледовом дворце «Ижсталь» был проведен 40-й Чемпионат СССР по боксу в 1974 году. Наивысших достижений «Ижсталь» добилась в конце 70-х, в 80-е годы, выступая в элитном дивизионе советского хоккея.</p>
                <p>В Ледовом дворце хоккейная команда «Ижсталь» принимала таких грандов отечественного хоккея, как ЦСКА, московские клубы «Крылья Советов», «Динамо», «Спартак», киевский «Сокол» и рижское «Динамо».</p>
            </div>
            <div class="history-visual">
                <div class="achievements-card">
                    <h3>ХК «Ижсталь» — это:</h3>
                    <ul>
                        <li>Чемпион РСФСР 1975 года</li>
                        <li>Обладатель Кубка РСФСР 1972 года</li>
                        <li>Трехкратный обладатель Кубков Федерации хоккея России (2001, 2003, 2006)</li>
                        <li>Призер многих международных и всероссийских турниров</li>
                    </ul>
                </div>
            </div>
        </div>

         
        <div class="history-block">
            <div class="history-text">
                <h2 class="history-subheading">Кузница кадров</h2>
                <p>Кузницей кадров для команды на протяжении более 30 лет являлась СДЮСШОР «Ижсталь» по хоккею с шайбой. Ее воспитанники — Заслуженный мастер спорта Дмитрий Быков, мастера спорта международного класса Мисхат Фахрутдинов, Алексей Чупин, Рамиль Сайфуллин, Кирилл Голубев, Федор Тютин, Альберт Логинов, Евгений Лойферман, Андрей Федотов, Константин Маслюков — вписали немало ярких страниц в летопись славы отечественного хоккея.</p>
                <p>Под сводами Ледового дворца выступали знаменитые на весь мир фигуристы, отечественные звезды эстрады и кино.</p>
            </div>
            <div class="history-visual">
                 <div class="accent-card blue-card">
                    <div class="accent-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    </div>
                    <div class="accent-text">Воспитанники школы</div>
                    <div class="accent-name">Более 10 мастеров спорта</div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection