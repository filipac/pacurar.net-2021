// Run after npm run production with the local WordPress site and Chrome available.
// node --test tests/ginger/launcher.test.js
import {after, before, test} from 'node:test';
import assert from 'node:assert/strict';
import puppeteer from 'puppeteer';

let browser;
before(async () => {
    browser = await puppeteer.launch({channel: 'chrome', acceptInsecureCerts: true});
});
after(() => browser?.close());

async function visit(t, path = '/') {
    const page = await browser.newPage();
    t.after(() => page.close());
    await page.setRequestInterception(true);
    page.on('request', request => {
        const {hostname, protocol, pathname} = new URL(request.url());
        if (hostname === 'c0.wp.com' && pathname.includes('/wp-includes/')) {
            // Jetpack normally serves WordPress core scripts from its CDN.
            request.continue({url: 'https://blog.test' + pathname.slice(pathname.indexOf('/wp-includes/'))});
        } else if (['blog.test', 'en.blog.test'].includes(hostname) || ['data:', 'blob:'].includes(protocol)) {
            request.continue();
        } else {
            request.abort();
        }
    });
    await page.goto('https://blog.test' + path, {waitUntil:'domcontentloaded'});
    await page.waitForSelector('.ginger-key', {visible: true});
    return page;
}

test('typing filters all groups and stale posts cannot replace current results', async t => {
    const page = await visit(t);
    await page.evaluate(() => {
        window.queries = [];
        window.fetch = url => {
            const term = url.searchParams.get('search');
            window.queries.push(term);
            const result = () => Response.json([{title: term, date: '2022-10-08', url: '/example/'}]);
            if (term !== 'slow') return Promise.resolve(result());
            // Ignore abort to verify the response guard independently.
            return new Promise(resolve => { window.completeSlow = () => resolve(result()); });
        };
    });
    await page.click('.ginger-key');
    await page.type('.ginger-prompt input', 'slow', {delay: 20});
    await page.waitForFunction(() => window.completeSlow !== undefined);
    await page.type('.ginger-prompt input', 'er');
    await page.waitForSelector('.ginger-results a');
    await page.evaluate(() => window.completeSlow());
    await page.evaluate(() => new Promise(requestAnimationFrame));
    assert.deepEqual(await page.evaluate(() => window.queries), ['slow', 'slower']);
    assert.equal(await page.$eval('.ginger-results span', el => el.textContent), 'slower');
    await page.keyboard.press('Escape');
    await page.click('.ginger-key');
    await page.type('.ginger-prompt input', 'robot');
    await page.keyboard.press('Enter');
    await page.waitForSelector('#app-robot', {visible: true});
});

test('the 1995 header button and Ginger command share the same mode', async t => {
    const page = await visit(t);
    const state = () => page.$eval('.dial-up-key', button => [
        document.documentElement.classList.contains('dial-up'),
        button.getAttribute('aria-pressed'),
        button.title,
    ]);
    const initial = await state();
    assert.deepEqual(initial.slice(0, 2), [false, 'false']);
    await page.click('.dial-up-key');
    const pressed = await state();
    assert.deepEqual(pressed.slice(0, 2), [true, 'true']);
    assert.notEqual(pressed[2], initial[2]);
    await page.click('.ginger-key');
    await page.type('.ginger-prompt input', '1995');
    await page.keyboard.press('Enter');
    assert.deepEqual(await state(), initial);
    await page.focus('.dial-up-key');
    await page.keyboard.press('Space');
    assert.deepEqual(await state(), pressed);
    await page.keyboard.press('Enter');
    assert.deepEqual(await state(), initial);
});

test('DVD waits two idle minutes, wakes without scrolling and respects reduced motion', async t => {
    const page = await visit(t);
    const client = await page.createCDPSession();
    await client.send('Emulation.setVirtualTimePolicy', {policy: 'pause'});
    async function advance(budget) {
        const done = new Promise(resolve => client.once('Emulation.virtualTimeBudgetExpired', resolve));
        await client.send('Emulation.setVirtualTimePolicy', {policy: 'advance', budget});
        await done;
    }
    const active = () => page.evaluate(() => !!document.querySelector('.dvd-screen[open]'));
    await page.emulateMediaFeatures([{name: 'prefers-reduced-motion', value: 'reduce'}]);
    await advance(121000);
    assert.equal(await active(), false);
    await page.emulateMediaFeatures([{name: 'prefers-reduced-motion', value: 'no-preference'}]);
    await page.mouse.move(30, 200);
    await advance(119000);
    assert.equal(await active(), false);
    await page.mouse.move(60, 200);
    await advance(119000);
    assert.equal(await active(), false);
    await advance(1100);
    assert.equal(await active(), true);
    await page.keyboard.press('Space');
    await advance(500);
    assert.equal(await active(), false);
    assert.equal(await page.evaluate(() => scrollY), 0);
});

