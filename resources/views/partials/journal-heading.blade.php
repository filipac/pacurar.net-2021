@php
    global $wp_query;
    $total = $wp_query->found_posts ?? 0;
    $ro = ICL_LANGUAGE_CODE === 'ro';
    $archive = $archive ?? false;
    $title = $ro ? 'Gazeta personală' : 'Personal gazette';
    if ($archive) {
        $title = is_category() ? \App\View\Journal::category(get_queried_object()) : get_the_archive_title();
    }
@endphp
<div class="journal-heading">
    <div>
        @if($archive)
            <a href="{{ home_url('/blog/') }}">← {{ $ro ? 'Toate articolele' : 'All entries' }}</a>
        @endif
        <h1>{!! $title !!}</h1>
        <p>{{ number_format_i18n($total) }} {{ $ro ? ($total == 1 ? 'articol' : 'articole') : ($total == 1 ? 'entry' : 'entries') }}</p>
    </div>
    @if(!$isChristmas || $archive)
        @include('partials.mascot')
    @endif
</div>
