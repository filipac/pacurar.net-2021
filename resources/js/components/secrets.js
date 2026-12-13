import {motion} from './lab-utils';

export function initDialUp(button) {
    const enter = button.title;
    button.addEventListener('click', () => {
        const active = document.documentElement.classList.toggle('dial-up');
        button.setAttribute('aria-pressed', String(active));
        button.title = active ? button.dataset.return : enter;
    });
    button.hidden = false;
}

export function secretCommand(term, dialog) {
    if (term === 'sudo' || term === 'sudo make me a sandwich') {
        dialog.querySelector('.ginger-response').textContent = '🥪';
        dialog.classList.add('sudo');
        setTimeout(() => {
            dialog.classList.remove('sudo');
            dialog.querySelector('.ginger-response').textContent = '';
        }, 3300);
        return true;
    }
    if (term === 'dvd') {
        dialog.close();
        screensaver();
        return true;
    }
    if (term === '1995') {
        dialog.close();
        document.querySelector('.dial-up-key').click();
        return true;
    }
    return false;
}

export function initScreensaver() {
    if (!window.HTMLDialogElement?.prototype.showModal) return;
    const delay = 120_000;
    let lastInput, timer, idleScreen;

    // Keep a single timer. Mouse movements only update a timestamp.
    function activity() {
        lastInput = performance.now();
    }

    function restart() {
        clearTimeout(timer);
        idleScreen?.close();
        idleScreen = null;
        activity();
        if (!document.hidden) timer = setTimeout(check, delay);
    }

    function check() {
        const remaining = delay - (performance.now() - lastInput);
        if (remaining > 0) {
            timer = setTimeout(check, remaining);
            return;
        }
        if (!motion() || !document.hasFocus() || document.fullscreenElement ||
            document.activeElement?.matches('iframe, input, textarea, select, [contenteditable]') ||
            document.querySelector('dialog[open], .beat-pad .is-playing, .health-player [data-playing]') ||
            [...document.querySelectorAll('audio, video')].some(media => !media.paused && !media.ended)) {
            return restart();
        }

        idleScreen = screensaver();
        idleScreen.addEventListener('close', restart, {once: true});
        for (const type of ['pointermove', 'wheel', 'touchstart', 'keydown']) {
            idleScreen.addEventListener(type, event => {
                if (event.cancelable) event.preventDefault();
                event.stopPropagation();
                event.currentTarget.close();
            });
        }
    }

    for (const type of ['pointermove', 'pointerdown', 'keydown', 'scroll', 'wheel', 'input', 'click', 'pause']) {
        document.addEventListener(type, activity, {capture: true, passive: true});
    }
    document.addEventListener('visibilitychange', restart);
    window.addEventListener('pageshow', restart);
    restart();
}

function screensaver() {
    const screen = document.createElement('dialog');
    screen.className = 'dvd-screen';
    screen.setAttribute('aria-label', 'Ginger DVD');
    const cat = document.createElement('span');
    cat.className = 'ginger-sprite';
    screen.append(cat);
    document.body.append(screen);
    screen.showModal();
    let x = 20, y = 20, dx = 143, dy = 115, hue = 0;
    let last = performance.now(), frame;
    function bounce(now) {
        const dt = Math.min((now - last) / 1000, .05);
        last = now;
        x += dx * dt;
        y += dy * dt;
        const maxX = screen.clientWidth - cat.offsetWidth;
        const maxY = screen.clientHeight - cat.offsetHeight;
        if (x < 0 || x >= maxX) {
            dx = -dx;
            hue += 57;
        }
        if (y < 0 || y >= maxY) {
            dy = -dy;
            hue += 84;
        }
        x = Math.max(0, Math.min(maxX, x));
        y = Math.max(0, Math.min(maxY, y));
        cat.style.transform = 'translate(' + x + 'px, ' + y + 'px)';
        cat.style.filter = 'hue-rotate(' + hue + 'deg)';
        frame = requestAnimationFrame(bounce);
    }
    if (motion()) frame = requestAnimationFrame(bounce);
    screen.addEventListener('click', () => screen.close());
    screen.addEventListener('close', () => {
        cancelAnimationFrame(frame);
        screen.remove();
    });
    return screen;
}

export function familyHearts(button) {
    let count = 0;
    button.onclick = () => {
        count++;
        button.textContent = count % 2 ? '♥' : '♡';
        if (count % 3) return;
        const photo = button.closest('figure');
        for (let i = 0; i < 24; i++) {
            const heart = document.createElement('span');
            heart.className = 'family-heart';
            heart.textContent = '♥';
            heart.setAttribute('aria-hidden', 'true');
            heart.style.color = ['#fa7794', '#ffcc60', '#72f5cd', '#ba9bff'][i % 4];
            heart.style.left = 4 + Math.random() * 86 + '%';
            heart.style.top = 15 + Math.random() * 66 + '%';
            photo.append(heart);
            if (motion()) heart.animate([{transform:'scale(0)'}, {transform:'translateY(-25px)'}, {transform:'translateY(-65px)', opacity:0}], {duration:1050, delay:i*30, fill:'both'});
            setTimeout(() => heart.remove(), 1900);
        }
    };
}
