import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { once } from 'node:events';
import { mkdtemp, readFile, realpath, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { basename, dirname, join } from 'node:path';

// Use only the isolated, rendered test forms piped by PHPUnit. No app login or POST.
let input = '';
for await (const chunk of process.stdin) input += chunk;
const pages = JSON.parse(input);
const manifest = JSON.parse(await readFile('public/build/manifest.json', 'utf8'));
const script = await readFile(join('public/build', manifest['resources/js/app.js'].file), 'utf8');
const css = await readFile(join('public/build', manifest['resources/css/app.css'].file), 'utf8');
const parent = await realpath(tmpdir());
const profile = await mkdtemp(join(parent, 'dwcc-inspection-'));
const edge = spawn(process.argv[2], [
    '--headless=new', '--disable-gpu', '--disable-background-networking', '--no-first-run',
    '--remote-debugging-port=0', `--user-data-dir=${profile}`, 'about:blank',
], { stdio: ['ignore', 'ignore', 'pipe'], windowsHide: true });
let socket;
const timeout = setTimeout(() => { edge.kill(); process.exitCode = 1; socket?.close(); }, 25000);

try {
    const endpoint = await new Promise((resolve, reject) => {
        let output = '';
        edge.once('error', reject);
        edge.once('exit', () => reject(new Error('The fixture browser exited before startup.')));
        edge.stderr.on('data', (chunk) => {
            output += chunk;
            const url = output.match(/DevTools listening on (ws:\/\/127\.0\.0\.1:[^\s]+)/)?.[1];
            if (url) resolve(url);
        });
    });
    socket = new WebSocket(endpoint);
    await once(socket, 'open');
    let id = 0;
    const pending = new Map();
    socket.addEventListener('message', ({ data }) => {
        const response = JSON.parse(data);
        const job = pending.get(response.id);
        if (!job) return;
        pending.delete(response.id);
        if (response.error) job.reject(new Error(response.error.message));
        else job.resolve(response.result);
    });
    socket.addEventListener('close', () => pending.forEach(({ reject }) => reject(new Error('Browser connection closed.'))));
    function send(method, params = {}, sessionId) {
        return new Promise((resolve, reject) => {
            pending.set(++id, { resolve, reject });
            socket.send(JSON.stringify({ id, method, params, sessionId }));
        });
    }
    const { targetId } = await send('Target.createTarget', { url: 'about:blank' });
    const { sessionId } = await send('Target.attachToTarget', { targetId, flatten: true });
    await send('Emulation.setDeviceMetricsOverride', { width: 390, height: 820, deviceScaleFactor: 1, mobile: true }, sessionId);

    function verify(mode, source, stylesheet, markup) {
        function check(ok, message) { if (!ok) throw new Error(message); }
        document.head.innerHTML = '<meta name="viewport" content="width=device-width">';
        const style = document.createElement('style');
        style.textContent = stylesheet;
        document.head.append(style);
        document.body.innerHTML = markup;
        (0, eval)(source);
        const find = (selector) => document.querySelector(selector);
        const value = (key) => find(`[data-inspection-result="${key}"]`).textContent;
        const set = (selector, next) => {
            const node = find(selector);
            node.value = next;
            node.dispatchEvent(new Event('input', { bubbles: true }));
        };
        const submit = find('[data-inspection-submit]');
        check(submit.disabled, 'Empty inspection must not be submitted.');
        find('[data-inspection-all]').click();
        if (mode === 'quantity') {
            check(value('good') === '300' && value('remaining') === '0', 'Mark All must account for all eligible pooled units.');
            check(!find('[data-early-return]'), 'An overdue inspection must not have early-return controls.');
            set('[data-inspection-count="good"]', '200');
            set('[data-inspection-count="damaged"]', '10');
            set('[data-inspection-count="lost"]', '5');
            check(!find('[data-inspection-damage]').hidden && !find('[data-inspection-loss]').hidden, 'Damage and loss controls must appear.');
            check(submit.disabled && value('total') === '215' && value('remaining') === '85', 'An incomplete breakdown cannot be submitted.');
            set('input[name="damage_groups[0][usable]"]', '4');
            set('input[name="damage_groups[0][unusable]"]', '6');
            set('[data-damage-notes]', 'Valid damage remarks.');
            set('[name="loss_notes"]', 'Valid loss remarks.');
            check(!submit.disabled, 'A valid mixed pooled inspection should be ready.');
            set('[data-inspection-count="good"]', '301');
            check(submit.disabled, 'Excessive quantities must keep submission disabled.');
        } else if (mode === 'early') {
            check(!find('[data-early-return]').hidden && submit.disabled, 'A physical return before start requires confirmation.');
            find('[name="early_return_confirmation"]').click();
            set('[name="early_return_notes"]', 'Verified early physical return.');
            check(!submit.disabled && value('good') === '1', 'Confirmed early physical return should be ready.');
            set('[data-inspection-count="good"]', '0');
            set('[data-inspection-count="lost"]', '1');
            check(find('[data-early-return]').hidden, 'A loss alone is not a physical return.');
        } else {
            find('[data-inspection-set]')?.setAttribute('open', '');
            const row = find('[data-inspection-row]');
            const good = row.querySelector('[value="Good"]');
            const damaged = row.querySelector('[value="Damaged"]');
            const lost = row.querySelector('[value="Lost"]');
            check(value('good') === (mode === 'set' ? '1' : '2'), 'Components must never count as multiple returned sets.');
            damaged.click();
            check(!good.checked && damaged.checked && !lost.checked, 'Condition checkboxes must be mutually exclusive.');
            check(!row.querySelector('[data-row-damage]').hidden && submit.disabled, 'Damage details must be shown and validated.');
            lost.click();
            check(!damaged.checked && lost.checked && row.querySelector('[data-row-damage]').hidden, 'Loss must not show damage usability.');
            lost.click();
            check(!lost.checked, 'A selected condition can be cleared.');
            if (mode === 'set') check(submit.disabled, 'A partial set cannot be submitted without explicit outcomes for each component.');
            check(good.getBoundingClientRect().width > 0 && good.getBoundingClientRect().width <= 24, 'Condition checkboxes must remain compact on mobile.');
        }
        find('[data-inspection-clear]').click();
        check(submit.disabled && value('total') === '0', 'Clear must reset all unsaved outcomes.');
        return true;
    }
    for (const [mode, markup] of Object.entries(pages)) {
        const result = await send('Runtime.evaluate', {
            expression: `(${verify.toString()})(${JSON.stringify(mode)}, ${JSON.stringify(script)}, ${JSON.stringify(css)}, ${JSON.stringify(markup)})`,
            returnByValue: true,
        }, sessionId);
        assert.equal(result.result.value, true, result.exceptionDetails?.exception?.description ?? mode);
    }
    console.log('Quantity, individual, set, and early return browser checks passed.');
} finally {
    clearTimeout(timeout);
    socket?.close();
    if (edge.exitCode === null && edge.pid) {
        const exited = once(edge, 'exit');
        edge.kill();
        await exited;
    }
    const resolved = await realpath(profile);
    if (dirname(resolved) === parent && basename(resolved).startsWith('dwcc-inspection-')) {
        await rm(resolved, { recursive: true, force: true, maxRetries: 5 }).catch(() => {});
    }
}
