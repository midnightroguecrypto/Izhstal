@extends('admin.layout')

@section('title', 'Расписание')

@section('content')
<link rel="stylesheet" href="{{ asset('css/schedule-page.css') }}">
<div class="page-header">
    <h1 class="page-title">Управление расписанием</h1>
</div>

@if(session('error'))
    <div class="alert alert-error" style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fca5a5;">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success" style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #86efac;">
        {{ session('success') }}
    </div>
@endif

{{-- ================= УПРАВЛЕНИЕ ПЕРИОДОМ / ОБЪЕКТОМ / ВИДОМ ================= --}}
<div class="schedule-controls">
    <form method="GET" style="display: contents;">
        <input type="hidden" name="view" value="{{ $view }}">
        <input type="hidden" name="date" value="{{ $selectedDate }}">

        @include('partials.custom-select', [
            'name' => 'venue_id',
            'options' => $venues->pluck('name', 'id')->toArray(),
            'selected' => $selectedVenueId,
            'placeholder' => 'Выберите объект'
        ])
    </form>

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

        <a href="{{ route('admin.schedule.index', ['venue_id' => $selectedVenueId, 'date' => $prevDate, 'view' => $view]) }}"
           class="btn btn-secondary">← Назад</a>
        <label class="date-picker-label current-label" title="Выбрать дату">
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
        <a href="{{ route('admin.schedule.index', ['venue_id' => $selectedVenueId, 'date' => $nextDate, 'view' => $view]) }}"
           class="btn btn-secondary">Вперёд →</a>
        <a href="{{ route('admin.schedule.index', ['venue_id' => $selectedVenueId, 'date' => now()->toDateString(), 'view' => $view]) }}"
           class="btn btn-today">Сегодня</a>
    </div>

    <div class="view-switcher">
        <a href="{{ route('admin.schedule.index', ['venue_id' => $selectedVenueId, 'date' => $selectedDate, 'view' => 'day']) }}"
           class="view-btn {{ $view === 'day' ? 'active' : '' }}">День</a>
        <a href="{{ route('admin.schedule.index', ['venue_id' => $selectedVenueId, 'date' => $selectedDate, 'view' => 'week']) }}"
           class="view-btn {{ $view === 'week' ? 'active' : '' }}">Неделя</a>
        <a href="{{ route('admin.schedule.index', ['venue_id' => $selectedVenueId, 'date' => $selectedDate, 'view' => 'month']) }}"
           class="view-btn {{ $view === 'month' ? 'active' : '' }}">Месяц</a>
    </div>
</div>

{{-- ================= СЕТКА РАСПИСАНИЯ ================= --}}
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
                        <div class="month-day {{ !$day['isCurrentMonth'] ? 'other-month' : '' }} {{ $day['isToday'] ? 'today' : '' }}"
                             onclick="openAddModal('{{ $day['date'] }}')">
                            <span class="month-day-plus" aria-hidden="true">+</span>
                            <div class="month-day-number">{{ $day['day'] }}</div>
                            <div class="month-day-events">
                                @if(isset($eventsByDay[$day['date']]))
                                    @foreach($eventsByDay[$day['date']] as $event)
                                        <div class="month-event"
                                             style="background: {{ $event->category?->color ?? '#ccc' }};"
                                             onclick="event.stopPropagation(); editEvent({{ $event->id }})">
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
                                'isAdmin' => true,
                            ])
                        </div>
                    @else
                        @foreach($days as $day)
                            <div class="day-cell">
                                @include('partials.schedule-day-cell', [
                                    'day' => $day,
                                    'hour' => $hour,
                                    'eventsByDay' => $eventsByDay,
                                    'isAdmin' => true,
                                ])
                            </div>
                        @endforeach
                    @endif
                </div>
            @endfor
        </div>
    </div>
@endif

