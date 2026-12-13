@php
    $ro = ICL_LANGUAGE_CODE === 'ro';
    $apps = [
        'story' => $ro ? 'Povești' : 'Stories',
        'beat' => $ro ? 'Muzică' : 'Music',
        'draw' => $ro ? 'Pixeli' : 'Pixels',
        'bingo' => 'Bingo',
        'robot' => 'Robot',
    ];
@endphp
<section id="family-lab" class="family-lab" aria-labelledby="lab-heading" hidden>
    <div class="lab-header">
        <h2 id="lab-heading">{{ $ro ? 'Clubul de familie' : 'Family computer club' }}</h2>
        <button type="button" class="lab-random">⚄ {{ $ro ? 'La întâmplare' : 'Surprise me' }}</button>
    </div>
    <div class="lab-switches">
        @foreach($apps as $app => $label)
            <button type="button" data-program="{{ $app }}" id="lab-{{ $app }}" aria-controls="app-{{ $app }}">
                <img alt="" width="44" height="44" src="{{ get_stylesheet_directory_uri() }}/resources/ginger/{{ $app }}.png">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="lab-panel" id="app-story" hidden>
        <div class="lab-info">
            <h3>{{ $ro ? 'Povești la zar' : 'Story dice' }}</h3>
            <p>{{ $ro ? 'Începeți o poveste cu cele trei idei. Fiecare adaugă câte o frază. Apasă pe un cuvânt ca să-l păstrezi la următoarea aruncare.' : 'Tell a story using all three ideas. Take turns adding a sentence. Tap any idea to keep it for the next roll.' }}</p>
            <button class="lab-go" type="button" data-roll>{{ $ro ? 'Aruncă zarurile' : 'Roll the dice' }} ↻</button>
        </div>
        <div class="story-reels" aria-live="polite">
            @foreach(($ro ? ['Cine', 'Unde', 'Cu ce'] : ['Who', 'Where', 'With what']) as $prompt)
                <button type="button" aria-pressed="false"><small>{{ $prompt }}</small><span></span></button>
            @endforeach
        </div>
    </div>

    <div class="lab-panel" id="app-beat" hidden>
        <div class="lab-info">
            <h3>{{ $ro ? 'Muzică pe 8 biți' : '8-bit studio' }}</h3>
            <p>{{ $ro ? 'Fiecare coloană e un pas. Aprinde pătrățelele pentru note sau acorduri.' : 'Each column is a step. Light up squares to play notes or stack them into chords.' }}</p>
            <div class="lab-controls">
                <button type="button" class="lab-go" data-play>▶ {{ $ro ? 'Redă' : 'Play' }}</button>
                <button type="button" data-remix>↻ Remix</button>
            </div>
            <label class="lab-tempo"><input type="range" min="60" max="180" value="112" aria-label="BPM"> <output>112 BPM</output></label>
        </div>
        <div class="beat-pad"></div>
    </div>

    <div class="lab-panel" id="app-draw" hidden>
        <div class="lab-info">
            <h3>{{ $ro ? 'Atelier de pixeli' : 'Pixel quilt' }}</h3>
            <p>{{ $ro ? 'Desenează împreună cu cei mici. Oglinda face un model simetric din fiecare punct.' : 'Draw a patch together. Mirror mode turns each stitch into a four-way pattern.' }}</p>
            <div class="lab-palette"></div>
            <label><input type="checkbox" checked> {{ $ro ? 'Oglindă' : 'Mirror' }}</label>
            <div class="lab-controls">
                <button type="button" data-save class="lab-go">↓ PNG</button>
                <button type="button" data-clear>{{ $ro ? 'Șterge' : 'Clear' }}</button>
            </div>
        </div>
        <div class="quilt-grid" aria-label="{{ $ro ? 'Desen' : 'Drawing' }}"></div>
    </div>

    <div class="lab-panel" id="app-bingo" hidden>
        <div class="lab-info">
            <h3>{{ $ro ? 'Bingo în familie' : 'Family bingo' }}</h3>
            <p>{{ $ro ? 'Lăsați ecranele deoparte și bifați misiunile pe rând. Trei pe o linie, coloană sau diagonală înseamnă bingo!' : 'Step away from the screen, then tick off each mission together. Three across, down or diagonally wins!' }}</p>
            <output class="bingo-result" aria-live="polite"></output>
            <button type="button" class="lab-go" data-redeal>↻ {{ $ro ? 'Altă tablă' : 'New board' }}</button>
        </div>
        <div class="bingo-board"></div>
    </div>

    <div class="lab-panel" id="app-robot" hidden>
        <div class="lab-info">
            <h3>{{ $ro ? 'Programează robotul' : 'Code a robot' }}</h3>
            <p>{{ $ro ? 'Scrie un traseu până la stea. Ocolește copacii, apoi rulează programul.' : 'Program a route to the star. Steer around the trees, then run your code.' }}</p>
            <div class="lab-controls robot-keys">
                @foreach(($ro ? ['Sus', 'Dreapta', 'Jos', 'Stânga'] : ['Up', 'Right', 'Down', 'Left']) as $label)
                    <button type="button" aria-label="{{ $label }}">{{ ['↑','→','↓','←'][$loop->index] }}</button>
                @endforeach
                <button type="button" aria-label="{{ $ro ? 'Șterge ultimul pas' : 'Undo' }}">⌫</button>
            </div>
            <output class="robot-route" aria-live="polite"></output>
            <div class="lab-controls">
                <button type="button" data-run class="lab-go">▶ {{ $ro ? 'Rulează' : 'Run' }}</button>
                <button type="button" data-level>{{ $ro ? 'Altă hartă' : 'New map' }}</button>
            </div>
            <output class="robot-result" aria-live="polite"></output>
        </div>
        <div class="robot-map" aria-hidden="true"></div>
    </div>
</section>
