@php
    $years = wp_get_archives(['type' => 'yearly', 'format' => 'option', 'echo' => false, 'order' => 'ASC']);
    $ro = ICL_LANGUAGE_CODE === 'ro';
@endphp
@if($years)
    <details class="time-machine" id="time-machine" hidden>
        <summary>
            <img width="40" height="40" alt="" src="{{ get_stylesheet_directory_uri() }}/resources/ginger/time.png">
            {{ $ro ? 'Mașina timpului' : 'Time machine' }}
            <span></span>
        </summary>
        <div class="time-console">
            <select aria-label="{{ $ro ? 'Anul' : 'Year' }}">{!! $years !!}</select>
            <input type="range" min="0" aria-label="{{ $ro ? 'Alege anul' : 'Pick a year' }}">
            <button type="button">{{ $ro ? 'An aleatoriu' : 'Random year' }} ↻</button>
            <a>{{ $ro ? 'Călătorește' : 'Travel' }} →</a>
        </div>
    </details>
@endif
