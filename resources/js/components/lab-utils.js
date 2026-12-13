export const ro = document.documentElement.lang.startsWith('ro');
export const say = (romanian, english) => ro ? romanian : english;
export const pick = items => items[Math.floor(Math.random() * items.length)];
export const motion = () => !matchMedia('(prefers-reduced-motion: reduce)').matches;
export const programs = {
    story: say('Povești la zar', 'Story dice'),
    beat: say('Muzică pe 8 biți', '8-bit studio'),
    draw: say('Atelier de pixeli', 'Pixel quilt'),
    bingo: say('Bingo în familie', 'Family bingo'),
    robot: say('Programează robotul', 'Code a robot'),
};

export function download(canvas, filename) {
    const link = document.createElement('a');
    link.download = filename + '.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}

// A shared Web Audio output, created only by an explicit play action.
let audio;
export function sound() {
    const Context = window.AudioContext || window.webkitAudioContext;
    if (!Context) return false;
    audio ??= new Context();
    if (audio.state === 'suspended') audio.resume();
    return true;
}

export function note(hz, seconds = .16, wave = 'triangle') {
    const oscillator = audio.createOscillator();
    const volume = audio.createGain();
    const now = audio.currentTime;
    oscillator.type = wave;
    oscillator.frequency.value = hz;
    volume.gain.setValueAtTime(0, now);
    volume.gain.linearRampToValueAtTime(.065, now + .008);
    volume.gain.exponentialRampToValueAtTime(.0001, now + seconds);
    oscillator.connect(volume).connect(audio.destination);
    oscillator.start();
    oscillator.stop(now + seconds);
}
