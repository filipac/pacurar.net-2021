@php
    $random = request()->integer('randombox');
    if (!in_array($random, [1, 2, 3, 4], true)) {
        $random = collect([1, 2, 3, 3])->random();
    }
@endphp
@include('partials.home.random_'.$random)
