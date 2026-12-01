@extends('admin.layout')

@section('title', 'Расписание')

@section('content')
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

<div class="schedule-controls">
<form method="GET" style="display: contents;">
    <input type="hidden" name="date" value="{{ $selectedDate }}">
    
    @include('partials.custom-select', [
        'name' => 'venue_id',
        'options' => $venues->pluck('name', 'id')->toArray(),
        'selected' => $selectedVenueId,
        'placeholder' => 'Выберите объект'
    ])
</form>

    <div class="week-nav">
        <button onclick="changeDate(-1)">← Предыдущий день</button>
        <span class="current-label">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</span>
        <button onclick="changeDate(1)">Следующий день →</button>
        <button class="btn-today" onclick="goToday()">Сегодня</button>
    </div>
</div>

<div class="schedule-layout">
    <div class="schedule-main">
<div class="schedule-header">
    <h2 class="schedule-title">Календарь</h2>
    <div style="display: flex; gap: 12px; align-items: center;">
         
        <form method="POST" action="{{ route('admin.schedule.day.toggle', ['date' => $selectedDate, 'venue_id' => $selectedVenueId]) }}" style="display: inline;">
            @csrf
            @php
                 
                $isDayBooked = $dailyEvents->count() > 0 && $dailyEvents->every(fn($e) => $e->status === 'booked');
            @endphp
            <button type="submit" class="btn {{ $isDayBooked ? 'btn-danger' : 'btn-secondary' }}" title="{{ $isDayBooked ? 'Разблокировать день' : 'Заблокировать день' }}">
                {{ $isDayBooked ? '🔓 Разблокировать день' : '🔒 Заблокировать день' }}
            </button>
        </form>

         
        <button class="btn btn-primary" onclick="openAddModal('{{ $selectedDate }}')">+ Добавить событие</button>
    </div>
</div>

        <div class="calendar-wrapper">
            <div class="calendar-nav">
                <button class="cal-arrow" onclick="changeMonth(-1)">‹</button>
                <span>{{ $date->translatedFormat('F, Y') }}</span>
                <button class="cal-arrow" onclick="changeMonth(1)">›</button>
            </div>

            <div class="calendar-grid">
                @foreach(['ПН','ВТ','СР','ЧТ','ПТ','СБ','ВС'] as $d)
                    <div class="cal-day-name">{{ $d }}</div>
                @endforeach

                @php
                    $startOfMonth = $date->copy()->startOfMonth();
                    $endOfMonth = $date->copy()->endOfMonth();
                    $startDayOfWeek = $startOfMonth->dayOfWeekIso;
                    $daysInMonth = $endOfMonth->day;
                @endphp

                @for($i = 1; $i < $startDayOfWeek; $i++)
                    <div class="cal-date empty"></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $currentDate = $date->copy()->day($day)->toDateString();
                         
                        $dayEvents = $monthEvents->filter(function($event) use ($currentDate) {
                            return \Carbon\Carbon::parse($event->event_date)->toDateString() === $currentDate;
                        });
                        $hasEvents = $dayEvents->count() > 0;
                        $isToday = $date->copy()->day($day)->isToday();

                        $classes = 'cal-date';
                        if ($currentDate === $selectedDate) $classes .= ' active-blue';
                        elseif ($hasEvents) $classes .= ' has-events';
                        if ($isToday) $classes .= ' today';
                    @endphp

                    <div class="{{ $classes }}" onclick="selectDate('{{ $currentDate }}')">
                        {{ $day }}
                        <button class="add-btn" onclick="event.stopPropagation(); openAddModal('{{ $currentDate }}')">+</button>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <div class="events-sidebar">
        <div class="sidebar-date">{{ $date->translatedFormat('d F Y') }}</div>

        @forelse($dailyEvents as $event)
<div class="event-card" style="border-left-color: {{ $event->category?->color ?? '#6b7280' }};" onclick="editEvent({{ $event->id }})">
<div class="event-actions">
     
    <button class="event-action-btn" onclick="event.stopPropagation(); editEvent({{ $event->id }})">✎</button>
    
     
    <form method="POST" action="{{ route('admin.schedule.slot.destroy', $event) }}" style="display:inline" onsubmit="event.stopPropagation(); return confirm('Удалить событие?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="event-action-btn delete" style="position: relative; z-index: 10;" onclick="event.stopPropagation();">
            ✕
        </button>
    </form>
</div>
    <span class="event-time">⏰ {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}</span>
    <span class="event-name">{{ $event->title }}</span>
    @if($event->coach_name)
        <span class="event-meta">Тренер: {{ $event->coach_name }}</span>
    @endif
</div>
        @empty
            <div class="empty-state">На этот день событий нет</div>
        @endforelse

        <button class="btn-add-event" onclick="openAddModal('{{ $selectedDate }}')">+ Добавить событие</button>
    </div>
</div>

 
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
                        <button type="button" class="type-option" data-value="{{ $category->id }}" data-color="{{ $category->color }}">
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

<script id="eventsData" type="application/json">@json($dailyEvents->keyBy('id'))</script>
@endsection

@push('scripts')
<script>
     
     
     
    const modal = document.getElementById('eventModal');
    const form = document.getElementById('eventForm');
    const eventsData = JSON.parse(document.getElementById('eventsData').textContent);
    const selectedDateFromServer = '{{ $selectedDate }}';
    

     
     
     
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

     
     
     
    function openAddModal(date) {
        modal.classList.add('active');
        document.getElementById('modalTitle').textContent = 'Добавить событие';
        document.getElementById('formMethod').value = 'POST';
        form.action = "{{ route('admin.schedule.slot.store') }}";
        form.reset();
        
         
        const notifications = document.getElementById('modalNotifications');
        if (notifications) notifications.innerHTML = '';

         
        document.getElementById('eventDate').value = date || selectedDateFromServer;
        
         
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
        modal.classList.add('active');
        document.getElementById('modalTitle').textContent = 'Редактировать';
        document.getElementById('formMethod').value = 'PUT';
        form.action = `/admin/schedule/slot/${id}`;

         
        const notifications = document.getElementById('modalNotifications');
        if (notifications) notifications.innerHTML = '';

         
        document.getElementById('eventTitle').value = event.title || '';
        const dateStr = event.event_date ? event.event_date.substring(0, 10) : selectedDateFromServer;
document.getElementById('eventDate').value = dateStr;
        document.getElementById('eventStartTime').value = event.start_time ? event.start_time.slice(0,5) : '';
        document.getElementById('eventEndTime').value = event.end_time ? event.end_time.slice(0,5) : '';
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

     
     
     
    function initTypeSelection() {
        document.querySelectorAll('.type-option').forEach(btn => {
            btn.onclick = null; 
            btn.addEventListener('click', function(e) {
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

    
     
     
    form.addEventListener('submit', function(e) {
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
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
    }
</script>
@endpush