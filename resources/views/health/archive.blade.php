<x-layouts.master>
    <div class="health-journal">
        <header class="health-intro">
            <div><p class="health-eyebrow">THE OPEN NOTEBOOK / HEALTH</p><h1>{{ config('health.title') }}</h1></div>
            <p>{{ config('health.description') }}<br><span>Each entry shows its measurement date. Each sync checks today and yesterday, adding missing entries and updating existing ones.</span>
                @if($lastUpdated)<br><span>Last updated <time datetime="{{ $lastUpdated->format(DATE_ATOM) }}">{{ $lastUpdated->format('d M Y, H:i T') }}</time></span>@endif
                <br><a class="health-compare-link" href="{{ route('health.compare') }}">Compare measurements & trends <span aria-hidden="true">↗</span></a>
            </p>
        </header>
        <section class="health-overview" aria-labelledby="health-overview-title">
            <div class="health-overview-heading">
                <h2 id="health-overview-title">At a glance</h2>
                <p>Latest published readings · dates may differ</p>
            </div>
            <div class="health-overview-grid">
                @foreach($overview as $reading)
                    @php $stale = ($reading['stale_days'] ?? 0) > 2; @endphp
                    <article class="health-overview-item health-topic-{{ $reading['topic'] }} {{ $stale ? 'is-stale' : '' }}">
                        <h3 class="health-topic-label">{{ $reading['label'] }}</h3>
                        @if($reading['metric'])
                            @php $unit = $reading['metric']['unit']; $baseline = $reading['baseline'] ?? null; @endphp
                            <a class="health-overview-reading" href="{{ $reading['url'] }}">
                                <span class="health-overview-value"><span class="health-big-number">{{ \App\Health\Presentation::number($reading['metric']['value']) }}</span> <span class="health-unit">{{ $unit }}</span></span>
                                @if($baseline)
                                    <span class="health-overview-status health-tone-{{ $baseline['tone'] }}">{{ $baseline['status'] }}</span>
                                    <span class="health-overview-change" title="Your normal is the average ± one standard deviation of the {{ $baseline['history_days'] }} readings in the 53 days before this week.">
                                        7-day avg <strong>{{ \App\Health\Presentation::number($baseline['average']) }} {{ $unit }}</strong>@if($baseline['days'] < 7) <span class="health-overview-change-note">{{ $baseline['days'] }} of 7 days</span>@endif
                                        <br>Your normal <strong>{{ \App\Health\Presentation::number($baseline['low']) }}–{{ \App\Health\Presentation::number($baseline['high']) }}</strong>
                                    </span>
                                @elseif($reading['change'])
                                    <span class="health-overview-change health-tone-{{ $reading['change']['tone'] }}"><strong>{{ $reading['change']['text'] }}</strong> vs <time datetime="{{ $reading['change']['date'] }}">{{ date('d M Y', strtotime($reading['change']['date'])) }}</time></span>
                                @endif
                                <span class="health-overview-caption">{{ $reading['metric']['label'] }} <span aria-hidden="true">↗</span></span>
                                <span class="health-overview-meta"><time datetime="{{ $reading['date'] }}">{{ date('d M Y', strtotime($reading['date'])) }}</time> · {{ \App\Health\MetricCatalog::SOURCES[$reading['metric']['source']] }}</span>
                                @if($stale)<span class="health-overview-stale">No new reading for {{ $reading['stale_days'] }} days</span>@endif
                            </a>
                            <a class="health-overview-compare" rel="nofollow" href="{{ route('health.compare', ['metric' => $reading['metric']['key'].'|daily']) }}" aria-label="Compare {{ $reading['metric']['label'] }} from {{ \App\Health\MetricCatalog::SOURCES[$reading['metric']['source']] }}">Compare <span aria-hidden="true">↗</span></a>
                        @else
                            <p class="health-overview-missing">No published reading yet</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
        <form class="health-filters" method="get" action="{{ get_post_type_archive_link('health_entry') }}">
            <label>Topic<select name="topic"><option value="">All topics</option>@foreach(\App\Health\MetricCatalog::TOPICS as $slug => $label)<option value="{{ $slug }}" @selected(request('topic') === $slug)>{{ $label }}</option>@endforeach</select></label>
            <label>Source<select name="source"><option value="">All sources</option>@foreach(\App\Health\MetricCatalog::SOURCES as $slug => $label)<option value="{{ $slug }}" @selected(request('source') === $slug)>{{ $label }}</option>@endforeach</select></label>
            <button type="submit">Filter entries <span aria-hidden="true">↗</span></button>
            <span class="health-count">{{ $query->found_posts }} {{ $query->found_posts === 1 ? 'entry' : 'entries' }}</span>
        </form>
        @if(count($posts))
            @include('health.map')
            <div class="health-grid" x-data="healthMasonry">
                @foreach($posts as $healthPost)
                    @php
                        $entry = $entries[$healthPost->ID];
                        $metric = is_array($entry) ? \App\Health\Presentation::prominent($entry) : null;
                    @endphp
                    @if(is_array($entry) && isset($entry['topic']))
                    <article class="health-card health-topic-{{ $entry['topic'] }}">
                        <div class="health-card-heading"><span class="health-topic-label">{{ \App\Health\MetricCatalog::TOPICS[$entry['topic']] }}</span><time datetime="{{ $entry['date'] }}">{{ date('d M Y', strtotime($entry['date'])) }}</time></div>
                        <h2><a href="{{ get_permalink($healthPost) }}">@if($metric)<span class="health-big-number">{{ \App\Health\Presentation::number($metric['value']) }}</span> <span class="health-unit">{{ $metric['unit'] }}</span>@else<span class="health-series-title">A day in detail</span>@endif</a></h2>
                        @if($metric)<p class="health-metric-label">{{ $metric['label'] }} <span>· {{ \App\Health\MetricCatalog::SOURCES[$metric['source']] }}</span></p>@endif
                        @if($metric)@include('health.comparison', ['comparison' => $comparisons->metric($entry['topic'], $entry['date'], $metric['key'].'|daily'), 'compact' => true])@endif
                        <dl class="health-card-details">
                        @foreach($entry['providers'] as $source => $section)
                            @foreach(array_slice($section['metrics'], 0, 3) as $detail)
                                @if(!$metric || $detail['key'] !== $metric['key'])<div><dt>{{ $detail['label'] }} <small>{{ \App\Health\MetricCatalog::SOURCES[$source] }}</small></dt><dd>{{ \App\Health\Presentation::value($detail) }} <small>{{ $detail['unit'] === 'timestamp' ? '' : $detail['unit'] }}</small></dd></div>@endif
                            @endforeach
                            @if(!empty($section['workouts']))<div><dt>Apple Health workouts</dt><dd>{{ count($section['workouts']) }}</dd></div>@endif
                            @if(count($section['series']))<div><dt>{{ \App\Health\MetricCatalog::SOURCES[$source] }} time series</dt><dd>{{ count($section['series']) }}</dd></div>@endif
                        @endforeach
                        </dl>
                        <footer><div class="health-badges">@foreach(array_keys($entry['providers']) as $source)<span>{{ \App\Health\MetricCatalog::SOURCES[$source] }}</span>@endforeach</div><a href="{{ get_permalink($healthPost) }}" aria-label="View {{ \App\Health\MetricCatalog::TOPICS[$entry['topic']] }} for {{ $entry['date'] }}">Details ↗</a></footer>
                    </article>
                    @endif
                @endforeach
            </div>
            <nav class="health-pagination" aria-label="Health journal pages">{!! paginate_links(['total' => $query->max_num_pages, 'current' => max(1, get_query_var('paged')), 'type' => 'list']) !!}</nav>
        @else
            <div class="health-empty"><p class="health-eyebrow">THE FIRST PAGE IS STILL OPEN</p><h2>No entries here yet.</h2><p>Published measurements will appear here as the journal grows.</p></div>
        @endif
        <p class="health-footnote">Personal measurements, not medical advice. Missing data stays missing. Provider values are shown separately.<br>Structured measurements are also available through the <a href="{{ rest_url('wp/v2/health-entries') }}">public health data API</a>.</p>
    </div>
</x-layouts.master>
