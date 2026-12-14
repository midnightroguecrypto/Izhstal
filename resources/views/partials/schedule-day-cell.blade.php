@php
    $dayEvents = $eventsByDay[$day['date']] ?? collect();
    $hourStart = $hour * 60;
    $hourEnd   = $hourStart + 60;
    // Час занят, если с ним пересекается хоть какое-то событие,
    // а не только то, которое начинается ровно в :00
    $hourEvents = $dayEvents->filter(function ($event) use ($hourStart, $hourEnd) {
        if ($event->isAllDay()) {
            return true;
        }
        $start = (int) substr($event->start_time, 0, 2) * 60 + (int) substr($event->start_time, 3, 2);
        $end   = (int) substr($event->end_time, 0, 2) * 60 + (int) substr($event->end_time, 3, 2);
        if ($end <= $start) {
            $end += 24 * 60;
        }
        return $start < $hourEnd && $end > $hourStart;
    });
    $isFree = $hourEvents->isEmpty();
@endphp

@if($isFree && !empty($isAdmin))
    <div class="free-hour-cell"
         data-date="{{ $day['date'] }}"
         data-hour="{{ $hour }}"
         title="Добавить событие на {{ sprintf('%02d:00', $hour) }}">
        <span class="free-hour-plus">+</span>
    </div>
@endif

@foreach($dayEvents as $event)
    @php
        $startHour = (int) substr($event->start_time, 0, 2);
        $startMin  = (int) substr($event->start_time, 3, 2);
        $endHour   = (int) substr($event->end_time, 0, 2);
        $endMin    = (int) substr($event->end_time, 3, 2);

        $startTotal = $startHour * 60 + $startMin;
        $endTotal   = $endHour * 60 + $endMin;

        if ($endTotal <= $startTotal) {
            $endTotal += 24 * 60;
        }

        // Сетка видна с 06:00 до 24:00 (строки 6..23)
        $gridStart = 6 * 60;
        $gridEnd   = 24 * 60;

        $isAllDay = $event->isAllDay();

        $visibleStart = max($startTotal, $gridStart);
        $visibleEnd   = min($endTotal, $gridEnd);

        if ($isAllDay) {
            // Событие на весь день занимает всю колонку: без отступа сверху,
            // снизу и по бокам (см. .event-block--all-day в schedule-page.css)
            $renderHour = 6;
            $topOffset  = 0;
            $height     = ($gridEnd - $gridStart) / 60;
        } else {
            $renderHour = intdiv($visibleStart, 60);
            $topOffset  = $renderHour < 24 ? ($visibleStart - $renderHour * 60) / 60 : 0;
            $height     = max(($visibleEnd - $visibleStart) / 60, 1 / 60);
        }

        $shouldRender = $isAllDay || $visibleEnd > $visibleStart;

        if ($shouldRender && $renderHour === $hour) {
            $bgColor = $event->category?->color ?? '#ccc';
            $hex = ltrim($bgColor, '#');
            if (strlen($hex) === 3) {
                $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
            }
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;
            $textColor = ($brightness > 150) ? '#0A1F44' : '#FFFFFF';
        }
    @endphp

    @if($shouldRender && $renderHour === $hour)
        <div class="event-block{{ $isAllDay ? ' event-block--all-day' : '' }}"
             @if(!empty($isAdmin)) onclick="editEvent({{ $event->id }})" @endif
             style="background: {{ $bgColor }};
                    color: {{ $textColor }};
                    top: calc({{ $topOffset }} * var(--hour-height));
                    height: calc({{ $height }} * var(--hour-height));">

            @if(!empty($isAdmin))
                <button type="button"
                        class="event-delete-btn"
                        title="Удалить событие"
                        onclick="event.stopPropagation(); deleteEvent({{ $event->id }});">
                    ✕
                </button>
            @endif

            <div class="event-time">
                @if($isAllDay)
                    Весь день
                @else
                    {{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}
                @endif
            </div>
            <div class="event-title">{{ $event->title }}</div>
            @if($event->coach_name)
                <div class="event-sub">{{ $event->coach_name }}</div>
            @endif
            @if($event->group_name)
                <div class="event-sub">{{ $event->group_name }}</div>
            @endif
            @if($event->rank_category)
                <div class="event-sub">{{ $event->rank_category }}</div>
            @endif
        </div>
    @endif
@endforeach