import {say} from './lab-utils';

export function postSearch(menu, selectFirst) {
    const form = menu.querySelector('form');
    const status = menu.querySelector('.ginger-status');
    const results = menu.querySelector('.ginger-results');
    let timer;
    let request;

    function clear() {
        clearTimeout(timer);
        request?.abort();
        results.replaceChildren();
        status.textContent = '';
    }

    async function fetchPosts(term, signal) {
        const url = new URL(form.dataset.endpoint, location.href);
        url.searchParams.set('search', term);
        status.textContent = say('Caut…', 'Searching…');
        try {
            const response = await fetch(url, {signal});
            if (!response.ok) throw new Error('Search failed');
            const hits = await response.json();
            if (signal.aborted) return;
            for (const hit of hits) {
                const link = document.createElement('a');
                const href = new URL(hit.url, location.href);
                if (!['https:', 'http:'].includes(href.protocol)) continue;
                link.href = href.href;
                link.dataset.command = 'post';
                const title = document.createElement('span');
                title.textContent = hit.title;
                const date = document.createElement('time');
                date.textContent = hit.date;
                link.append(title, date);
                results.append(link);
            }
            status.textContent = results.childElementCount
                ? say('Articole', 'Posts') + ' · ' + results.childElementCount
                : say('Niciun articol găsit', 'No matching posts');
            if (document.activeElement === form.elements.s) selectFirst();
        } catch {
            if (!signal.aborted) status.textContent = say('Încearcă o căutare completă.', 'Try the full search.');
        }
    }

    return {
        clear,
        search(term) {
            clear();
            if (term.length < 2 || term.length > 100) return;
            request = new AbortController();
            timer = setTimeout(() => fetchPosts(term, request.signal), 280);
        },
    };
}
