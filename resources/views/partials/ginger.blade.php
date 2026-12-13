@php
    $ro = ICL_LANGUAGE_CODE === 'ro';
    $close = $ro ? 'Închide' : 'Close';
    $search = $ro ? 'Caută în blog' : 'Search the blog';
    $play = $ro ? 'Prinde stelele' : 'Catch the stars';
@endphp
<dialog id="ginger" aria-labelledby="ginger-title">
    <div class="ginger-window">
        <div class="ginger-bar">
            <span id="ginger-title">ginger.exe</span>
            <span class="ginger-grip"></span>
            <button type="button" class="ginger-close" aria-label="{{ $close }}">×</button>
        </div>

        <div class="ginger-menu">
            <div class="ginger-scene">
                <button type="button" class="ginger-pet" aria-label="{{ $ro ? 'Mângâie-l pe Ginger' : 'Pet Ginger' }}">
                    <span class="ginger-sprite" aria-hidden="true"></span>
                </button>
                <output class="ginger-response"></output>
            </div>
            <form role="search" class="ginger-prompt" action="{{ home_url('/') }}">
                <span aria-hidden="true">&gt;_</span>
                <input type="text" name="s" aria-label="{{ $search }}" spellcheck="false" autocomplete="off"
                       placeholder="{{ $ro ? 'Comandă sau căutare…' : 'Command or search…' }}">
                <button type="submit" aria-label="{{ $search }}">↵</button>
            </form>
            <div class="ginger-actions">
                <button type="button" data-command="play">
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path fill="#ffce59" d="M7 0h2v3h1v2h5v2h-1v1h-1v1h-1v3h1v3h-2v-1H9v-1H7v1H5v1H3v-3h1V9H3V8H2V7H1V5h5V3h1z"/></svg>
                    {{ $play }} <kbd>play</kbd>
                </button>
                <a href="{{ home_url('/random') }}" data-command="random">
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path fill="#ff9d91" fill-rule="evenodd" d="M2 1h12v1h1v12h-1v1H2v-1H1V2h1zm1 2v3h3V3zm7 7v3h3v-3zM7 7v2h2V7z"/></svg>
                    {{ $ro ? 'Un articol la întâmplare' : 'Random post' }} <kbd>random</kbd>
                </a>
                <button type="button" data-command="geek">
                    <svg viewBox="0 0 16 16" fill="none" stroke="#6ce6d0" stroke-width="2" aria-hidden="true"><path d="M1 1h14v14H1zM4 5l3 3-3 3m4 0h4"/></svg>
                    <span x-text="geekMode ? '{{ $ro ? 'Dezactivează modul geek' : 'Disable geek mode' }}' : '{{ $ro ? 'Activează modul geek' : 'Enable geek mode' }}'"></span>
                    <kbd>geek</kbd>
                </button>
                <button type="button" data-command="shuffle">
                    <svg viewBox="0 0 16 16" fill="#86c6ff" aria-hidden="true"><path d="M1 1h6v6H1zm8 0h6v14H9zM1 9h6v6H1z"/></svg>
                    {{ $ro ? 'Rearanjează grila' : 'Shuffle card sizes' }} <kbd>shuffle</kbd>
                </button>
                <a href="{{ home_url('/blog/') }}" data-command="blog">
                    <svg viewBox="0 0 16 16" fill="#cdadff" aria-hidden="true"><path fill-rule="evenodd" d="M2 1h9v2h3v12H2zm2 4v1h7V5zm0 3v1h8V8zm0 3v1h5v-1z"/></svg>
                    {{ $ro ? 'Citește blogul' : 'Read the blog' }} <kbd>blog</kbd>
                </a>
                <button type="button" hidden data-command="search">
                    <svg viewBox="0 0 16 16" stroke="#b6ceff" fill="none" stroke-width="2" aria-hidden="true"><circle cx="6" cy="6" r="5"/><path d="m10 10 5 5"/></svg>
                    {{ $search }} <kbd>↵</kbd>
                </button>
            </div>
            <div class="ginger-help"><span>↑ ↓ {{ $ro ? 'alege' : 'choose' }}</span><span>↵ {{ $ro ? 'deschide' : 'run' }}</span><span>esc {{ $ro ? 'închide' : 'close' }}</span></div>
        </div>

        <section class="ginger-game" hidden aria-label="{{ $play }}">
            <div class="ginger-score">
                <strong>★ <span data-score>0</span></strong>
                <span>{{ $ro ? 'Record' : 'Best' }} <span data-best>0</span></span>
                <span><span data-seconds>20</span>s</span>
            </div>
            <div class="ginger-field" tabindex="0" aria-describedby="ginger-guide" role="group" aria-label="{{ $play }}">
                <div class="ginger-sprite"></div>
                <output class="ginger-message" aria-live="polite"></output>
            </div>
            <p id="ginger-guide">{{ $ro ? 'Mută-l pe Ginger cu ← → sau cu degetul. Prinde cât mai multe stele în 20 de secunde.' : 'Move Ginger with ← → or drag. Catch as many stars as you can in 20 seconds.' }}</p>
            <div class="ginger-game-controls">
                <button type="button" data-back>← {{ $ro ? 'Înapoi' : 'Back' }}</button>
                <button type="button" data-game-action data-start="{{ $ro ? 'Începe' : 'Start' }}"
                        data-pause="{{ $ro ? 'Pauză' : 'Pause' }}" data-resume="{{ $ro ? 'Continuă' : 'Resume' }}"
                        data-again="{{ $ro ? 'Încă o dată' : 'Play again' }}"></button>
            </div>
        </section>
    </div>
</dialog>
