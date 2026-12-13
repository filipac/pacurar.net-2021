{{-- Opt in only for a teleport. This runs before the first paint, including after /random redirects. --}}
<style id="flight-transition" media="not all">@view-transition { navigation: auto; }</style>
<script>
    (() => {
        let start;
        try {
            start = Number(sessionStorage.getItem('gingerFlight'));
            sessionStorage.removeItem('gingerFlight');
        } catch { return; }
        if (!start || Date.now() - start > 30000 ||
            performance.getEntriesByType('navigation')[0]?.type !== 'navigate' ||
            matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const root = document.documentElement;
        const rule = document.getElementById('flight-transition');
        rule.media = 'all';
        root.classList.add('landing');
        function done() {
            root.classList.remove('landing', 'landing-css');
            rule.media = 'not all';
        }
        // Where cross-document snapshots aren't available, fade a matching sky instead.
        function fallback() {
            root.classList.add('landing-css');
            setTimeout(done, 850);
        }
        if ('onpagereveal' in window) {
            window.addEventListener('pagereveal', ({viewTransition}) => {
                if (!viewTransition) return fallback();
                viewTransition.ready.then(() => viewTransition.finished.then(done), fallback);
            }, {once: true});
        } else {
            fallback();
        }
        window.addEventListener('pagehide', done, {once: true});
    })();
</script>
