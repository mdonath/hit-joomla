/**
 * mod_hitvacatures - zoeken, filteren en sorteren.
 *
 * De lijst staat al in de HTML (gerenderd door PHP). Dit script is alleen een extraatje:
 * zonder JavaScript zie je gewoon de volledige lijst.
 */
(() => {
    'use strict';

    const NATIONAL = 'Landelijk';
    const t = (key, n) => Joomla.Text._(`MOD_HITVACATURES_${key}${n === 1 ? '_1' : ''}`).replace('%d', n);
    const slug = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    const placeOrder = (a, b) => (a === NATIONAL ? -1 : b === NATIONAL ? 1 : a.localeCompare(b, 'nl'));
    const newestFirst = (a, b) => b.published - a.published;
    const deadlineFirst = (a, b) => a.deadline - b.deadline;

    const el = (tag, cls, ...children) => {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        node.append(...children);
        return node;
    };

    const init = (root) => {
        const out = root.querySelector('.hitv-out');
        const bar = root.querySelector('.hitv-bar');
        if (!out || !bar) return;

        const search = bar.querySelector('input');
        const placeSel = bar.querySelector('.hitv-place-select');
        const order = bar.querySelector('.hitv-order');
        const count = root.querySelector('.hitv-count');

        const rows = [...out.querySelectorAll('li[data-place]')].map((li) => ({
            li,
            place: li.dataset.place,
            published: Number(li.dataset.published),
            deadline: li.dataset.deadline ? Number(li.dataset.deadline) : Infinity,
            text: li.dataset.search,
        }));

        // Bij een handvol vacatures is een filterbalk overbodig.
        if (rows.length < 3) return;
        bar.hidden = false;

        const render = () => {
            const text = search.value.trim().toLowerCase();
            const place = placeSel.value;
            const shown = rows.filter((r) => (!place || r.place === place) && (!text || r.text.includes(text)));
            const flat = order.value !== 'place';

            out.classList.toggle('hitv-flat', flat);
            count.replaceChildren(el('strong', '', String(shown.length)), ` ${t('OPEN', shown.length)}`);

            if (!shown.length) {
                out.replaceChildren(el('p', 'hitv-none', t('NO_MATCH')));
                return;
            }

            if (flat) {
                const sorted = [...shown].sort(order.value === 'deadline' ? deadlineFirst : newestFirst);
                out.replaceChildren(el('ul', 'hitv-rows', ...sorted.map((r) => r.li)));
                return;
            }

            const groups = new Map();
            shown.forEach((r) => groups.set(r.place, [...(groups.get(r.place) || []), r]));
            out.replaceChildren(...[...groups.keys()].sort(placeOrder).map((name) => {
                const items = groups.get(name).sort(newestFirst);
                return el('section', 'hitv-group',
                    el('h3', 'hitv-group-head', name, ' ', el('small', '', t('N_VACATURES', items.length))),
                    el('ul', 'hitv-rows', ...items.map((r) => r.li)));
            }));
        };

        // #plaats-nijmegen in de URL kiest direct die plaats (handig om te delen).
        const m = /^#plaats-(.+)$/.exec(window.location.hash);
        if (m) {
            const match = [...placeSel.options].find((o) => o.value && slug(o.value) === m[1]);
            if (match) {
                placeSel.value = match.value;
                render();
            }
        }

        bar.addEventListener('submit', (e) => e.preventDefault());
        search.addEventListener('input', render);
        order.addEventListener('change', render);
        placeSel.addEventListener('change', () => {
            const hash = placeSel.value ? `#plaats-${slug(placeSel.value)}` : '';
            window.history.replaceState(null, '', `${window.location.pathname}${window.location.search}${hash}`);
            render();
        });
    };

    document.querySelectorAll('[data-hitv]').forEach(init);
})();