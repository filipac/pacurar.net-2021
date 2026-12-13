@php
    $assets = get_stylesheet_directory_uri().'/resources';
    $yearsOfExperience = 16;
@endphp

<section id="writeDaily" class="home-streak">
    @include('partials.mascot')
    <div>
        <h2>#writeDaily</h2>
        <p>{{ $ro ? 'În septembrie 2021 mi-am propus să scriu pe blog în fiecare zi.' : 'In September 2021 I challenged myself to write on the blog every day.' }}</p>
        <a href="{{ home_url('/blog/') }}">{{ $ro ? 'Citește blogul' : 'Read the blog' }} →</a>
    </div>
    <dl>
        <div>
            <dt>{{ $ro ? 'Zile la rând' : 'Current streak' }}</dt>
            <dd>{{ (int) get_option('current_daily_streak_100d') }}</dd>
        </div>
        <div>
            <dt>{{ $ro ? 'Record' : 'Best streak' }}</dt>
            <dd>{{ (int) get_option('best_daily_streak_100d') }}</dd>
        </div>
    </dl>
</section>

<section class="home-work">
    <div>
        <h2>{{ $ro ? 'Ce fac' : 'What I do' }}</h2>
        <p>
            @if($ro)
                Am {{ $yearsOfExperience }} ani de experiență în programare. Ofer consultanță IT clienților din toată lumea.
                În timpul liber fac vibe coding cu AI, pentru proiectele mele de distracție.
            @else
                I have {{ $yearsOfExperience }} years of experience as a software developer. I provide IT consulting for clients around the world.
                In my spare time I play with AI and vibe coding for my own projects.
            @endif
        </p>
        <ul class="home-tools">
            @foreach(['PHP', 'Laravel', 'React', 'Vue.js', 'React Native', 'Tailwind CSS', 'JavaScript', 'MySQL', 'Swift', 'Java'] as $tech)
                <li>{{ $tech }}</li>
            @endforeach
        </ul>
        <div class="flex flex-wrap gap-5 items-center">
            <a href="{{ $ro ? '/despre-mine/consultanta-it' : '/about-me/it-consultancy' }}" class="journal-button">
                {{ $ro ? 'Vreau consultanță IT' : 'IT consultancy' }} ↗
            </a>
            <a class="home-link" href="mailto:filip@pacurar.dev">filip@pacurar.dev</a>
        </div>
    </div>
    <figure>
        <button type="button" class="home-wave"
                x-data="{
                    wave() {
                        this.$refs.hi.play().catch(error => {
                            if (error.name !== 'AbortError') throw error
                        })
                    }
                }"
                @pointerenter="if ($event.pointerType === 'mouse') wave()"
                @pointerleave="if ($event.pointerType === 'mouse') { $refs.hi.pause(); $refs.hi.currentTime = 0 }"
                @click="$refs.hi.paused ? wave() : $refs.hi.pause()"
                aria-label="{{ $ro ? 'Salută-mă' : 'Wave hello' }}">
            <video poster="{{ $assets }}/hi3.jpg" muted playsinline preload="none" x-ref="hi" loop>
                <source src="{{ $assets }}/hi3.mp4" type="video/mp4">
            </video>
        </button>
        <figcaption>
            @if($ro)
                Partea principală a site-ului e <a class="home-link" href="{{ home_url('/blog/') }}">blogul</a>.
                Și totuși, pe prima pagină n-ai să găsești ultimele articole.
            @else
                The main attraction here is <a class="home-link" href="{{ home_url('/blog/') }}">the blog</a>.
                Oddly enough, you won't find the latest posts on the front page.
            @endif
        </figcaption>
    </figure>
</section>

<div class="home-extras">
    <section>
        <img src="{{ $assets }}/journal/books.webp" alt="" width="768" height="338" loading="lazy">
        <h2>Easter Egg Hunt</h2>
        <p>
            {{ $ro ? 'Am ascuns câteva surprize interactive pe blog. Le poți găsi pe toate? Pe pagina asta, de exemplu, poți să mă vezi făcându-ți cu mâna.' : 'I’ve hidden a few surprises on the blog. Can you find them all? Here’s a hint. Somewhere on this page you can see me wave hello.' }}
        </p>
        <a class="home-link" href="{{ $ro ? '/am-gasit-un-easter-egg' : '/found-an-easter-egg' }}">{{ $ro ? 'Am găsit unul!' : 'Found one!' }} →</a>
    </section>
    <section>
        <img src="{{ $assets }}/journal/town.webp" alt="" width="768" height="338" loading="lazy">
        <h2>{{ $ro ? 'Urmărește-mă' : 'Follow me' }}</h2>
        <p>{{ $ro ? '(chiar dacă ești FBI)' : '(even if you’re the FBI)' }}</p>
        <div class="home-social">
            <a href="https://twitter.com/filipacro" rel="me" target="_blank">Twitter ↗</a>
            <a href="https://github.com/filipac" rel="me" target="_blank">GitHub ↗</a>
            <a href="https://www.instagram.com/filipacro/" rel="me" target="_blank">Instagram ↗</a>
            <a href="https://www.tiktok.com/@@filippacurar" rel="me" target="_blank">TikTok ↗</a>
        </div>
    </section>
    <section x-data="{ cats: false }">
        <img x-show="!cats" src="{{ $assets }}/naba.jpeg" alt="Naba" loading="lazy">
        <img x-show="cats" x-cloak src="{{ $assets }}/tomginger.jpg" alt="Tom &amp; Ginger" loading="lazy">
        <h2 aria-live="polite">
            <span x-show="!cats">Naba</span>
            <span x-show="cats" x-cloak>Tom &amp; Ginger</span>
        </h2>
        <div class="flex gap-2">
            <button type="button" class="pet-toggle" @click="cats = false" :aria-pressed="!cats">{{ $ro ? 'Câinele' : 'Our dog' }}</button>
            <button type="button" class="pet-toggle" @click="cats = true" :aria-pressed="cats">{{ $ro ? 'Pisicile' : 'Our cats' }}</button>
        </div>
        <p x-cloak x-show="cats">
            {{ $ro ? 'Am avut în total 5 pisici. Două au plecat, una a murit. Dacă revin cele două, pun o poză și cu ele.' : 'We had five cats in all. Two left, one died. If the other two come back I’ll share a photo of them too.' }}
        </p>
    </section>
</div>
