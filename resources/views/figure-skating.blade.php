@extends('layouts.app')


    <link rel="stylesheet" href="{{ asset('css/figure-skating.css') }}">


@section('title', 'Школа фигурного катания | Ледовый дворец «Ижсталь»')

@section('content')
<section class="figure-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">СВЕДЕНИЯ ОБ ОБРАЗОВАТЕЛЬНОЙ ОРГАНИЗАЦИИ</span>
            <h1 class="page-title">Школа фигурного катания</h1>
            <p class="venue-name">Специализированное структурное подразделение АУ УР «Ледовый дворец «Ижсталь» — «Спортивная школа по фигурному катанию на коньках».</p>
        </div>

         
        <div class="figure-nav">
            
             
            <div class="figure-item" id="osnovnye">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        </div>
                        <h3>Основные сведения</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <div class="info-table">
                        <div class="info-row">
                            <span class="info-label">Полное наименование:</span>
                            <span class="info-value">Специализированное структурное образовательное подразделение АУ УР «Ледовый дворец «Ижсталь» — «Спортивная школа по фигурному катанию на коньках»</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Дата создания:</span>
                            <span class="info-value">01.11.2013 г.</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Учредитель:</span>
                            <span class="info-value">Удмуртская Республика (Министерство по физической культуре и спорту УР)</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Адрес:</span>
                            <span class="info-value">г. Ижевск, ул. Удмуртская, 222А (Крытый каток «Олимпиец»)</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Режим работы:</span>
                            <span class="info-value">пн-чтв 8:15–17:00, пятн 8:15–15:45</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Телефон:</span>
                            <span class="info-value"><a href="tel:+73412572051">8 (3412) 57-20-51 (доб. 105)</a></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><a href="mailto:skating_school@izhstal.udmr.ru">skating_school@izhstal.udmr.ru</a></span>
                        </div>
                    </div>
                    <p class="info-subtitle"><strong>Места осуществления образовательной деятельности:</strong></p>
                    <ul class="styled-list">
                        <li>г. Ижевск, ул. Удмуртская, 222А (Крытый каток «Олимпиец»)</li>
                        <li>Завьяловский район, территория СК «Чекерил», здание 4 (ЦАС «Удмуртия»)</li>
                        <li>г. Можга, м-н Чебершурский, 3 (Ледовая арена «Можга»)</li>
                    </ul>
                </div>
            </div>

             
            <div class="figure-item" id="struktura">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <h3>Структура и органы управления образовательной организацией</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
<div class="figure-body">
    <div class="structure-grid">
         
        <div class="structure-card">
            <div class="structure-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <h4>Директор школы</h4>
            <p>Общее руководство</p>
        </div>

         
        <div class="structure-card">
            <div class="structure-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </div>
            <h4>Заместитель директора</h4>
            <p>Учебно-спортивная работа</p>
        </div>

         
        <div class="structure-card">
            <div class="structure-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <h4>Тренерский состав</h4>
            <p>Проведение занятий</p>
        </div>

         
        <div class="structure-card">
            <div class="structure-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
            </div>
            <h4>Административный персонал</h4>
            <p>Организационная поддержка</p>
        </div>
    </div>
</div>
            </div>

             
            <div class="figure-item" id="documents">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </div>
                        <h3>Документы</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <div class="docs-grid">
                        <a href="{{ route('documents.index', ['category' => 'Устав и изменения']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Устав АУ УР «Ледовый дворец «Ижсталь»</span>
                        </a>
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'subcategory' => 'Локальные акты']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Локальные акты школы</span>
                        </a>
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'subcategory' => 'Образовательный процесс']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Документы образовательного процесса</span>
                        </a>
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'subcategory' => 'Финансы и лицензии']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Финансы и лицензии</span>
                        </a>
                    </div>
                </div>
            </div>

             
            <div class="figure-item" id="obrazovanie">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                        </div>
                        <h3>Образование</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <div class="info-table">
                        <div class="info-row">
                            <span class="info-label">Реализуемые программы:</span>
                            <span class="info-value">Дополнительная образовательная программа спортивной подготовки по виду спорта «фигурное катание на коньках»</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Общая численность:</span>
                            <span class="info-value">(уточняется)</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">За счет бюджета УР:</span>
                            <span class="info-value">(уточняется)</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">По договорам (платные):</span>
                            <span class="info-value">(уточняется)</span>
                        </div>
                    </div>
                    <div class="doc-links">
