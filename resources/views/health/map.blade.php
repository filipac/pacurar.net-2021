@php
    // Index only the entries from this page, after WordPress filtering and pagination.
    $days = [];
    $topics = [];
    foreach ($posts as $item) {
        $row = $entries[$item->ID] ?? null;
        if (!isset($row['date'], $row['topic'])) continue;
        $topics[$row['topic']] = \App\Health\MetricCatalog::TOPICS[$row['topic']];
        $days[$row['date']][$row['topic']][] = get_permalink($item);
    }
    krsort($days);
@endphp
@if($days)
    <section class="health-map" id="signal-map" aria-labelledby="map-heading" tabindex="-1">
        <h2 id="map-heading">Signal map</h2>
        <p>Entries on this page by measurement date. Choose a tile to open the day. A dash means no entry on this page.</p>
        <div class="map-scroll" tabindex="0" role="region" aria-label="Published entries by date and topic">
            <table>
                <thead><tr>
                    <th scope="col">Date</th>
                    @foreach($topics as $topic)
                        <th scope="col">{{ $topic }}</th>
                    @endforeach
                </tr></thead>
                <tbody>
                    @foreach($days as $day => $links)
                        <tr>
                            <th scope="row"><time datetime="{{ $day }}">{{ date('j M Y', strtotime($day)) }}</time></th>
                            @foreach($topics as $slug => $topic)
                                <td class="health-topic-{{ $slug }}">
                                    @forelse($links[$slug] ?? [] as $url)
                                        <a href="{{ $url }}" aria-label="{{ $topic }}, {{ $day }}">↗</a>
                                    @empty
                                        –
                                    @endforelse
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif
