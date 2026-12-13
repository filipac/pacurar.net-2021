@php($ro = ICL_LANGUAGE_CODE == 'ro')
<x-nativity>
    <div class="christmas-ornament" aria-hidden="true">@include('partials.star')</div>
    <h1>{{ $ro ? 'Crăciun' : 'Merry' }} <em>{{ $ro ? 'fericit!' : 'Christmas!' }}</em></h1>
    <figure>
        <blockquote>
            {{ $ro ? '„Astăzi, în cetatea lui David, vi S-a născut un Mântuitor, care este Hristos, Domnul.”' : '“For unto you is born this day in the city of David a Saviour, which is Christ the Lord.”' }}
        </blockquote>
        <figcaption>{{ $ro ? 'Luca' : 'Luke' }} 2:11</figcaption>
    </figure>
    <a class="journal-button no-neon" href="{{ home_url('/blog/') }}">
        {{ $ro ? 'Citește blogul' : 'Read the blog' }}
        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
    </a>
</x-nativity>
