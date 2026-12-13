// The playfield uses the same 320 × 180 coordinate space as the village artwork.
const width = 320;
const duration = 20;
const clamp = x => Math.max(14, Math.min(width - 14, x));

export function createStarGame(game) {
    const field = game.querySelector('.ginger-field');
    const cat = field.querySelector('.ginger-sprite');
    const message = field.querySelector('output');
    const action = game.querySelector('[data-game-action]');
    const score = game.querySelector('[data-score]');
    const best = game.querySelector('[data-best]');
    const seconds = game.querySelector('[data-seconds]');
    const keys = new Set();
    const stars = new Set();
    let x, remaining, spawnIn, happy, points, previous, frame, state;
    let record = 0;
    try {
        record = Number(localStorage.getItem('gingerBest')) || 0;
    } catch { /* Scores also work without storage. */ }

    function move(to) {
        x = clamp(to);
        cat.style.left = (100 * x / width) + '%';
    }

    function setState(next) {
        state = next;
        action.textContent = action.dataset[next];
        keys.clear();
        cancelAnimationFrame(frame);
        message.textContent = next === 'finished' ? '★ ' + points : next === 'paused' ? message.dataset.paused : '';
    }

    function stop() {
        setState('ready');
        for (const star of stars) star.node.remove();
        stars.clear();
        cat.classList.remove('is-happy');
    }

    function ready() {
        stop();
        move(width / 2);
        spawnIn = happy = points = 0;
        remaining = duration;
        seconds.textContent = duration;
        score.textContent = points;
        best.textContent = record;
        action.focus();
    }

    function tick(now) {
        const dt = Math.min((now - previous) / 1000, .1);
        previous = now;
        const before = Math.ceil(remaining);
        remaining = Math.max(0, remaining - dt);
        if (before !== Math.ceil(remaining)) seconds.textContent = Math.ceil(remaining);
        if (remaining <= 0) {
            if (points > record) {
                best.textContent = record = points;
                try { localStorage.setItem('gingerBest', record); } catch { /* Session only. */ }
            }
            setState('finished');
            action.focus();
            return;
        }
        const direction = Number(keys.has('ArrowRight')) - Number(keys.has('ArrowLeft'));
        if (direction) move(x + direction * dt * 220);
        spawnIn -= dt;
        if (spawnIn <= 0 && remaining > 1.5) {
            const node = document.createElement('span');
            node.className = 'falling-star';
            field.append(node);
            const left = 16 + Math.random() * (width - 32);
            node.style.left = (left / width * 100) + '%';
            stars.add({node, left, y: -8, speed: 73 + (duration - remaining) * 2.8});
            spawnIn = .55 + remaining * .015;
        }
        for (const star of stars) {
            star.y += star.speed * dt;
            star.node.style.top = (star.y / 180 * 100) + '%';
            const hit = star.y >= 140 && star.y <= 164 && Math.abs(star.left - x) <= 16;
            if (hit) {
                score.textContent = ++points;
                happy = .32;
            }
            if (hit || star.y >= 169) {
                star.node.remove();
                stars.delete(star);
            }
        }
        if (happy > 0) {
            happy -= dt;
            cat.classList.toggle('is-happy', happy > 0);
        }
        frame = requestAnimationFrame(tick);
    }

    function toggle() {
        if (state === 'running') {
            setState('paused');
            return;
        }
        if (state === 'finished') ready();
        setState('running');
        field.focus({preventScroll: true});
        previous = performance.now();
        frame = requestAnimationFrame(tick);
    }

    action.addEventListener('click', toggle);
    game.addEventListener('keydown', event => {
        if (event.code === 'Space' && event.target === field && !event.repeat) {
            event.preventDefault();
            toggle();
        }
        if (state === 'running' && ['ArrowLeft', 'ArrowRight'].includes(event.key)) {
            event.preventDefault();
            keys.add(event.key);
        }
    });
    game.addEventListener('keyup', event => keys.delete(event.key));
    function aim(event) {
        if (state !== 'running') return;
        const bounds = field.getBoundingClientRect();
        move((event.clientX - bounds.left) / bounds.width * width);
    }
    field.addEventListener('pointerdown', event => {
        field.setPointerCapture(event.pointerId);
        aim(event);
    });
    field.addEventListener('pointermove', aim);
    function pause() {
        if (state === 'running') setState('paused');
    }
    window.addEventListener('blur', pause);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) pause();
    });
    return {ready, stop};
}
