<x-layouts.master>
    <x-slot name="belowContent">
        <div class="max-w-7xl mx-auto px-4 md:px-8 py-12">
            @include('partials.journal-heading', ['archive' => true])
            @include('partials.journal-feed')
        </div>
    </x-slot>
</x-layouts.master>
