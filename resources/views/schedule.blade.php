@extends('layouts.app')

@section('title', 'Расписание | Ледовый дворец «Ижсталь»')

@section('content')
<link rel="stylesheet" href="{{ asset('css/schedule-page.css') }}">

<section class="schedule-page">
    <div class="schedule-container">

        <div class="schedule-header">
            <div class="schedule-title-block">
                <span class="section-label">РАСПИСАНИЕ</span>
                <h1 class="page-title">Расписание занятий</h1>
                <form method="GET" action="{{ route('schedule') }}" class="filters-form">
                    <input type="hidden" name="date" value="{{ $selectedDate }}">
                    <input type="hidden" name="view" value="{{ $view }}">
                    @include('partials.custom-select', [
                        'name' => 'venue_id',
                        'options' => $venues->pluck('name', 'id')->toArray(),
                        'selected' => $selectedVenueId,
                        'placeholder' => 'Выберите объект',
                    ])
                </form>
            </div>

            <div class="schedule-controls">

                <div class="week-nav">
                    @php
                        if ($view === 'day') {
                            $prevDate = $startOfPeriod->copy()->subDay()->toDateString();
                            $nextDate = $startOfPeriod->copy()->addDay()->toDateString();
                        } elseif ($view === 'month') {
                            $prevDate = $startOfPeriod->copy()->subMonth()->toDateString();
                            $nextDate = $startOfPeriod->copy()->addMonth()->toDateString();
                        } else {
                            $prevDate = $startOfPeriod->copy()->subWeek()->toDateString();
                            $nextDate = $startOfPeriod->copy()->addWeek()->toDateString();
                        }
                    @endphp

                    <a href="{{ route('schedule', ['venue_id' => $selectedVenueId, 'date' => $prevDate, 'view' => $view]) }}" class="nav-btn">‹</a>
                    <label class="date-picker-label current-week" title="Выбрать дату">
                        <span class="date-picker-text">
                            @if($view === 'day')
                                {{ $startOfPeriod->format('d') }} {{ $startOfPeriod->translatedFormat('M Y') }}
                            @elseif($view === 'month')
                                {{ $startOfPeriod->translatedFormat('F Y') }}
                            @else
                                {{ $startOfPeriod->format('d') }} – {{ $endOfPeriod->format('d') }} {{ $endOfPeriod->translatedFormat('M Y') }}
                            @endif
                        </span>
                        <svg class="date-picker-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <input type="date" class="date-picker-input" value="{{ $selectedDate }}" aria-label="Выбрать дату">
                    </label>
                    <a href="{{ route('schedule', ['venue_id' => $selectedVenueId, 'date' => $nextDate, 'view' => $view]) }}" class="nav-btn">›</a>
                    <a href="{{ route('schedule', ['venue_id' => $selectedVenueId, 'date' => now()->toDateString(), 'view' => $view]) }}" class="btn-today">Сегодня</a>
                </div>

                <div class="view-switcher">
                    <a href="{{ route('schedule', ['venue_id' => $selectedVenueId, 'date' => $selectedDate, 'view' => 'day']) }}"
                       class="view-btn {{ $view === 'day' ? 'active' : '' }}">День</a>
                    <a href="{{ route('schedule', ['venue_id' => $selectedVenueId, 'date' => $selectedDate, 'view' => 'week']) }}"
                       class="view-btn {{ $view === 'week' ? 'active' : '' }}">Неделя</a>
                    <a href="{{ route('schedule', ['venue_id' => $selectedVenueId, 'date' => $selectedDate, 'view' => 'month']) }}"
                       class="view-btn {{ $view === 'month' ? 'active' : '' }}">Месяц</a>
                </div>
            </div>
        </div>

        {{-- Только в печати: какое это расписание (площадка + период).
             На экране площадка видна в селекте выше --}}
        @php $printVenue = $venues->firstWhere('id', $selectedVenueId); @endphp
        <div class="print-schedule-meta">
            <span class="print-venue">{{ $printVenue?->name }}</span>
            <span class="print-period">
                @if($view === 'day')
                    {{ $startOfPeriod->format('d') }} {{ $startOfPeriod->translatedFormat('M Y') }}
                @elseif($view === 'month')
                    {{ $startOfPeriod->translatedFormat('F Y') }}
                @else
                    {{ $startOfPeriod->format('d') }} – {{ $endOfPeriod->format('d') }} {{ $endOfPeriod->translatedFormat('M Y') }}
                @endif
            </span>
        </div>

        @if($view === 'month')
            <div class="month-grid-wrapper">
                <div class="month-grid">
                    <div class="month-header">
                        @foreach(['Пн','Вт','Ср','Чт','Пт','Сб','Вс'] as $dayName)
                            <div class="month-day-name">{{ $dayName }}</div>
                        @endforeach
                    </div>

                    @foreach($weeks as $week)
                        <div class="month-week">
                            @foreach($week as $day)
                                <div class="month-day {{ !$day['isCurrentMonth'] ? 'other-month' : '' }} {{ $day['isToday'] ? 'today' : '' }}">
                                    <div class="month-day-number">{{ $day['day'] }}</div>
                                    <div class="month-day-events">
                                        @if(isset($eventsByDay[$day['date']]))
                                            @foreach($eventsByDay[$day['date']] as $event)
                                                <div class="month-event" style="background: {{ $event->category?->color ?? '#ccc' }};">
                                                    <span class="month-event-time">{{ $event->isAllDay() ? 'Весь день' : substr($event->start_time, 0, 5) }}</span>
                                                    <span class="month-event-title">{{ $event->title }}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="mobile-scroll-hint">← Листайте вправо, чтобы увидеть все дни →</div>
            <div class="schedule-grid-wrapper">
                <div class="schedule-grid {{ $view === 'day' ? 'day-view' : '' }}">
                    <div class="grid-header">
                        <div class="time-col-header">Время</div>
                        @if($view === 'day')
                            <div class="day-col-header {{ $days[0]['isToday'] ? 'today' : '' }}">
                                {{ $days[0]['name'] }}, {{ $days[0]['day'] }} {{ $days[0]['month'] }}
                            </div>
                        @else
                            @foreach($days as $day)
                                <div class="day-col-header {{ $day['isToday'] ? 'today' : '' }}">
                                    {{ $day['name'] }}, {{ $day['day'] }} {{ $day['month'] }}
                                </div>
                            @endforeach
                        @endif
                    </div>

                    @for($hour = 6; $hour <= 23; $hour++)
                        <div class="grid-row">
                            <div class="time-col">{{ sprintf('%02d:00', $hour) }}</div>

                            @if($view === 'day')
                                @php $day = $days[0]; @endphp
                                <div class="day-cell">
                                    @include('partials.schedule-day-cell', [
                                        'day' => $day,
                                        'hour' => $hour,
                                        'eventsByDay' => $eventsByDay,
                                    ])
                                </div>
                            @else
                                @foreach($days as $day)
                                    <div class="day-cell">
                                        @include('partials.schedule-day-cell', [
                                            'day' => $day,
                                            'hour' => $hour,
                                            'eventsByDay' => $eventsByDay,
                                        ])
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endfor
                </div>
            </div>
        @endif

        <div class="schedule-actions no-print">
          

            <button type="button" class="btn-print" id="printScheduleBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                Распечатать
            </button>
        </div>

    </div>
