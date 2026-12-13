@php($ro = ICL_LANGUAGE_CODE === 'ro')
<div class="journal-search">
    @include('partials.mascot')
    <h1>Filipoogle</h1>
    <form id="journal-search" method="get" action="{{ home_url('/') }}" role="search">
        <input type="search" name="s" value="{{ get_search_query(false) }}" required
               aria-label="{{ $ro ? 'Caută în blog' : 'Search the blog' }}"
               placeholder="{{ $ro ? 'Caută în blog' : 'Search the blog' }}">
        <button type="submit" class="journal-button">
            <span class="material-symbols-outlined" aria-hidden="true">search</span>
            {{ $ro ? 'Caută' : 'Search' }}
        </button>
    </form>
    <button class="journal-lucky" type="submit" form="journal-search" name="submit" value="lucky">
        {{ $ro ? 'Mă simt norocos' : 'I feel lucky' }} ↗
    </button>
</div>
