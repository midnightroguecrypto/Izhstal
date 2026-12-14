<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ледовый дворец «Ижсталь»')</title>
    
     
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/schedule.css') }}">
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/welcom.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.ico') }}">
     
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="page-wrapper">
    
     
    <header class="main-header">
         
    
<div class="top-bar">
    <div class="container top-bar-inner">
        
         
<div class="top-logos">
    <a href="{{ url("/") }}">
    <img src="{{ asset('img/logo_top.png') }}" alt="Главный логотип" class="main-logo">
    </a>
     
    <div class="sub-logos">
        <div class="logo-circle"><img src="{{ asset('img/2.png') }}" alt="Логотип 1"></div>
        <div class="logo-circle"><img src="{{ asset('img/1.png') }}" alt="Логотип 2"></div>
        <div class="logo-circle"><img src="{{ asset('img/3.png') }}" alt="Логотип 3"></div>
        <div class="logo-circle"><img src="{{ asset('img/4.png') }}" alt="Логотип 4"></div>
    </div>
</div>

         
  <div class="top-contacts">
     
    <a href="tel:+73412572051" class="top-phone">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
        +7 (3412) 57-20-51
    </a>
    
     
    <div class="top-socials">
        <a href="#" class="social-icon">
            <svg xmlns="http://www.w3.org/2000/svg"  fill="#007fc7" viewBox="0 0 24 24"><path class="st0" d="M13.162 18.994c.609 0 .858-.406.851-.915-.031-1.917.714-2.949 2.059-1.604 1.488 1.488 1.796 2.519 3.603 2.519h3.2c.808 0 1.126-.26 1.126-.668 0-.863-1.421-2.386-2.625-3.504-1.686-1.565-1.765-1.602-.313-3.486 1.801-2.339 4.157-5.336 2.073-5.336h-3.981c-.772 0-.828.435-1.103 1.083-.995 2.347-2.886 5.387-3.604 4.922-.751-.485-.407-2.406-.35-5.261.015-.754.011-1.271-1.141-1.539-.629-.145-1.241-.205-1.809-.205-2.273 0-3.841.953-2.95 1.119 1.571.293 1.42 3.692 1.054 5.16-.638 2.556-3.036-2.024-4.035-4.305-.241-.548-.315-.974-1.175-.974h-3.255c-.492 0-.787.16-.787.516 0 .602 2.96 6.72 5.786 9.77 2.756 2.975 5.48 2.708 7.376 2.708z"/></svg>
        </a>
        <a href="#" class="social-icon">
            <svg xmlns="http://www.w3.org/2000/svg"  fill="#007fc7" viewBox="0 0 24 24"><path class="st0" d="M13.162 18.994c.609 0 .858-.406.851-.915-.031-1.917.714-2.949 2.059-1.604 1.488 1.488 1.796 2.519 3.603 2.519h3.2c.808 0 1.126-.26 1.126-.668 0-.863-1.421-2.386-2.625-3.504-1.686-1.565-1.765-1.602-.313-3.486 1.801-2.339 4.157-5.336 2.073-5.336h-3.981c-.772 0-.828.435-1.103 1.083-.995 2.347-2.886 5.387-3.604 4.922-.751-.485-.407-2.406-.35-5.261.015-.754.011-1.271-1.141-1.539-.629-.145-1.241-.205-1.809-.205-2.273 0-3.841.953-2.95 1.119 1.571.293 1.42 3.692 1.054 5.16-.638 2.556-3.036-2.024-4.035-4.305-.241-.548-.315-.974-1.175-.974h-3.255c-.492 0-.787.16-.787.516 0 .602 2.96 6.72 5.786 9.77 2.756 2.975 5.48 2.708 7.376 2.708z"/></svg>
        </a>
        <a href="#" class="social-icon">
            <svg   fill="#007fc7" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:1.41421;" viewBox="0 0 24 24"><path id="telegram-1" d="M18.384,22.779c0.322,0.228 0.737,0.285 1.107,0.145c0.37,-0.141 0.642,-0.457 0.724,-0.84c0.869,-4.084 2.977,-14.421 3.768,-18.136c0.06,-0.28 -0.04,-0.571 -0.26,-0.758c-0.22,-0.187 -0.525,-0.241 -0.797,-0.14c-4.193,1.552 -17.106,6.397 -22.384,8.35c-0.335,0.124 -0.553,0.446 -0.542,0.799c0.012,0.354 0.25,0.661 0.593,0.764c2.367,0.708 5.474,1.693 5.474,1.693c0,0 1.452,4.385 2.209,6.615c0.095,0.28 0.314,0.5 0.603,0.576c0.288,0.075 0.596,-0.004 0.811,-0.207c1.216,-1.148 3.096,-2.923 3.096,-2.923c0,0 3.572,2.619 5.598,4.062Zm-11.01,-8.677l1.679,5.538l0.373,-3.507c0,0 6.487,-5.851 10.185,-9.186c0.108,-0.098 0.123,-0.262 0.033,-0.377c-0.089,-0.115 -0.253,-0.142 -0.376,-0.064c-4.286,2.737 -11.894,7.596 -11.894,7.596Z"/></svg>
        </a>
        <a href="#" class="social-icon solid">
            <svg xmlns="http://www.w3.org/2000/svg"  fill="#FFFF"  viewBox="0 0 24 24"><path d="M12 12.713l-11.985-9.713h23.971l-11.986 9.713zm-5.425-1.822l-6.575-5.329v12.501l6.575-7.172zm10.85 0l6.575 7.172v-12.501l-6.575 5.329zm-1.557 1.261l-3.868 3.135-3.868-3.135-8.11 8.848h23.956l-8.11-8.848z"/></svg>
        </a>
    </div>
            <button class="menu-btn" id="mobileMenuBtn" aria-label="Открыть меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
