@php
     
     
     
    $standardSlots = [
        ['start' => '08:00', 'end' => '10:00'],
        ['start' => '10:00', 'end' => '12:00'],
        ['start' => '12:00', 'end' => '14:00'],
        ['start' => '14:00', 'end' => '16:00'],
        ['start' => '16:00', 'end' => '18:00'],
        ['start' => '18:00', 'end' => '20:00'],
        ['start' => '20:00', 'end' => '22:00'],
    ];

    $freeSlots = [];

    foreach ($standardSlots as $slot) {
        $slotStart = \Carbon\Carbon::parse($slot['start']);
        $slotEnd   = \Carbon\Carbon::parse($slot['end']);

        $slotStartMin = $slotStart->hour * 60 + $slotStart->minute;
        $slotEndMin   = $slotEnd->hour * 60 + $slotEnd->minute;

        $isBusy = false;

        foreach ($dailyEvents as $event) {
            $evStartRaw = $event->start_time;
            $evEndRaw   = $event->end_time;

            if (!$evStartRaw || !$evEndRaw) continue;

             
            $evStart = \Carbon\Carbon::parse($evStartRaw);
            $evEnd   = \Carbon\Carbon::parse($evEndRaw);

            $evStartMin = $evStart->hour * 60 + $evStart->minute;
            $evEndMin   = $evEnd->hour * 60 + $evEnd->minute;

             
            if ($slotStartMin < $evEndMin && $slotEndMin > $evStartMin) {
                $isBusy = true;
                break;
            }
        }

        if (!$isBusy) {
            $freeSlots[] = $slot['start'] . ' - ' . $slot['end'];
        }
    }

     
    $freeSlotsJson = json_encode($freeSlots);
@endphp

<section class="events-section" id="events-wrapper">
    <div class="container events-container">
        <div class="events-main">
<div class="events-header">
    <h2 class="events-title">Грядущие мероприятия</h2>
    
    <form id="filterForm" class="filter-form">
        <span class="filter-label">Зал:</span>
        
        <div class="custom-select-wrapper" id="customVenueSelect">
            <input type="hidden" name="venue_id" id="venueSelect" value="{{ $selectedVenueId }}">
            
            <button type="button" class="custom-select-btn">
                <div class="select-content">
                    <span class="select-value">
                        @foreach($venues as $venue)
                            @if($venue->id == $selectedVenueId) {{ $venue->name }} @endif
                        @endforeach
                    </span>
                </div>
                <svg class="select-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 1.5L6 6.5L11 1.5" stroke="#0C2844" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            
            <div class="custom-select-menu">
                @foreach($venues as $venue)
                    <a href="#" class="custom-select-item {{ $venue->id == $selectedVenueId ? 'active' : '' }}" data-value="{{ $venue->id }}">
                        {{ $venue->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </form>
</div>
            <div class="calendar-wrapper">
                <div class="calendar-nav">
                    <button class="cal-arrow left" data-current-date="{{ $selectedDate }}">‹</button>
                    <span class="cal-month">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('F, Y') }}</span>
                    <button class="cal-arrow right" data-current-date="{{ $selectedDate }}">›</button>
                </div>
                <div class="calendar-grid">
                    <div class="cal-day-name">Пн</div><div class="cal-day-name">Вт</div><div class="cal-day-name">Ср</div><div class="cal-day-name">Чт</div><div class="cal-day-name">Пт</div><div class="cal-day-name">Сб</div><div class="cal-day-name">Вс</div>
                    @php
                        $date = \Carbon\Carbon::parse($selectedDate);
                        $startOfMonth = $date->copy()->startOfMonth();
                        $endOfMonth = $date->copy()->endOfMonth();
                        $startDayOfWeek = $startOfMonth->dayOfWeekIso; 
                        $daysInMonth = $endOfMonth->day;
                    @endphp
                    @for ($i = 1; $i < $startDayOfWeek; $i++) <div class="cal-date empty"></div> @endfor
