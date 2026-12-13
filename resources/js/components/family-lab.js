import {say, pick, motion, download, sound, note} from './lab-utils';

function button(parent, text, label = text) {
    const node = document.createElement('button');
    node.type = 'button';
    node.textContent = text;
    node.setAttribute('aria-label', label);
    parent.append(node);
    return node;
}

function press(node, on) {
    node.setAttribute('aria-pressed', String(on));
}

function alternate(items, current) {
    return pick(items.filter(item => item !== current));
}

function story(panel) {
    const ideas = [
        say('Un bunic ninja|Un nor timid|Ginger în pijama|Un robot cu sughiț|O vulpe detectiv|Un melc astronaut|Un dragon vegetarian',
            'A ninja grandpa|A shy cloud|Ginger in pajamas|A hiccuping robot|A fox detective|A snail astronaut|A vegetarian dragon'),
        say('Pe Lună|Într-un sertar|În pădurea de pixeli|La bunici|Pe fundul mării|Într-un joc video|Într-un tren zburător',
            'On the Moon|In a drawer|In a pixel forest|At Grandma’s|Under the sea|Inside a video game|On a flying train'),
        say('Un mouse fermecat|O hartă veche|O șosetă vorbitoare|O cheie de gheață|Un sandviș uriaș|Un ceas stricat|O dischetă mov',
            'A magic mouse|An old map|A talking sock|An ice key|A giant sandwich|A broken clock|A purple floppy disk'),
    ];
    const reels = [...panel.querySelectorAll('.story-reels button')];
    const roll = panel.querySelector('[data-roll]');
    reels.forEach(reel => reel.onclick = () => {
        press(reel, reel.ariaPressed !== 'true');
        roll.disabled = reels.every(slot => slot.ariaPressed === 'true');
    });
    roll.onclick = () => reels.forEach((reel, i) => {
        if (reel.ariaPressed === 'true') return;
        const word = reel.querySelector('span');
        word.textContent = alternate(ideas[i].split('|'), word.textContent);
        if (motion()) word.animate([{transform:'translateY(-8px)', opacity:0}, {transform:'none', opacity:1}], 250 + i * 90);
    });
    roll.click();
}

function studio(panel) {
    const pad = panel.querySelector('.beat-pad');
    const play = panel.querySelector('[data-play]');
    const tempo = panel.querySelector('input');
    const label = panel.querySelector('output');
    const frequencies = [523, 440, 392, 330, 262];
    let step = 0, timer;
    const keys = Array.from({length: 40}, (_, i) => {
        const row = Math.floor(i / 8);
        const key = button(pad, '', ['C5','A4','G4','E4','C4'][row] + ' · ' + (i % 8 + 1));
        key.onclick = () => {
            press(key, key.ariaPressed !== 'true');
            if (!timer && key.ariaPressed === 'true' && sound()) note(frequencies[row], .2, 'square');
        };
        return key;
    });
    function melody(notes) {
        keys.forEach((key, i) => press(key, Math.floor(i / 8) === notes[i % 8]));
    }
    function tick() {
        keys.forEach((key, i) => {
            const active = i % 8 === step;
            key.classList.toggle('is-playing', active);
            if (active && key.ariaPressed === 'true') note(frequencies[Math.floor(i / 8)], .2, 'square');
        });
        step = (step + 1) % 8;
        timer = setTimeout(tick, 30000 / Number(tempo.value));
    }
    function stop() {
        clearTimeout(timer);
        timer = null;
        step = 0;
        keys.forEach(key => key.classList.remove('is-playing'));
        play.textContent = say('▶ Redă', '▶ Play');
    }
    play.onclick = () => {
        if (timer) return stop();
        if (!sound()) {
            play.textContent = say('Fără audio', 'Audio unavailable');
            return;
        }
        play.textContent = '■ Stop';
        tick();
    };
    tempo.oninput = () => { label.textContent = tempo.value + ' BPM'; };
    panel.querySelector('[data-remix]').onclick = () => {
        if (tempo.value === '123') {
            melody([4,3,2,0,1,2,3,4]);
            label.textContent = '♫ Ginger FM';
            pad.classList.add('ginger-fm');
        } else {
            melody(Array.from({length: 8}, () => Math.floor(Math.random() * 5)));
            pad.classList.remove('ginger-fm');
        }
    };
    melody([4,2,3,2,0,1,2,3]);
    panel.addEventListener('leave', stop);
    document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
}