</section>

<script>
    // Кастомный селект площадки: выбор пункта отправляет форму с фильтром
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.schedule-title-block .custom-select-wrapper').forEach(function (wrapper) {
            const btn = wrapper.querySelector('.custom-select-btn');
            const items = wrapper.querySelectorAll('.custom-select-item');
            const valueDisplay = wrapper.querySelector('.select-value');
            const hiddenInput = wrapper.querySelector('input[type="hidden"]');

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                document.querySelectorAll('.custom-select-wrapper.open').forEach(function (w) {
                    if (w !== wrapper) w.classList.remove('open');
                });
                wrapper.classList.toggle('open');
            });

            items.forEach(function (item) {
                item.addEventListener('click', function (e) {
                    e.preventDefault();
                    valueDisplay.textContent = this.textContent.trim();
                    hiddenInput.value = this.getAttribute('data-value');
                    items.forEach(function (i) { i.classList.remove('active'); });
                    this.classList.add('active');
                    wrapper.classList.remove('open');

                    const form = wrapper.closest('form');
                    if (form) form.submit();
                });
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.custom-select-wrapper')) {
                document.querySelectorAll('.custom-select-wrapper.open').forEach(function (w) {
                    w.classList.remove('open');
                });
            }
        });

        // Клик по дате/периоду открывает календарь; выбор дня перезагружает
        // страницу с тем же объектом и видом, но на выбранную дату
        document.querySelectorAll('.date-picker-input').forEach(function (input) {
            input.addEventListener('click', function () {
                if (typeof this.showPicker === 'function') {
                    try { this.showPicker(); } catch (e) {}
                }
            });
            input.addEventListener('change', function () {
                if (!this.value) return;
                const url = new URL(window.location.href);
                url.searchParams.set('date', this.value);
                window.location.href = url.toString();
            });
        });

        // Печать: одна кнопка, режим (Цвет / Ч/Б) берётся из переключателя рядом.
        // Класс print-color на <body> включает цветной печатный CSS.
        const printBtn = document.getElementById('printScheduleBtn');
        if (printBtn) {
            printBtn.addEventListener('click', function () {
                const modeInput = document.querySelector('input[name="print_mode"]:checked');
                const isColor = modeInput && modeInput.value === 'color';
                document.body.classList.toggle('print-color', isColor);

                const cleanup = function () {
                    document.body.classList.remove('print-color');
                    window.removeEventListener('afterprint', cleanup);
                };
                window.addEventListener('afterprint', cleanup);

                window.print();

                // Страховка: если браузер не шлёт afterprint — сбрасываем класс
                setTimeout(cleanup, 2000);
            });
        }
    });
</script>
@endsection