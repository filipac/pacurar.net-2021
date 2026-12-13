<div class="reading-tools">
    <button type="button" class="lamp-toggle" data-lamp hidden aria-pressed="false">
        <span aria-hidden="true">◉</span> {{ $isRomanian ? 'Lampă de citit' : 'Reading lamp' }}
    </button>
    <button type="button" data-postcard hidden>
        <span aria-hidden="true">✉</span> {{ $isRomanian ? 'Carte poștală' : 'Quote postcard' }}
    </button>
</div>
<dialog class="postcard-dialog" aria-label="{{ $isRomanian ? 'Carte poștală' : 'Quote postcard' }}"
        data-scene="{{ get_stylesheet_directory_uri() }}/resources/ginger/dusk.png">
    <form method="dialog">
        <canvas width="1200" height="800" aria-label="{{ $isRomanian ? 'Previzualizare' : 'Preview' }}"></canvas>
        <div class="postcard-options">
            <label for="postcard-quote">{{ $isRomanian ? 'Alege un fragment' : 'Choose a passage' }}</label>
            <select id="postcard-quote"></select>
            <div>
                <button type="submit">← {{ $isRomanian ? 'Înapoi' : 'Back' }}</button>
                <button type="button" data-palette>◐ {{ $isRomanian ? 'Culori' : 'Colors' }}</button>
                <button type="button" data-download>↓ PNG</button>
            </div>
        </div>
    </form>
</dialog>