</div>
    </div>
</div>

         
        <div class="nav-bar">
            <div class="container nav-bar-inner">
         
               <nav class="main-nav">
    <a href="{{ route('schedule') }}" class="nav-link">Расписание</a>

     
    <div class="nav-item">
        <a href="#" class="nav-link">
            О нас 
            <svg class="arrow-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
        <div class="dropdown-menu">
            <a href="{{ route('history') }}">История</a>
            <a href="{{ route('employees') }}">Сотрудники</a>
            <a href="{{ route('documents.index') }}">Документы</a>
            <a href="{{ route('vacancies') }}">Вакансии</a>
        </div>
    </div>

     
<div class="nav-item">
    <a href="{{ route('sport') }}" class="nav-link">
        Спорт
        <svg class="arrow-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
    <div class="dropdown-menu">
        <a href="{{ route('sport') }}#hockey">Хоккейный клуб «Ижсталь»</a>
        <a href="{{ route('sport') }}#school">СДЮСШОР «Ижсталь»</a>
        <a href="{{ route('sport') }}#curling">Федерация кёрлинга</a>
        <a href="{{ route('sport') }}#sledge">Следж-хоккей</a>
    </div>
</div>
<div class="nav-item">
    <a href="{{ route('figure-skating') }}" class="nav-link">
        Школа фигурного катания
        <svg class="arrow-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
    <div class="dropdown-menu" style="min-width: 380px;">
        <a href="{{ route('figure-skating') }}#osnovnye">Основные сведения</a>
        <a href="{{ route('figure-skating') }}#struktura">Структура и органы управления образовательной организацией</a>
        <a href="{{ route('figure-skating') }}#documents">Документы</a>
        <a href="{{ route('figure-skating') }}#obrazovanie">Образование</a>
        <a href="{{ route('figure-skating') }}#standarty">Образовательные стандарты</a>
        <a href="{{ route('figure-skating') }}#rukovodstvo">Руководство. Педагогический (научно-педагогический) состав</a>
        <a href="{{ route('figure-skating') }}#mto">Материально-техническое обеспечение и оснащенность образовательного процесса</a>
        <a href="{{ route('figure-skating') }}#stipendii">Стипендии и меры поддержки обучающихся</a>
        <a href="{{ route('figure-skating') }}#platnye">Платные образовательные услуги</a>
        <a href="{{ route('figure-skating') }}#fhd">Финансово-хозяйственная деятельность</a>
        <a href="{{ route('figure-skating') }}#vakansii">Вакантные места для приема (перевода) обучающихся</a>
        <a href="{{ route('figure-skating') }}#dostupnaya-sreda">Доступная среда</a>
        <a href="{{ route('figure-skating') }}#mezhdunarodnoe">Международное сотрудничество</a>
        <a href="{{ route('figure-skating') }}#pitanie">Организация питания</a>
    </div>
</div>
     
    <div class="nav-item">
        <a href="#" class="nav-link">
            Объекты 
            <svg class="arrow-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
<div class="dropdown-menu">
    @foreach($globalBuildings as $building)
       <a href="{{ route('venues.show', $building->slug) }}">{{ $building->name }}</a>
    @endforeach
</div>
    </div>

     