function quilt(panel) {
    const grid = panel.querySelector('.quilt-grid');
    const mirror = panel.querySelector('input');
    const palette = ['#191830', '#ff9770', '#ffe286', '#70ebc3', '#aa94ff', '#fd7da5', '#fff8de'];
    let ink = 5;
    const swatches = palette.map((color, i) => {
        const swatch = button(panel.querySelector('.lab-palette'), '', color);
        swatch.style.backgroundColor = color;
        press(swatch, ink === i);
        swatch.onclick = () => {
            ink = i;
            swatches.forEach((node, id) => press(node, id === i));
        };
        return swatch;
    });
    const pixels = Array.from({length:144}, (_, i) => {
        const cell = button(grid, '', (i % 12 + 1) + ' × ' + (Math.floor(i / 12) + 1));
        cell.onclick = () => draw(i);
        cell.tabIndex = i === 0 ? 0 : -1;
        cell.onkeydown = event => {
            const delta = {ArrowUp:-12, ArrowRight:1, ArrowDown:12, ArrowLeft:-1}[event.key];
            if (!delta) return;
            event.preventDefault();
            if (!pixels[i + delta]) return;
            cell.tabIndex = -1;
            pixels[i + delta].tabIndex = 0;
            pixels[i + delta].focus();
        };
        return cell;
    });
    function fill(i, color) {
        pixels[i].style.backgroundColor = palette[color];
    }
    function draw(i) {
        fill(i, ink);
        if (mirror.checked) {
            const other = i + 11 - 2 * (i % 12);
            [other, 143-i, 143-other].forEach(id => fill(id, ink));
        }
    }
    grid.onpointerdown = event => {
        grid.setPointerCapture(event.pointerId);
        paint(event);
    };
    function paint(event) {
        const cell = document.elementFromPoint(event.clientX, event.clientY);
        const i = pixels.indexOf(cell);
        if (i !== -1) draw(i);
    }
    grid.onpointermove = event => { if (grid.hasPointerCapture(event.pointerId)) paint(event); };
    panel.querySelector('[data-clear]').onclick = () => pixels.forEach((_, i) => fill(i, 0));
    panel.querySelector('[data-save]').onclick = () => {
        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = 600;
        const ctx = canvas.getContext('2d');
        pixels.forEach((pixel, i) => {
            ctx.fillStyle = pixel.style.backgroundColor;
            ctx.fillRect(i % 12 * 50, Math.floor(i / 12) * 50, 50, 50);
        });
        download(canvas, 'quilt');
    };
    const heart = ['000000000000','002220022200','025552255520','025655555520','025555555520','002555555200','000255552000','000025520000','000002200000','000000000000','003000000300','000000000000'];
    pixels.forEach((_, i) => fill(i, Number(heart[Math.floor(i / 12)][i % 12])));
}

function bingo(panel) {
    const board = panel.querySelector('.bingo-board');
    const result = panel.querySelector('output');
    const missions = say(
        'Imită o pisică|Un dans caraghios|O poveste de familie|Pune masa|Desenează un nor|Un compliment|Un avion de hârtie|O plimbare|Cântă în duet|Turn de perne|Spune o glumă|O poză haioasă|Vânează trei culori|Inventează o rimă|Găsește o frunză|Ghicește un sunet',
        'Act like a cat|Silly dance|Tell a family story|Set the table|Draw a cloud|Give a compliment|Paper airplane|Take a walk|Sing a duet|Pillow tower|Tell a joke|Funny photo|Spot three colors|Invent a rhyme|Find a leaf|Guess a sound'
    ).split('|');
    const lines = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
    let state;
    try { state = JSON.parse(localStorage.getItem('familyBingo')); } catch { /* Optional. */ }

    function update() {
        const line = lines.find(row => row.every(i => state.done.includes(i)));
        [...board.children].forEach((cell, i) => {
            press(cell, state.done.includes(i));
            cell.classList.toggle('is-winner', !!line?.includes(i));
        });
        result.textContent = line ? '★ BINGO ★' : state.done.length + ' / 9';
        try { localStorage.setItem('familyBingo', JSON.stringify(state)); } catch { /* Optional. */ }
    }
    function deal() {
        board.replaceChildren();
        state.tiles.forEach((id, i) => {
            const cell = button(board, missions[id]);
            cell.onclick = () => {
                if (state.done.includes(i)) state.done = state.done.filter(n => n !== i);
                else state.done.push(i);
                update();
            };
        });
        update();
    }
    const redeal = panel.querySelector('[data-redeal]');
    redeal.onclick = () => {
        const pool = missions.map((_, i) => i);
        state = {tiles: Array.from({length:9}, () => pool.splice(Math.floor(Math.random() * pool.length), 1)[0]), done: []};
        deal();
    };
    if (state?.tiles?.length === 9 && Array.isArray(state.done)) deal();
    else redeal.click();
}

