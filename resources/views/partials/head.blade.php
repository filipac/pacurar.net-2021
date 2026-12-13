<head>
    <title>{{$attributes->get('title', view('partials.title'))}}</title>
    <meta name="theme-color" content="{{ $isChristmas ? '#06152b' : '#fcf8f1' }}">
    @if($isChristmas)
        @php($christmasFont = 'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght,SOFT@0,650,100;1,650,100&display=swap')
        <link rel="preload" href="{{ $christmasFont }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="{{ $christmasFont }}"></noscript>
    @endif
    <script>
        (function() {
            var stored = localStorage.getItem('darkMode');
            var d = stored !== null ? stored === 'true' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            var g = localStorage.getItem('geekMode') === 'true';
            if (d) document.documentElement.classList.add('dark');
            if (g) document.documentElement.classList.add('geek-mode');
        })();
    </script>

    @include('partials.inside_head')
</head>