test('API bounds and public post fields', async t => {
    const page = await visit(t);
    const [statuses, hits] = await page.evaluate(async () => {
        const endpoint = document.querySelector('.ginger-prompt').dataset.endpoint;
        const responses = await Promise.all(['a', 'z'.repeat(101), 'laravel'].map(term =>
            fetch(endpoint + '?search=' + term)));
        return [responses.map(r => r.status), await responses[2].json()];
    });
    assert.deepEqual(statuses, [400, 400, 200]);
    assert.ok(Array.isArray(hits) && hits.length <= 5);
    for (const hit of hits) assert.deepEqual(Object.keys(hit).sort(), ['date', 'id', 'title', 'url']);
});

test('Escape cancels a flight and reduced motion keeps native navigation', async t => {
    const page = await visit(t, '/blog/');
    await page.emulateMediaFeatures([{name:'prefers-reduced-motion', value:'no-preference'}]);
    await page.click('.ginger-key');
    await page.click('[data-command=random]');
    await page.waitForSelector('#teleport[open]');
    await page.keyboard.press('Escape');
    await page.waitForSelector('#teleport:not([open])');
    assert.equal(await page.evaluate(() => sessionStorage.getItem('gingerFlight')), null);
    await page.emulateMediaFeatures([{name:'prefers-reduced-motion', value:'reduce'}]);
    const handled = await page.evaluate(() => {
        const link = document.querySelector('.journal-random');
        let intercepted;
        link.addEventListener('click', event => {
            intercepted = event.defaultPrevented;
            event.preventDefault();
        }, {once: true});
        link.click();
        return intercepted;
    });
    assert.equal(handled, false);
});

test('all robot maps have a legal route within the command limit', async t => {
    const page = await visit(t, '/#lab-robot');
    const maps = await page.evaluate(() => {
        const seen = new Set();
        const random = Math.random;
        try {
            for (const roll of [0, .4, .9, 0, .4, .9]) {
                Math.random = () => roll;
                document.querySelector('[data-level]').click();
                const blocks = [...document.querySelectorAll('.robot-map span')].map(cell => Number(cell.classList.contains('tree')));
                seen.add(blocks.join(''));
            }
        } finally {
            Math.random = random;
        }
        return [...seen];
    });
    assert.equal(maps.length, 3);
    for (const map of maps) {
        const reachable = new Set([0]);
        for (let step = 0; step < 20; step++) {
            for (const at of [...reachable]) {
                for (const next of [at - 5, at + 5, at - 1, at + 1]) {
                    if (Math.abs(next % 5 - at % 5) <= 1 && map[next] === '0') reachable.add(next);
                }
            }
        }
        assert.ok(reachable.has(24), map);
    }
});

test('a flight clears on the destination and an immediate Back restores the page', async t => {
    const page = await visit(t);
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await page.emulateMediaFeatures([{name:'prefers-reduced-motion', value:'no-preference'}]);
    await page.evaluateOnNewDocument(() => {
        window.addEventListener('pagereveal', () => {
            window.hadLanding = document.documentElement.classList.contains('landing');
        });
    });
    for (const immediate of [false, true]) {
        await page.click('.ginger-key');
        // Keep this test independent of the content of any specific random post.
        await page.$eval('[data-command=random]', link => { link.href = '/blog/'; });
        await Promise.all([
            page.waitForNavigation({waitUntil:'domcontentloaded'}),
            page.click('[data-command=random]'),
        ]);
        if (!immediate) {
            await page.waitForFunction(() => window.hadLanding && !document.documentElement.classList.contains('landing'));
            assert.equal(await page.evaluate(() => sessionStorage.getItem('gingerFlight')), null);
        }
        await page.goBack({waitUntil:'domcontentloaded'});
        await page.waitForSelector('#teleport:not([open])');
        await page.waitForSelector('.ginger-key', {visible: true});
    }
    assert.deepEqual(errors, []);
});