@for ($day = 1; $day <= $daysInMonth; $day++)
@php
    $currentDate = $date->copy()->day($day)->toDateString();
    
     
    $dayEvents = $monthEvents->filter(function($event) use ($currentDate) {
        return \Carbon\Carbon::parse($event->event_date)->toDateString() === $currentDate;
    });
    
    $hasEvents = $dayEvents->count() > 0;
    
     
    $allBooked = false;
    if ($hasEvents) {
        $allBooked = $dayEvents->every(fn($e) => isset($e->status) && $e->status === 'booked');
    }

    $classes = 'cal-date';
    if ($currentDate === $selectedDate) {
        $classes .= ' active-blue'; 
    } elseif ($allBooked) {
        $classes .= ' active-red'; 
    } elseif ($hasEvents) {
        $classes .= ' has-events'; 
    }
@endphp
    
    <div class="{{ $classes }}">
        <a href="{{ url('/?date=' . $currentDate . '&venue_id=' . $selectedVenueId) }}" 
           class="cal-link" 
           data-date="{{ $currentDate }}">
            {{ $day }}
        </a>
    </div>
@endfor
        </div>
                <div class="calendar-legend">
                    <span class="legend-item"><span class="dot-empty"></span> нет событий</span>
                    <span class="legend-item"><span class="dot-gray"></span> есть события</span>
                    <span class="legend-item"><span class="dot-red"></span> нет мест на брони</span>
                </div>
            </div>
        </div>
        <div class="events-sidebar">
           <div class="sidebar-date">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</div>
            @forelse($dailyEvents as $event)
                <div class="event-card" style="border-left: 4px solid {{ $event->type }};">
                  <span class="event-time">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <polyline points="12 6 12 12 16 14"></polyline>
    </svg>
    {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}
</span>
                    <span class="event-name">{{ $event->title }}</span>
                </div>
            @empty
                <p style="text-align: center; opacity: 0.7; margin-top: 20px; font-size: 14px;">На этот день событий нет</p>
            @endforelse
            @php
    $isDayBooked = $dailyEvents->count() > 0 && $dailyEvents->every(fn($e) => $e->status === 'booked');
@endphp

@if(!$isDayBooked)
    <button class="btn-book">Забронировать зал</button>
@else
    <div style="text-align: center; color: #FF4B4B; font-weight: 600; padding: 16px;">
        На этот день бронь недоступна
    </div>
@endif
        </div>
    </div>
</section>