<a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'search' => 'Программа']) }}" class="doc-link">Скачать образовательную программу (PDF)</a>
<a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'search' => 'УТП']) }}" class="doc-link">Скачать учебный план (УТП) (PDF)</a>
                    </div>
                </div>
            </div>

             
            <div class="figure-item" id="standarty">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                        </div>
                        <h3>Образовательные стандарты</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Школа реализует дополнительную образовательную программу спортивной подготовки по виду спорта «фигурное катание на коньках» в соответствии с федеральными стандартами спортивной подготовки, утвержденными Министерством спорта Российской Федерации.</p>
                    <div class="doc-links">
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'search' => 'Стандарт']) }}" class="doc-link">Федеральные стандарты спортивной подготовки (PDF)</a>
                    </div>
                </div>
            </div>

             
            <div class="figure-item" id="rukovodstvo">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </div>
                        <h3>Руководство. Педагогический (научно-педагогический) состав</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <div class="info-table">
                        <div class="info-row">
                            <span class="info-label">Директор школы:</span>
                            <span class="info-value">(информация уточняется)</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Контакты:</span>
                            <span class="info-value">8 (3412) 57-20-51 (доб. 105), skating_school@izhstal.udmr.ru</span>
                        </div>
                    </div>

                    <p class="info-subtitle" id="pedagogi"><strong>Педагогический (научно-педагогический) состав:</strong></p>
                    <div class="coaches-grid">
             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/antipina.webp') }}" alt="Антипина Наталья Алексеевна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Антипина Наталья Алексеевна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Учебно-тренировочный этап и этап совершенствования спортивного мастерства.</p>
                    <p class="coach-award">🏅 Заслуженный тренер РФ</p>
                    <p class="coach-exp">Стаж: с 1987 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/demidenko.webp') }}" alt="Демиденко Лилия Владимировна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Демиденко Лилия Владимировна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки, учебно-тренировочный этап и этап совершенствования спортивного мастерства.</p>
                    <p class="coach-exp">Стаж: с 1993 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/dultseva.webp') }}" alt="Дульцева Марина Валентиновна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Дульцева Марина Валентиновна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Учебно-тренировочный этап и этап совершенствования спортивного мастерства.</p>
                    <p class="coach-exp">Стаж: с 1990 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/sanina.webp') }}" alt="Санина Лариса Геннадьевна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Санина Лариса Геннадьевна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки и учебно-тренировочный этап.</p>
                    <p class="coach-award">🏅 Заслуженный тренер УР</p>
                    <p class="coach-exp">Стаж: с 2005 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/nehorosheva.webp') }}" alt="Нехорошева Светлана Витальевна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Нехорошева Светлана Витальевна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Учебно-тренировочный этап и этап совершенствования спортивного мастерства.</p>
                    <p class="coach-exp">Стаж: с 1990 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/mohnacheva.webp') }}" alt="Мохначева Карина Каримовна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Мохначева Карина Каримовна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки и учебно-тренировочный этап.</p>
                    <p class="coach-exp">Стаж: с 2019 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/shamsutdinova.webp') }}" alt="Шамсутдинова Диана Алексеевна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Шамсутдинова Диана Алексеевна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки и учебно-тренировочный этап.</p>
                    <p class="coach-exp">Стаж: с 2022 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/uberova.webp') }}" alt="Юберова Анна Дмитриевна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Юберова Анна Дмитриевна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки и учебно-тренировочный этап.</p>
                    <p class="coach-exp">Стаж: с 2019 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/limonova.webp') }}" alt="Лимонова Марина Николаевна"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Лимонова Марина Николаевна</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки и учебно-тренировочный этап.</p>
                    <p class="coach-exp">Стаж: с 2014 года</p>
                </div>
            </div>

             
            <div class="coach-card">
                <div class="coach-photo">
                    <img src="{{ asset('img/pitomtsev.webp') }}" alt="Питомцев Сергей Игоревич"  loading="lazy">
                </div>
                <div class="coach-info">
                    <h4>Питомцев Сергей Игоревич</h4>
                    <p class="coach-role">Тренер-преподаватель по фигурному катанию на коньках</p>
                    <p class="coach-desc">Этап начальной подготовки.</p>
                    <p class="coach-exp">Стаж: с 2019 года</p>
                </div>
            </div>
        </div>
    </div>
