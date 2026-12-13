@php
    global $wp_query;
    $total = $wp_query->found_posts ?? 0;
    $ro = ICL_LANGUAGE_CODE == 'ro';
@endphp
<div class="journal-heading {{ $isChristmas ? '' : 'mb-12' }}">
    <p class="eyebrow mb-4">{{ $ro ? 'Din viață. Din când în când.' : 'Notes from life, now and then.' }}</p>
    <h1 class="font-headline text-4xl md:text-6xl font-bold text-on-surface">{{ $ro ? 'Gazeta personală' : 'Personal gazette' }}</h1>
    <div class="font-label text-xs uppercase tracking-wider mt-2" style="color: var(--color-on-surface-variant);">
        {{ $total }} {{ $ro ? ($total == 1 ? 'articol' : 'articole') : ($total == 1 ? 'entry' : 'entries') }}
    </div>
</div>