<div class="nav-item">
    <a href="{{ route('stay-informed') }}" class="nav-link">
        Будь в курсе
        <svg class="arrow-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
    <div class="dropdown-menu">
        <a href="{{ route('stay-informed') }}#events">События</a>
        <a href="{{ route('stay-informed') }}#news">Новости</a>
        <a href="{{ route('stay-informed') }}#gallery">Фотогалерея</a>
    </div>
</div>

    <a href="{{ route('contacts') }}" class="nav-link">Контакты</a>
</nav>

            </div>
        </div>
    </header>

     
    <main>
        @yield('content')
    </main>

     
    <footer class="main-footer">
        <div class="container">
          <div class="footer-top">
    <div class="footer-col">
        <h4>О нас</h4>
        <a href="{{ route('history') }}">История</a>
        <a href="{{ route('employees') }}">Сотрудники</a>
        <a href="{{ route('documents.index') }}">Документы</a>
        <a href="{{ route('vacancies') }}">Вакансии</a>
    </div>
    <div class="footer-col">
        <h4>Объекты</h4>
        @foreach($globalBuildings as $building)
            <a href="{{ route('venues.show', $building->slug) }}">{{ $building->name }}</a>
        @endforeach
    </div>
    <div class="footer-col">
        <h4>Спорт</h4>
        <a href="{{ route('sport') }}#hockey">Хоккейный клуб «Ижсталь»</a>
        <a href="{{ route('sport') }}#school">СДЮСШОР «Ижсталь»</a>
        <a href="{{ route('sport') }}#curling">Федерация кёрлинга</a>
        <a href="{{ route('sport') }}#sledge">Следж-хоккей</a>
    </div>
<div class="footer-col footer-col-wide">
    <h4>Школа фигурного катания</h4>
    <div class="footer-links-two-cols">
        <a href="{{ route('figure-skating') }}#osnovnye">Основные сведения</a>
        <a href="{{ route('figure-skating') }}#struktura">Структура и органы управления</a>
        <a href="{{ route('figure-skating') }}#documents">Документы</a>
        <a href="{{ route('figure-skating') }}#obrazovanie">Образование</a>
        <a href="{{ route('figure-skating') }}#standarty">Образовательные стандарты</a>
        <a href="{{ route('figure-skating') }}#rukovodstvo">Руководство. Педагогический состав</a>
        <a href="{{ route('figure-skating') }}#mto">Материально-техническое обеспечение</a>
        <a href="{{ route('figure-skating') }}#stipendii">Стипендии и меры поддержки</a>
        <a href="{{ route('figure-skating') }}#platnye">Платные образовательные услуги</a>
        <a href="{{ route('figure-skating') }}#fhd">Финансово-хозяйственная деятельность</a>
        <a href="{{ route('figure-skating') }}#vakansii">Вакантные места</a>
        <a href="{{ route('figure-skating') }}#dostupnaya-sreda">Доступная среда</a>
        <a href="{{ route('figure-skating') }}#mezhdunarodnoe">Международное сотрудничество</a>
        <a href="{{ route('figure-skating') }}#pitanie">Организация питания</a>
    </div>
</div>
    <div class="footer-col">
        <h4>Будь в курсе</h4>
        <a href="{{ route('stay-informed') }}#news">Новости</a>
        <a href="{{ route('stay-informed') }}#events">События</a>
        <a href="{{ route('stay-informed') }}#gallery">Фотогалерея</a>
    </div>