<div class="booking-modal-overlay" id="bookingModal">
    <div class="booking-modal-content">
        <button class="booking-modal-close" id="closeBookingModal">✕</button>
        <h2 class="booking-modal-title">Забронировать зал</h2>
        <p class="booking-modal-subtitle">Оставьте заявку, и мы свяжемся с вами для подтверждения.</p>
        
        <form id="bookingForm" action="{{ route('booking.send') }}" method="POST">
            @csrf
            <input type="hidden" name="subject" value="Аренда зала">
            
            <div class="booking-info-box">
                <div class="info-row">
                    <span class="info-label">Зал:</span>
                    <span class="info-value" id="modalVenueName">—</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Дата:</span>
                    <span class="info-value" id="modalDate">—</span>
                </div>
            </div>

            <div class="form-group">
                <label>Свободное время (выберите или укажите в комментарии):</label>
                <div class="time-slots-list" id="timeSlotsList">
                    <span style="color: #888; font-size: 14px;">Нет доступных слотов</span>
                </div>
            </div>

             
            <div id="freeSlotsData" style="display: none;" data-slots="{{ $freeSlotsJson }}"></div>

            <div class="form-group">
                <label>Ваше имя</label>
                <input type="text" name="name" placeholder="Иван Иванов" required>
            </div>
            
            <div class="form-group">
                <label>Ваш телефон</label>
                <input type="tel" name="contact" id="bookingPhone" placeholder="+7 (___) ___-__-__" required>
            </div>

            <div class="form-group">
                <label>Комментарий</label>
                <textarea name="message" rows="3" placeholder="Укажите пожелания по времени"></textarea>
            </div>
            
            <input type="hidden" name="venue_name" id="hiddenVenueName">
            <input type="hidden" name="booking_date" id="hiddenBookingDate">
            <input type="hidden" name="booking_time" id="hiddenBookingTime">
            
            <button type="submit" class="btn-submit-booking">Отправить заявку</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
     
     
     
    document.addEventListener('click', function(e) {
        const wrapper = e.target.closest('.custom-select-wrapper');
        
        if (e.target.closest('.custom-select-btn')) {
            e.preventDefault();
            wrapper.classList.toggle('open');
            return;
        }

        const item = e.target.closest('.custom-select-item');
        if (item && wrapper) {
            e.preventDefault();
            
            const value = item.getAttribute('data-value');
            const text = item.textContent.trim();
            
            const input = wrapper.querySelector('#venueSelect');
            if (input) {
                input.value = value;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
            
            wrapper.querySelector('.select-value').textContent = text;
            wrapper.querySelectorAll('.custom-select-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            wrapper.classList.remove('open');
        }
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.custom-select-wrapper')) {
            document.querySelectorAll('.custom-select-wrapper').forEach(w => w.classList.remove('open'));
        }
    });

     
     
     
    
    const bookingModal = document.getElementById('bookingModal');
    const closeBookingModal = document.getElementById('closeBookingModal');

    function renderSlots(slots, container) {
        container.innerHTML = '';
        
        if (!slots || slots.length === 0) {
            container.innerHTML = '<span style="color: #E50000; font-size: 14px;">Все слоты заняты</span>';
            return;
        }
        
        slots.forEach(slot => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'time-slot-btn';
            btn.textContent = slot;
            btn.onclick = function() {
                container.querySelectorAll('.time-slot-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('hiddenBookingTime').value = slot;
            };
            container.appendChild(btn);
        });
    }

    document.addEventListener('click', function(e) {
        const bookBtn = e.target.closest('.btn-book');
        if (!bookBtn) return;

         
        const selectedVenueName = document.querySelector('.select-value')?.textContent.trim() || '—';
        document.getElementById('modalVenueName').textContent = selectedVenueName;
        document.getElementById('hiddenVenueName').value = selectedVenueName;

         
        const currentDate = document.querySelector('.sidebar-date')?.textContent.trim() || '—';
        document.getElementById('modalDate').textContent = currentDate;
        document.getElementById('hiddenBookingDate').value = currentDate;

         
        const freeSlotsData = document.getElementById('freeSlotsData');
        const timeSlotsList = document.getElementById('timeSlotsList');
        
        if (freeSlotsData && timeSlotsList) {
            let freeSlots = [];
            try {
                freeSlots = JSON.parse(freeSlotsData.getAttribute('data-slots') || '[]');
            } catch (err) {
                console.error('Ошибка парсинга слотов:', err);
                freeSlots = [];
            }
            
            renderSlots(freeSlots, timeSlotsList);
        }

         
        if (bookingModal) {
            bookingModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    });

    if (closeBookingModal) {
        closeBookingModal.addEventListener('click', function() {
            if (bookingModal) bookingModal.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    if (bookingModal) {
        bookingModal.addEventListener('click', function(e) {
            if (e.target === bookingModal) {
                bookingModal.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

     
     
     
    document.addEventListener('input', function(e) {
        if (e.target && e.target.id === 'bookingPhone') {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('8')) value = '7' + value.slice(1);
            if (!value.startsWith('7') && value.length > 0) value = '7' + value;
            value = value.slice(0, 11);
            
            let formatted = '';
            if (value.length > 0) {
                formatted = '+7';
                if (value.length > 1) formatted += ' (' + value.slice(1, 4);
                if (value.length >= 5) formatted += ') ' + value.slice(4, 7);
                if (value.length >= 8) formatted += '-' + value.slice(7, 9);
                if (value.length >= 10) formatted += '-' + value.slice(9, 11);
            }
            e.target.value = formatted;
        }
    });

});
</script>