import { familyLab } from './components/family-lab';
import { sonify } from './components/sonify';
import { readingTools } from './components/reading-tools';
import { timeMachine } from './components/time-machine';
import { initTeleport } from './components/teleport';
import { familyHearts, initDialUp, initScreensaver } from './components/secrets';
import { initGinger } from './components/ginger';

const ginger = initGinger();
const dialUp = document.querySelector('.dial-up-key');
if (dialUp) initDialUp(dialUp);
initScreensaver();
initTeleport();
const pattern = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
let current = 0;

document.addEventListener('keydown', event => {
    if (event.defaultPrevented || event.isComposing || event.repeat) return;
    if (document.querySelector('dialog[open]') || event.target.isContentEditable ||
        event.target.closest?.('input, textarea, select, [role="textbox"]')) {
        current = 0;
        return;
    }

    if (event.ctrlKey || event.metaKey) {
        if (event.key.toLowerCase() === 'k' && !event.altKey && !event.shiftKey && ginger) {
            event.preventDefault();
            ginger.open();
        } else if (event.shiftKey && event.code === 'Slash') {
            event.preventDefault();
            const random = document.querySelector('[data-command=random]');
            if (random) random.click();
            else window.location.href = '/random';
        }
        return;
    }

    if (event.altKey) return;
    if (event.key === 'Escape' && document.querySelector('.lamp-off')) {
        document.querySelector('.lamp-off').click();
        return;
    }
    const key = event.key.length === 1 ? event.key.toLowerCase() : event.key;
    current = key === pattern[current] ? current + 1 : Number(key === pattern[0]);
    const exit = key === 'Escape' && document.documentElement.classList.contains('geek-mode') &&
        !document.querySelector('[aria-controls="mobile-navigation"][aria-expanded="true"], .journal-topics[open]');

    if (current === pattern.length || exit) {
        current = 0;
        window.dispatchEvent(new Event('toggle-geek'));
    }
});

const lab = document.querySelector('#family-lab');
if (lab) familyLab(lab);

const player = document.querySelector('.health-player');
if (player) sonify(player);

const reading = document.querySelector('.reading-tools');
if (reading) readingTools(reading);

const time = document.querySelector('#time-machine');
if (time) timeMachine(time);

const heart = document.querySelector('.photo-heart');
if (heart) familyHearts(heart);
