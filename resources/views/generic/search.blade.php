<x-layouts.master>
    <x-slot name="belowContent">
        @php
            global $wp_query;
            $ro = ICL_LANGUAGE_CODE === 'ro';
            $count = $wp_query->found_posts;
        @endphp
        @include('partials.search_bar')
        <div class="max-w-7xl mx-auto px-4 md:px-8 pb-12">
            @if($count)
                <p class="search-count">
                    {{ number_format_i18n($count) }} {{ $ro ? ($count == 1 ? 'rezultat' : 'rezultate') : ($count == 1 ? 'result' : 'results') }}
                </p>
                @php($journal = new \App\View\Journal())
                <div class="journal-posts">
                    @while(have_posts())
                        @php(the_post())
                        @include('partials.home.post_box', ['wpPost' => get_post()])
                    @endwhile
                </div>
                @include('partials.pagination')
            @else
                <p class="search-count">{{ $ro ? 'N-am găsit nimic. Încearcă alte cuvinte.' : 'No results. Try a different search.' }}</p>
            @endif
        </div>
    </x-slot>
</x-layouts.master>
