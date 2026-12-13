@php($ro = ICL_LANGUAGE_CODE === 'ro')
<div class="journal-browse">
    <details class="journal-topics" x-data @click.outside="$el.open = false" @keydown.escape.stop="$el.open = false; $el.querySelector('summary').focus()">
        <summary>
            {{ $ro ? 'Categorii' : 'Categories' }}
            <svg width="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 6l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        </summary>
        <div class="topic-list">
            <a href="{{ home_url('/blog/') }}">{{ $ro ? 'Toate articolele' : 'All entries' }}</a>
            @foreach(get_categories(['orderby' => 'count', 'order' => 'DESC']) as $topic)
                <a href="{{ get_term_link($topic) }}">{!! \App\View\Journal::category($topic) !!} <span>{{ $topic->count }}</span></a>
            @endforeach
        </div>
    </details>
    <a class="journal-random" href="{{ home_url('/random') }}">
        <svg width="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h3c5 0 7 12 12 12h3m-4-4 4 4-4 4M3 18h3q2 0 4-3m4-6q2-3 4-3h3m-4-4 4 4-4 4"/></svg>
        <span>{{ $ro ? 'Surprinde-mă' : 'Surprise me' }}</span>
    </a>
    <div class="journal-layouts">
        <button class="journal-roll" type="button" x-cloak x-show="!list" @click="$dispatch('roll-grid')"
                title="{{ $ro ? 'Rearanjează grila' : 'Shuffle card sizes' }}" aria-label="{{ $ro ? 'Rearanjează grila' : 'Shuffle card sizes' }}">
            <svg width="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="7" cy="7" r="2"/><circle cx="17" cy="17" r="2"/><circle cx="12" cy="12" r="2"/>
                <circle cx="17" cy="7" r="2"/><circle cx="7" cy="17" r="2"/>
            </svg>
        </button>
        <div class="journal-views" x-cloak>
            <button type="button" @click="list = false" :aria-pressed="!list" aria-label="{{ $ro ? 'Grilă' : 'Grid' }}">
                <svg width="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M1 1h8v8H1zm10 0h8v8h-8zM1 11h8v8H1zm10 0h8v8h-8z"/></svg>
            </button>
            <button type="button" @click="list = true" :aria-pressed="list" aria-label="{{ $ro ? 'Listă' : 'List' }}">
                <svg width="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M1 4h3m2 0h13M1 10h3m2 0h13M1 16h3m2 0h13"/></svg>
            </button>
        </div>
    </div>
</div>