</div>
             
            <div class="figure-item" id="mto">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        </div>
                        <h3>Материально-техническое обеспечение и оснащенность образовательного процесса</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Занятия проходят на базе крытого катка «Олимпиец», ЦАС «Удмуртия» и Ледовой арены «Можга».</p>
                    <div class="doc-links">
                        <a href="{{ route('schedule') }}" class="doc-link">Информация об объектах</a>
                    </div>
                </div>
            </div>

             
            <div class="figure-item" id="stipendii">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                        </div>
                        <h3>Стипендии и меры поддержки обучающихся</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Стипендии не предусмотрены.</p>
                </div>
            </div>

             
            <div class="figure-item" id="platnye">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                        </div>
                        <h3>Платные образовательные услуги</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Информация о порядке оказания платных услуг размещена в разделе <a href="#">«Платные услуги»</a>.</p>
                </div>
            </div>

             
            <div class="figure-item" id="fhd">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        </div>
                        <h3>Финансово-хозяйственная деятельность</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <div class="docs-grid">
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'subcategory' => 'Финансы и лицензии', 'search' => 'ПФХД']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>План финансово-хозяйственной деятельности (ПФХД)</span>
                        </a>
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'subcategory' => 'Финансы и лицензии', 'search' => 'ГЗ']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Государственное задание (ГЗ)</span>
                        </a>
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'subcategory' => 'Финансы и лицензии', 'search' => 'Отчет']) }}" class="doc-card">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Отчет об исполнении ГЗ</span>
                        </a>
                    </div>
                </div>
            </div>

             
            <div class="figure-item" id="vakansii">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                        </div>
                        <h3>Вакантные места для приема (перевода) обучающихся</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Информация о количестве вакантных мест уточняется. Обратитесь в администрацию школы по телефону <a href="tel:+73412572051">8 (3412) 57-20-51 (доб. 105)</a>.</p>
                </div>
            </div>

             
            <div class="figure-item" id="dostupnaya-sreda">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="16" cy="4" r="1"></circle><path d="m18 19 1-7-6 1"></path><path d="m5 8 3-3 5.5 3-2.36 3.5"></path><path d="M4.24 14.5a5 5 0 0 0 6.88 6"></path><path d="M13.76 17.5a5 5 0 0 0-6.88-6"></path></svg>
                        </div>
                        <h3>Доступная среда</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Информация о специальных условиях для обучения инвалидов и лиц с ограниченными возможностями здоровья: специально оборудованные учебные кабинеты, объекты для проведения практических занятий, объекты спорта, средства обучения и воспитания, беспрепятственный доступ в здания, условия питания и охраны здоровья, доступ к информационным системам и электронным образовательным ресурсам.</p>
                    <div class="doc-links">
                        <a href="{{ route('documents.index', ['category' => 'Документы школы фигурного катания', 'search' => 'Паспорт']) }}" class="doc-link">Паспорт доступности (PDF)</a>
                    </div>
                </div>
            </div>

             
            <div class="figure-item" id="mezhdunarodnoe">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                        </div>
                        <h3>Международное сотрудничество</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Международное сотрудничество не осуществляется.</p>
                </div>
            </div>

             
            <div class="figure-item" id="pitanie">
                <div class="figure-header" onclick="toggleFigure(this)">
                    <div class="header-left">
                        <div class="header-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"></path><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path><line x1="6" y1="1" x2="6" y2="4"></line><line x1="10" y1="1" x2="10" y2="4"></line><line x1="14" y1="1" x2="14" y2="4"></line></svg>
                        </div>
                        <h3>Организация питания</h3>
                    </div>
                    <svg class="figure-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="figure-body">
                    <p>Информация об организации питания уточняется.</p>
                </div>
            </div>
        </div>

         
      <div class="figure-cta">
    <div class="cta-content">
        <h2>Записаться на просмотр</h2>
        <p>Подать заявление можно через портал Госуслуги или лично в каб. 224 (с 8:15 до 16:00, обед с 12:30 до 13:00).</p>
        <div class="cta-buttons">
   <a href="https://www.gosuslugi.ru/600365/1/form" target="_blank" class="btn-primary">
    <img src="{{ asset('img/gosusligi-logo.svg') }}" alt="Госуслуги" class="gosuslugi-logo">
    <span>Записаться через Госуслуги</span>
</a>
            <a href="{{ route('contacts') }}" class="btn-secondary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                Связаться с нами
            </a>
        </div>
    </div>
</div>

    </div>
</section>

<script>
    function toggleFigure(header) {
        const item = header.parentElement;
        item.classList.toggle('open');
    }

     
    function openByHash() {
    const hash = window.location.hash;
    if (hash) {
        const targetId = hash.replace('#', '');
        const targetElement = document.getElementById(targetId);
        
        if (targetElement) {
             
            document.querySelectorAll('.figure-item').forEach(el => el.classList.remove('open'));
            
             
            targetElement.classList.add('open');
            
             
            setTimeout(() => {
                const rect = targetElement.getBoundingClientRect();
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const targetY = rect.top + scrollTop - (window.innerHeight / 2) + (rect.height / 2);
                
                window.scrollTo({
                    top: targetY,
                    behavior: 'smooth'
                });
            }, 100);
        }
    }
}
     
    document.addEventListener('DOMContentLoaded', openByHash);

     
    window.addEventListener('hashchange', openByHash);
</script>
@endsection