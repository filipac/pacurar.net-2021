<div x-data="{ list: localStorage.getItem('journalView') === 'list' }"
     x-init="$watch('list', value => localStorage.setItem('journalView', value ? 'list' : 'grid'))"
     :class="{ 'journal-list': list }">
    @include('partials.journal-browse')
    @include('partials.time-machine')
    @include('partials.posts')
    @include('partials.pagination')
</div>
