import { programs } from './lab-utils';
import { addTools } from './ginger-tools';
import { postSearch } from './ginger-search';
import { secretCommand } from './secrets';
import { createStarGame } from './star-game';

const normalize = text => text.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '').trim();

export function initGinger() {
    const launcher = document.querySelector('.ginger-key');
    const dialog = document.querySelector('#ginger');
    if (!launcher || !dialog?.showModal) return;

    const menu = dialog.querySelector('.ginger-menu');
    const game = dialog.querySelector('.ginger-game');
    const input = menu.querySelector('input');
    addTools(menu);
    const list = menu.querySelector('.ginger-actions');
    const actions = [...menu.querySelectorAll('[data-command]')];
    const groups = [...menu.querySelectorAll('[data-group]')];
    let group = 'main';
    function groupOf(command) {
        if (Object.hasOwn(programs, command)) return 'family';
        if (['health', 'trends', 'map', 'listen'].includes(command)) return 'health';
        return 'main';
    }
    const pet = menu.querySelector('.ginger-pet');
    const response = menu.querySelector('output');
    const shortcut = /Mac|iPhone|iPad/.test(navigator.platform) ? '⌘ K' : 'Ctrl K';
    launcher.querySelector('kbd').textContent = shortcut;
    launcher.title = 'Ginger · ' + shortcut;
    launcher.hidden = false;
    const matches = () => [...list.querySelectorAll('[data-command]:not([hidden])')];
    const posts = postSearch(menu, selectDefault);
    let selected;
    let stars;
    let petTimer;
    let pets = 0;

    function select(action) {
        selected?.classList.remove('is-selected');
        selected = action;
        selected?.classList.add('is-selected');
    }

    function selectDefault() {
        const query = normalize(input.value);
        select(actions.find(action => !action.hidden && action.dataset.command === query) ?? matches()[0]);
    }

    function filter() {
        const query = normalize(input.value);
        menu.classList.toggle('is-typing', !!query);
        list.scrollTop = 0;
        posts.search(input.value.trim());
        groups.forEach(tab => tab.setAttribute('aria-pressed', String(tab.dataset.group === group)));
        for (const action of actions) {
            const command = action.dataset.command;
            if (command === 'search') {
                action.hidden = !query;
            } else if (command === 'shuffle' && !document.querySelector(':not(.journal-list) > .journal-mosaic > [data-size]')) {
                action.hidden = true;
            } else if (!query) {
                action.hidden = groupOf(command) !== group;
            } else {
                action.hidden = !command.startsWith(query) && !normalize(action.textContent).includes(query);
            }
        }
        selectDefault();
    }

    groups.forEach(tab => tab.addEventListener('click', () => {
        group = tab.dataset.group;
        filter();
    }));

    function reset() {
        stars?.stop();
        clearTimeout(petTimer);
        response.textContent = '';
        game.hidden = true;
        menu.hidden = false;
        input.value = '';
        group = 'main';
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
        if (secretCommand(normalize(input.value), dialog)) {
            input.value = '';
            filter();
        } else if (/^(pspsps|meow|miau)$/i.test(input.value.trim())) {
            input.value = '';
            filter();
            petGinger();
        } else {
            selected?.click();
        }
    });

    menu.addEventListener('keydown', event => {
        if (event.target.closest('.ginger-groups')) return;
        if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') return;
        event.preventDefault();
        const options = matches();
        const offset = event.key === 'ArrowUp' ? -1 : 1;
        const next = options[(options.indexOf(selected) + offset + options.length) % options.length];
        next.focus();
    });
    list.addEventListener('focusin', event => {
        const action = event.target.closest('[data-command]');
        if (action) select(action);
    });
    list.addEventListener('click', event => {
        const action = event.target.closest('[data-command]');
        if (!action) return;
        switch (action.dataset.command) {
            case 'play':
                posts.clear();
                game.hidden = false;
                menu.hidden = true;
                stars ??= createStarGame(game);
                stars.ready();
                break;
            case 'geek':
            case 'shuffle':
                dialog.close();
                window.dispatchEvent(new Event(action.dataset.command === 'geek' ? 'toggle-geek' : 'roll-grid'));
                break;
            case 'search':
                input.form.submit();
                break;
            default:
                dialog.close();
        }
    });
    return {open};
}
