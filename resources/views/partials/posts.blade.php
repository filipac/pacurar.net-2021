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
