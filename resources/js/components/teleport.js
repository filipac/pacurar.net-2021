import {motion} from './lab-utils';

export function initTeleport() {
    const portal = document.querySelector('#teleport');
    if (!portal?.showModal) return;

    const rule = document.querySelector('#flight-transition');
    let launch, fallback;
    function reset() {
        clearTimeout(launch);
        clearTimeout(fallback);
        portal.close();
        if (rule) rule.media = 'not all';
        try { sessionStorage.removeItem('gingerFlight'); } catch { /* Optional. */ }
    }
    portal.addEventListener('cancel', reset);
    // Keep the portal in the outgoing snapshot. On an immediate Back, the
    // browser can still be preparing a second transition during pageshow.
    window.addEventListener('pageshow', event => {
        if (!event.persisted || !portal.open) return;
        if (!('onpagereveal' in window)) return reset();
        window.addEventListener('pagereveal', ({viewTransition}) => {
            if (viewTransition) {
                viewTransition.ready.catch(() => {}); // skipTransition rejects ready.
                viewTransition.skipTransition();
            }
            reset();
        }, {once: true});
    });

    for (const link of document.querySelectorAll('[data-command="random"], .journal-random')) {
        link.addEventListener('click', event => {
            if (event.defaultPrevented || event.button || event.ctrlKey || event.metaKey ||
                event.altKey || event.shiftKey || !motion() || portal.open) return;

            link.closest('dialog')?.close();
            portal.showModal();
            event.preventDefault();
            // The original href remains authoritative, including WordPress language redirects.
            if (rule) rule.media = 'all';
            launch = setTimeout(() => {
                try { sessionStorage.setItem('gingerFlight', Date.now()); } catch { /* Navigate normally. */ }
                location.assign(link.href);
            }, 820);
            fallback = setTimeout(reset, 30000);
        });
    }
}