</div>

            <div class="footer-bottom">
                <div class="footer-logo-area">
                    <img src="{{ asset('img/logo_top.png') }}" alt="Логотип">
                </div>
                <div class="footer-legal-area">
                    <p>АВТОНОМНОЕ УЧРЕЖДЕНИЕ УДМУРТСКОЙ РЕСПУБЛИКИ «ЛЕДОВЫЙ ДВОРЕЦ «ИЖСТАЛЬ»</p>
                    <p>© 2009-2023</p>
                </div>
  <div class="top-contacts">
     
    <a href="tel:+73412572051" class="top-phone">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
        +7 (3412) 57-20-51
    </a>
    
     
    <div class="top-socials">
        <a href="#" class="social-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#007fc7" viewBox="0 0 24 24"><path class="st0" d="M13.162 18.994c.609 0 .858-.406.851-.915-.031-1.917.714-2.949 2.059-1.604 1.488 1.488 1.796 2.519 3.603 2.519h3.2c.808 0 1.126-.26 1.126-.668 0-.863-1.421-2.386-2.625-3.504-1.686-1.565-1.765-1.602-.313-3.486 1.801-2.339 4.157-5.336 2.073-5.336h-3.981c-.772 0-.828.435-1.103 1.083-.995 2.347-2.886 5.387-3.604 4.922-.751-.485-.407-2.406-.35-5.261.015-.754.011-1.271-1.141-1.539-.629-.145-1.241-.205-1.809-.205-2.273 0-3.841.953-2.95 1.119 1.571.293 1.42 3.692 1.054 5.16-.638 2.556-3.036-2.024-4.035-4.305-.241-.548-.315-.974-1.175-.974h-3.255c-.492 0-.787.16-.787.516 0 .602 2.96 6.72 5.786 9.77 2.756 2.975 5.48 2.708 7.376 2.708z"/></svg>
        </a>
        <a href="#" class="social-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#007fc7" viewBox="0 0 24 24"><path class="st0" d="M13.162 18.994c.609 0 .858-.406.851-.915-.031-1.917.714-2.949 2.059-1.604 1.488 1.488 1.796 2.519 3.603 2.519h3.2c.808 0 1.126-.26 1.126-.668 0-.863-1.421-2.386-2.625-3.504-1.686-1.565-1.765-1.602-.313-3.486 1.801-2.339 4.157-5.336 2.073-5.336h-3.981c-.772 0-.828.435-1.103 1.083-.995 2.347-2.886 5.387-3.604 4.922-.751-.485-.407-2.406-.35-5.261.015-.754.011-1.271-1.141-1.539-.629-.145-1.241-.205-1.809-.205-2.273 0-3.841.953-2.95 1.119 1.571.293 1.42 3.692 1.054 5.16-.638 2.556-3.036-2.024-4.035-4.305-.241-.548-.315-.974-1.175-.974h-3.255c-.492 0-.787.16-.787.516 0 .602 2.96 6.72 5.786 9.77 2.756 2.975 5.48 2.708 7.376 2.708z"/></svg>
        </a>
        <a href="#" class="social-icon">
            <svg   fill="#007fc7" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:1.41421;"><path id="telegram-1" d="M18.384,22.779c0.322,0.228 0.737,0.285 1.107,0.145c0.37,-0.141 0.642,-0.457 0.724,-0.84c0.869,-4.084 2.977,-14.421 3.768,-18.136c0.06,-0.28 -0.04,-0.571 -0.26,-0.758c-0.22,-0.187 -0.525,-0.241 -0.797,-0.14c-4.193,1.552 -17.106,6.397 -22.384,8.35c-0.335,0.124 -0.553,0.446 -0.542,0.799c0.012,0.354 0.25,0.661 0.593,0.764c2.367,0.708 5.474,1.693 5.474,1.693c0,0 1.452,4.385 2.209,6.615c0.095,0.28 0.314,0.5 0.603,0.576c0.288,0.075 0.596,-0.004 0.811,-0.207c1.216,-1.148 3.096,-2.923 3.096,-2.923c0,0 3.572,2.619 5.598,4.062Zm-11.01,-8.677l1.679,5.538l0.373,-3.507c0,0 6.487,-5.851 10.185,-9.186c0.108,-0.098 0.123,-0.262 0.033,-0.377c-0.089,-0.115 -0.253,-0.142 -0.376,-0.064c-4.286,2.737 -11.894,7.596 -11.894,7.596Z"/></svg>
        </a>
        <a href="#" class="social-icon solid">
            <svg xmlns="http://www.w3.org/2000/svg"  fill="#FFFF" viewBox="0 0 24 24"><path d="M12 12.713l-11.985-9.713h23.971l-11.986 9.713zm-5.425-1.822l-6.575-5.329v12.501l6.575-7.172zm10.85 0l6.575 7.172v-12.501l-6.575 5.329zm-1.557 1.261l-3.868 3.135-3.868-3.135-8.11 8.848h23.956l-8.11-8.848z"/></svg>
        </a>
    </div>
</div>
            </div>
        </div>
    </footer>
</div>

 
 
<div class="mobile-menu-overlay" id="mobileOverlay"></div>