function robot(panel) {
    const map = panel.querySelector('.robot-map');
    const run = panel.querySelector('[data-run]');
    const route = panel.querySelector('.robot-route');
    const status = panel.querySelector('.robot-result');
    const levels = [
        [2, 6, 9, 13, 16, 20],
        [3, 5, 7, 12, 16, 18],
        [1, 8, 9, 11, 17, 18, 21],
    ];
    const cells = Array.from({length:25}, () => map.appendChild(document.createElement('span')));
    const keys = [...panel.querySelectorAll('.robot-keys button')];
    let blocks, commands, timer;
    function show(at) {
        cells.forEach((cell, i) => {
            cell.classList.toggle('bot', i === at);
            cell.classList.toggle('tree', blocks.includes(i));
            cell.classList.toggle('goal', i === 24 && at !== 24);
        });
    }
    function stop() {
        clearTimeout(timer);
        run.disabled = !commands.length;
        keys.forEach(key => key.disabled = false);
    }
    function edit() {
        show(0);
        run.disabled = !commands.length;
        route.textContent = commands.map(i => keys[i].textContent).join(' ') || '_';
        status.textContent = commands.length + ' / 20';
    }
    function reset() {
        commands = [];
        blocks = alternate(levels, blocks);
        stop();
        edit();
    }
    keys.forEach((key, i) => key.onclick = () => {
        if (i === 4) commands.pop();
        else if (commands.length < 20) commands.push(i);
        edit();
    });
    run.onclick = () => {
        run.disabled = true;
        keys.forEach(key => key.disabled = true);
        let at = 0, pc = 0;
        show(at);
        function step() {
            const dir = commands[pc++];
            const next = at + [-5,1,5,-1][dir];
            if (!cells[next] || blocks.includes(next) || Math.abs(next % 5 - at % 5) > 1) {
                status.textContent = say('Obstacol la pasul ', 'Blocked at step ') + pc;
                return stop();
            }
            show(next);
            at = next;
            status.textContent = say('Pasul ', 'Step ') + pc;
            if (at === 24 || pc === commands.length) {
                status.textContent = at === 24 ? '★ ' + say('Livrat!', 'Delivered!') : say('Mai ai de mers.', 'Keep going.');
                return stop();
            }
            timer = setTimeout(step, motion() ? 290 : 20);
        }
        step();
    };
    panel.addEventListener('leave', stop);
    panel.querySelector('[data-level]').onclick = reset;
    reset();
}

export function familyLab(lab) {
    const apps = {story, beat: studio, draw: quilt, bingo, robot};
    const buttons = [...lab.querySelectorAll('[data-program]')];
    const panels = [...lab.querySelectorAll('.lab-panel')];
    const ready = new Set();
    let current;
    function open(name) {
        const panel = lab.querySelector('#app-' + name);
        if (current) current.dispatchEvent(new Event('leave'));
        current = panel;
        buttons.forEach(btn => press(btn, btn.dataset.program === name));
        panels.forEach(page => { page.hidden = page !== panel; });
        if (!ready.has(name)) {
            apps[name](panel);
            ready.add(name);
        }
    }
    buttons.forEach(btn => btn.onclick = () => open(btn.dataset.program));
    lab.querySelector('.lab-random').onclick = () => alternate(buttons, buttons.find(btn => btn.ariaPressed === 'true')).click();
    function fromHash() {
        const target = buttons.find(btn => '#' + btn.id === location.hash);
        if (!target) return false;
        target.click();
        lab.scrollIntoView({block:'start'});
        return true;
    }
    lab.hidden = false;
    if (!fromHash()) open(pick(Object.keys(apps)));
    window.addEventListener('hashchange', fromHash);
}