{{-- ================= МОДАЛКА ДОБАВЛЕНИЯ / РЕДАКТИРОВАНИЯ ================= --}}
<div class="modal-overlay" id="eventModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <div id="modalNotifications" class="modal-notifications"></div>
        <h2 class="modal-title" id="modalTitle">Добавить событие</h2>

        <form id="eventForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="venue_id" value="{{ $selectedVenueId }}">

            <div class="form-group">
                <label>Название</label>
                <input type="text" name="title" id="eventTitle" required>
            </div>

            <div class="form-group">
                <label>Тип события</label>
                <div class="type-options" id="typeOptions">
                    @foreach($categories as $category)
                        <button type="button" class="type-option"
                                data-value="{{ $category->id }}"
                                data-color="{{ $category->color }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="category_id" id="eventCategoryId" required>
            </div>

            <div class="form-group">
                <label>Дата</label>
                <input type="date" name="event_date" id="eventDate" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Начало</label>
                    <input type="time" name="start_time" id="eventStartTime" required>
                </div>
                <div class="form-group">
                    <label>Конец</label>
                    <input type="time" name="end_time" id="eventEndTime" required>
                </div>
            </div>

            <div class="form-group">
                <label>Тренер</label>
                <input type="text" name="coach_name" id="eventCoach" placeholder="Например: Иванов И.И.">
            </div>
            <div class="form-group">
                <label>Разряд</label>
                <input type="text" name="rank_category" id="eventRank" placeholder="Например: РАЗД 112">
            </div>
            <div class="form-group">
                <label>Группа</label>
                <input type="text" name="group_name" id="eventGroup" placeholder="Например: Мохначева">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
            </div>
        </form>
    </div>
</div>

<script id="eventsData" type="application/json">@json($eventsByDay->flatten()->keyBy('id'))</script>

@endsection

