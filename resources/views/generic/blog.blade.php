<x-layouts.master>
    <x-slot name="belowContent">
        @if($isChristmas)
            <x-nativity class="nativity-journal">
                @include('partials.journal-heading')
            </x-nativity>
        @endif
        <div class="max-w-7xl mx-auto px-4 md:px-8 py-12">
            @unless($isChristmas)
                @include('partials.journal-heading')
            @endunless

            <div class="journal-browse flex flex-wrap items-center justify-between gap-4 mb-6">
                <span class="font-label text-xs uppercase tracking-wider">{{ ICL_LANGUAGE_CODE == 'ro' ? 'De răsfoit, pe îndelete' : 'Take your time, have a browse' }}</span>
                <a href="{{ home_url('/random') }}" class="journal-random inline-flex items-center gap-2 text-sm font-semibold">
                    {{ ICL_LANGUAGE_CODE == 'ro' ? 'Surprinde-mă' : 'Surprise me' }}
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
            @include('partials.posts')
            @include('partials.pagination')
        </div>
    </x-slot>
</x-layouts.master>
