import {say, programs} from './lab-utils';

export function addTools(menu) {
    const tools = menu.querySelector('.ginger-tools');
    const home = menu.querySelector('form').action;
    const blog = menu.querySelector('[data-command=blog]').href;

    function add(command, name, icon, href, selector) {
        const target = selector && document.querySelector(selector);
        if (!target && !href) return;

        const action = document.createElement(target ? 'button' : 'a');
        action.dataset.command = command;
        if (target) {
            action.type = 'button';
            action.addEventListener('click', () => {
                menu.closest('dialog').close();
                const destination = target.closest('#family-lab') ?? target;
                destination.scrollIntoView({block: destination === target ? 'center' : 'start', behavior: 'instant'});
                target.focus({preventScroll: true});
                if (target.matches('summary') && target.parentElement.open) return;
                if (target.matches('button,summary')) target.click();
            });
        } else {
            action.href = href;
        }
        const symbol = document.createElement('span');
        symbol.textContent = icon;
        symbol.className = 'ginger-symbol';
        symbol.setAttribute('aria-hidden', 'true');
        const key = document.createElement('kbd');
        key.textContent = command;
        action.append(symbol, name, key);
        tools.append(action);
    }

    add('focus', say('Lampă de citit', 'Reading lamp'), '◉', null, '[data-lamp]');
    add('card', say('Carte poștală', 'Quote postcard'), '✉', null, '[data-postcard]');
    add('listen', say('Ascultă graficul', 'Listen to the chart'), '♫', null, '[data-sonify]');
    add('time', say('Mașina timpului', 'Time machine'), '◷', blog + '#time-machine', '#time-machine summary');
    add('health', say('Jurnal de sănătate', 'Health journal'), '♥', tools.dataset.health);
    add('map', say('Harta măsurătorilor', 'Signal map'), '▦', tools.dataset.health + '#signal-map', '#signal-map');
    add('trends', say('Tendințe sonore', 'Musical trends'), '∿', tools.dataset.health + 'compare?range=all');
    for (const [command, label] of Object.entries(programs)) {
        add(command, label, {story:'✦', beat:'♫', draw:'▦', bingo:'✚', robot:'☷'}[command],
            home + '#lab-' + command, '[data-program="' + command + '"]');
    }
}
