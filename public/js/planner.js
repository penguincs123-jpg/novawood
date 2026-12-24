/* Made-to-measure planner: draws a simple oblique view of the piece and sends the sizes to WhatsApp. */
(function () {
    const form = document.getElementById('nbPlanner'), svg = document.getElementById('nbDrawing');
    if (!form || !svg) return;
    const ar = document.documentElement.lang === 'ar', cm = ar ? 'سم' : 'cm';
    // min, max, start for width, depth, height
    const LIMITS = {
        desk:  { w: [80, 220, 120], d: [45, 80, 60], h: [70, 110, 75] },
        shelf: { w: [80, 220, 120], d: [45, 80, 60], h: [120, 200, 150] },
        case:  { w: [40, 240, 100], d: [25, 50, 30], h: [80, 240, 180] },
        tv:    { w: [100, 300, 180], d: [30, 55, 40], h: [35, 80, 50] }
    };
    const KX = 0.42, KY = 0.3, T = 3; // depth slant and board thickness
    const shade = (hex, f) => '#' + [1, 3, 5].map(i => Math.round(parseInt(hex.substr(i, 2), 16) * f).toString(16).padStart(2, '0')).join('');
    const checked = name => form.querySelector(`input[name="${name}"]:checked`);

    function boxes(kind, w, d, h) {
        const out = [], add = (x, y, z, bw, bd, bh) => out.push([x, y, z, bw, bd, bh]);
        const deskAt = top => {
            add(T, d - T, top * 0.45, w - 2 * T, T, top * 0.55 - T);   // back panel
            add(0, 0, 0, T, d, top - T);                               // left side
            const dw = Math.min(40, w * 0.32), bottom = 6;
            add(w - dw, 0, bottom, dw, d, top - T - bottom);           // drawer unit
            add(0, 0, top - T, w, d, T);                               // top
            return { x: w - dw, w: dw, z: bottom, h: top - T - bottom };
        };
        let drawers = null;
        if (kind === 'desk') drawers = deskAt(h);
        if (kind === 'shelf') {
            drawers = deskAt(75);
            const sd = Math.min(28, d * 0.45), sw = w * 0.55, x = w - sw, y = d - sd, up = h - 75;
            add(x, d - 1, 75, sw, 1, up);
            add(x, y, 75, T, sd, up);
            add(w - T, y, 75, T, sd, up);
            const n = Math.max(1, Math.round(up / 35));
            for (let i = 1; i <= n; i++) add(x, y, 75 + (up * i) / n - T, sw, sd, T);
        }
        if (kind === 'case' || kind === 'tv') {
            const cols = Math.max(1, Math.round(w / (kind === 'tv' ? 60 : 80))), rows = Math.max(1, Math.round(h / 35));
            add(0, d - 1, 0, w, 1, h);
            for (let r = 0; r <= rows; r++) add(0, 0, ((h - T) * r) / rows, w, d, T);
            for (let c = 0; c <= cols; c++) add(((w - T) * c) / cols, 0, 0, T, d, h);
        }
        return { out, drawers };
    }

    function draw() {
        const kind = checked('piece').value, colour = checked('colour').value;
        const [w, d, h] = ['w', 'd', 'h'].map(k => +form.elements[k].value);
        ['w', 'd', 'h'].forEach(k => { form.elements[k].nextElementSibling.textContent = form.elements[k].value + ' ' + cm; });
        const s = Math.min(400 / (w + d * KX), 320 / (h + d * KY), 3.1);
        const ox = (560 - (w + d * KX) * s) / 2 - 14, oy = 372 - (320 - (h + d * KY) * s) / 2;
        const P = (x, y, z) => [(ox + (x + y * KX) * s).toFixed(1), (oy - (z + y * KY) * s).toFixed(1)].join(',');
        const face = (pts, f) => `<polygon points="${pts.join(' ')}" fill="${shade(colour, f)}" stroke="#0B2233" stroke-width="1.3" stroke-linejoin="round"/>`;
        const { out, drawers } = boxes(kind, w, d, h);
        let g = out.map(([x, y, z, bw, bd, bh]) =>
            face([P(x, y, z + bh), P(x + bw, y, z + bh), P(x + bw, y + bd, z + bh), P(x, y + bd, z + bh)], 1) +
            face([P(x + bw, y, z), P(x + bw, y + bd, z), P(x + bw, y + bd, z + bh), P(x + bw, y, z + bh)], 0.78) +
            face([P(x, y, z), P(x + bw, y, z), P(x + bw, y, z + bh), P(x, y, z + bh)], 0.92)).join('');
        const line = (a, b) => { const [x1, y1] = a.split(','), [x2, y2] = b.split(','); return `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="#0B2233" stroke-width="1.3"/>`; };
        if (drawers) for (let i = 1; i < 3; i++) {
            const z = drawers.z + (drawers.h * i) / 3;
            g += line(P(drawers.x, 0, z), P(drawers.x + drawers.w, 0, z));
        }
        // dimension lines
        const [x0, y0] = P(0, 0, 0).split(',').map(Number), [x1] = P(w, 0, 0).split(',').map(Number), [, yt] = P(0, 0, h).split(',').map(Number);
        const [xd, yd] = P(w, d, 0).split(',').map(Number);
        const oak = 'stroke="#456B3A" stroke-width="1.5"', dy = y0 + 24, dx = x0 - 22;
        g += `<path d="M${x0} ${dy}H${x1}M${x0} ${dy - 6}v12M${x1} ${dy - 6}v12M${dx} ${y0}V${yt}M${dx - 6} ${y0}h12M${dx - 6} ${yt}h12M${x1 + 14} ${y0 + 5}L${xd + 14} ${yd + 5}" ${oak} fill="none"/>`;
        const txt = (x, y, v, a) => `<text x="${x}" y="${y}" text-anchor="${a}" direction="ltr">${v}</text>`;
        g += txt((x0 + x1) / 2, dy + 21, w, 'middle') + txt(dx - 10, (y0 + yt) / 2 + 5, h, 'end') + txt((x1 + xd) / 2 + 24, (y0 + yd) / 2 + 16, d, 'start');
        svg.innerHTML = g;
    }

    function limits() {
        const l = LIMITS[checked('piece').value];
        for (const k of ['w', 'd', 'h']) { const i = form.elements[k]; [i.min, i.max] = l[k]; i.value = l[k][2]; }
    }

    form.addEventListener('input', e => { if (e.target.name === 'piece') limits(); draw(); });
    form.addEventListener('submit', e => {
        e.preventDefault();
        const v = k => form.elements[k].value, piece = checked('piece').dataset.name, colour = checked('colour').dataset.name;
        const text = ar
            ? `مرحبا Nova Wood، عايز سعر قطعة على مقاسي:\nالقطعة: ${piece}\nالعرض: ${v('w')} سم\nالعمق: ${v('d')} سم\nالارتفاع: ${v('h')} سم\nاللون: ${colour}`
            : `Hello Nova Wood, please price a custom piece:\nPiece: ${piece}\nWidth: ${v('w')} cm\nDepth: ${v('d')} cm\nHeight: ${v('h')} cm\nColour: ${colour}`;
        window.open(`https://wa.me/${form.dataset.wa}?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
    });
    limits(); draw();
})();
