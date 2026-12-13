export function timeMachine(root) {
    const picker = root.querySelector('select');
    const slider = root.querySelector('input');
    const travel = root.querySelector('a');
    const years = [...picker.options].map(option => option.text.trim());
    if (!years.length) return;
    root.hidden = false;
    slider.max = years.length - 1;
    root.querySelector('summary span').textContent = years[0] + ' — ' + years.at(-1);
    function dial(i) {
        slider.value = i;
        picker.selectedIndex = i;
        slider.setAttribute('aria-valuetext', years[i]);
        travel.href = picker.value;
    }
    function spin() {
        const next = (picker.selectedIndex + 1 + Math.floor(Math.random() * (years.length - 1))) % years.length;
        dial(next);
    }
    slider.oninput = () => dial(Number(slider.value));
    picker.onchange = () => dial(picker.selectedIndex);
    root.querySelector('button').onclick = spin;
    spin();
    function fromHash() {
        if (location.hash === '#time-machine') {
            root.open = true;
            root.scrollIntoView({block:'center'});
        }
    }
    fromHash();
    window.addEventListener('hashchange', fromHash);
}
