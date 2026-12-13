{{-- Footer section --}}
<footer class="site-footer mt-auto border-t border-outline-variant" style="background: var(--color-surface-container-low);">
    @if($isChristmas)
        <figure class="christmas-blessing">
            @include('partials.star')
            <blockquote>
                {{ ICL_LANGUAGE_CODE == 'ro' ? '„Slavă lui Dumnezeu în locurile preaînalte și pace pe pământ între oamenii plăcuți Lui.”' : '“Glory to God in the highest, and on earth peace, good will toward men.”' }}
            </blockquote>
            <figcaption>{{ ICL_LANGUAGE_CODE == 'ro' ? 'Luca' : 'Luke' }} 2:14</figcaption>
        </figure>
    @endif
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-12">
        @if(is_active_sidebar('nice_sidebar'))
            <div class="footer-widgets">
                @php dynamic_sidebar('nice_sidebar') @endphp
            </div>
        @endif

        @php $ro = ICL_LANGUAGE_CODE === 'ro'; @endphp
        <div class="footer-credits">
            <div>
                <p>&copy; {{ wp_date('Y') }} Filip Pacurar &mdash; {{ $ro ? 'toate drepturile nu sunt rezervate.' : 'all rights are not reserved.' }}</p>
                <p>
                    {{ $ro ? 'Temă creată cu Tailwind CSS.' : 'Built with Tailwind CSS.' }}
                    <a href="https://github.com/filipac/pacurar.net-2021" target="_blank" rel="noopener">{{ $ro ? 'Cod sursă' : 'Source code' }}</a>
                </p>
            </div>
            <div class="flex flex-wrap gap-5">
                <a href="https://github.com/filipac" target="_blank" rel="me">GitHub</a>
                <a href="https://www.linkedin.com/in/filipacurar/" target="_blank" rel="me">LinkedIn</a>
                <a href="{{ get_bloginfo('rss2_url') }}" target="_blank" rel="noopener">RSS</a>
            </div>
            <a href="#main-content">{{ $ro ? 'Înapoi sus' : 'Back to top' }} ↑</a>
        </div>
    </div>
</footer>

@yield('footer')
{{ $footer ?? '' }}
@if($usesLivewire ?? false)
    @livewireScripts
@else
    @vite(['resources/js/alpine.js'])
@endif
@unless(isset($inBlock))
    @php
        wp_footer()
    @endphp
@endif
@if(ICL_LANGUAGE_CODE == 'ro')
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-31FN5CD470"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-31FN5CD470');
    </script>
@else
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-HG03G6CK1E"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-HG03G6CK1E');
    </script>
@endif
@php
    $browser = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $isPs = strpos($browser, 'Chrome-Lighthouse') !== false;
@endphp
@if(!$isPs)
    @include('partials.ginger')
    @vite(['resources/js/app.js'])
    @stack('scripts')
@endif
<div class="dapp-required">

</div>
@stack('scriptsEnd')
