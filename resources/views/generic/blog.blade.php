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

            @include('partials.journal-feed')
        </div>
    </x-slot>
</x-layouts.master>
