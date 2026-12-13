<x-layouts.master>
    @if($isChristmas)
        @push('header-language')
            <div class="christmas-language">
                @php(do_action('wpml_add_language_selector'))
            </div>
        @endpush
    @else
        @push('head')
            <link rel="preload" as="image" href="{{get_stylesheet_directory_uri().'/resources/fam.jpeg'}}" fetchpriority="high">
        @endpush
    @endif
    <x-slot name="belowContent">
        @if($isChristmas)
            @include('partials.home.christmas')
        @else
            <div class="home-language flex items-center justify-end max-w-7xl mx-auto px-4 md:px-8 pt-6">
                @php(do_action('wpml_add_language_selector'))
            </div>
        @endif
        @include(ICL_LANGUAGE_CODE == 'ro' ? 'generic.home_ro' : 'generic.home_en')
    </x-slot>
</x-layouts.master>
