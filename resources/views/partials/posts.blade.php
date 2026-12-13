@php $journal = new \App\View\Journal(); @endphp
<div class="journal-posts">
    @foreach($posts as $entry)
        @if($entry instanceof \App\Models\Wp\Post\Post)
            @php
                global $post;
                $post = $entry->wpPost();
                setup_postdata($post);
            @endphp
            @include('partials.home.post_box', ['wpPost' => $post])
        @elseif($entry->ID === 'rand')
            <div class="journal-post-interlude">
                @include('partials.home.post_random_box')
            </div>
        @endif
    @endforeach
    @php(wp_reset_postdata())
</div>
<script>
    // Size the cached markup before Alpine starts, without moving posts or measuring images.
    (() => {
        const grid = document.currentScript.previousElementSibling;
        const patterns = [
            [],
            ['wide', 'banner'],
            ['large small', 'small large'],
            [
                'feature compact compact', 'compact feature compact',
                'small regular regular', 'regular regular small',
                'wide large small', 'large small wide',
            ],
        ];

        let previousOpening = '';
        try {
            previousOpening = sessionStorage.getItem('journalOpening');
        } catch { /* Storage is optional. */ }

        const group = [];
        let opening, last;
        function place() {
            if (!group.length) return;
            const options = patterns[group.length].filter(pattern => pattern !== last);
            last = options[Math.floor(Math.random() * options.length)];
            if (opening) {
                previousOpening = last;
                try {
                    sessionStorage.setItem('journalOpening', last);
                } catch { /* Still shuffle in private browsing. */ }
                opening = false;
            }

            const sizes = last.split(' ');
            group.forEach((card, index) => card.dataset.size = sizes[index]);
            group.length = 0;
        }

        function shuffle() {
            opening = true;
            last = previousOpening;
            for (const card of grid.children) {
                if (card.matches('.journal-post-row:not(.journal-note-row)')) {
                    group.push(card);
                    if (group.length === 3) place();
                } else {
                    place();
                }
            }
            place();
        }
        shuffle();
        window.addEventListener('roll-grid', shuffle);
        grid.classList.add('journal-mosaic');
    })();
</script>
