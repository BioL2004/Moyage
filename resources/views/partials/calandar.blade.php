@props([
    'id'      => 'universal-calendar',
    'type'    => 'events',   // 'events' = Datumsauswahl, 'entries' = große Monatsansicht
    'entries' => [],         // ['2026-11-14' => [['title' => '...', 'color' => '#4a90e2']]]
])

@php
    $weekdays = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];
@endphp

<div
    id="{{ $id }}"
    {{ $attributes->class(['universal-calendar-container', "universal-calendar-container--{$type}"]) }}
>

    <div class="calendar-navigation">
        <button type="button" class="calendar-btn prev-btn" aria-label="Vorheriger Monat">
            <img style="rotate: 90deg" src="{{ asset('images/icon/expand.svg') }}" alt="" aria-hidden="true">
        </button>

        <h2 class="month-title" aria-live="polite"></h2>

        <button type="button" class="calendar-btn next-btn" aria-label="Nächster Monat">
            <img style="rotate: -90deg" src="{{ asset('images/icon/expand.svg') }}" alt="" aria-hidden="true">
        </button>
    </div>

    <div class="weekdays-header">
        @foreach ($weekdays as $weekday)
            <div>{{ $weekday }}</div>
        @endforeach
    </div>

    <div
        class="calendar-grid days-container"
        data-type="{{ $type }}"
        data-entries="{{ json_encode($entries, JSON_UNESCAPED_UNICODE) }}"
    ></div>

</div>
