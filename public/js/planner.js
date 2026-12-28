/* Made-to-measure Photorealistic 3D Studio Planner:
   - Zero top-level Three.js imports: form, SVG fallback, and WhatsApp always work even if CDN/WebGL fails
   - Lazy-loads Three.js via IntersectionObserver near #custom
   - On-demand rendering (0% idle GPU) + off-screen/tab pause + mid-range mobile caps */
(function () {
    const form = document.getElementById('nbPlanner');
    const stage = document.getElementById('nbStage');
    const fallbackSvg = document.getElementById('nbDrawing');
    const section = document.getElementById('custom') || stage;
    if (!form || !stage) return;

    const ar = document.documentElement.lang === 'ar';
    const cm = ar ? 'سم' : 'cm';
    const texBase = (form.dataset.textures || '/images/textures').replace(/\/$/, '');

    const LIMITS = {
        desk:  { w: [90, 220, 120], d: [45, 80, 60], h: [70, 110, 75] },
        shelf: { w: [90, 220, 120], d: [45, 80, 60], h: [130, 200, 155] },
        case:  { w: [40, 240, 110], d: [25, 50, 32], h: [80, 240, 180] },
        tv:    { w: [100, 300, 180], d: [30, 55, 42], h: [35, 80, 52] }
    };

    const PALETTE = [
        { hex: '#F7F6F2', ar: 'أبيض',      en: 'White' },
        { hex: '#D6AE78', ar: 'خشبي فاتح', en: 'Light wood' },
        { hex: '#7A4E2D', ar: 'بني غامق',  en: 'Dark brown' },
        { hex: '#8B918E', ar: 'رمادي',     en: 'Grey' },
        { hex: '#232629', ar: 'أسود مطفي', en: 'Matte black' },
        { hex: '#D8CFC2', ar: 'بيج كشمير', en: 'Cashmere' }
    ];

    const PART_DEFS = {
        desk: [
            { id: 'top',          ar: 'سطح المكتب',      en: 'Desktop' },
            { id: 'body',         ar: 'الجسم والأرجل',    en: 'Frame & legs' },
            { id: 'drawers',      ar: 'كل الأدراج',       en: 'All drawers', children: ['drawer_1', 'drawer_2', 'drawer_3'] },
            { id: 'drawer_1',     ar: 'الدرج العلوي',     en: 'Top drawer', parent: 'drawers' },
            { id: 'drawer_2',     ar: 'الدرج الأوسط',     en: 'Middle drawer', parent: 'drawers' },
            { id: 'drawer_3',     ar: 'الدرج السفلي',     en: 'Bottom drawer', parent: 'drawers' },
            { id: 'side_shelves', ar: 'الأرفف الجانبية',  en: 'Side shelves', prefix: 'side_shelf_' },
            { id: 'back',         ar: 'الضهر',            en: 'Back panel' }
        ],
        shelf: [
            { id: 'top',           ar: 'سطح المكتب',      en: 'Desktop' },
            { id: 'body',          ar: 'جسم المكتب',      en: 'Desk frame' },
            { id: 'drawers',       ar: 'كل الأدراج',       en: 'All drawers', children: ['drawer_1', 'drawer_2', 'drawer_3'] },
            { id: 'hutch_body',    ar: 'إطار المكتبة',    en: 'Hutch frame' },
            { id: 'hutch_shelves', ar: 'الأرفف العلوية',  en: 'Upper shelves', prefix: 'hutch_shelf_' },
            { id: 'hutch_door',    ar: 'الضلفة العلوية',  en: 'Upper door' },
            { id: 'back',          ar: 'الضهر',            en: 'Back panel' }
        ],
        case: [
            { id: 'body',     ar: 'الإطار الخارجي',   en: 'Outer frame' },
            { id: 'shelves',  ar: 'كل الأرفف',        en: 'All shelves', prefix: 'case_shelf_' },
            { id: 'dividers', ar: 'القواطع الرأسية',  en: 'Dividers' },
            { id: 'back',     ar: 'الضهر',            en: 'Back panel' }
        ],
        tv: [
            { id: 'top',     ar: 'السطح العلوي',      en: 'Top surface' },
            { id: 'body',    ar: 'جسم الوحدة',        en: 'Cabinet body' },
            { id: 'doors',   ar: 'الضلف الجانبية',    en: 'Side doors', prefix: 'tv_door_' },
            { id: 'shelves', ar: 'الأرفف المفتوحة',   en: 'Open shelves', prefix: 'tv_shelf_' },
            { id: 'back',    ar: 'الضهر',             en: 'Back panel' }
        ]
    };

    const checked = name => form.querySelector(`input[name="${name}"]:checked`);
    const paletteName = hex => {
        const item = PALETTE.find(p => p.hex.toLowerCase() === (hex || '').toLowerCase());
        return item ? (ar ? item.ar : item.en) : hex;
    };

    // Shared Planner State (works identically in SVG fallback and 3D WebGL mode)
    let partColors = {};
    let partLabelRegistry = {};
    let activePartId = 'drawers';
    let lastPiece = null;
    let threeEngine = null;

    const mixToggle = document.getElementById('nbMixToggle');
    const mixPanel = document.getElementById('nbMixPanel');
    const partChipsEl = document.getElementById('nbPartChips');
    const partPaletteEl = document.getElementById('nbPartPalette');
    const activePartLabelEl = document.getElementById('nbActivePartLabel');
    const resetPartsBtn = document.getElementById('nbResetParts');

    function clampDim(kind, key, rawVal) {
        const [min, max, def] = LIMITS[kind][key];
        const num = Number(rawVal);
        if (!Number.isFinite(num)) return def;
        return Math.max(min, Math.min(max, Math.round(num)));
    }

    function getDims() {
        const kind = checked('piece').value;
        return ['w', 'd', 'h'].map(k => clampDim(kind, k, form.elements[k].value));
    }

    function getNumInput(key) {
        return form.querySelector(`input[data-dim="${key}"]`);
    }

    function syncDimReadouts(skipKey = null) {
        const kind = checked('piece').value;
        ['w', 'd', 'h'].forEach(k => {
            const rangeEl = form.elements[k];
            const val = clampDim(kind, k, rangeEl.value);
            const numEl = getNumInput(k);
            if (numEl && skipKey !== k) {
                numEl.value = String(val);
            }
            const out = rangeEl.nextElementSibling;
            if (out && out.tagName === 'OUTPUT') {
                out.textContent = val + ' ' + cm;
            }
        });
    }

    function applyLimits() {
        const kind = checked('piece').value;
        const l = LIMITS[kind];
        for (const k of ['w', 'd', 'h']) {
            const i = form.elements[k];
            [i.min, i.max] = l[k];
            i.step = '1';
            i.value = l[k][2];
            const numEl = getNumInput(k);
            if (numEl) {
                numEl.min = String(l[k][0]);
                numEl.max = String(l[k][1]);
                numEl.step = '1';
                numEl.value = String(l[k][2]);
            }
        }
        syncDimReadouts();
    }

    function resolvePartHex(primaryHex, partId, groupId) {
        if (partId && partColors[partId]) return partColors[partId];
        if (groupId && partColors[groupId]) return partColors[groupId];
        return primaryHex;
    }

    function getPartLabel(kind, partId) {
        const defs = PART_DEFS[kind] || [];
        const found = defs.find(d => d.id === partId);
        if (found) return ar ? found.ar : found.en;
        return partLabelRegistry[partId] || partId;
    }

    function setPartColor(kind, partId, hex) {
        const primaryHex = checked('colour').value;
        const defs = PART_DEFS[kind] || [];
        const def = defs.find(d => d.id === partId);
        if (def && def.children) def.children.forEach(cid => delete partColors[cid]);
        if (def && def.prefix) Object.keys(partColors).forEach(k => { if (k.startsWith(def.prefix)) delete partColors[k]; });
        if (hex === primaryHex && !(def && def.parent && partColors[def.parent])) {
            delete partColors[partId];
        } else {
            partColors[partId] = hex;
        }
    }

    function renderPartCustomizerUI() {
        if (!mixToggle || !mixPanel || !partChipsEl || !partPaletteEl) return;
        const on = mixToggle.checked;
        mixPanel.hidden = !on;
        if (!on) return;

        const kind = checked('piece').value;
        const primaryHex = checked('colour').value;
        const defs = PART_DEFS[kind] || [];

        const isKnownChip = defs.some(d => d.id === activePartId);
        const isClickedSub = Boolean(partLabelRegistry[activePartId]);
        if (!isKnownChip && !isClickedSub && defs.length) {
            activePartId = defs[0].id;
        }

        partChipsEl.innerHTML = '';
        const list = defs.map(d => ({ id: d.id, label: ar ? d.ar : d.en, parent: d.parent || null }));
        if (!isKnownChip && isClickedSub) {
            list.unshift({ id: activePartId, label: partLabelRegistry[activePartId], parent: null });
        }

        list.forEach(item => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nb-part-chip' + (item.id === activePartId ? ' is-selected' : '');
            const curHex = resolvePartHex(primaryHex, item.id, item.parent || item.id);
            btn.innerHTML = `<i class="nb-part-dot" style="background:${curHex}"></i><span>${item.label}</span>`;
            btn.addEventListener('click', () => {
                activePartId = item.id;
                renderPartCustomizerUI();
                if (threeEngine) threeEngine.flashPartHighlight(item.id);
            });
            partChipsEl.appendChild(btn);
        });

        const activeLabel = getPartLabel(kind, activePartId);
        const activeDef = defs.find(d => d.id === activePartId);
        const activeHex = resolvePartHex(primaryHex, activePartId, activeDef ? activeDef.parent : null);
        if (activePartLabelEl) {
            activePartLabelEl.textContent = ar
                ? `لون «${activeLabel}»: ${paletteName(activeHex)}`
                : `Colour for "${activeLabel}": ${paletteName(activeHex)}`;
        }

        partPaletteEl.innerHTML = '';
        PALETTE.forEach(col => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nb-pal-btn' + (col.hex.toLowerCase() === activeHex.toLowerCase() ? ' is-active' : '');
            btn.innerHTML = `<i class="nb-swatch" style="background:${col.hex}"></i><span>${ar ? col.ar : col.en}</span>`;
            btn.addEventListener('click', () => {
                setPartColor(kind, activePartId, col.hex);
                updatePreview(false);
                renderPartCustomizerUI();
                if (threeEngine) threeEngine.flashPartHighlight(activePartId);
            });
            partPaletteEl.appendChild(btn);
        });
    }

    // -------------------------------------------------------------------------
    // Complete SVG Fallback Renderer (renders immediately & if Three.js fails)
    // -------------------------------------------------------------------------
    function drawSvgFallback() {
        if (!fallbackSvg) return;
        const kind = checked('piece').value;
        const colour = checked('colour').value;
        const [w, d, h] = getDims();
        syncDimReadouts();

        const KX = 0.42, KY = 0.30, T_S = 3;
        const shade = (hex, f) => '#' + [1, 3, 5].map(i => Math.min(255, Math.round(parseInt(hex.substr(i, 2), 16) * f)).toString(16).padStart(2, '0')).join('');
        const s = Math.min(400 / (w + d * KX), 310 / (h + d * KY), 3.0);
        const ox = (560 - (w + d * KX) * s) / 2 - 14;
        const oy = 370 - (310 - (h + d * KY) * s) / 2;
        const P = (x, y, z) => [(ox + (x + y * KX) * s).toFixed(1), (oy - (z + y * KY) * s).toFixed(1)].join(',');
        const face = (pts, hex, f) => `<polygon points="${pts.join(' ')}" fill="${shade(hex, f)}" stroke="#0B2233" stroke-width="1.2" stroke-linejoin="round"/>`;
        const box = (x, y, z, bw, bd, bh, hex) =>
            face([P(x, y, z + bh), P(x + bw, y, z + bh), P(x + bw, y + bd, z + bh), P(x, y + bd, z + bh)], hex, 1.0) +
            face([P(x + bw, y, z), P(x + bw, y + bd, z), P(x + bw, y + bd, z + bh), P(x + bw, y, z + bh)], hex, 0.78) +
            face([P(x, y, z), P(x + bw, y, z), P(x + bw, y, z + bh), P(x, y, z + bh)], hex, 0.92);

        const bodyHex = resolvePartHex(colour, 'body', 'body');
        const topHex = resolvePartHex(colour, 'top', 'top');
        const drawHex = resolvePartHex(colour, 'drawers', 'drawers');
        const backHex = resolvePartHex(colour, 'back', 'back');

        let g = '';
        const deskAt = topY => {
            g += box(T_S, d - T_S, topY * 0.48, w - 2 * T_S, T_S, topY * 0.52 - T_S, backHex);
            g += box(0, 0, 0, T_S, d, topY - T_S, bodyHex);
            const dw = Math.min(42, w * 0.32);
            g += box(w - dw, 0, 0, dw, d, topY - T_S, drawHex);
            g += box(0, 0, topY - T_S, w, d, T_S, topHex);
            for (let i = 1; i < 3; i++) {
                const z = ((topY - T_S) * i) / 3;
                const [x1, y1] = P(w - dw, 0, z).split(',');
                const [x2, y2] = P(w, 0, z).split(',');
                g += `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="#0B2233" stroke-width="1.2"/>`;
            }
        };

        if (kind === 'desk') {
            deskAt(h);
        } else if (kind === 'shelf') {
            deskAt(75);
            const sd = Math.min(28, d * 0.44), up = Math.max(40, h - 75);
            const hHex = resolvePartHex(colour, 'hutch_body', 'hutch_body');
            g += box(0, d - sd, 75, w, sd, up, hHex);
        } else if (kind === 'case' || kind === 'tv') {
            g += box(0, 0, 0, w, d, h, bodyHex);
            if (kind === 'tv') g += box(0, 0, h - T_S, w, d, T_S, topHex);
        }

        const [x0, y0] = P(0, 0, 0).split(',').map(Number);
        const [x1] = P(w, 0, 0).split(',').map(Number);
        const [, yt] = P(0, 0, h).split(',').map(Number);
        const [xd, yd] = P(w, d, 0).split(',').map(Number);
        const oak = 'stroke="#456B3A" stroke-width="1.5"';
        const dy = y0 + 24, dx = x0 - 22;
        g += `<path d="M${x0} ${dy}H${x1}M${x0} ${dy - 6}v12M${x1} ${dy - 6}v12M${dx} ${y0}V${yt}M${dx - 6} ${y0}h12M${dx - 6} ${yt}h12M${x1 + 14} ${y0 + 5}L${xd + 14} ${yd + 5}" ${oak} fill="none"/>`;
        const txt = (x, y, v, a) => `<text x="${x}" y="${y}" text-anchor="${a}" direction="${ar ? 'rtl' : 'ltr'}">${v} ${cm}</text>`;
        g += txt((x0 + x1) / 2, dy + 21, w, 'middle') + txt(dx - 10, (y0 + yt) / 2 + 5, h, 'end') + txt((x1 + xd) / 2 + 24, (y0 + yd) / 2 + 16, d, 'start');
        fallbackSvg.innerHTML = g;
    }

    function updatePreview(reframe = false) {
        const kind = checked('piece').value;
        const pieceChanged = kind !== lastPiece;
        if (pieceChanged) {
            partColors = {};
            const defs = PART_DEFS[kind] || [];
            activePartId = defs.length > 2 ? defs[2].id : (defs[0] ? defs[0].id : 'body');
        }
        syncDimReadouts();
        if (threeEngine) {
            threeEngine.rebuild(reframe || pieceChanged);
        } else {
            drawSvgFallback();
        }
        lastPiece = kind;
        renderPartCustomizerUI();
    }

    // Always bind form events & WhatsApp submit IMMEDIATELY (never blocked by Three.js CDN!)
    if (resetPartsBtn) {
        resetPartsBtn.addEventListener('click', () => {
            partColors = {};
            updatePreview(false);
        });
    }

    form.addEventListener('input', e => {
        const t = e.target;
        if (t.name === 'piece') {
            applyLimits();
            updatePreview(true);
        } else if (t.name === 'custom_parts') {
            if (!mixToggle.checked) partColors = {};
            updatePreview(false);
        } else if (t.dataset && t.dataset.dim) {
            const key = t.dataset.dim;
            const kind = checked('piece').value;
            const raw = t.value.trim();
            if (raw === '') return;
            const parsed = Number(raw);
            if (!Number.isFinite(parsed)) return;
            const clamped = clampDim(kind, key, parsed);
            form.elements[key].value = String(clamped);
            syncDimReadouts(key);
            if (threeEngine) threeEngine.rebuild(false);
            else drawSvgFallback();
        } else {
            updatePreview(false);
        }
    });

    form.addEventListener('change', e => {
        const t = e.target;
        if (t.dataset && t.dataset.dim) {
            const key = t.dataset.dim;
            const kind = checked('piece').value;
            const clamped = clampDim(kind, key, t.value);
            t.value = String(clamped);
            form.elements[key].value = String(clamped);
            updatePreview(false);
        }
    });

    form.addEventListener('submit', e => {
        e.preventDefault();
        const [wVal, dVal, hVal] = getDims();
        const kind = checked('piece').value;
        const piece = checked('piece').dataset.name;
        const primaryEl = checked('colour');
        const customEntries = Object.entries(partColors).filter(([, hex]) => hex.toLowerCase() !== primaryEl.value.toLowerCase());
        let colourText = primaryEl.dataset.name;
        if (customEntries.length) {
            const details = customEntries
                .map(([pid, hex]) => `- ${getPartLabel(kind, pid)}: ${paletteName(hex)}`)
                .join('\n');
            colourText = ar
                ? `${primaryEl.dataset.name}\nتخصيص ألوان القطع:\n${details}`
                : `${primaryEl.dataset.name}\nCustom part colours:\n${details}`;
        }
        const text = ar
            ? `مرحبا Nova Wood، عايز سعر قطعة على مقاسي:\nالقطعة: ${piece}\nالعرض: ${wVal} سم\nالعمق: ${dVal} سم\nالارتفاع: ${hVal} سم\nاللون الأساسي: ${colourText}`
            : `Hello Nova Wood, please price a custom piece:\nPiece: ${piece}\nWidth: ${wVal} cm\nDepth: ${dVal} cm\nHeight: ${hVal} cm\nBase colour: ${colourText}`;
        window.open(`https://wa.me/${form.dataset.wa}?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
    });

    // Initialize immediately with SVG fallback so UI is 100% responsive before Three.js even loads
    applyLimits();
    updatePreview(true);

    // -------------------------------------------------------------------------
    // Lazy-Load Three.js only when user scrolls near #custom
    // -------------------------------------------------------------------------
    let threeLoadStarted = false;

    async function loadThreeAndBoot() {
        if (threeLoadStarted) return;
        threeLoadStarted = true;
        try {
            const [THREE, orbitMod, boxMod] = await Promise.all([
                import('three'),
                import('three/addons/controls/OrbitControls.js'),
                import('three/addons/geometries/RoundedBoxGeometry.js')
            ]);
            threeEngine = createThreeEngine(THREE, orbitMod.OrbitControls, boxMod.RoundedBoxGeometry);
            if (!threeEngine) return;
            if (fallbackSvg) fallbackSvg.style.display = 'none';
            threeEngine.rebuild('instant');
        } catch (err) {
            // Stay cleanly on SVG fallback; form & WhatsApp continue working seamlessly
            if (fallbackSvg) fallbackSvg.style.display = 'block';
            drawSvgFallback();
        }
    }

    if ('IntersectionObserver' in window && section) {
        const bootObserver = new IntersectionObserver(entries => {
            if (entries.some(e => e.isIntersecting)) {
                bootObserver.disconnect();
                loadThreeAndBoot();
            }
        }, { rootMargin: '260px 0px' });
        bootObserver.observe(section);
    } else {
        loadThreeAndBoot();
    }

    // -------------------------------------------------------------------------
    // Three.js Engine (On-Demand Rendering + Mid-Range Mobile Performance Caps)
    // -------------------------------------------------------------------------
    function createThreeEngine(THREE, OrbitControls, RoundedBoxGeometry) {
        const isMobile = window.matchMedia && window.matchMedia('(max-width: 767px), (pointer: coarse)').matches;

        let renderer;
        try {
            renderer = new THREE.WebGLRenderer({
                antialias: true,
                alpha: true,
                powerPreference: isMobile ? 'default' : 'high-performance'
            });
        } catch (err) {
            return null;
        }

        // Mid-range mobile caps: pixelRatio <= 1.5, shadow map 1024px (desktop: 2, 2048px)
        const maxDpr = isMobile ? 1.5 : 2;
        const shadowRes = isMobile ? 1024 : 2048;
        const texProcSize = isMobile ? 256 : 512;

        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxDpr));
        renderer.outputColorSpace = THREE.SRGBColorSpace;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.00;
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        // Shadows only change when the furniture changes, not when the camera turns
        renderer.shadowMap.autoUpdate = false;
        renderer.domElement.className = 'nb-canvas';
        renderer.domElement.setAttribute('aria-label', ar ? 'معاينة ثلاثية الأبعاد واقعية للقطعة' : 'Photorealistic interactive 3D preview');
        stage.prepend(renderer.domElement);

        const maxAniso = Math.min(isMobile ? 4 : 12, renderer.capabilities.getMaxAnisotropy() || 4);
        const scene = new THREE.Scene();

        // On-demand rendering scheduler (pauses completely when idle, off-screen, or tab hidden)
        let isOnScreen = true;
        let rafId = 0;
        let needsRender = true;
        let isDragging = false;
        let dampingFrames = 0;

        // While the view is moving, draw at 1x resolution; return to full sharpness when it settles
        let lowRes = false;
        let sharpTimer = 0;
        function setLowRes(on) {
            if (lowRes === on || maxDpr <= 1 || (window.devicePixelRatio || 1) <= 1) return;
            lowRes = on;
            renderer.setPixelRatio(on ? 1 : Math.min(window.devicePixelRatio, maxDpr));
            renderer.setSize(stage.clientWidth || 560, stage.clientHeight || 460, false);
            requestRender();
        }
        function markInteracting() {
            setLowRes(true);
            clearTimeout(sharpTimer);
            sharpTimer = setTimeout(() => setLowRes(false), 250);
        }

        function requestRender() {
            needsRender = true;
            if (!rafId && isOnScreen && !document.hidden) {
                rafId = requestAnimationFrame(renderLoop);
            }
        }

        if ('IntersectionObserver' in window) {
            const visObserver = new IntersectionObserver(entries => {
                isOnScreen = entries[0] ? entries[0].isIntersecting : true;
                if (isOnScreen) requestRender();
                else if (rafId) { cancelAnimationFrame(rafId); rafId = 0; }
            }, { threshold: 0.01 });
            visObserver.observe(stage);
        }

        document.addEventListener('visibilitychange', () => {
            if (document.hidden && rafId) {
                cancelAnimationFrame(rafId);
                rafId = 0;
            } else if (!document.hidden && isOnScreen) {
                requestRender();
            }
        });

        function createArchitecturalEnvMap() {
            const envScene = new THREE.Scene();
            envScene.background = new THREE.Color(0xdad8d2);

            const addEmitter = (color, intensity, w, h, pos, rot) => {
                const mat = new THREE.MeshBasicMaterial({ color: new THREE.Color(color).multiplyScalar(intensity), side: THREE.DoubleSide });
                const mesh = new THREE.Mesh(new THREE.PlaneGeometry(w, h), mat);
                mesh.position.set(...pos);
                mesh.rotation.set(...rot);
                envScene.add(mesh);
            };

            addEmitter(0xfff9f0, 2.5, 7, 5, [5.5, 3.2, 4.5], [0, -Math.PI * 0.36, 0]);
            addEmitter(0xffffff, 2.1, 8, 2.4, [0, 5.8, 0.8], [Math.PI / 2, 0, 0]);
            addEmitter(0xd7e6fa, 1.7, 6, 4.5, [-6.0, 2.8, 2.5], [0, Math.PI * 0.42, 0]);
            addEmitter(0xfff4e4, 1.8, 7.5, 2.6, [0.5, 3.2, -5.6], [0, 0, 0]);
            addEmitter(0xcac4ba, 0.72, 16, 16, [0, -2.5, 0], [-Math.PI / 2, 0, 0]);

            const pmrem = new THREE.PMREMGenerator(renderer);
            pmrem.compileEquirectangularShader();
            const rt = pmrem.fromScene(envScene, 0.025);
            pmrem.dispose();
            return rt.texture;
        }

        scene.environment = createArchitecturalEnvMap();
        if ('environmentIntensity' in scene) scene.environmentIntensity = 0.78;

        const camera = new THREE.PerspectiveCamera(32, 560 / 460, 0.05, 40);
        const controls = new OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.dampingFactor = 0.08;
        controls.enablePan = false;
        controls.enableZoom = false;
        controls.rotateSpeed = 0.82;
        controls.minPolarAngle = 0.14;
        controls.maxPolarAngle = Math.PI / 2 - 0.02;

        controls.addEventListener('change', () => requestRender());
        // Phones: a vertical swipe scrolls the page, a horizontal swipe turns the model
        if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) {
            renderer.domElement.style.touchAction = 'pan-y';
        }

        // Balanced daylight studio lighting: preserves highlight detail on Pure White & edge sheen on Matte Black
        const hemiLight = new THREE.HemisphereLight(0xfaf8f4, 0xcbc4b8, 0.50);
        scene.add(hemiLight);

        const keyLight = new THREE.DirectionalLight(0xfff5e8, 1.62);
        keyLight.position.set(2.3, 3.9, 2.7);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.set(shadowRes, shadowRes);
        keyLight.shadow.camera.near = 0.4;
        keyLight.shadow.camera.far = 12;
        keyLight.shadow.bias = -0.00025;
        keyLight.shadow.normalBias = 0.009;
        keyLight.shadow.radius = isMobile ? 2.6 : 3.6;
        scene.add(keyLight);

        const fillLight = new THREE.DirectionalLight(0xdce8f8, 0.62);
        fillLight.position.set(-3.2, 2.4, 2.2);
        scene.add(fillLight);

        const rimLight = new THREE.DirectionalLight(0xfff8ee, 0.58);
        rimLight.position.set(-0.8, 2.9, -3.4);
        scene.add(rimLight);

        // Porcelain Floor + Smart Wall
        function createPorcelainFloorMaterials() {
            const size = isMobile ? 512 : 1024;
            const c = document.createElement('canvas');
            const rC = document.createElement('canvas');
            c.width = rC.width = size;
            c.height = rC.height = size;
            const ctx = c.getContext('2d');
            const rCtx = rC.getContext('2d');

            ctx.fillStyle = '#ECEAE4';
            ctx.fillRect(0, 0, size, size);
            rCtx.fillStyle = '#4A4A4A';
            rCtx.fillRect(0, 0, size, size);

            let seed = 4219;
            const rnd = () => { seed = (seed * 1664525 + 1013904223) >>> 0; return seed / 4294967296; };
            const scaleF = size / 1024;

            for (let i = 0; i < 36; i++) {
                const x0 = rnd() * size, y0 = rnd() * size;
                ctx.beginPath();
                ctx.moveTo(x0, y0);
                let x = x0, y = y0;
                for (let s = 0; s < 6; s++) {
                    x += (rnd() - 0.35) * 140 * scaleF;
                    y += (rnd() - 0.45) * 110 * scaleF;
                    ctx.lineTo(x, y);
                }
                ctx.strokeStyle = i % 3 === 0 ? 'rgba(176, 170, 160, 0.14)' : 'rgba(198, 193, 185, 0.11)';
                ctx.lineWidth = (1.5 + rnd() * 5.5) * scaleF;
                ctx.stroke();
            }

            const tiles = 2;
            const step = size / tiles;
            ctx.strokeStyle = 'rgba(162, 158, 150, 0.38)';
            ctx.lineWidth = Math.max(1.5, 3 * scaleF);
            rCtx.strokeStyle = '#D8D8D8';
            rCtx.lineWidth = Math.max(2, 4 * scaleF);
            for (let i = 0; i <= tiles; i++) {
                const p = i * step;
                ctx.beginPath(); ctx.moveTo(p, 0); ctx.lineTo(p, size); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(0, p); ctx.lineTo(size, p); ctx.stroke();
                rCtx.beginPath(); rCtx.moveTo(p, 0); rCtx.lineTo(p, size); rCtx.stroke();
                rCtx.beginPath(); rCtx.moveTo(0, p); rCtx.lineTo(size, p); rCtx.stroke();
            }

            const aC = document.createElement('canvas');
            aC.width = aC.height = 256;
            const aCtx = aC.getContext('2d');
            const grad = aCtx.createRadialGradient(128, 128, 48, 128, 128, 126);
            grad.addColorStop(0, '#FFFFFF');
            grad.addColorStop(0.68, '#E0E0E0');
            grad.addColorStop(1, '#000000');
            aCtx.fillStyle = grad;
            aCtx.fillRect(0, 0, 256, 256);

            const map = new THREE.CanvasTexture(c);
            map.wrapS = map.wrapT = THREE.RepeatWrapping;
            map.repeat.set(5.5, 5.5);
            map.colorSpace = THREE.SRGBColorSpace;
            map.anisotropy = maxAniso;

            const roughMap = new THREE.CanvasTexture(rC);
            roughMap.wrapS = roughMap.wrapT = THREE.RepeatWrapping;
            roughMap.repeat.set(5.5, 5.5);

            return new THREE.MeshPhysicalMaterial({
                map,
                roughnessMap: roughMap,
                alphaMap: new THREE.CanvasTexture(aC),
                transparent: true,
                roughness: 0.55,
                metalness: 0.0,
                clearcoat: 0.28,
                clearcoatRoughness: 0.30,
                reflectivity: 0.45
            });
        }

        const roomFloor = new THREE.Mesh(new THREE.PlaneGeometry(7.5, 7.5), createPorcelainFloorMaterials());
        roomFloor.rotation.x = -Math.PI / 2;
        roomFloor.position.y = -0.0005;
        roomFloor.receiveShadow = true;
        scene.add(roomFloor);

        const wallGroup = new THREE.Group();
        const wallMat = new THREE.MeshStandardMaterial({ color: 0xf0eee8, roughness: 0.92, metalness: 0.0, transparent: true, opacity: 0.95 });
        const skirtMat = new THREE.MeshPhysicalMaterial({ color: 0xe6e3dc, roughness: 0.42, clearcoat: 0.2, transparent: true, opacity: 0.95 });
        const backWall = new THREE.Mesh(new THREE.PlaneGeometry(6.8, 3.6), wallMat);
        backWall.position.set(0, 1.8, 0);
        backWall.receiveShadow = true;
        wallGroup.add(backWall);

        const skirting = new THREE.Mesh(new THREE.BoxGeometry(6.8, 0.095, 0.016), skirtMat);
        skirting.position.set(0, 0.0475, 0.008);
        skirting.receiveShadow = true;
        wallGroup.add(skirting);
        scene.add(wallGroup);

        const aoCanvas = document.createElement('canvas');
        aoCanvas.width = aoCanvas.height = 256;
        const aoCtx = aoCanvas.getContext('2d');
        const aoGrad = aoCtx.createRadialGradient(128, 128, 12, 128, 128, 124);
        aoGrad.addColorStop(0, 'rgba(12, 14, 18, 0.34)');
        aoGrad.addColorStop(0.45, 'rgba(12, 14, 18, 0.14)');
        aoGrad.addColorStop(1, 'rgba(12, 14, 18, 0)');
        aoCtx.fillStyle = aoGrad;
        aoCtx.fillRect(0, 0, 256, 256);
        const contactAoTex = new THREE.CanvasTexture(aoCanvas);

        const edgeAoCanvas = document.createElement('canvas');
        edgeAoCanvas.width = edgeAoCanvas.height = 64;
        const eCtx = edgeAoCanvas.getContext('2d');
        const eGrad = eCtx.createRadialGradient(32, 32, 4, 32, 32, 31);
        eGrad.addColorStop(0, 'rgba(10, 12, 16, 0.42)');
        eGrad.addColorStop(0.55, 'rgba(10, 12, 16, 0.16)');
        eGrad.addColorStop(1, 'rgba(10, 12, 16, 0)');
        eCtx.fillStyle = eGrad;
        eCtx.fillRect(0, 0, 64, 64);
        const tightAoTex = new THREE.CanvasTexture(edgeAoCanvas);

        const broadAoPlane = new THREE.Mesh(
            new THREE.PlaneGeometry(1, 1),
            new THREE.MeshBasicMaterial({ map: contactAoTex, transparent: true, depthWrite: false, opacity: 0.72 })
        );
        broadAoPlane.rotation.x = -Math.PI / 2;
        broadAoPlane.position.y = 0.0004;
        scene.add(broadAoPlane);

        const furnitureGroup = new THREE.Group();
        scene.add(furnitureGroup);

        const propsGroup = new THREE.Group();
        scene.add(propsGroup);

        const chairGroup = new THREE.Group();
        scene.add(chairGroup);

        const dimGroup = new THREE.Group();
        scene.add(dimGroup);

        // Materials
        const texLoader = new THREE.TextureLoader();

        function deriveNormalAndRoughness(image, baseRoughness, strength = 1.6) {
            const w = texProcSize, h = texProcSize;
            const srcCanvas = document.createElement('canvas');
            srcCanvas.width = w; srcCanvas.height = h;
            const sCtx = srcCanvas.getContext('2d');
            sCtx.drawImage(image, 0, 0, w, h);
            const src = sCtx.getImageData(0, 0, w, h).data;

            const lum = new Float32Array(w * h);
            for (let i = 0; i < w * h; i++) {
                lum[i] = (src[i * 4] * 0.299 + src[i * 4 + 1] * 0.587 + src[i * 4 + 2] * 0.114) / 255;
            }

            const nCanvas = document.createElement('canvas');
            const rCanvas = document.createElement('canvas');
            nCanvas.width = rCanvas.width = w;
            nCanvas.height = rCanvas.height = h;
            const nCtx = nCanvas.getContext('2d');
            const rCtx = rCanvas.getContext('2d');
            const nImg = nCtx.createImageData(w, h);
            const rImg = rCtx.createImageData(w, h);

            for (let y = 0; y < h; y++) {
                const ym = (y - 1 + h) % h, yp = (y + 1) % h;
                for (let x = 0; x < w; x++) {
                    const xm = (x - 1 + w) % w, xp = (x + 1) % w;
                    const tl = lum[ym * w + xm], t = lum[ym * w + x], tr = lum[ym * w + xp];
                    const l  = lum[y  * w + xm], c = lum[y  * w + x], r  = lum[y  * w + xp];
                    const bl = lum[yp * w + xm], b = lum[yp * w + x], br = lum[yp * w + xp];

                    const dx = (tr + 2 * r + br - tl - 2 * l - bl) * strength;
                    const dy = (bl + 2 * b + br - tl - 2 * t - tr) * strength;
                    const dz = 1.0;
                    const invLen = 1 / Math.sqrt(dx * dx + dy * dy + dz * dz);

                    const idx = (y * w + x) * 4;
                    nImg.data[idx]     = Math.round((-dx * invLen * 0.5 + 0.5) * 255);
                    nImg.data[idx + 1] = Math.round((-dy * invLen * 0.5 + 0.5) * 255);
                    nImg.data[idx + 2] = Math.round((dz * invLen * 0.5 + 0.5) * 255);
                    nImg.data[idx + 3] = 255;

                    const rVal = Math.round(Math.min(255, Math.max(0, (baseRoughness + (0.55 - c) * 0.22) * 255)));
                    rImg.data[idx] = rImg.data[idx + 1] = rImg.data[idx + 2] = rVal;
                    rImg.data[idx + 3] = 255;
                }
            }
            nCtx.putImageData(nImg, 0, 0);
            rCtx.putImageData(rImg, 0, 0);
            return { nCanvas, rCanvas };
        }

        // Subtle micro-eggshell roughness texture for solid melamine (keeps White & Matte Black tactile, never flat)
        function createMicroMelamineRoughness(baseRoughness) {
            const sz = 128;
            const cv = document.createElement('canvas');
            cv.width = cv.height = sz;
            const cx = cv.getContext('2d');
            const img = cx.createImageData(sz, sz);
            let s = 9187;
            for (let i = 0; i < sz * sz; i++) {
                s = (s * 1664525 + 1013904223) >>> 0;
                const n = ((s >>> 16) / 65536 - 0.5) * 0.07;
                const v = Math.round(Math.min(255, Math.max(0, (baseRoughness + n) * 255)));
                img.data[i * 4] = img.data[i * 4 + 1] = img.data[i * 4 + 2] = v;
                img.data[i * 4 + 3] = 255;
            }
            cx.putImageData(img, 0, 0);
            const t = new THREE.CanvasTexture(cv);
            t.wrapS = t.wrapT = THREE.RepeatWrapping;
            t.repeat.set(3, 3);
            return t;
        }

        const chromeHandleMat = new THREE.MeshPhysicalMaterial({ color: 0xe6eaef, roughness: 0.16, metalness: 0.94, clearcoat: 0.35 });
        const hingeSteelMat = new THREE.MeshStandardMaterial({ color: 0xaab2ba, roughness: 0.28, metalness: 0.88 });
        const blackMetalMat = new THREE.MeshPhysicalMaterial({ color: 0x202429, roughness: 0.34, metalness: 0.72, clearcoat: 0.18 });
        const darkRecessMat = new THREE.MeshStandardMaterial({ color: 0x111316, roughness: 0.92, metalness: 0.02 });
        const glideMat = new THREE.MeshStandardMaterial({ color: 0x26292e, roughness: 0.65, metalness: 0.15 });

        const FINISH_SPECS = {
            '#D6AE78': { textureFile: 'oak-melamine.jpg',    fallbackColor: 0xcab08d, tint: 0xffffff, roughness: 0.42, clearcoat: 0.36, clearcoatRoughness: 0.24, normalScale: 0.28, edgeHex: 0xb99d7a },
            '#7A4E2D': { textureFile: 'walnut-melamine.jpg', fallbackColor: 0x5c361e, tint: 0xfff5ec, roughness: 0.35, clearcoat: 0.48, clearcoatRoughness: 0.20, normalScale: 0.32, edgeHex: 0x452816 },
            '#F7F6F2': { textureFile: null,                  fallbackColor: 0xefefea, tint: 0xefefea, roughness: 0.36, clearcoat: 0.38, clearcoatRoughness: 0.22, normalScale: 0.0,  edgeHex: 0xdadbd5 },
            '#8B918E': { textureFile: null,                  fallbackColor: 0x858b88, tint: 0x858b88, roughness: 0.38, clearcoat: 0.34, clearcoatRoughness: 0.26, normalScale: 0.0,  edgeHex: 0x6f7572 },
            '#232629': { textureFile: null,                  fallbackColor: 0x282c31, tint: 0x282c31, roughness: 0.44, clearcoat: 0.34, clearcoatRoughness: 0.30, normalScale: 0.0,  edgeHex: 0x3b4047 },
            '#D8CFC2': { textureFile: null,                  fallbackColor: 0xd7cec0, tint: 0xd7cec0, roughness: 0.34, clearcoat: 0.40, clearcoatRoughness: 0.22, normalScale: 0.0,  edgeHex: 0xc2b8a9 }
        };

        const materialCache = new Map();

        function configureTex(tex, isColor) {
            tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
            tex.anisotropy = maxAniso;
            if (isColor) tex.colorSpace = THREE.SRGBColorSpace;
            tex.needsUpdate = true;
            return tex;
        }

        function getBaseFinish(hex) {
            if (materialCache.has(hex)) return materialCache.get(hex);

            const spec = FINISH_SPECS[hex] || FINISH_SPECS['#D6AE78'];
            let main, back;
            const edgeLine = new THREE.LineBasicMaterial({
                color: spec.edgeHex,
                transparent: true,
                opacity: hex === '#F7F6F2' ? 0.52 : (hex === '#232629' ? 0.48 : 0.28)
            });

            if (spec.textureFile) {
                const url = `${texBase}/${spec.textureFile}`;
                main = new THREE.MeshPhysicalMaterial({
                    color: spec.tint, roughness: spec.roughness, metalness: 0.0,
                    clearcoat: spec.clearcoat, clearcoatRoughness: spec.clearcoatRoughness,
                    reflectivity: 0.58, normalScale: new THREE.Vector2(spec.normalScale, spec.normalScale)
                });
                back = new THREE.MeshPhysicalMaterial({
                    color: new THREE.Color(spec.tint).multiplyScalar(0.93),
                    roughness: Math.min(0.76, spec.roughness + 0.18), metalness: 0.0,
                    clearcoat: spec.clearcoat * 0.42, clearcoatRoughness: 0.36
                });

                texLoader.load(url, loaded => {
                    const img = loaded.image;
                    const { nCanvas, rCanvas } = deriveNormalAndRoughness(img, spec.roughness, 1.85);
                    main.map = configureTex(new THREE.Texture(img), true);
                    main.normalMap = configureTex(new THREE.CanvasTexture(nCanvas), false);
                    main.roughnessMap = configureTex(new THREE.CanvasTexture(rCanvas), false);
                    main.roughness = 1.0;
                    main.needsUpdate = true;

                    back.map = main.map;
                    back.needsUpdate = true;
                    requestRender();
                });
            } else {
                const microRough = createMicroMelamineRoughness(spec.roughness);
                main = new THREE.MeshPhysicalMaterial({
                    color: spec.fallbackColor,
                    roughnessMap: microRough,
                    roughness: 1.0,
                    metalness: 0.0,
                    clearcoat: spec.clearcoat,
                    clearcoatRoughness: spec.clearcoatRoughness,
                    reflectivity: 0.62
                });
                back = new THREE.MeshPhysicalMaterial({
                    color: new THREE.Color(spec.fallbackColor).multiplyScalar(0.94),
                    roughness: Math.min(0.68, spec.roughness + 0.14), metalness: 0.0,
                    clearcoat: spec.clearcoat * 0.50, clearcoatRoughness: 0.32
                });
            }

            const base = { horiz: main, vert: main, back, edgeLine };
            materialCache.set(hex, base);
            return base;
        }

        function resolvePartMat(primaryHex, partId, groupId, orient = 'horiz') {
            const hex = resolvePartHex(primaryHex, partId, groupId);
            const base = getBaseFinish(hex);
            if (orient === 'back') return base.back;
            return base.horiz;
        }

        function resolveEdgeMat(primaryHex, partId, groupId) {
            const hex = resolvePartHex(primaryHex, partId, groupId);
            return getBaseFinish(hex).edgeLine;
        }

        function getMaterials(primaryHex) {
            return {
                primaryHex,
                mat: (partId, groupId, orient = 'horiz') => resolvePartMat(primaryHex, partId, groupId, orient),
                edge: (partId, groupId) => resolveEdgeMat(primaryHex, partId, groupId),
                hexOf: (partId, groupId) => resolvePartHex(primaryHex, partId, groupId),
                handle: chromeHandleMat,
                hinge: hingeSteelMat,
                metal: blackMetalMat,
                darkGap: darkRecessMat,
                glide: glideMat
            };
        }

        // Geometry & Carpentry Helpers (18mm melamine panels with directional world-scale UVs & visible PVC edge banding)
        const T = 0.018;
        const T_TOP = 0.022;
        const T_BCK = 0.006;
        const BEVEL = 0.0014;
        let boardIndex = 0;

        // Projects UVs at exact real-world meter scale (1 repeat = 1.05m) aligned to each panel's grain direction
        // ('horiz' = along width X; 'vert' = vertically along height Y; edge faces follow edge length)
        function applyWorldScaleUVs(geo, grainOrient, offsetSeed) {
            const pos = geo.attributes.position;
            const norm = geo.attributes.normal;
            const uv = geo.attributes.uv;
            if (!pos || !norm || !uv) return;

            const scale = 1.05;
            const ox = ((offsetSeed * 0.371) % 1);
            const oy = ((offsetSeed * 0.619) % 1);

            for (let i = 0; i < pos.count; i++) {
                const nx = Math.abs(norm.getX(i));
                const ny = Math.abs(norm.getY(i));
                const nz = Math.abs(norm.getZ(i));
                const px = pos.getX(i), py = pos.getY(i), pz = pos.getZ(i);

                let u, v;
                if (grainOrient === 'vert') {
                    if (nx >= ny && nx >= nz) { u = py / scale + ox; v = pz / scale + oy; }
                    else if (nz >= nx && nz >= ny) { u = py / scale + ox; v = px / scale + oy; }
                    else { u = pz / scale + ox; v = px / scale + oy; }
                } else {
                    if (ny >= nx && ny >= nz) { u = px / scale + ox; v = pz / scale + oy; }
                    else if (nz >= nx && nz >= ny) { u = px / scale + ox; v = py / scale + oy; }
                    else { u = pz / scale + ox; v = py / scale + oy; }
                }
                uv.setXY(i, u, v);
            }
            uv.needsUpdate = true;
        }

        function addPanel(parent, x, y, z, w, h, d, mat, bevel = BEVEL, partMeta = null, grainOrient = 'horiz', edgeLineMat = null) {
            if (w <= 0.001 || h <= 0.001 || d <= 0.001) return null;
            const r = Math.min(bevel, w * 0.22, h * 0.22, d * 0.22);
            const geo = new RoundedBoxGeometry(w, h, d, 2, r);
            applyWorldScaleUVs(geo, grainOrient, ++boardIndex);
            const mesh = new THREE.Mesh(geo, mat);
            mesh.position.set(x, y, z);
            mesh.castShadow = true;
            mesh.receiveShadow = true;
            if (partMeta) {
                mesh.userData.partId = partMeta.id;
                mesh.userData.groupId = partMeta.group || partMeta.id;
                mesh.userData.partLabel = partMeta.label || '';
                if (partMeta.id && partMeta.label) partLabelRegistry[partMeta.id] = partMeta.label;
            }
            parent.add(mesh);

            // Subtle PVC edge-banding micro-seam outline so 18mm board edges & joints stay clearly visible on every finish
            if (edgeLineMat && Math.min(w, h, d) >= 0.012) {
                const bandBox = new THREE.BoxGeometry(w + 0.0005, h + 0.0005, d + 0.0005);
                const bandEdges = new THREE.EdgesGeometry(bandBox, 60);
                bandBox.dispose();
                const edgeLines = new THREE.LineSegments(bandEdges, edgeLineMat);
                edgeLines.position.set(x, y, z);
                parent.add(edgeLines);
            }
            return mesh;
        }

        // Two-layer soft floor contact shadow: tight dark crevice directly under board + wider soft floor penumbra
        function addFloorContactAO(parent, x, z, w, d, opacity = 0.56) {
            const tight = new THREE.Mesh(
                new THREE.PlaneGeometry(w + 0.045, d + 0.045),
                new THREE.MeshBasicMaterial({ map: tightAoTex, transparent: true, opacity, depthWrite: false })
            );
            tight.rotation.x = -Math.PI / 2;
            tight.position.set(x, 0.0009, z);
            parent.add(tight);

            const soft = new THREE.Mesh(
                new THREE.PlaneGeometry(w + 0.16, d + 0.16),
                new THREE.MeshBasicMaterial({ map: contactAoTex, transparent: true, opacity: opacity * 0.42, depthWrite: false })
            );
            soft.rotation.x = -Math.PI / 2;
            soft.position.set(x, 0.0006, z);
            parent.add(soft);
        }

        function addChromeHandle(parent, x, y, z, width, mat, vertical = false) {
            const g = new THREE.Group();
            g.position.set(x, y, z);
            const barLen = Math.max(0.095, Math.min(0.145, width));
            const standDepth = 0.019;
            const barRadius = 0.0044;

            const addEscutcheon = (ex, ey) => {
                const ringGeo = new THREE.CylinderGeometry(0.0062, 0.0068, 0.0022, 12);
                ringGeo.rotateX(Math.PI / 2);
                const ring = new THREE.Mesh(ringGeo, mat);
                ring.position.set(ex, ey, 0.0011);
                g.add(ring);
            };

            if (!vertical) {
                const bar = new THREE.Mesh(new RoundedBoxGeometry(barLen, barRadius * 2, barRadius * 2, 2, barRadius * 0.8), mat);
                bar.position.z = standDepth + barRadius;
                bar.castShadow = true;
                g.add(bar);

                const postGeo = new THREE.CylinderGeometry(0.0032, 0.0032, standDepth, 10);
                postGeo.rotateX(Math.PI / 2);
                [-barLen * 0.34, barLen * 0.34].forEach(px => {
                    const post = new THREE.Mesh(postGeo, mat);
                    post.position.set(px, 0, standDepth * 0.5);
                    post.castShadow = true;
                    g.add(post);
                    addEscutcheon(px, 0);
                });
            } else {
                const bar = new THREE.Mesh(new RoundedBoxGeometry(barRadius * 2, barLen, barRadius * 2, 2, barRadius * 0.8), mat);
                bar.position.z = standDepth + barRadius;
                bar.castShadow = true;
                g.add(bar);

                const postGeo = new THREE.CylinderGeometry(0.0032, 0.0032, standDepth, 10);
                postGeo.rotateX(Math.PI / 2);
                [-barLen * 0.34, barLen * 0.34].forEach(py => {
                    const post = new THREE.Mesh(postGeo, mat);
                    post.position.set(0, py, standDepth * 0.5);
                    post.castShadow = true;
                    g.add(post);
                    addEscutcheon(0, py);
                });
            }
            parent.add(g);
        }

        // Subtle concealed brushed-steel hinge pin hints inside door hinge gaps
        function addHingeHints(parent, hx, centerY, doorH, z, mat) {
            const offset = Math.min(doorH * 0.32, 0.11);
            [-offset, offset].forEach(dy => {
                const pin = new THREE.Mesh(new THREE.CylinderGeometry(0.0026, 0.0026, 0.018, 8), mat);
                pin.position.set(hx, centerY + dy, z);
                parent.add(pin);
            });
        }

        function addGlide(parent, x, z, h, mat) {
            const mesh = new THREE.Mesh(new THREE.CylinderGeometry(0.011, 0.010, h, 10), mat);
            mesh.position.set(x, h * 0.5, z);
            parent.add(mesh);
        }

        function addTaperedLeg(parent, x, z, h, mat, tiltX = 0, tiltZ = 0) {
            const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.010, h, 14), mat);
            leg.position.set(x, h * 0.5, z);
            leg.rotation.z = tiltX;
            leg.rotation.x = tiltZ;
            leg.castShadow = true;
            leg.receiveShadow = true;
            parent.add(leg);
            addFloorContactAO(parent, x, z, 0.04, 0.04, 0.50);
        }

        function addDrawerPedestal(parent, pedLeftX, dw, pedD, underTopY, glideH, mats) {
            const pedCenterX = pedLeftX + dw / 2;
            const sideH = underTopY - glideH;
            const bodyMeta = { id: 'body', group: 'body', label: ar ? 'الجسم والأرجل' : 'Frame & legs' };
            const backMeta = { id: 'back', group: 'back', label: ar ? 'الضهر' : 'Back panel' };
            const bodyEdge = mats.edge('body', 'body');

            addPanel(parent, pedLeftX + T / 2, glideH + sideH / 2, 0, T, sideH, pedD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            addPanel(parent, pedLeftX + dw - T / 2, glideH + sideH / 2, 0, T, sideH, pedD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);

            addGlide(parent, pedLeftX + T / 2, pedD / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, pedLeftX + T / 2, -pedD / 2 + 0.04, glideH, mats.glide);
            addGlide(parent, pedLeftX + dw - T / 2, pedD / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, pedLeftX + dw - T / 2, -pedD / 2 + 0.04, glideH, mats.glide);
            addFloorContactAO(parent, pedCenterX, 0, dw, pedD, 0.56);

            const kickH = 0.042;
            const innerW = dw - T * 2;
            const frontThick = T;
            const bodyBottomY = glideH + kickH;
            addPanel(parent, pedCenterX, bodyBottomY + T / 2, 0, innerW, T, pedD - 0.01, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            addPanel(parent, pedCenterX, glideH + kickH / 2, pedD / 2 - 0.032, innerW, kickH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            addPanel(parent, pedCenterX, bodyBottomY + (underTopY - bodyBottomY) / 2, -pedD / 2 + T_BCK / 2 + 0.004, innerW, underTopY - bodyBottomY, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta, 'horiz');

            const drawersBottomY = bodyBottomY + T;
            const drawersH = underTopY - drawersBottomY;
            const frontZ = pedD / 2 - frontThick / 2 - 0.002;
            addPanel(parent, pedCenterX, drawersBottomY + drawersH / 2, frontZ - frontThick / 2 - 0.008, innerW - 0.004, drawersH - 0.004, 0.008, mats.darkGap, 0.0005);

            const bodyHex = mats.hexOf('body', 'body');
            const allContrast = ['drawer_1', 'drawer_2', 'drawer_3'].every(dId => mats.hexOf(dId, 'drawers') !== bodyHex);
            const gap = allContrast ? 0.017 : 0.0045;
            const topGap = allContrast ? 0.015 : 0.0045;
            const bottomGap = 0.004;
            const drawerSpecs = [
                { id: 'drawer_3', ratio: 0.40, ar: 'الدرج السفلي', en: 'Bottom drawer' },
                { id: 'drawer_2', ratio: 0.32, ar: 'الدرج الأوسط', en: 'Middle drawer' },
                { id: 'drawer_1', ratio: 0.28, ar: 'الدرج العلوي', en: 'Top drawer' }
            ];
            const usableH = drawersH - topGap - bottomGap - gap * (drawerSpecs.length - 1);
            const frontW = innerW - 0.0055;
            let curY = drawersBottomY + bottomGap;

            drawerSpecs.forEach(ds => {
                const dh = usableH * ds.ratio;
                const cy = curY + dh / 2;
                const meta = { id: ds.id, group: 'drawers', label: ar ? ds.ar : ds.en };
                addPanel(parent, pedCenterX, cy, frontZ, frontW, dh, frontThick, mats.mat(ds.id, 'drawers', 'horiz'), BEVEL, meta, 'horiz', mats.edge(ds.id, 'drawers'));
                if (!allContrast) {
                    addChromeHandle(parent, pedCenterX, cy + dh * 0.03, frontZ + frontThick / 2, frontW * 0.38, mats.handle, false);
                }
                curY += dh + gap;
            });
        }

        function buildDesk(parent, W, D, topH, mats) {
            const glideH = 0.005;
            const underTopY = topH - T_TOP;
            const overhangX = 0.014, overhangZ = 0.012;
            const topMeta  = { id: 'top',  group: 'top',  label: ar ? 'سطح المكتب' : 'Desktop' };
            const bodyMeta = { id: 'body', group: 'body', label: ar ? 'الجسم والأرجل' : 'Frame & legs' };
            const backMeta = { id: 'back', group: 'back', label: ar ? 'الضهر' : 'Back panel' };
            const bodyEdge = mats.edge('body', 'body');

            addPanel(parent, 0, topH - T_TOP / 2, 0, W, T_TOP, D, mats.mat('top', 'top', 'horiz'), 0.0016, topMeta, 'horiz', mats.edge('top', 'top'));

            const baseD = D - overhangZ * 2;
            const usableBaseW = W - overhangX * 2;
            const dw = Math.min(0.42, Math.max(0.32, W * 0.30));
            const pedLeftX = usableBaseW / 2 - dw;
            addDrawerPedestal(parent, pedLeftX, dw, baseD, underTopY, glideH, mats);

            const shelfColW = Math.min(0.24, Math.max(0.18, W * 0.17));
            const colLeftX = -usableBaseW / 2;
            const colRightX = colLeftX + shelfColW;
            const colCenterX = (colLeftX + colRightX) / 2;
            const sideH = underTopY - glideH;

            if (usableBaseW - dw - shelfColW >= 0.42) {
                addPanel(parent, colRightX - T / 2, glideH + sideH / 2, 0, T, sideH, baseD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
                addPanel(parent, colCenterX - T / 2, glideH + sideH / 2, baseD / 2 - T / 2, shelfColW - T, sideH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
                addPanel(parent, colCenterX - T / 2, glideH + sideH / 2, -baseD / 2 + T / 2, shelfColW - T, sideH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);

                const shelfInnerD = baseD - T * 2;
                const shelfW = shelfColW - T;
                addPanel(parent, colCenterX - T / 2, glideH + T / 2, 0, shelfW, T, shelfInnerD, mats.mat('side_shelf_1', 'side_shelves', 'horiz'), BEVEL, {
                    id: 'side_shelf_1', group: 'side_shelves', label: ar ? 'رف جانبي سفلي' : 'Bottom side shelf'
                }, 'horiz', mats.edge('side_shelf_1', 'side_shelves'));
                for (let i = 1; i <= 2; i++) {
                    const sy = glideH + (sideH * i) / 3;
                    const sid = `side_shelf_${i + 1}`;
                    const lbl = i === 1 ? (ar ? 'رف جانبي أوسط' : 'Middle side shelf') : (ar ? 'رف جانبي علوي' : 'Top side shelf');
                    addPanel(parent, colCenterX - T / 2, sy, 0, shelfW, T, shelfInnerD, mats.mat(sid, 'side_shelves', 'horiz'), BEVEL, {
                        id: sid, group: 'side_shelves', label: lbl
                    }, 'horiz', mats.edge(sid, 'side_shelves'));
                }
                addGlide(parent, colLeftX + 0.03, baseD / 2 - 0.04, glideH, mats.glide);
                addGlide(parent, colLeftX + 0.03, -baseD / 2 + 0.04, glideH, mats.glide);
                addGlide(parent, colRightX - T / 2, baseD / 2 - 0.04, glideH, mats.glide);
                addGlide(parent, colRightX - T / 2, -baseD / 2 + 0.04, glideH, mats.glide);
                addFloorContactAO(parent, colCenterX, 0, shelfColW, baseD, 0.54);

                const kneeSpan = pedLeftX - colRightX;
                const kneeCenterX = (colRightX + pedLeftX) / 2;
                const modH = Math.max(0.24, sideH * 0.46);
                addPanel(parent, kneeCenterX, underTopY - modH / 2, -baseD / 2 + 0.05, kneeSpan, modH, T, mats.mat('back', 'back', 'horiz'), BEVEL, backMeta, 'horiz', mats.edge('back', 'back'));
            } else {
                const leftX = colLeftX + T / 2;
                addPanel(parent, leftX, glideH + sideH / 2, 0, T, sideH, baseD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
                addGlide(parent, leftX, baseD / 2 - 0.04, glideH, mats.glide);
                addGlide(parent, leftX, -baseD / 2 + 0.04, glideH, mats.glide);
                addFloorContactAO(parent, leftX, 0, 0.05, baseD, 0.52);

                const kneeSpan = pedLeftX - (leftX + T / 2);
                const kneeCenterX = (leftX + T / 2 + pedLeftX) / 2;
                if (kneeSpan > 0.05) {
                    const modH = Math.max(0.24, sideH * 0.46);
                    addPanel(parent, kneeCenterX, underTopY - modH / 2, -baseD / 2 + 0.05, kneeSpan, modH, T, mats.mat('back', 'back', 'horiz'), BEVEL, backMeta, 'horiz', mats.edge('back', 'back'));
                }
            }
        }

        function buildDeskWithShelves(parent, W, D, H, mats) {
            const deskH = 0.75;
            const glideH = 0.005;
            const underTopY = deskH - T_TOP;
            const sideH = underTopY - glideH;
            const baseD = D - 0.012;

            const topMeta       = { id: 'top',        group: 'top',        label: ar ? 'سطح المكتب' : 'Desktop' };
            const bodyMeta      = { id: 'body',       group: 'body',       label: ar ? 'جسم المكتب' : 'Desk frame' };
            const hutchBodyMeta = { id: 'hutch_body', group: 'hutch_body', label: ar ? 'إطار المكتبة' : 'Hutch frame' };
            const hutchDoorMeta = { id: 'hutch_door', group: 'hutch_door', label: ar ? 'الضلفة العلوية' : 'Upper door' };
            const backMeta      = { id: 'back',       group: 'back',       label: ar ? 'الضهر' : 'Back panel' };
            const bodyEdge = mats.edge('body', 'body');
            const hutchEdge = mats.edge('hutch_body', 'hutch_body');

            addPanel(parent, 0, deskH - T_TOP / 2, 0, W, T_TOP, D, mats.mat('top', 'top', 'horiz'), 0.0016, topMeta, 'horiz', mats.edge('top', 'top'));

            const dw = Math.min(0.42, Math.max(0.32, W * 0.30));
            const pedLeftX = W / 2 - 0.008 - dw;
            addDrawerPedestal(parent, pedLeftX, dw, baseD, underTopY, glideH, mats);

            const leftX = -W / 2 + 0.008 + T / 2;
            addPanel(parent, leftX, glideH + sideH / 2, 0, T, sideH, baseD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            addGlide(parent, leftX, baseD / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, leftX, -baseD / 2 + 0.04, glideH, mats.glide);
            addFloorContactAO(parent, leftX, 0, 0.05, baseD, 0.52);

            const kneeLeft = leftX + T / 2;
            const kneeSpan = pedLeftX - kneeLeft;
            const kneeCenterX = (kneeLeft + pedLeftX) / 2;
            if (kneeSpan > 0.05) {
                const modH = Math.max(0.24, sideH * 0.44);
                addPanel(parent, kneeCenterX, underTopY - modH / 2, -baseD / 2 + 0.055, kneeSpan, modH, T, mats.mat('back', 'back', 'horiz'), BEVEL, backMeta, 'horiz', mats.edge('back', 'back'));
                addPanel(parent, kneeCenterX, glideH + 0.14, -baseD / 2 + 0.14, kneeSpan, T, 0.16, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            }

            const upH = Math.max(0.55, H - deskH);
            const hutchD = Math.min(0.27, Math.max(0.20, D * 0.42));
            const hutchZ = -D / 2 + hutchD / 2 + 0.004;
            const baseY = deskH;
            const crownH = Math.min(0.075, upH * 0.10);

            addPanel(parent, -W / 2 + T / 2, baseY + upH / 2, hutchZ, T, upH, hutchD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta, 'vert', hutchEdge);
            addPanel(parent, W / 2 - T / 2, baseY + upH / 2, hutchZ, T, upH, hutchD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta, 'vert', hutchEdge);
            addPanel(parent, 0, baseY + upH - T / 2, hutchZ, W - T * 2, T, hutchD, mats.mat('hutch_body', 'hutch_body', 'horiz'), BEVEL, hutchBodyMeta, 'horiz', hutchEdge);
            addPanel(parent, 0, baseY + upH - crownH / 2, hutchZ + hutchD / 2 - T / 2, W - T * 2, crownH, T, mats.mat('hutch_body', 'hutch_body', 'horiz'), BEVEL, hutchBodyMeta, 'horiz', hutchEdge);
            addPanel(parent, 0, baseY + upH / 2, hutchZ - hutchD / 2 + T_BCK / 2 + 0.003, W - T * 1.4, upH - T * 1.2, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta, 'horiz');

            const innerW = W - T * 2;
            const innerTopY = baseY + upH - crownH;
            const innerH = innerTopY - baseY;
            const shelfD = hutchD - 0.014;
            const shelfZ = hutchZ + 0.003;

            const monitorBayH = Math.max(0.32, Math.min(0.50, innerH * 0.46));
            const upperFloorY = baseY + monitorBayH;
            const upperRowH = innerTopY - upperFloorY;

            const leftColW = Math.max(0.20, Math.min(0.34, innerW * 0.24));
            const rightCabW = Math.max(0.24, Math.min(0.42, innerW * 0.30));
            const midColW = innerW - leftColW - rightCabW - T * 2;

            const leftDivX = -innerW / 2 + leftColW + T / 2;
            const rightDivX = innerW / 2 - rightCabW - T / 2;

            addPanel(parent, leftDivX, baseY + innerH / 2, shelfZ, T, innerH, shelfD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta, 'vert', hutchEdge);

            let shelfCounter = 0;
            const leftCubbies = Math.max(3, Math.round(innerH / 0.24));
            const leftCenterX = -innerW / 2 + leftColW / 2;
            for (let i = 1; i < leftCubbies; i++) {
                const sy = baseY + (innerH * i) / leftCubbies;
                const sid = `hutch_shelf_${++shelfCounter}`;
                addPanel(parent, leftCenterX, sy, shelfZ, leftColW, T, shelfD, mats.mat(sid, 'hutch_shelves', 'horiz'), BEVEL, {
                    id: sid, group: 'hutch_shelves', label: ar ? `رف جانبي علوي ${i}` : `Left upper shelf ${i}`
                }, 'horiz', mats.edge(sid, 'hutch_shelves'));
            }

            const rightSpanW = innerW - leftColW - T;
            const rightSpanCenterX = leftDivX + T / 2 + rightSpanW / 2;
            const mainShelfId = `hutch_shelf_${++shelfCounter}`;
            addPanel(parent, rightSpanCenterX, upperFloorY, shelfZ, rightSpanW, T, shelfD, mats.mat(mainShelfId, 'hutch_shelves', 'horiz'), BEVEL, {
                id: mainShelfId, group: 'hutch_shelves', label: ar ? 'الرف الرئيسي العلوي' : 'Main upper shelf'
            }, 'horiz', mats.edge(mainShelfId, 'hutch_shelves'));

            addPanel(parent, rightDivX, upperFloorY + upperRowH / 2, shelfZ, T, upperRowH, shelfD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta, 'vert', hutchEdge);

            if (midColW > 0.14) {
                const midCenterX = (leftDivX + T / 2 + rightDivX - T / 2) / 2;
                const midShelves = upperRowH >= 0.44 ? 2 : 1;
                for (let s = 1; s <= midShelves; s++) {
                    const sy = upperFloorY + (upperRowH * s) / (midShelves + 1);
                    const sid = `hutch_shelf_${++shelfCounter}`;
                    addPanel(parent, midCenterX, sy, shelfZ, midColW, T, shelfD, mats.mat(sid, 'hutch_shelves', 'horiz'), BEVEL, {
                        id: sid, group: 'hutch_shelves', label: ar ? `رف أوسط ${s}` : `Center shelf ${s}`
                    }, 'horiz', mats.edge(sid, 'hutch_shelves'));
                }
            }

            const cabCenterX = rightDivX + T / 2 + rightCabW / 2;
            const doorH = upperRowH - T * 0.5 - 0.008;
            const doorW = rightCabW - 0.007;
            const doorZ = hutchZ + hutchD / 2 - T / 2 - 0.002;
            const doorContrasts = mats.hexOf('hutch_door', 'hutch_door') !== mats.hexOf('hutch_body', 'hutch_body');
            addPanel(parent, cabCenterX, upperFloorY + upperRowH / 2, doorZ - T / 2 - 0.006, doorW - 0.005, doorH - 0.005, 0.006, mats.darkGap, 0.0005);
            addPanel(parent, cabCenterX, upperFloorY + upperRowH / 2, doorZ, doorW, doorH, T, mats.mat('hutch_door', 'hutch_door', 'horiz'), BEVEL, hutchDoorMeta, 'horiz', mats.edge('hutch_door', 'hutch_door'));
            addHingeHints(parent, cabCenterX + doorW / 2 + 0.002, upperFloorY + upperRowH / 2, doorH, doorZ - 0.002, mats.hinge);
            if (!doorContrasts) {
                addChromeHandle(parent, cabCenterX - doorW / 2 + 0.032, upperFloorY + upperRowH / 2, doorZ + T / 2, Math.min(0.11, doorH * 0.35), mats.handle, true);
            }
        }

        function buildBookcase(parent, W, D, H, mats) {
            const glideH = 0.005;
            const kickH = 0.052;
            const sideH = H - glideH;
            const baseY = glideH + kickH;

            const bodyMeta = { id: 'body',     group: 'body',     label: ar ? 'الإطار الخارجي' : 'Outer frame' };
            const divMeta  = { id: 'dividers', group: 'dividers', label: ar ? 'القواطع الرأسية' : 'Dividers' };
            const backMeta = { id: 'back',     group: 'back',     label: ar ? 'الضهر' : 'Back panel' };
            const bodyEdge = mats.edge('body', 'body');

            addPanel(parent, -W / 2 + T / 2, glideH + sideH / 2, 0, T, sideH, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            addPanel(parent, W / 2 - T / 2, glideH + sideH / 2, 0, T, sideH, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            addGlide(parent, -W / 2 + T / 2, D / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, W / 2 - T / 2, D / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, -W / 2 + T / 2, -D / 2 + 0.04, glideH, mats.glide);
            addGlide(parent, W / 2 - T / 2, -D / 2 + 0.04, glideH, mats.glide);
            addFloorContactAO(parent, 0, 0, W, D, 0.56);

            const innerW = W - T * 2;
            addPanel(parent, 0, H - T / 2, 0, innerW, T, D, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            addPanel(parent, 0, baseY + T / 2, 0, innerW, T, D, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            addPanel(parent, 0, glideH + kickH / 2, D / 2 - 0.025, innerW, kickH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            addPanel(parent, 0, baseY + (H - baseY) / 2, -D / 2 + T_BCK / 2 + 0.005, innerW, H - baseY - T, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta, 'horiz');

            const innerH = H - baseY - T * 2;
            const shelfD = D - 0.014;
            const shelfZ = 0.002;
            const cols = Math.max(1, Math.round(W / 0.65));
            const rows = Math.max(2, Math.round(innerH / 0.34));

            for (let c = 1; c < cols; c++) {
                const x = -innerW / 2 + (innerW * c) / cols;
                addPanel(parent, x, baseY + T + innerH / 2, shelfZ, T, innerH, shelfD, mats.mat('dividers', 'dividers', 'vert'), BEVEL, divMeta, 'vert', mats.edge('dividers', 'dividers'));
            }

            const colW = (innerW - T * (cols - 1)) / cols;
            for (let r = 1; r < rows; r++) {
                const y = baseY + T + (innerH * r) / rows;
                for (let c = 0; c < cols; c++) {
                    const cx = -innerW / 2 + colW / 2 + c * (colW + T);
                    const sid = `case_shelf_${r}_${c + 1}`;
                    const lbl = cols > 1 ? (ar ? `رف صف ${r} - عمود ${c + 1}` : `Shelf R${r} C${c + 1}`) : (ar ? `رف ${r}` : `Shelf ${r}`);
                    addPanel(parent, cx, y, shelfZ, colW, T, shelfD, mats.mat(sid, 'shelves', 'horiz'), BEVEL, { id: sid, group: 'shelves', label: lbl }, 'horiz', mats.edge(sid, 'shelves'));
                }
            }
        }

        function buildTvUnit(parent, W, D, H, mats) {
            const legH = Math.min(0.13, Math.max(0.08, H * 0.27));
            const bodyH = H - legH;
            const bodyY = legH + bodyH / 2;

            const topMeta  = { id: 'top',  group: 'top',  label: ar ? 'السطح العلوي' : 'Top surface' };
            const bodyMeta = { id: 'body', group: 'body', label: ar ? 'جسم الوحدة' : 'Cabinet body' };
            const backMeta = { id: 'back', group: 'back', label: ar ? 'الضهر' : 'Back panel' };
            const bodyEdge = mats.edge('body', 'body');

            const legInsetX = Math.min(0.11, W * 0.10);
            const legInsetZ = Math.min(0.065, D * 0.18);
            const legXs = W >= 1.75 ? [-W / 2 + legInsetX, 0, W / 2 - legInsetX] : [-W / 2 + legInsetX, W / 2 - legInsetX];
            legXs.forEach((lx, idx) => {
                const tiltX = lx < -0.05 ? -0.07 : lx > 0.05 ? 0.07 : 0;
                addTaperedLeg(parent, lx, D / 2 - legInsetZ, legH, mats.metal, tiltX, 0.04);
                addTaperedLeg(parent, lx, -D / 2 + legInsetZ, legH, mats.metal, tiltX, -0.04);
                if (idx === 0) addPanel(parent, 0, legH - 0.007, 0, W - legInsetX * 1.7, 0.012, D - legInsetZ * 1.8, mats.darkGap, 0.001);
            });

            const carcassD = D - T;
            const carcassZ = -T / 2;
            addPanel(parent, 0, legH + bodyH - T_TOP / 2, 0, W, T_TOP, D, mats.mat('top', 'top', 'horiz'), 0.0016, topMeta, 'horiz', mats.edge('top', 'top'));
            addPanel(parent, 0, legH + T / 2, 0, W, T, D, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta, 'horiz', bodyEdge);
            addPanel(parent, -W / 2 + T / 2, bodyY, 0, T, bodyH - T_TOP - T, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            addPanel(parent, W / 2 - T / 2, bodyY, 0, T, bodyH - T_TOP - T, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            addPanel(parent, 0, bodyY, -D / 2 + T_BCK / 2 + 0.005, W - T * 1.4, bodyH - T * 1.6, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta, 'horiz');

            const innerW = W - T * 2;
            const innerH = bodyH - T_TOP - T;
            const innerCenterY = legH + T + innerH / 2;
            const cols = Math.max(2, Math.min(4, Math.round(W / 0.56)));
            const colW = (innerW - T * (cols - 1)) / cols;

            for (let c = 1; c < cols; c++) {
                const x = -innerW / 2 + colW * c + T * (c - 0.5);
                addPanel(parent, x, innerCenterY, carcassZ, T, innerH, carcassD - 0.008, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta, 'vert', bodyEdge);
            }

            const bodyHex = mats.hexOf('body', 'body');
            let tvShelfIdx = 0;

            for (let c = 0; c < cols; c++) {
                const cx = -innerW / 2 + colW / 2 + c * (colW + T);
                const isDoorBay = (cols >= 3 && (c === 0 || c === cols - 1)) || (cols === 2 && c === 0);

                if (isDoorBay) {
                    const doorId = c === 0 ? 'tv_door_left' : 'tv_door_right';
                    const doorLabel = c === 0 ? (ar ? 'الضلفة اليسار' : 'Left door') : (ar ? 'الضلفة اليمين' : 'Right door');
                    const doorContrasts = mats.hexOf(doorId, 'doors') !== bodyHex;
                    addPanel(parent, cx, innerCenterY, D / 2 - T - 0.006, colW - 0.004, innerH - 0.004, 0.007, mats.darkGap, 0.0005);
                    const doorGap = doorContrasts ? 0.007 : 0.0045;
                    const doorW = colW - doorGap * 2;
                    const doorH = innerH - doorGap * 2;
                    const doorZ = D / 2 - T / 2 - 0.002;
                    addPanel(parent, cx, innerCenterY, doorZ, doorW, doorH, T, mats.mat(doorId, 'doors', 'horiz'), BEVEL, {
                        id: doorId, group: 'doors', label: doorLabel
                    }, 'horiz', mats.edge(doorId, 'doors'));
                    const hingeSide = c === 0 ? -1 : 1;
                    addHingeHints(parent, cx + hingeSide * (doorW / 2 + 0.002), innerCenterY, doorH, doorZ - 0.002, mats.hinge);
                    if (!doorContrasts) {
                        const handleSide = c === 0 ? 1 : -1;
                        const hx = cx + handleSide * (doorW / 2 - 0.034);
                        addChromeHandle(parent, hx, innerCenterY, doorZ + T / 2, Math.min(0.13, doorH * 0.40), mats.handle, true);
                    }
                } else {
                    if (innerH >= 0.22) {
                        const shelves = innerH >= 0.46 ? 2 : 1;
                        for (let s = 1; s <= shelves; s++) {
                            const sy = legH + T + (innerH * s) / (shelves + 1);
                            const sid = `tv_shelf_${++tvShelfIdx}`;
                            addPanel(parent, cx, sy, carcassZ + 0.004, colW - 0.002, T, carcassD - 0.012, mats.mat(sid, 'shelves', 'horiz'), BEVEL, {
                                id: sid, group: 'shelves', label: ar ? `رف مفتوح ${tvShelfIdx}` : `Open shelf ${tvShelfIdx}`
                            }, 'horiz', mats.edge(sid, 'shelves'));
                        }
                    }
                    const portGeo = new THREE.CylinderGeometry(0.022, 0.022, 0.012, 16);
                    portGeo.rotateX(Math.PI / 2);
                    const port = new THREE.Mesh(portGeo, mats.darkGap);
                    port.position.set(cx, innerCenterY + innerH * 0.14, -D / 2 + 0.012);
                    parent.add(port);
                }
            }
        }

        // Optional Modern Office Chair Scale Reference (OFF by default on mobile!)
        let showChair = !isMobile;
        const chairMats = {
            shell: new THREE.MeshPhysicalMaterial({ color: 0xcfd2cc, roughness: 0.55, metalness: 0.0, clearcoat: 0.18, clearcoatRoughness: 0.42 }),
            fabric: new THREE.MeshStandardMaterial({ color: 0x5d646b, roughness: 0.90, metalness: 0.0 })
        };

        function buildScaleChair(kind, W, D) {
            disposeGroup(chairGroup);
            if (!showChair) return;

            const g = new THREE.Group();
            const seatY = 0.46; // True ergonomic 46 cm office chair seat height

            // 5-star swivel base with casters & floor contact AO
            const hub = new THREE.Mesh(new THREE.CylinderGeometry(0.030, 0.034, 0.045, 16), blackMetalMat);
            hub.position.y = 0.075; hub.castShadow = true;
            g.add(hub);
            const piston = new THREE.Mesh(new THREE.CylinderGeometry(0.020, 0.024, seatY - 0.10, 14), chromeHandleMat);
            piston.position.y = 0.075 + (seatY - 0.10) / 2; piston.castShadow = true;
            g.add(piston);

            for (let i = 0; i < 5; i++) {
                const ang = (i * Math.PI * 2) / 5;
                const armLen = 0.27;
                const arm = new THREE.Mesh(new RoundedBoxGeometry(0.024, 0.020, armLen, 1, 0.005), blackMetalMat);
                arm.position.set(Math.sin(ang) * armLen * 0.5, 0.068, Math.cos(ang) * armLen * 0.5);
                arm.rotation.y = ang;
                arm.castShadow = true;
                g.add(arm);

                const caster = new THREE.Mesh(new THREE.CylinderGeometry(0.023, 0.023, 0.026, 12), glideMat);
                caster.rotation.z = Math.PI / 2;
                caster.position.set(Math.sin(ang) * (armLen - 0.015), 0.024, Math.cos(ang) * (armLen - 0.015));
                caster.castShadow = true;
                g.add(caster);
            }

            // Molded ergonomic seat pan + upholstered cushion (45 × 43 cm)
            const seatPan = new THREE.Mesh(new RoundedBoxGeometry(0.45, 0.028, 0.43, 2, 0.012), chairMats.shell);
            seatPan.position.set(0, seatY, 0); seatPan.castShadow = true; seatPan.receiveShadow = true;
            g.add(seatPan);
            const cushion = new THREE.Mesh(new RoundedBoxGeometry(0.42, 0.032, 0.40, 2, 0.014), chairMats.fabric);
            cushion.position.set(0, seatY + 0.024, 0.005); cushion.castShadow = true; cushion.receiveShadow = true;
            g.add(cushion);

            // Curved backrest (reaches ~84 cm total height) + spine bracket
            const spine = new THREE.Mesh(new RoundedBoxGeometry(0.065, 0.24, 0.018, 1, 0.004), blackMetalMat);
            spine.position.set(0, seatY + 0.11, -0.205); spine.rotation.x = -0.14; spine.castShadow = true;
            g.add(spine);
            const backShell = new THREE.Mesh(new RoundedBoxGeometry(0.42, 0.34, 0.034, 2, 0.014), chairMats.shell);
            backShell.position.set(0, seatY + 0.22, -0.20); backShell.rotation.x = -0.12; backShell.castShadow = true; backShell.receiveShadow = true;
            g.add(backShell);
            const backPad = new THREE.Mesh(new RoundedBoxGeometry(0.38, 0.29, 0.022, 2, 0.010), chairMats.fabric);
            backPad.position.set(0, seatY + 0.22, -0.184); backPad.rotation.x = -0.12; backPad.castShadow = true;
            g.add(backPad);

            // Slim sculpted armrests
            [-0.235, 0.235].forEach(ax => {
                const post = new THREE.Mesh(new RoundedBoxGeometry(0.018, 0.19, 0.024, 1, 0.004), blackMetalMat);
                post.position.set(ax, seatY + 0.095, -0.02); post.castShadow = true;
                g.add(post);
                const rest = new THREE.Mesh(new RoundedBoxGeometry(0.042, 0.016, 0.24, 2, 0.006), blackMetalMat);
                rest.position.set(ax, seatY + 0.19, 0.01); rest.castShadow = true;
                g.add(rest);
            });

            // Position naturally relative to each furniture type without obstructing drawers or side shelves
            let cx, cz, ry;
            if (kind === 'desk' || kind === 'shelf') {
                // Placed cleanly to the left-front beside the desk knee space so all 3 drawers & side shelves stay clearly visible
                cx = -W / 2 - 0.36;
                cz = D / 2 + 0.04;
                ry = 0.42;
            } else {
                cx = -W / 2 - 0.42;
                cz = 0.08;
                ry = 0.32;
            }
            g.position.set(cx, 0, cz);
            g.rotation.y = ry;
            chairGroup.add(g);
            addFloorContactAO(chairGroup, cx, cz, 0.54, 0.54, 0.40);
        }

        // Props
        let showProps = true;
        const propMats = {
            aluminum: new THREE.MeshPhysicalMaterial({ color: 0x8c929a, roughness: 0.26, metalness: 0.88, clearcoat: 0.2 }),
            screenGlass: new THREE.MeshPhysicalMaterial({ color: 0x0b0e14, roughness: 0.06, metalness: 0.15, clearcoat: 0.95, clearcoatRoughness: 0.05 }),
            keys: new THREE.MeshStandardMaterial({ color: 0x1a1d22, roughness: 0.65, metalness: 0.1 }),
            ceramicWhite: new THREE.MeshPhysicalMaterial({ color: 0xf4f2ec, roughness: 0.22, clearcoat: 0.72, clearcoatRoughness: 0.14 }),
            ceramicSage: new THREE.MeshPhysicalMaterial({ color: 0x5c6e5c, roughness: 0.42, clearcoat: 0.22 }),
            coffee: new THREE.MeshPhysicalMaterial({ color: 0x2b170b, roughness: 0.08, clearcoat: 0.9 }),
            cork: new THREE.MeshStandardMaterial({ color: 0xb68d5c, roughness: 0.88 }),
            book1: new THREE.MeshStandardMaterial({ color: 0x25374a, roughness: 0.72 }),
            book2: new THREE.MeshStandardMaterial({ color: 0xd9d2c5, roughness: 0.78 }),
            book3: new THREE.MeshStandardMaterial({ color: 0x7b4c36, roughness: 0.74 }),
            soil: new THREE.MeshStandardMaterial({ color: 0x2c221b, roughness: 0.95 }),
            leaf: new THREE.MeshPhysicalMaterial({ color: 0x3b633c, roughness: 0.46, clearcoat: 0.25, side: THREE.DoubleSide })
        };

        const screenCanvas = document.createElement('canvas');
        screenCanvas.width = 256; screenCanvas.height = 160;
        const scCtx = screenCanvas.getContext('2d');
        const scGrad = scCtx.createLinearGradient(0, 0, 256, 160);
        scGrad.addColorStop(0, '#0e1b2a');
        scGrad.addColorStop(0.55, '#19354d');
        scGrad.addColorStop(1, '#0c1622');
        scCtx.fillStyle = scGrad;
        scCtx.fillRect(0, 0, 256, 160);
        const orb = scCtx.createRadialGradient(178, 64, 8, 178, 64, 72);
        orb.addColorStop(0, 'rgba(222, 178, 114, 0.34)');
        orb.addColorStop(1, 'rgba(222, 178, 114, 0)');
        scCtx.fillStyle = orb;
        scCtx.fillRect(0, 0, 256, 160);
        const screenTex = new THREE.CanvasTexture(screenCanvas);
        screenTex.colorSpace = THREE.SRGBColorSpace;
        const laptopDisplayMat = new THREE.MeshPhysicalMaterial({
            map: screenTex, emissiveMap: screenTex, emissive: new THREE.Color(0xffffff),
            emissiveIntensity: 0.42, roughness: 0.08, clearcoat: 0.95, clearcoatRoughness: 0.06
        });

        function addLaptopProp(parent, x, y, z, rotY = 0.06) {
            const g = new THREE.Group();
            g.position.set(x, y, z);
            g.rotation.y = rotY;
            const lw = 0.33, ld = 0.225, baseH = 0.009;
            const base = new THREE.Mesh(new RoundedBoxGeometry(lw, baseH, ld, 2, 0.0025), propMats.aluminum);
            base.position.y = baseH / 2 + 0.001;
            base.castShadow = true; base.receiveShadow = true;
            g.add(base);
            const kb = new THREE.Mesh(new THREE.BoxGeometry(lw * 0.82, 0.002, ld * 0.46), propMats.keys);
            kb.position.set(0, baseH + 0.0012, -ld * 0.14);
            g.add(kb);
            const pad = new THREE.Mesh(new THREE.BoxGeometry(lw * 0.30, 0.0012, ld * 0.26), propMats.aluminum);
            pad.position.set(0, baseH + 0.0012, ld * 0.27);
            g.add(pad);

            const lidPivot = new THREE.Group();
            lidPivot.position.set(0, baseH + 0.002, -ld / 2 + 0.004);
            lidPivot.rotation.x = -0.32;
            const lidH = 0.215;
            const lidShell = new THREE.Mesh(new RoundedBoxGeometry(lw, lidH, 0.005, 2, 0.002), propMats.aluminum);
            lidShell.position.set(0, lidH / 2, 0);
            lidShell.castShadow = true;
            lidPivot.add(lidShell);
            const bezel = new THREE.Mesh(new THREE.PlaneGeometry(lw - 0.008, lidH - 0.008), propMats.screenGlass);
            bezel.position.set(0, lidH / 2, 0.0028);
            lidPivot.add(bezel);
            const disp = new THREE.Mesh(new THREE.PlaneGeometry(lw - 0.022, lidH - 0.026), laptopDisplayMat);
            disp.position.set(0, lidH / 2 + 0.003, 0.0032);
            lidPivot.add(disp);
            g.add(lidPivot);
            parent.add(g);
        }

        function addCoffeeMugProp(parent, x, y, z) {
            const g = new THREE.Group();
            g.position.set(x, y, z);
            const coaster = new THREE.Mesh(new THREE.CylinderGeometry(0.044, 0.044, 0.004, 20), propMats.cork);
            coaster.position.y = 0.002; coaster.castShadow = true; coaster.receiveShadow = true;
            g.add(coaster);
            const body = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.033, 0.088, 20), propMats.ceramicWhite);
            body.position.y = 0.048; body.castShadow = true; body.receiveShadow = true;
            g.add(body);
            const liquid = new THREE.Mesh(new THREE.CylinderGeometry(0.032, 0.032, 0.004, 16), propMats.coffee);
            liquid.position.y = 0.084;
            g.add(liquid);
            const handle = new THREE.Mesh(new THREE.TorusGeometry(0.022, 0.0045, 8, 16, Math.PI), propMats.ceramicWhite);
            handle.rotation.z = -Math.PI / 2; handle.position.set(0.034, 0.050, 0); handle.castShadow = true;
            g.add(handle);
            parent.add(g);
        }

        function addBookStackProp(parent, x, y, z, standing = true, maxH = 0.21) {
            const g = new THREE.Group();
            g.position.set(x, y, z);
            const books = [
                { w: 0.024, h: Math.min(0.20, maxH * 0.92), d: 0.145, mat: propMats.book1 },
                { w: 0.020, h: Math.min(0.18, maxH * 0.84), d: 0.140, mat: propMats.book2 },
                { w: 0.026, h: Math.min(0.21, maxH * 0.96), d: 0.148, mat: propMats.book3 }
            ];
            if (standing) {
                let cx = 0;
                books.forEach((b, idx) => {
                    const cover = new THREE.Mesh(new RoundedBoxGeometry(b.w, b.h, b.d, 1, 0.0015), b.mat);
                    cover.position.set(cx + b.w / 2, b.h / 2, 0);
                    if (idx === 2) { cover.rotation.z = -0.10; cover.position.x += 0.012; }
                    cover.castShadow = true; cover.receiveShadow = true;
                    g.add(cover);
                    cx += b.w + 0.002;
                });
            } else {
                let cy = 0;
                books.slice(0, 2).forEach((b, idx) => {
                    const cover = new THREE.Mesh(new RoundedBoxGeometry(b.h, b.w, b.d, 1, 0.0015), b.mat);
                    cover.position.set(0, cy + b.w / 2, 0);
                    cover.rotation.y = idx === 1 ? 0.09 : -0.04;
                    cover.castShadow = true; cover.receiveShadow = true;
                    g.add(cover);
                    cy += b.w + 0.001;
                });
            }
            parent.add(g);
        }

        function addMiniPlantProp(parent, x, y, z) {
            const g = new THREE.Group();
            g.position.set(x, y, z);
            const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.038, 0.088, 18), propMats.ceramicSage);
            pot.position.y = 0.044; pot.castShadow = true; pot.receiveShadow = true;
            g.add(pot);
            const soil = new THREE.Mesh(new THREE.CylinderGeometry(0.044, 0.044, 0.008, 14), propMats.soil);
            soil.position.y = 0.084;
            g.add(soil);
            [
                { h: 0.13, w: 0.024, rx: 0.10, rz: 0.06, ry: 0.2, x: 0.00, z: 0.00 },
                { h: 0.11, w: 0.022, rx: -0.16, rz: -0.12, ry: 1.4, x: -0.014, z: 0.01 },
                { h: 0.10, w: 0.020, rx: 0.18, rz: -0.18, ry: 2.6, x: 0.015, z: -0.01 },
                { h: 0.085, w: 0.018, rx: -0.22, rz: 0.16, ry: 4.1, x: -0.01, z: -0.014 },
                { h: 0.095, w: 0.019, rx: 0.14, rz: 0.22, ry: 5.2, x: 0.014, z: 0.012 }
            ].forEach(lf => {
                const blade = new THREE.Mesh(new THREE.ConeGeometry(lf.w * 0.5, lf.h, 5), propMats.leaf);
                blade.scale.set(1, 1, 0.26);
                blade.position.set(lf.x, 0.082 + lf.h * 0.45, lf.z);
                blade.rotation.set(lf.rx, lf.ry, lf.rz);
                blade.castShadow = true;
                g.add(blade);
            });
            parent.add(g);
        }

        function addModernTvProp(parent, W, D, topY) {
            const tvW = Math.min(W * 0.72, 1.24);
            const tvH = tvW * 0.5625;
            const standH = 0.068;
            const g = new THREE.Group();
            g.position.set(0, topY, -D * 0.06);
            [-tvW * 0.34, tvW * 0.34].forEach(lx => {
                const foot = new THREE.Mesh(new RoundedBoxGeometry(0.014, 0.008, 0.17, 1, 0.002), blackMetalMat);
                foot.position.set(lx, 0.004, 0.01); foot.castShadow = true;
                g.add(foot);
                const neck = new THREE.Mesh(new THREE.BoxGeometry(0.014, standH, 0.014), blackMetalMat);
                neck.position.set(lx, standH / 2, -0.01); neck.castShadow = true;
                g.add(neck);
            });
            const frame = new THREE.Mesh(new RoundedBoxGeometry(tvW, tvH, 0.018, 2, 0.003), blackMetalMat);
            frame.position.set(0, standH + tvH / 2, -0.012); frame.castShadow = true;
            g.add(frame);
            const screen = new THREE.Mesh(new THREE.PlaneGeometry(tvW - 0.014, tvH - 0.014), propMats.screenGlass);
            screen.position.set(0, standH + tvH / 2, -0.002);
            g.add(screen);
            parent.add(g);
        }

        function buildProps(kind, W, D, H) {
            disposeGroup(propsGroup);
            if (!showProps) return;
            if (kind === 'desk') {
                addLaptopProp(propsGroup, -W * 0.08, H, 0.02, 0.05);
                addCoffeeMugProp(propsGroup, W * 0.26, H, 0.08);
                if (W >= 1.15) addBookStackProp(propsGroup, -W * 0.34, H, -D * 0.14, false);
            } else if (kind === 'shelf') {
                const deskH = 0.75;
                const hutchD = Math.min(0.27, Math.max(0.20, D * 0.42));
                const workZ = (D / 2 + (-D / 2 + hutchD)) / 2 + 0.02;
                addLaptopProp(propsGroup, -W * 0.04, deskH, Math.min(D / 2 - 0.14, workZ), 0.04);
                addCoffeeMugProp(propsGroup, W * 0.28, deskH, D / 2 - 0.12);
                const upH = Math.max(0.55, H - deskH);
                const crownH = Math.min(0.075, upH * 0.10);
                const innerH = upH - crownH;
                const monitorBayH = Math.max(0.32, Math.min(0.50, innerH * 0.46));
                const upperFloorY = deskH + monitorBayH + T / 2;
                const hutchZ = -D / 2 + hutchD / 2 + 0.01;
                const upperRowH = innerH - monitorBayH;
                const midShelves = upperRowH >= 0.44 ? 2 : 1;
                const shelfGap = upperRowH / (midShelves + 1) - T;
                addBookStackProp(propsGroup, -W * 0.08, upperFloorY, hutchZ, true, Math.max(0.11, shelfGap * 0.82));
                addMiniPlantProp(propsGroup, -W * 0.37, deskH + 0.002, hutchZ + 0.01);
            } else if (kind === 'case') {
                const kickH = 0.057;
                const innerH = H - kickH - T * 2;
                const rows = Math.max(2, Math.round(innerH / 0.34));
                const shelf1Y = kickH + T + (innerH * 1) / rows + T / 2;
                const shelf2Y = kickH + T + (innerH * Math.min(2, rows - 1)) / rows + T / 2;
                addBookStackProp(propsGroup, -W * 0.22, shelf1Y, 0.01, true);
                addMiniPlantProp(propsGroup, W * 0.18, shelf2Y, 0.01);
            } else if (kind === 'tv') {
                addModernTvProp(propsGroup, W, D, H);
                if (W >= 1.55) addMiniPlantProp(propsGroup, -W * 0.41, H, 0.02);
            }
        }

        // Dimensions
        let showDimensions = true;
        const dimAnchors = { w: new THREE.Vector3(), d: new THREE.Vector3(), h: new THREE.Vector3() };
        const dimLabels = {};
        const labelLayer = document.createElement('div');
        labelLayer.className = 'nb-dim-layer';
        ['w', 'd', 'h'].forEach(key => {
            const el = document.createElement('span');
            el.className = 'nb-dim-pill';
            el.dir = ar ? 'rtl' : 'ltr';
            labelLayer.appendChild(el);
            dimLabels[key] = el;
        });
        stage.appendChild(labelLayer);

        const dimLineMat = new THREE.LineBasicMaterial({ color: 0x456b3a, transparent: true, opacity: 0.85 });
        function addDimSegment(pts) {
            dimGroup.add(new THREE.LineSegments(new THREE.BufferGeometry().setFromPoints(pts), dimLineMat));
        }

        function buildDimensionLines(W, D, H) {
            disposeGroup(dimGroup);
            const pad = 0.14, tick = 0.028, yFloor = 0.004;
            const wz = D / 2 + pad;
            addDimSegment([
                new THREE.Vector3(-W / 2, yFloor, wz), new THREE.Vector3(W / 2, yFloor, wz),
                new THREE.Vector3(-W / 2, yFloor, wz - tick), new THREE.Vector3(-W / 2, yFloor, wz + tick),
                new THREE.Vector3(W / 2, yFloor, wz - tick), new THREE.Vector3(W / 2, yFloor, wz + tick)
            ]);
            dimAnchors.w.set(0, yFloor, wz + 0.045);

            const dx = W / 2 + pad;
            addDimSegment([
                new THREE.Vector3(dx, yFloor, -D / 2), new THREE.Vector3(dx, yFloor, D / 2),
                new THREE.Vector3(dx - tick, yFloor, -D / 2), new THREE.Vector3(dx + tick, yFloor, -D / 2),
                new THREE.Vector3(dx - tick, yFloor, D / 2), new THREE.Vector3(dx + tick, yFloor, D / 2)
            ]);
            dimAnchors.d.set(dx + 0.055, yFloor, 0);

            const hx = -W / 2 - pad, hz = -D / 2;
            addDimSegment([
                new THREE.Vector3(hx, 0, hz), new THREE.Vector3(hx, H, hz),
                new THREE.Vector3(hx - tick, 0, hz), new THREE.Vector3(hx + tick, 0, hz),
                new THREE.Vector3(hx - tick, H, hz), new THREE.Vector3(hx + tick, H, hz)
            ]);
            dimAnchors.h.set(hx - 0.045, H / 2, hz);

            dimGroup.visible = showDimensions;
            labelLayer.style.display = showDimensions ? '' : 'none';
        }

        const projVec = new THREE.Vector3();
        function updateDimBadges() {
            if (!showDimensions) return;
            const cw = stage.clientWidth, ch = stage.clientHeight;
            if (!cw || !ch) return;
            ['w', 'd', 'h'].forEach(k => {
                projVec.copy(dimAnchors[k]).project(camera);
                const el = dimLabels[k];
                if (projVec.z > 1) { el.style.opacity = '0'; return; }
                const x = (projVec.x * 0.5 + 0.5) * cw;
                const y = (-projVec.y * 0.5 + 0.5) * ch;
                const clampedX = Math.max(36, Math.min(cw - 36, x));
                const clampedY = Math.max(20, Math.min(ch - 20, y));
                el.style.opacity = '1';
                el.style.transform = `translate3d(${clampedX.toFixed(1)}px, ${clampedY.toFixed(1)}px, 0) translate(-50%, -50%)`;
            });
        }

        // Camera & Toolbar
        let activePreset = 'iso';
        let currentRadius = 2.6;
        let zoomFactor = 1.0;
        let camTween = null;
        let currentCenterY = 0.4;

        const PRESETS = {
            iso:   { az: -0.48, pol: 1.24 },
            front: { az: 0.0,   pol: 1.44 },
            side:  { az: -1.36, pol: 1.36 },
            top:   { az: -0.32, pol: 0.40 }
        };

        function computeFitDistance(W, D, H) {
            const radius = Math.sqrt(W * W + D * D + H * H) * 0.5;
            const fovRad = THREE.MathUtils.degToRad(camera.fov);
            const aspect = Math.max(0.7, camera.aspect || 1.25);
            const hFov = 2 * Math.atan(Math.tan(fovRad / 2) * aspect);
            return (radius / Math.sin(Math.min(fovRad, hFov) / 2)) * 1.24;
        }

        function moveCameraTo(az, pol, dist, targetY, instant = false) {
            const endTarget = new THREE.Vector3(0, targetY, 0);
            const endPos = new THREE.Vector3(
                dist * Math.sin(pol) * Math.sin(az),
                targetY + dist * Math.cos(pol),
                dist * Math.sin(pol) * Math.cos(az)
            );
            if (instant) {
                camTween = null;
                controls.target.copy(endTarget);
                camera.position.copy(endPos);
                controls.update();
                requestRender();
                return;
            }
            camTween = {
                startTime: performance.now(), duration: 400,
                fromPos: camera.position.clone(), toPos: endPos,
                fromTarget: controls.target.clone(), toTarget: endTarget
            };
            requestRender();
        }

        function framePiece(W, D, H, instant = false) {
            currentCenterY = H * 0.48;
            currentRadius = computeFitDistance(W, D, H);
            const p = PRESETS[activePreset] || PRESETS.iso;
            moveCameraTo(p.az, p.pol, currentRadius * zoomFactor, currentCenterY, instant);
        }

        function applyZoom(delta) {
            zoomFactor = Math.max(0.62, Math.min(1.55, zoomFactor * delta));
            const offset = camera.position.clone().sub(controls.target);
            const sph = new THREE.Spherical().setFromVector3(offset);
            sph.radius = currentRadius * zoomFactor;
            camTween = {
                startTime: performance.now(), duration: 240,
                fromPos: camera.position.clone(),
                toPos: controls.target.clone().add(new THREE.Vector3().setFromSpherical(sph)),
                fromTarget: controls.target.clone(), toTarget: controls.target.clone()
            };
            requestRender();
        }

        controls.addEventListener('start', () => {
            camTween = null;
            isDragging = true;
            dampingFrames = 45;
            if (hintEl) hintEl.classList.add('is-hidden');
            requestRender();
        });
        controls.addEventListener('end', () => {
            isDragging = false;
            dampingFrames = 45;
            requestRender();
        });

        const hintEl = document.createElement('div');
        hintEl.className = 'nb-3d-hint';
        hintEl.innerHTML = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg><span>${ar ? 'اسحب للدوران 360°' : 'Drag to rotate 360°'}</span>`;
        stage.appendChild(hintEl);

        const toolbar = document.createElement('div');
        toolbar.className = 'nb-3d-bar';
        toolbar.setAttribute('role', 'toolbar');
        toolbar.setAttribute('aria-label', ar ? 'خيارات العرض ثلاثي الأبعاد' : '3D view controls');

        const presetGroup = document.createElement('div');
        presetGroup.className = 'nb-3d-group';
        const presetBtnMap = {};
        [
            { id: 'iso',   label: ar ? 'منظور' : '3/4' },
            { id: 'front', label: ar ? 'أمامي' : 'Front' },
            { id: 'side',  label: ar ? 'جانبي' : 'Side' },
            { id: 'top',   label: ar ? 'علوي' : 'Top' }
        ].forEach(v => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nb-3d-btn' + (v.id === activePreset ? ' is-active' : '');
            btn.textContent = v.label;
            btn.addEventListener('click', () => {
                activePreset = v.id;
                Object.entries(presetBtnMap).forEach(([k, b]) => b.classList.toggle('is-active', k === v.id));
                const p = PRESETS[v.id];
                moveCameraTo(p.az, p.pol, currentRadius * zoomFactor, currentCenterY, false);
            });
            presetBtnMap[v.id] = btn;
            presetGroup.appendChild(btn);
        });
        toolbar.appendChild(presetGroup);

        const utilGroup = document.createElement('div');
        utilGroup.className = 'nb-3d-group';

        const propsBtn = document.createElement('button');
        propsBtn.type = 'button';
        propsBtn.className = 'nb-3d-btn is-active';
        propsBtn.textContent = ar ? 'ديكور' : 'Decor';
        propsBtn.addEventListener('click', () => {
            showProps = !showProps;
            propsBtn.classList.toggle('is-active', showProps);
            rebuild(false);
        });
        utilGroup.appendChild(propsBtn);

        const chairBtn = document.createElement('button');
        chairBtn.type = 'button';
        chairBtn.className = 'nb-3d-btn' + (showChair ? ' is-active' : '');
        chairBtn.textContent = ar ? 'كرسي' : 'Chair';
        chairBtn.title = ar ? 'إظهار كرسي مكتب كمقياس حجم حقيقي' : 'Toggle office chair scale reference';
        chairBtn.addEventListener('click', () => {
            showChair = !showChair;
            chairBtn.classList.toggle('is-active', showChair);
            rebuild(false);
        });
        utilGroup.appendChild(chairBtn);

        const dimBtn = document.createElement('button');
        dimBtn.type = 'button';
        dimBtn.className = 'nb-3d-btn is-active';
        dimBtn.textContent = ar ? 'المقاسات' : 'Sizes';
        dimBtn.addEventListener('click', () => {
            showDimensions = !showDimensions;
            dimBtn.classList.toggle('is-active', showDimensions);
            dimGroup.visible = showDimensions;
            labelLayer.style.display = showDimensions ? '' : 'none';
            requestRender();
        });
        utilGroup.appendChild(dimBtn);

        const zoomOutBtn = document.createElement('button');
        zoomOutBtn.type = 'button';
        zoomOutBtn.className = 'nb-3d-btn nb-3d-icon';
        zoomOutBtn.textContent = '−';
        zoomOutBtn.setAttribute('aria-label', ar ? 'تصغير' : 'Zoom out');
        zoomOutBtn.addEventListener('click', () => applyZoom(1.18));
        utilGroup.appendChild(zoomOutBtn);

        const zoomInBtn = document.createElement('button');
        zoomInBtn.type = 'button';
        zoomInBtn.className = 'nb-3d-btn nb-3d-icon';
        zoomInBtn.textContent = '+';
        zoomInBtn.setAttribute('aria-label', ar ? 'تكبير' : 'Zoom in');
        zoomInBtn.addEventListener('click', () => applyZoom(0.84));
        utilGroup.appendChild(zoomInBtn);

        toolbar.appendChild(utilGroup);
        const toolbarMount = document.getElementById('nbStageBar');
        if (toolbarMount) {
            toolbarMount.innerHTML = '';
            toolbarMount.appendChild(toolbar);
        } else {
            stage.appendChild(toolbar);
        }

        // Selection Highlight + Raycast
        const highlightGroup = new THREE.Group();
        scene.add(highlightGroup);
        const highlightLineMat = new THREE.LineBasicMaterial({ color: 0xe6b84c, transparent: true, opacity: 0.95 });
        let highlightPartId = null;
        let highlightUntil = 0;

        function disposeGroup(group) {
            while (group.children.length > 0) {
                const child = group.children[0];
                group.remove(child);
                child.traverse(obj => { if (obj.geometry) obj.geometry.dispose(); });
            }
        }

        function flashPartHighlight(targetId) {
            flushRebuild();
            highlightPartId = targetId;
            highlightUntil = performance.now() + 950;
            disposeGroup(highlightGroup);
            if (!targetId) { requestRender(); return; }
            const defs = PART_DEFS[checked('piece').value] || [];
            const def = defs.find(d => d.id === targetId);
            furnitureGroup.traverse(obj => {
                if (!obj.isMesh || !obj.userData.partId) return;
                const pid = obj.userData.partId, gid = obj.userData.groupId;
                const match = pid === targetId || gid === targetId || (def && def.children && def.children.includes(pid)) || (def && def.prefix && pid.startsWith(def.prefix));
                if (match && obj.geometry) {
                    const lines = new THREE.LineSegments(new THREE.EdgesGeometry(obj.geometry, 35), highlightLineMat);
                    lines.position.copy(obj.position);
                    lines.scale.setScalar(1.008);
                    highlightGroup.add(lines);
                }
            });
            requestRender();
        }

        const raycaster = new THREE.Raycaster();
        const pointerNdc = new THREE.Vector2();
        let downX = 0, downY = 0;
        renderer.domElement.addEventListener('pointerdown', e => { downX = e.clientX; downY = e.clientY; });
        renderer.domElement.addEventListener('pointerup', e => {
            if (Math.hypot(e.clientX - downX, e.clientY - downY) > 5) return;
            const rect = renderer.domElement.getBoundingClientRect();
            pointerNdc.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            pointerNdc.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
            raycaster.setFromCamera(pointerNdc, camera);
            const hit = raycaster.intersectObjects(furnitureGroup.children, true).find(h => h.object && h.object.userData && h.object.userData.partId);
            if (!hit) return;
            activePartId = hit.object.userData.partId;
            if (mixToggle && !mixToggle.checked) mixToggle.checked = true;
            renderPartCustomizerUI();
            flashPartHighlight(activePartId);
        });

        // Slider drags fire many events per frame: rebuild at most once per frame
        let rebuildQueued = 0;
        let queuedReframe = false;
        function rebuild(reframe = false) {
            queuedReframe = queuedReframe === 'instant' ? 'instant' : (reframe || queuedReframe);
            if (!rebuildQueued) rebuildQueued = requestAnimationFrame(flushRebuild);
        }
        function flushRebuild() {
            if (!rebuildQueued) return;
            cancelAnimationFrame(rebuildQueued);
            rebuildQueued = 0;
            const reframe = queuedReframe;
            queuedReframe = false;
            if (reframe !== 'instant') markInteracting();
            buildScene(reframe);
        }

        function buildScene(reframe) {
            const kind = checked('piece').value;
            const colour = checked('colour').value;
            const [wCm, dCm, hCm] = getDims();
            const W = wCm / 100, D = dCm / 100, H = hCm / 100;
            const mats = getMaterials(colour);

            boardIndex = 0;
            partLabelRegistry = {};
            disposeGroup(furnitureGroup);

            if (kind === 'desk') buildDesk(furnitureGroup, W, D, H, mats);
            else if (kind === 'shelf') buildDeskWithShelves(furnitureGroup, W, D, H, mats);
            else if (kind === 'case') buildBookcase(furnitureGroup, W, D, H, mats);
            else if (kind === 'tv') buildTvUnit(furnitureGroup, W, D, H, mats);

            buildProps(kind, W, D, H);
            buildScaleChair(kind, W, D);

            const sc = Math.max(W + (showChair ? 0.5 : 0), D + (showChair ? 0.5 : 0), H, 1.0) * 1.15;
            keyLight.shadow.camera.left = -sc;
            keyLight.shadow.camera.right = sc;
            keyLight.shadow.camera.top = sc;
            keyLight.shadow.camera.bottom = -sc;
            keyLight.shadow.camera.updateProjectionMatrix();

            wallGroup.position.z = -D / 2 - 0.14;
            broadAoPlane.scale.set(W * 1.55, D * 1.75, 1);

            buildDimensionLines(W, D, H);
            renderer.shadowMap.needsUpdate = true;
            dimLabels.w.textContent = `${wCm} ${cm}`;
            dimLabels.d.textContent = `${dCm} ${cm}`;
            dimLabels.h.textContent = `${hCm} ${cm}`;

            const visualH = (kind === 'tv' && showProps) ? H + Math.min(W * 0.72, 1.24) * 0.5625 + 0.08 : H;

            if (reframe) {
                zoomFactor = 1.0;
                activePreset = 'iso';
                Object.entries(presetBtnMap).forEach(([k, b]) => b.classList.toggle('is-active', k === 'iso'));
                framePiece(W, D, visualH, reframe === 'instant');
            } else {
                const nextCenterY = visualH * 0.48;
                const dy = nextCenterY - currentCenterY;
                currentCenterY = nextCenterY;
                controls.target.y += dy;
                camera.position.y += dy;
                const neededDist = computeFitDistance(W, D, visualH);
                currentRadius = neededDist;
                const curOffset = camera.position.clone().sub(controls.target);
                const curDist = curOffset.length();
                const desiredDist = neededDist * zoomFactor;
                if (Math.abs(curDist - desiredDist) > 0.02) {
                    curOffset.setLength(THREE.MathUtils.lerp(curDist, desiredDist, 0.35));
                    camera.position.copy(controls.target).add(curOffset);
                }
            }
            requestRender();
        }

        function resize() {
            const w = stage.clientWidth || 560;
            const h = stage.clientHeight || 460;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
            requestRender();
        }

        const ro = new ResizeObserver(() => resize());
        ro.observe(stage);
        resize();

        function renderLoop(now) {
            rafId = 0;
            if (!isOnScreen || document.hidden) return;

            let keepGoing = false;

            if (camTween) {
                const t = Math.min(1, (now - camTween.startTime) / camTween.duration);
                const ease = 1 - Math.pow(1 - t, 3);
                camera.position.lerpVectors(camTween.fromPos, camTween.toPos, ease);
                controls.target.lerpVectors(camTween.fromTarget, camTween.toTarget, ease);
                if (t >= 1) camTween = null;
                else keepGoing = true;
                needsRender = true;
            }

            const prevPos = camera.position.clone();
            controls.update();
            if (prevPos.distanceToSquared(camera.position) > 1e-6 || camTween) markInteracting();
            if (isDragging || prevPos.distanceToSquared(camera.position) > 1e-8) {
                needsRender = true;
                keepGoing = true;
            } else if (dampingFrames > 0) {
                dampingFrames--;
                keepGoing = true;
            }

            if (highlightPartId && highlightGroup.children.length) {
                const rem = (highlightUntil - now) / 950;
                if (rem <= 0) {
                    disposeGroup(highlightGroup);
                    highlightPartId = null;
                } else {
                    highlightLineMat.opacity = Math.min(1, rem * 1.6);
                    keepGoing = true;
                }
                needsRender = true;
            }

            if (needsRender) {
                needsRender = false;
                const wallAlpha = THREE.MathUtils.clamp((camera.position.z - wallGroup.position.z - 0.15) / 0.55, 0, 1);
                wallGroup.visible = wallAlpha > 0.02;
                wallMat.opacity = wallAlpha * 0.96;
                skirtMat.opacity = wallAlpha * 0.96;
                renderer.render(scene, camera);
                updateDimBadges();
            }

            if (keepGoing && !rafId) {
                rafId = requestAnimationFrame(renderLoop);
            }
        }

        return { rebuild, flashPartHighlight, requestRender };
    }
})();