@push('scripts')
<script>
    const modal = document.getElementById('eventModal');
    const form = document.getElementById('eventForm');
    const eventsData = JSON.parse(document.getElementById('eventsData').textContent);
    const selectedDateFromServer = '{{ $selectedDate }}';

    // Клик по дате открывает календарь; выбор дня перезагружает страницу
    // с тем же объектом и видом, но на выбранную дату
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

    function selectDate(date) {
        const url = new URL(window.location.href);
        url.searchParams.set('date', date);
        window.location.href = url.toString();
    }

    function changeDate(days) {
        const d = new Date(selectedDateFromServer);
        d.setDate(d.getDate() + days);
        selectDate(d.toISOString().split('T')[0]);
    }

    function changeMonth(months) {
        const d = new Date(selectedDateFromServer);
        d.setMonth(d.getMonth() + months);
        selectDate(d.toISOString().split('T')[0]);
    }

    function goToday() {
        selectDate(new Date().toISOString().split('T')[0]);
    }

    function showToast(message, type = 'error') {
        const container = document.getElementById('modalNotifications');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `modal-toast ${type}`;
        const icon = type === 'success' ? '✔' : '✕';
        toast.innerHTML = `<span style="font-weight: 700; font-size: 16px;">${icon}</span> <span>${message}</span>`;

        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function openAddModal(date, hour = null) {
        modal.classList.add('active');
        document.getElementById('modalTitle').textContent = 'Добавить событие';
        document.getElementById('formMethod').value = 'POST';
        form.action = "{{ route('admin.schedule.slot.store') }}";
        form.reset();

        const notifications = document.getElementById('modalNotifications');
        if (notifications) notifications.innerHTML = '';

        document.getElementById('eventDate').value = date || selectedDateFromServer;

        if (hour !== null) {
            const start = String(hour).padStart(2, '0') + ':00';
            const end = String(hour + 1).padStart(2, '0') + ':00';
            document.getElementById('eventStartTime').value = start;
            document.getElementById('eventEndTime').value = end;
        }

        document.querySelectorAll('.type-option').forEach(b => {
            b.classList.remove('selected');
            b.style.borderColor = '#e5e7eb';
            b.style.backgroundColor = '#fff';
            b.style.color = '#374151';
        });
        document.getElementById('eventCategoryId').value = '';
        document.getElementById('eventCoach').value = '';
        document.getElementById('eventRank').value = '';
        document.getElementById('eventGroup').value = '';

        initTypeSelection();
    }

    function editEvent(id) {
        const event = eventsData[id];
        if (!event) return;

        modal.classList.add('active');
        document.getElementById('modalTitle').textContent = 'Редактировать';
        document.getElementById('formMethod').value = 'PUT';
        form.action = `/admin/schedule/slot/${id}`;

        const notifications = document.getElementById('modalNotifications');
        if (notifications) notifications.innerHTML = '';

        document.getElementById('eventTitle').value = event.title || '';
        const dateStr = event.event_date ? event.event_date.substring(0, 10) : selectedDateFromServer;
        document.getElementById('eventDate').value = dateStr;
        document.getElementById('eventStartTime').value = event.start_time ? event.start_time.slice(0, 5) : '';
        document.getElementById('eventEndTime').value = event.end_time ? event.end_time.slice(0, 5) : '';
        document.getElementById('eventCoach').value = event.coach_name || '';
        document.getElementById('eventRank').value = event.rank_category || '';
        document.getElementById('eventGroup').value = event.group_name || '';

        document.querySelectorAll('.type-option').forEach(b => {
            if (parseInt(b.dataset.value) === event.category_id) {
                b.classList.add('selected');
                b.style.borderColor = b.dataset.color;
                b.style.backgroundColor = b.dataset.color;
                b.style.color = '#fff';
            } else {
                b.classList.remove('selected');
                b.style.borderColor = '#e5e7eb';
                b.style.backgroundColor = '#fff';
                b.style.color = '#374151';
            }
        });
        document.getElementById('eventCategoryId').value = event.category_id || '';
        initTypeSelection();
    }

    function closeModal() {
        modal.classList.remove('active');
        form.reset();
        const notifications = document.getElementById('modalNotifications');
        if (notifications) notifications.innerHTML = '';
    }

    function deleteEvent(id) {
        if (!confirm('Удалить это событие?')) return;

        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

        fetch(`/admin/schedule/slot/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        })
        .then(function (response) {
            if (response.ok) {
                window.location.reload();
            } else {
                showToast('Не удалось удалить событие', 'error');
            }
        })
        .catch(function () {
            showToast('Ошибка сети при удалении', 'error');
        });
    }

    function initTypeSelection() {
        document.querySelectorAll('.type-option').forEach(btn => {
            btn.onclick = null;
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                document.querySelectorAll('.type-option').forEach(b => {
                    b.classList.remove('selected');
                    b.style.borderColor = '#e5e7eb';
                    b.style.backgroundColor = '#fff';
                    b.style.color = '#374151';
                });

                this.classList.add('selected');
                this.style.borderColor = this.dataset.color;
                this.style.backgroundColor = this.dataset.color;
                this.style.color = '#fff';

                document.getElementById('eventCategoryId').value = this.dataset.value;
            });
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const categoryId = document.getElementById('eventCategoryId').value;
        if (!categoryId) {
            showToast('Пожалуйста, выберите категорию события!', 'error');
            return false;
        }

        const start = document.getElementById('eventStartTime').value;
        const end = document.getElementById('eventEndTime').value;
        if (start >= end) {
            showToast('Время окончания должно быть позже времени начала!', 'error');
            return false;
        }

        const formData = new FormData(form);

        fetch(form.action, {
            method: form.method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            const data = await response.json();
            return { status: response.status, data };
        })
        .then(({ status, data }) => {
            if (status === 422 || data.error) {
                showToast(data.error || 'Ошибка валидации', 'error');
            } else if (data.success) {
                closeModal();
                window.location.reload();
            }
        })
        .catch(error => {
            console.error('Ошибка AJAX:', error);
            showToast('Произошла ошибка при отправке. Попробуйте еще раз.', 'error');
        });
    });

    initTypeSelection();

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }

    // Клик по плюсику на свободном часе
    document.addEventListener('click', function (e) {
        const cell = e.target.closest('.free-hour-cell');
        if (!cell) return;

        const date = cell.dataset.date;
        const hour = parseInt(cell.dataset.hour, 10);
        openAddModal(date, hour);
    });
</script>
@endpush