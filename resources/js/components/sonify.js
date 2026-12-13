import {note, sound} from './lab-utils';

export function sonify(player) {
    const chart = player.closest('.health-trend-chart');
    const points = [...chart.querySelectorAll('circle[data-date]')];
    if (!points.length) return;
    const play = player.querySelector('button');
    const cursor = player.querySelector('input');
    const label = player.querySelector('output');
    const byDate = new Map(points.map(p => [p.dataset.date, p]));
    const start = Date.parse(points[0].dataset.date);
    const end = Date.parse(points.at(-1).dataset.date);
    const day = 86400000;
    let timer, active;
    cursor.max = (end - start) / day;
    cursor.disabled = start === end;
    cursor.value = 0;
    player.hidden = false;

    function point(audible) {
        active?.classList.remove('is-sounding');
        const date = new Date(start + Number(cursor.value) * day).toISOString().slice(0, 10);
        active = byDate.get(date);
        label.textContent = date + ' · ' + (active?.dataset.display ?? 'No reading');
        cursor.setAttribute('aria-valuetext', label.textContent);
        if (!active) return; // A missing date takes one silent beat.
        active.classList.add('is-sounding');
        if (audible) {
            // Use the plotted ordinate so clock times and aggregates match the visible line.
            const pitch = (178 - Number(active.getAttribute('cy'))) / 156;
            note(220 * 2 ** (pitch * 2), .21, 'sine');
        }
    }

    function pause() {
        clearTimeout(timer);
        timer = null;
        play.removeAttribute('data-playing');
        play.textContent = '▶ Listen';
    }

    function tick() {
        point(true);
        timer = setTimeout(() => {
            if (cursor.value === cursor.max) return pause();
            cursor.stepUp();
            tick();
        }, 240);
    }

    play.onclick = () => {
        if (timer) return pause();
        if (!sound()) {
            label.textContent = 'Audio unavailable in this browser.';
            return;
        }
        if (cursor.value === cursor.max) cursor.value = 0;
        play.setAttribute('data-playing', '');
        play.textContent = 'Ⅱ Pause';
        tick();
    };
    cursor.oninput = () => {
        pause();
        point(sound());
    };
    document.addEventListener('visibilitychange', () => { if (document.hidden) pause(); });
    point(false);
}
