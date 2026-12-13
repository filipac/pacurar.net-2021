import { initGinger } from './components/ginger';

const ginger = initGinger();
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
            window.location.href = '/random';
        }
        return;
    }

    if (event.altKey) return;
    const key = event.key.length === 1 ? event.key.toLowerCase() : event.key;
    current = key === pattern[current] ? current + 1 : Number(key === pattern[0]);
    const exit = key === 'Escape' && document.documentElement.classList.contains('geek-mode') &&
        !document.querySelector('[aria-controls="mobile-navigation"][aria-expanded="true"], .journal-topics[open]');

    if (current === pattern.length || exit) {
        current = 0;
        window.dispatchEvent(new Event('toggle-geek'));
    }
});
