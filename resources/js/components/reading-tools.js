import {download, say} from './lab-utils';

export function readingTools(controls) {
    const article = document.querySelector('.reading-article');
    const lamp = controls.querySelector('[data-lamp]');
    const open = controls.querySelector('[data-postcard]');
    const popup = document.querySelector('.postcard-dialog');
    const canvas = popup.querySelector('canvas');
    const picker = popup.querySelector('select');
    const ctx = canvas.getContext('2d');
    const image = new Image();
    const palettes = [['#101129', '#fff8df', '#74f4ce'], ['#fff3d4', '#292039', '#9c3546'], ['#382054', '#fff3d4', '#ffc873']];
    let palette = 0;
    let prepared = false;
    const title = document.querySelector('#reading-title').textContent.trim();

    // The light follows a mouse. On touch screens, scroll the text through a fixed opening.
    const shade = document.createElement('div');
    shade.className = 'lamp-shade';
    shade.setAttribute('aria-hidden', 'true');
    const off = document.createElement('button');
    off.type = 'button';
    off.className = 'lamp-off';
    off.textContent = say('Stinge lampa ×', 'Lamp off ×');
    function follow(event) {
        if (event.pointerType === 'mouse') {
            shade.style.setProperty('--beam', Math.max(175, Math.min(innerHeight - 80, event.clientY)) + 'px');
        }
    }
    function turnOff() {
        lamp.setAttribute('aria-pressed', 'false');
        document.removeEventListener('pointermove', follow);
        shade.remove();
        off.remove();
    }
    off.onclick = turnOff;
    lamp.onclick = () => {
        if (off.isConnected) return turnOff();
        lamp.setAttribute('aria-pressed', 'true');
        shade.style.removeProperty('--beam');
        document.body.append(shade, off);
        document.addEventListener('pointermove', follow);
        const copy = article.querySelector('.entry-content');
        if (copy.getBoundingClientRect().top > innerHeight * .63) {
            window.scrollBy(0, copy.getBoundingClientRect().top - innerHeight * .41);
        }
    };
    lamp.hidden = false;

    function prepare() {
        if (prepared) return;
        const text = [...article.querySelectorAll('.entry-content p, .entry-content blockquote:not(:has(p)), .entry-content pre')]
            .filter(el => !el.closest('form, [hidden], [aria-hidden=true]') && el.getClientRects().length)
            .map(el => el.innerText.replace(/\s+/g,' ').trim()).filter(Boolean);
        if (!text.length) text.push(title);
        for (const paragraph of text.slice(0, 100)) {
            const quote = paragraph.length > 230 ? paragraph.slice(0, 229).replace(/\s+\S*$/, '') + '…' : paragraph;
            picker.add(new Option(quote, quote));
        }
        prepared = true;
    }

    function draw() {
        const [paper, ink, accent] = palettes[palette];
        ctx.fillStyle = paper;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.imageSmoothingEnabled = false;
        if (image.naturalWidth) ctx.drawImage(image, 0, 82, 320, 98, 0, 505, 1200, 295);
        ctx.fillStyle = accent;
        ctx.font = 'bold 27px monospace';
        ctx.fillText('FILIP PACURAR   /   ' + location.host, 70, 72);
        ctx.fillRect(70, 98, 1060, 4);
        const words = ('“' + picker.value + '”').split(' ');
        let lines;
        for (let size = 58; size >= 26; size -= 2) {
            ctx.font = 'bold ' + size + 'px Georgia, serif';
            lines = [''];
            for (const word of words) {
                const next = (lines.at(-1) + ' ' + word).trim();
                if (lines.at(-1) && ctx.measureText(next).width > 1050) lines.push(word);
                else lines[lines.length - 1] = next;
            }
            if (lines.length * size * 1.18 <= 308) break;
        }
        ctx.fillStyle = ink;
        const spacing = Math.min(68, 308 / lines.length);
        lines.forEach((line, i) => ctx.fillText(line, 70, 280 + (i - (lines.length - 1) / 2) * spacing, 1050));
        ctx.font = '26px monospace';
        ctx.fillStyle = accent;
        ctx.fillText('↳ ' + (title.length > 64 ? title.slice(0, 63) + '…' : title), 70, 478, 1050);
    }

    open.onclick = () => {
        turnOff();
        prepare();
        if (!image.src) {
            image.onload = draw;
            image.src = popup.dataset.scene;
        }
        popup.showModal();
        draw();
    };
    open.hidden = false;
    picker.onchange = draw;
    popup.querySelector('[data-palette]').onclick = () => {
        palette = (palette + 1) % palettes.length;
        draw();
    };
    popup.querySelector('[data-download]').onclick = () => download(canvas, 'pacurar-' + location.pathname.split('/').filter(Boolean).pop());
}
