<x-layouts.master>
    @push('header-language')
        <div class="site-language">
            @php(do_action('wpml_add_language_selector'))
        </div>
    @endpush
    @unless($isChristmas)
        @push('head')
            <link rel="preload" as="image" href="{{ get_stylesheet_directory_uri() }}/resources/fam.jpeg" fetchpriority="high">
        @endpush
    @endunless
    <x-slot name="belowContent">
        @includeWhen($isChristmas, 'partials.home.christmas')
        <div class="home-journal max-w-7xl mx-auto px-4 md:px-8">
            @include('partials.home.intro')
            @include('partials.home.lab')
            @include('partials.home.about', ['ro' => ICL_LANGUAGE_CODE === 'ro'])
        </div>
    </x-slot>
</x-layouts.master>