<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <img src="{{ asset('img/logo_topw.png') }}" alt="Ижсталь">
        <button class="mobile-close-btn" id="mobileCloseBtn" aria-label="Закрыть меню">✕</button>
    </div>

   <nav class="mobile-nav">
    <a href="{{ route('schedule') }}" class="mobile-nav-link">
        <span class="nav-num">01</span> Расписание
    </a>
    
     
    <div class="mobile-nav-group">
        <a href="#" class="mobile-nav-link mobile-nav-toggle">
            <span class="nav-num">02</span> О нас
        </a>
        <div class="mobile-submenu">
            <a href="{{ route('history') }}" class="mobile-subitem">История</a>
            <a href="{{ route('employees') }}" class="mobile-subitem">Сотрудники</a>
            <a href="{{ route('documents.index') }}" class="mobile-subitem">Документы</a>
            <a href="{{ route('vacancies') }}" class="mobile-subitem">Вакансии</a>
        </div>
    </div>

     
    <div class="mobile-nav-group">
        <a href="{{ route('sport') }}" class="mobile-nav-link mobile-nav-toggle">
            <span class="nav-num">03</span> Спорт
        </a>
        <div class="mobile-submenu">
            <a href="{{ route('sport') }}#hockey" class="mobile-subitem">Хоккейный клуб «Ижсталь»</a>
            <a href="{{ route('sport') }}#school" class="mobile-subitem">СДЮСШОР «Ижсталь»</a>
            <a href="{{ route('sport') }}#curling" class="mobile-subitem">Федерация кёрлинга</a>
            <a href="{{ route('sport') }}#sledge" class="mobile-subitem">Следж-хоккей</a>
        </div>
    </div>

     
    <div class="mobile-nav-group">
        <a href="{{ route('figure-skating') }}" class="mobile-nav-link mobile-nav-toggle">
            <span class="nav-num">04</span> Школа фигурного катания
        </a>
        <div class="mobile-submenu">
            <a href="{{ route('figure-skating') }}#osnovnye" class="mobile-subitem">Основные сведения</a>
            <a href="{{ route('figure-skating') }}#struktura" class="mobile-subitem">Структура и органы управления образовательной организацией</a>
            <a href="{{ route('figure-skating') }}#documents" class="mobile-subitem">Документы</a>
            <a href="{{ route('figure-skating') }}#obrazovanie" class="mobile-subitem">Образование</a>
            <a href="{{ route('figure-skating') }}#standarty" class="mobile-subitem">Образовательные стандарты</a>
            <a href="{{ route('figure-skating') }}#rukovodstvo" class="mobile-subitem">Руководство. Педагогический (научно-педагогический) состав</a>
            <a href="{{ route('figure-skating') }}#mto" class="mobile-subitem">Материально-техническое обеспечение и оснащенность образовательного процесса</a>
            <a href="{{ route('figure-skating') }}#stipendii" class="mobile-subitem">Стипендии и меры поддержки обучающихся</a>
            <a href="{{ route('figure-skating') }}#platnye" class="mobile-subitem">Платные образовательные услуги</a>
            <a href="{{ route('figure-skating') }}#fhd" class="mobile-subitem">Финансово-хозяйственная деятельность</a>
            <a href="{{ route('figure-skating') }}#vakansii" class="mobile-subitem">Вакантные места для приема (перевода) обучающихся</a>
            <a href="{{ route('figure-skating') }}#dostupnaya-sreda" class="mobile-subitem">Доступная среда</a>
            <a href="{{ route('figure-skating') }}#mezhdunarodnoe" class="mobile-subitem">Международное сотрудничество</a>
            <a href="{{ route('figure-skating') }}#pitanie" class="mobile-subitem">Организация питания</a>
        </div>
    </div>

     
    <div class="mobile-nav-group">
        <a href="#" class="mobile-nav-link mobile-nav-toggle">
            <span class="nav-num">05</span> Объекты
        </a>
        <div class="mobile-submenu">
            @foreach($globalBuildings as $building)
                <a href="{{ route('venues.show', $building->slug) }}" class="mobile-subitem">{{ $building->name }}</a>
            @endforeach
        </div>
    </div>

     
    <div class="mobile-nav-group">
        <a href="{{ route('stay-informed') }}" class="mobile-nav-link mobile-nav-toggle">
            <span class="nav-num">06</span> Будь в курсе
        </a>
        <div class="mobile-submenu">
            <a href="{{ route('stay-informed') }}#events" class="mobile-subitem">События</a>
            <a href="{{ route('stay-informed') }}#news" class="mobile-subitem">Новости</a>
            <a href="{{ route('stay-informed') }}#gallery" class="mobile-subitem">Фотогалерея</a>
        </div>
    </div>

     
    <a href="{{ route('contacts') }}" class="mobile-nav-link">
        <span class="nav-num">07</span> Контакты
    </a>
</nav>

    <div class="mobile-menu-footer">
        <div class="mobile-contact">
            <span>Ижевск, ул. Удмуртская, 222А</span>
            <a href="tel:+73412205720" class="mobile-phone">8 (3412) 57-20-51</a>
        </div>
        <div class="mobile-socials">
            <a href="#" class="mobile-social-btn">VK</a>
            <a href="#" class="mobile-social-btn">TG</a>
        </div>
    </div>
</div>
 <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>