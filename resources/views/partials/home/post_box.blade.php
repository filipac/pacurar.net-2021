@php
    $ro = ICL_LANGUAGE_CODE === 'ro';
    $isAside = has_post_format('aside', $wpPost);
    $slides = \App\View\Journal::slideCount($wpPost);
    $permalink = get_permalink($wpPost);
    $title = get_the_title($wpPost) ?: get_the_date('j M Y', $wpPost);
    $plainTitle = html_entity_decode(wp_strip_all_tags($title));
    $categories = get_the_terms($wpPost, 'category');
    $category = is_array($categories) ? reset($categories) : null;
    $tags = get_the_tags($wpPost) ?: [];
    $comments = get_comments_number($wpPost);
    $thumbnail = get_post_thumbnail_id($wpPost);
    $hidden = get_post_meta($wpPost->ID, 'hide_thumbnail', true);
    $cover = !$hidden && $thumbnail ? wp_get_attachment_image($thumbnail, 'large', false, [
        'alt' => '', 'loading' => 'lazy', 'decoding' => 'async',
        'sizes' => 'auto, (min-width: 1280px) 720px, (min-width: 768px) 60vw, 100vw',
    ]) : null;
    $play = $slides ? add_query_arg(['wp-story-load-in-fullscreen' => 'true', 'wp-story-play-on-load' => 'true'], $permalink) : $permalink;
@endphp
<div @class(['journal-post-row', 'journal-note-row' => $isAside])>
    <article data-post-id="{{ $wpPost->ID }}" @class(['journal-post', 'journal-post-note' => $isAside])>
        @unless($isAside)
            <a class="post-cover" href="{{ $play }}" aria-label="{{ $plainTitle }}">
                @if($cover)
                    {!! $cover !!}
                @else
                    <img src="{{ $journal->illustration($wpPost) }}" width="768" height="338" loading="lazy" decoding="async" alt="">
                @endif
                @if($slides)
                    <span class="story-play" aria-hidden="true">▶</span>
                @endif
            </a>
        @endunless
        <div class="post-body">
            <div class="post-meta">
                @if($isAside)
                    <span class="post-category">{{ $ro ? 'Pe scurt' : 'A quick note' }}</span>
                @elseif($category)
                    <a class="post-category" href="{{ get_term_link($category) }}">{!! \App\View\Journal::category($category) !!}</a>
                @endif
                <time datetime="{{ get_the_date('c', $wpPost) }}" x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false">
                    <span x-show="!hover">{{ get_the_date('j M Y', $wpPost) }}</span>
                    <span x-show="hover" x-cloak>{{ get_the_date('U', $wpPost) }}</span>
                </time>
            </div>
            @if($isAside && !is_search())
                <div class="post-note-content prose dark:prose-invert max-w-none">{!! the_content() !!}</div>
            @else
                <h2 class="post-title"><a href="{{ $permalink }}">{!! $title !!}</a></h2>
                @if($slides)
                    <p class="post-excerpt">{{ $slides }} {{ $ro ? ($slides === 1 ? 'cadru' : 'cadre') : ($slides === 1 ? 'slide' : 'slides') }}</p>
                @else
                    <div class="post-excerpt">{!! get_the_excerpt($wpPost) !!}</div>
                @endif
            @endif
            @if($tags)
                <div class="post-tags">
                    @foreach($tags as $tag)
                        <a href="{{ get_term_link($tag) }}">#{{ $tag->name }}</a>
                    @endforeach
                </div>
            @endif
            <div class="post-footer">
                <a href="{{ $play }}" class="post-read-link">
                    @if($slides)
                        {{ $ro ? 'Vezi povestea' : 'Play story' }}
                    @elseif($isAside)
                        {{ $ro ? 'Vezi însemnarea' : 'View note' }}
                    @else
                        {{ $ro ? 'Citește' : 'Read' }}
                    @endif
                    <span class="sr-only">{{ $plainTitle }}</span>
                    <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                </a>
                @unless($slides || $isAside)
                    <span>{{ \App\View\Journal::minutes($wpPost) }} {{ $ro ? 'min de citit' : 'min read' }}</span>
                @endunless
                @if($comments)
                    <a class="post-comments" href="{{ get_comments_link($wpPost) }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" aria-hidden="true"><path d="M20 5H4v12h4v4l5-4h7z" stroke-linejoin="round"/></svg>
                        {{ $comments }}<span class="sr-only">{{ $ro ? ($comments == 1 ? ' comentariu' : ' comentarii') : ($comments == 1 ? ' comment' : ' comments') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </article>
</div>
