import { createStarGame } from './star-game';

const normalize = text => text.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '').trim();

export function initGinger() {
    const launcher = document.querySelector('.ginger-key');
    const dialog = document.querySelector('#ginger');
    if (!launcher || !dialog?.showModal) return;

    const menu = dialog.querySelector('.ginger-menu');
    const game = dialog.querySelector('.ginger-game');
    const input = menu.querySelector('input');
    const actions = [...menu.querySelectorAll('[data-command]')];
    const search = menu.querySelector('[data-command="search"]');
    const pet = menu.querySelector('.ginger-pet');
    const response = menu.querySelector('output');
    const shortcut = /Mac|iPhone|iPad/.test(navigator.platform) ? '⌘ K' : 'Ctrl K';
    launcher.querySelector('kbd').textContent = shortcut;
    launcher.title = 'Ginger · ' + shortcut;
    launcher.hidden = false;
    let selected;
    let stars;
    let petTimer;
    let pets = 0;

    function select(action) {
        selected?.classList.remove('is-selected');
        selected = action;
        selected?.classList.add('is-selected');
    }

    function filter() {
        const query = normalize(input.value);
        for (const action of actions) {
            const command = action.dataset.command;
            if (command === 'search') {
                action.hidden = !query;
            } else if (command === 'shuffle' && !document.querySelector(':not(.journal-list) > .journal-mosaic > [data-size]')) {
                action.hidden = true;
            } else {
                action.hidden = !command.startsWith(query) && !normalize(action.textContent).includes(query);
            }
        }
        select(actions.find(action => !action.hidden));
    }

    function reset() {
        stars?.stop();
        clearTimeout(petTimer);
        response.textContent = '';
        game.hidden = true;
        menu.hidden = false;
        input.value = '';
        filter();
    }

    function open() {
        if (dialog.open) return;
        reset();
        dialog.showModal();
        if (matchMedia('(pointer: fine)').matches) input.focus({preventScroll: true});
    }

    function petGinger() {
        clearTimeout(petTimer);
        const sounds = document.documentElement.lang.startsWith('ro')
            ? ['Miau!', 'Prrrr…', 'Ți-am dormit pe tastatură.']
            : ['Meow!', 'Purrr…', 'I slept on your keyboard.'];
        response.textContent = sounds[pets++ % sounds.length];
        petTimer = setTimeout(() => { response.textContent = ''; }, 2300);
    }

    function back() {
        reset();
        menu.querySelector('[data-command="play"]').focus();
    }

    launcher.addEventListener('click', open);
    dialog.querySelector('.ginger-close').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', reset);
    dialog.addEventListener('cancel', event => {
        if (!game.hidden) {
            event.preventDefault();
            back();
        }
    });
    game.querySelector('[data-back]').addEventListener('click', back);
    pet.addEventListener('click', petGinger);
    input.addEventListener('input', filter);
    input.form.addEventListener('submit', event => {
        event.preventDefault();
        if (/^(pspsps|meow|miau)$/i.test(input.value.trim())) {
            input.value = '';
            filter();
            petGinger();
        } else {
            selected?.click();
        }
    });

    menu.addEventListener('keydown', event => {
        if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') return;
        event.preventDefault();
        const matches = actions.filter(action => !action.hidden);
        const offset = event.key === 'ArrowUp' ? -1 : 1;
        const next = matches[(matches.indexOf(selected) + offset + matches.length) % matches.length];
        next.focus();
    });
    for (const action of actions) {
        action.addEventListener('focus', () => select(action));
        action.addEventListener('click', () => {
            switch (action.dataset.command) {
                case 'play':
                    game.hidden = false;
                    menu.hidden = true;
                    stars ??= createStarGame(game);
                    stars.ready();
                    break;
                case 'geek':
                    dialog.close();
                    window.dispatchEvent(new Event('toggle-geek'));
                    break;
                case 'shuffle':
                    dialog.close();
                    window.dispatchEvent(new Event('roll-grid'));
                    break;
                case 'search':
                    input.form.submit();
                    break;
                default:
                    dialog.close();
            }
        });
    }
    return {open};
}
