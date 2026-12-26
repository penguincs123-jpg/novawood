/* Made-to-measure Photorealistic 3D Studio Planner:
   Real melamine PBR textures with Sobel normal/roughness maps, world-scale UVs,
   custom architectural softbox HDRI, backlit room floor/wall, contact AO,
   toggleable real-scale props, 360° orbit, and WhatsApp quoting. */
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';

(function () {
    const form = document.getElementById('nbPlanner');
    const stage = document.getElementById('nbStage');
    const fallbackSvg = document.getElementById('nbDrawing');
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

    const checked = name => form.querySelector(`input[name="${name}"]:checked`);

    // -------------------------------------------------------------------------
    // 1. WebGL Renderer & Custom Architectural Window/Softbox HDRI Environment
    // -------------------------------------------------------------------------
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch (err) {
        initSvgFallback();
        return;
    }

    if (fallbackSvg) fallbackSvg.style.display = 'none';

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.04;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.domElement.className = 'nb-canvas';
    renderer.domElement.setAttribute('aria-label', ar ? 'معاينة ثلاثية الأبعاد واقعية للقطعة' : 'Photorealistic interactive 3D preview');
    stage.prepend(renderer.domElement);

    const maxAniso = Math.min(16, renderer.capabilities.getMaxAnisotropy() || 4);
    const scene = new THREE.Scene();

    // Build a custom architectural photo-studio HDRI scene (daylight window + overhead softbox + warm floor bounce)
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

        // Main large warm daylight window on front-right (creates crisp glossy sheen across melamine tops!)
        addEmitter(0xfff9f0, 2.8, 7, 5, [5.5, 3.2, 4.5], [0, -Math.PI * 0.36, 0]);
        // Long overhead showroom ceiling softbox strip
        addEmitter(0xffffff, 2.2, 8, 2.4, [0, 5.8, 0.8], [Math.PI / 2, 0, 0]);
        // Cool sky fill window on left
        addEmitter(0xdbe8f8, 1.5, 6, 4.5, [-6.0, 2.8, 2.5], [0, Math.PI * 0.42, 0]);
        // Subtle warm rim strip behind to trace bevel highlights
        addEmitter(0xfff4e4, 1.4, 7, 2.2, [0, 3.4, -5.8], [0, 0, 0]);
        // Warm studio floor bounce
        addEmitter(0xcac4ba, 0.75, 16, 16, [0, -2.5, 0], [-Math.PI / 2, 0, 0]);

        const pmrem = new THREE.PMREMGenerator(renderer);
        pmrem.compileEquirectangularShader();
        const rt = pmrem.fromScene(envScene, 0.025);
        pmrem.dispose();
        return rt.texture;
    }

    scene.environment = createArchitecturalEnvMap();
    if ('environmentIntensity' in scene) scene.environmentIntensity = 0.82;

    const camera = new THREE.PerspectiveCamera(32, 560 / 460, 0.05, 40);
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.07;
    controls.enablePan = false;
    controls.enableZoom = false;
    controls.rotateSpeed = 0.82;
    controls.minPolarAngle = 0.14;
    controls.maxPolarAngle = Math.PI / 2 - 0.02;

    // 3-Point Realistic Daylight Room Lighting (Shadow frustum auto-fits each piece!)
    const hemiLight = new THREE.HemisphereLight(0xfcfaf6, 0xd4cdc2, 0.56);
    scene.add(hemiLight);

    const keyLight = new THREE.DirectionalLight(0xfff6ea, 1.85);
    keyLight.position.set(2.3, 3.9, 2.7);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(2048, 2048);
    keyLight.shadow.camera.near = 0.4;
    keyLight.shadow.camera.far = 12;
    keyLight.shadow.bias = -0.00025;
    keyLight.shadow.normalBias = 0.009;
    keyLight.shadow.radius = 3.6;
    scene.add(keyLight);

    const fillLight = new THREE.DirectionalLight(0xe4eef9, 0.55);
    fillLight.position.set(-3.2, 2.4, 2.2);
    scene.add(fillLight);

    const rimLight = new THREE.DirectionalLight(0xfff9f0, 0.42);
    rimLight.position.set(-0.8, 2.9, -3.4);
    scene.add(rimLight);

    // -------------------------------------------------------------------------
    // 2. Real Sunlit Architectural Room Stage (Porcelain Tile Floor + Smart Wall)
    // -------------------------------------------------------------------------
    function createPorcelainFloorMaterials() {
        const size = 1024;
        const c = document.createElement('canvas');
        const rC = document.createElement('canvas');
        c.width = rC.width = size;
        c.height = rC.height = size;
        const ctx = c.getContext('2d');
        const rCtx = rC.getContext('2d');

        // Warm off-white luxury porcelain tile base (inspired by Photo 1)
        ctx.fillStyle = '#ECEAE4';
        ctx.fillRect(0, 0, size, size);
        rCtx.fillStyle = '#4A4A4A'; // satin polished porcelain
        rCtx.fillRect(0, 0, size, size);

        // Delicate organic marble/travertine wisps
        let seed = 4219;
        const rnd = () => { seed = (seed * 1664525 + 1013904223) >>> 0; return seed / 4294967296; };

        for (let i = 0; i < 36; i++) {
            const x0 = rnd() * size, y0 = rnd() * size;
            ctx.beginPath();
            ctx.moveTo(x0, y0);
            let x = x0, y = y0;
            for (let s = 0; s < 6; s++) {
                x += (rnd() - 0.35) * 140;
                y += (rnd() - 0.45) * 110;
                ctx.lineTo(x, y);
            }
            ctx.strokeStyle = i % 3 === 0 ? 'rgba(176, 170, 160, 0.14)' : 'rgba(198, 193, 185, 0.11)';
            ctx.lineWidth = 1.5 + rnd() * 5.5;
            ctx.stroke();
        }

        // Subtle 2×2 tile grid grout lines (60×60cm porcelain tiles)
        const tiles = 2;
        const step = size / tiles;
        ctx.strokeStyle = 'rgba(162, 158, 150, 0.38)';
        ctx.lineWidth = 3;
        rCtx.strokeStyle = '#D8D8D8'; // matte grout lines
        rCtx.lineWidth = 4;
        for (let i = 0; i <= tiles; i++) {
            const p = i * step;
            ctx.beginPath(); ctx.moveTo(p, 0); ctx.lineTo(p, size); ctx.stroke();
            ctx.beginPath(); ctx.moveTo(0, p); ctx.lineTo(size, p); ctx.stroke();
            rCtx.beginPath(); rCtx.moveTo(p, 0); rCtx.lineTo(p, size); rCtx.stroke();
            rCtx.beginPath(); rCtx.moveTo(0, p); rCtx.lineTo(size, p); rCtx.stroke();
        }

        // Radial vignette alpha mask so floor blends invisibly into the studio backdrop
        const aC = document.createElement('canvas');
        aC.width = aC.height = 512;
        const aCtx = aC.getContext('2d');
        const grad = aCtx.createRadialGradient(256, 256, 95, 256, 256, 252);
        grad.addColorStop(0, '#FFFFFF');
        grad.addColorStop(0.68, '#E0E0E0');
        grad.addColorStop(1, '#000000');
        aCtx.fillStyle = grad;
        aCtx.fillRect(0, 0, 512, 512);

        const map = new THREE.CanvasTexture(c);
        map.wrapS = map.wrapT = THREE.RepeatWrapping;
        map.repeat.set(5.5, 5.5);
        map.colorSpace = THREE.SRGBColorSpace;
        map.anisotropy = maxAniso;

        const roughMap = new THREE.CanvasTexture(rC);
        roughMap.wrapS = roughMap.wrapT = THREE.RepeatWrapping;
        roughMap.repeat.set(5.5, 5.5);

        const alphaMap = new THREE.CanvasTexture(aC);

        return new THREE.MeshPhysicalMaterial({
            map,
            roughnessMap: roughMap,
            alphaMap,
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

    // Subtle sunlit architectural back wall + skirting baseboard (fades smoothly to 0 when orbiting behind the piece!)
    const wallGroup = new THREE.Group();
    const wallMat = new THREE.MeshStandardMaterial({
        color: 0xf0eee8,
        roughness: 0.92,
        metalness: 0.0,
        transparent: true,
        opacity: 0.95
    });
    const skirtMat = new THREE.MeshPhysicalMaterial({
        color: 0xe6e3dc,
        roughness: 0.42,
        clearcoat: 0.2,
        transparent: true,
        opacity: 0.95
    });
    const backWall = new THREE.Mesh(new THREE.PlaneGeometry(6.8, 3.6), wallMat);
    backWall.position.set(0, 1.8, 0);
    backWall.receiveShadow = true;
    wallGroup.add(backWall);

    const skirting = new THREE.Mesh(new THREE.BoxGeometry(6.8, 0.095, 0.016), skirtMat);
    skirting.position.set(0, 0.0475, 0.008);
    skirting.receiveShadow = true;
    wallGroup.add(skirting);
    scene.add(wallGroup);

    // Soft radial contact shadow texture used for genuine ambient occlusion under legs, panels & props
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

    // Soft linear edge-shadow gradient texture for tight under-desktop & leg-floor contact occlusion
    const edgeAoCanvas = document.createElement('canvas');
    edgeAoCanvas.width = 64;
    edgeAoCanvas.height = 64;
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

    const dimGroup = new THREE.Group();
    scene.add(dimGroup);

    // -------------------------------------------------------------------------
    // 3. Photographic Melamine PBR Materials + Sobel Normal & Roughness Maps
    // -------------------------------------------------------------------------
    const texLoader = new THREE.TextureLoader();

    function deriveNormalAndRoughness(image, baseRoughness, strength = 1.6) {
        const w = 512, h = 512;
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

                // Dark grain pores are subtly more matte; smooth fibers keep satin sheen
                const rVal = Math.round(Math.min(255, Math.max(0, (baseRoughness + (0.55 - c) * 0.22) * 255)));
                rImg.data[idx] = rImg.data[idx + 1] = rImg.data[idx + 2] = rVal;
                rImg.data[idx + 3] = 255;
            }
        }
        nCtx.putImageData(nImg, 0, 0);
        rCtx.putImageData(rImg, 0, 0);
        return { nCanvas, rCanvas };
    }

    const chromeHandleMat = new THREE.MeshPhysicalMaterial({
        color: 0xe6eaef,
        roughness: 0.16,
        metalness: 0.94,
        clearcoat: 0.35
    });

    const blackMetalMat = new THREE.MeshPhysicalMaterial({
        color: 0x1b1e22,
        roughness: 0.34,
        metalness: 0.76,
        clearcoat: 0.15
    });

    const darkRecessMat = new THREE.MeshStandardMaterial({
        color: 0x121417,
        roughness: 0.92,
        metalness: 0.02
    });

    const glideMat = new THREE.MeshStandardMaterial({
        color: 0x26292e,
        roughness: 0.65,
        metalness: 0.15
    });

    const PALETTE = [
        { hex: '#F7F6F2', ar: 'أبيض',      en: 'White' },
        { hex: '#D6AE78', ar: 'خشبي فاتح', en: 'Light wood' },
        { hex: '#7A4E2D', ar: 'بني غامق',  en: 'Dark brown' },
        { hex: '#8B918E', ar: 'رمادي',     en: 'Grey' },
        { hex: '#232629', ar: 'أسود مطفي', en: 'Matte black' },
        { hex: '#D8CFC2', ar: 'بيج كشمير', en: 'Cashmere' }
    ];

    const paletteName = hex => {
        const item = PALETTE.find(p => p.hex.toLowerCase() === (hex || '').toLowerCase());
        return item ? (ar ? item.ar : item.en) : hex;
    };

    const FINISH_SPECS = {
        '#D6AE78': {
            textureFile: 'oak-melamine.jpg',
            fallbackColor: 0xcab08d,
            tint: 0xffffff,
            roughness: 0.42,
            clearcoat: 0.36,
            clearcoatRoughness: 0.24,
            normalScale: 0.28
        },
        '#7A4E2D': {
            textureFile: 'walnut-melamine.jpg',
            fallbackColor: 0x5c361e,
            tint: 0xfff5ec,
            roughness: 0.35,
            clearcoat: 0.48,
            clearcoatRoughness: 0.20,
            normalScale: 0.32
        },
        '#F7F6F2': {
            textureFile: null,
            fallbackColor: 0xf7f8f9,
            tint: 0xf7f8f9,
            roughness: 0.28,
            clearcoat: 0.52,
            clearcoatRoughness: 0.18,
            normalScale: 0.0
        },
        '#8B918E': {
            textureFile: null,
            fallbackColor: 0x868c89,
            tint: 0x868c89,
            roughness: 0.36,
            clearcoat: 0.34,
            clearcoatRoughness: 0.26,
            normalScale: 0.0
        },
        '#232629': {
            textureFile: null,
            fallbackColor: 0x222528,
            tint: 0x222528,
            roughness: 0.34,
            clearcoat: 0.32,
            clearcoatRoughness: 0.28,
            normalScale: 0.0
        },
        '#D8CFC2': {
            textureFile: null,
            fallbackColor: 0xd9d0c3,
            tint: 0xd9d0c3,
            roughness: 0.32,
            clearcoat: 0.42,
            clearcoatRoughness: 0.22,
            normalScale: 0.0
        }
    };

    // Logical parts exposed as quick chips for each furniture type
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

    // Per-piece part colour overrides: Map<partId, hex> and labels for clicked sub-parts
    let partColors = {};
    let partLabelRegistry = {};
    let activePartId = 'drawers';
    let highlightPartId = null;
    let highlightUntil = 0;

    function resolvePartHex(primaryHex, partId, groupId) {
        if (partId && partColors[partId]) return partColors[partId];
        if (groupId && partColors[groupId]) return partColors[groupId];
        return primaryHex;
    }

    function resolvePartMat(primaryHex, partId, groupId, orient = 'horiz') {
        const hex = resolvePartHex(primaryHex, partId, groupId);
        const base = getBaseFinish(hex);
        if (orient === 'vert') return base.vert;
        if (orient === 'back') return base.back;
        return base.horiz;
    }

    const materialCache = new Map();

    function configureTex(tex, isColor, rotated) {
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.anisotropy = maxAniso;
        if (isColor) tex.colorSpace = THREE.SRGBColorSpace;
        if (rotated) {
            tex.center.set(0.5, 0.5);
            tex.rotation = Math.PI / 2;
        }
        tex.needsUpdate = true;
        return tex;
    }

    function getBaseFinish(hex) {
        if (materialCache.has(hex)) return materialCache.get(hex);

        const spec = FINISH_SPECS[hex] || FINISH_SPECS['#D6AE78'];
        let horiz, vert, back;

        if (spec.textureFile) {
            const url = `${texBase}/${spec.textureFile}`;

            horiz = new THREE.MeshPhysicalMaterial({
                color: spec.tint,
                roughness: spec.roughness,
                metalness: 0.0,
                clearcoat: spec.clearcoat,
                clearcoatRoughness: spec.clearcoatRoughness,
                reflectivity: 0.60,
                normalScale: new THREE.Vector2(spec.normalScale, spec.normalScale)
            });

            vert = new THREE.MeshPhysicalMaterial({
                color: spec.tint,
                roughness: spec.roughness,
                metalness: 0.0,
                clearcoat: spec.clearcoat,
                clearcoatRoughness: spec.clearcoatRoughness,
                reflectivity: 0.60,
                normalScale: new THREE.Vector2(spec.normalScale, spec.normalScale)
            });

            back = new THREE.MeshPhysicalMaterial({
                color: new THREE.Color(spec.tint).multiplyScalar(0.94),
                roughness: Math.min(0.75, spec.roughness + 0.18),
                metalness: 0.0,
                clearcoat: spec.clearcoat * 0.45,
                clearcoatRoughness: 0.36
            });

            texLoader.load(url, loaded => {
                const img = loaded.image;
                const { nCanvas, rCanvas } = deriveNormalAndRoughness(img, spec.roughness, 1.8);

                horiz.map = configureTex(new THREE.Texture(img), true, false);
                horiz.normalMap = configureTex(new THREE.CanvasTexture(nCanvas), false, false);
                horiz.roughnessMap = configureTex(new THREE.CanvasTexture(rCanvas), false, false);
                horiz.roughness = 1.0;
                horiz.needsUpdate = true;

                vert.map = configureTex(new THREE.Texture(img), true, true);
                vert.normalMap = configureTex(new THREE.CanvasTexture(nCanvas), false, true);
                vert.roughnessMap = configureTex(new THREE.CanvasTexture(rCanvas), false, true);
                vert.roughness = 1.0;
                vert.needsUpdate = true;

                back.map = horiz.map;
                back.needsUpdate = true;
            });
        } else {
            horiz = new THREE.MeshPhysicalMaterial({
                color: spec.fallbackColor,
                roughness: spec.roughness,
                metalness: 0.0,
                clearcoat: spec.clearcoat,
                clearcoatRoughness: spec.clearcoatRoughness,
                reflectivity: 0.66
            });
            vert = horiz;
            back = new THREE.MeshPhysicalMaterial({
                color: new THREE.Color(spec.fallbackColor).multiplyScalar(0.96),
                roughness: Math.min(0.65, spec.roughness + 0.14),
                metalness: 0.0,
                clearcoat: spec.clearcoat * 0.55,
                clearcoatRoughness: 0.30
            });
        }

        const base = { horiz, vert, back };
        materialCache.set(hex, base);
        return base;
    }

    function getMaterials(primaryHex) {
        return {
            primaryHex,
            mat: (partId, groupId, orient = 'horiz') => resolvePartMat(primaryHex, partId, groupId, orient),
            hexOf: (partId, groupId) => resolvePartHex(primaryHex, partId, groupId),
            handle: chromeHandleMat,
            metal: blackMetalMat,
            darkGap: darkRecessMat,
            glide: glideMat
        };
    }

    // -------------------------------------------------------------------------
    // 4. World-Scale Box UV Mapping & Real 18mm Melamine Carpentry Helpers
    // -------------------------------------------------------------------------
    const T = 0.018;
    const T_TOP = 0.022;
    const T_BCK = 0.006;
    const BEVEL = 0.0012;
    let boardIndex = 0;

    // Projects UVs in real physical meters (1 repeat = 1.05m) with subtle per-board grain offset
    // so every drawer and panel has authentic, consistent, non-repeating wood grain!
    function applyWorldScaleUVs(geo, offsetSeed) {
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
            const px = pos.getX(i);
            const py = pos.getY(i);
            const pz = pos.getZ(i);

            let u, v;
            if (ny >= nx && ny >= nz) {
                u = px / scale + ox;
                v = pz / scale + oy;
            } else if (nx >= ny && nx >= nz) {
                u = pz / scale + ox;
                v = py / scale + oy;
            } else {
                u = px / scale + ox;
                v = py / scale + oy;
            }
            uv.setXY(i, u, v);
        }
        uv.needsUpdate = true;
    }

    function addPanel(parent, x, y, z, w, h, d, mat, bevel = BEVEL, partMeta = null) {
        if (w <= 0.001 || h <= 0.001 || d <= 0.001) return null;
        const r = Math.min(bevel, w * 0.22, h * 0.22, d * 0.22);
        const geo = new RoundedBoxGeometry(w, h, d, 2, r);
        applyWorldScaleUVs(geo, ++boardIndex);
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
        return mesh;
    }

    // Tight floor contact occlusion strip right under a floor-resting panel/pedestal
    function addFloorContactAO(parent, x, z, w, d, opacity = 0.55) {
        const mesh = new THREE.Mesh(
            new THREE.PlaneGeometry(w + 0.08, d + 0.08),
            new THREE.MeshBasicMaterial({ map: tightAoTex, transparent: true, opacity, depthWrite: false })
        );
        mesh.rotation.x = -Math.PI / 2;
        mesh.position.set(x, 0.0008, z);
        parent.add(mesh);
    }

    function addChromeHandle(parent, x, y, z, width, mat, vertical = false) {
        const g = new THREE.Group();
        g.position.set(x, y, z);
        const barLen = Math.max(0.095, Math.min(0.145, width));
        const standDepth = 0.019;
        const barRadius = 0.0046;

        if (!vertical) {
            const barGeo = new THREE.CylinderGeometry(barRadius, barRadius, barLen, 16);
            barGeo.rotateZ(Math.PI / 2);
            const bar = new THREE.Mesh(barGeo, mat);
            bar.position.z = standDepth + barRadius;
            bar.castShadow = true;
            g.add(bar);

            const postGeo = new THREE.CylinderGeometry(0.0033, 0.0033, standDepth, 10);
            postGeo.rotateX(Math.PI / 2);
            const offset = barLen * 0.34;
            [-offset, offset].forEach(px => {
                const post = new THREE.Mesh(postGeo, mat);
                post.position.set(px, 0, standDepth * 0.5);
                post.castShadow = true;
                g.add(post);
            });
        } else {
            const barGeo = new THREE.CylinderGeometry(barRadius, barRadius, barLen, 16);
            const bar = new THREE.Mesh(barGeo, mat);
            bar.position.z = standDepth + barRadius;
            bar.castShadow = true;
            g.add(bar);

            const postGeo = new THREE.CylinderGeometry(0.0033, 0.0033, standDepth, 10);
            postGeo.rotateX(Math.PI / 2);
            const offset = barLen * 0.34;
            [-offset, offset].forEach(py => {
                const post = new THREE.Mesh(postGeo, mat);
                post.position.set(0, py, standDepth * 0.5);
                post.castShadow = true;
                g.add(post);
            });
        }
        parent.add(g);
    }

    function addGlide(parent, x, z, h, mat) {
        const geo = new THREE.CylinderGeometry(0.011, 0.010, h, 12);
        const mesh = new THREE.Mesh(geo, mat);
        mesh.position.set(x, h * 0.5, z);
        parent.add(mesh);
    }

    function addTaperedLeg(parent, x, z, h, mat, tiltX = 0, tiltZ = 0) {
        const geo = new THREE.CylinderGeometry(0.016, 0.010, h, 16);
        const leg = new THREE.Mesh(geo, mat);
        leg.position.set(x, h * 0.5, z);
        leg.rotation.z = tiltX;
        leg.rotation.x = tiltZ;
        leg.castShadow = true;
        leg.receiveShadow = true;
        parent.add(leg);
        addFloorContactAO(parent, x, z, 0.04, 0.04, 0.50);
    }

    // Shared 3-Drawer Melamine Pedestal
    function addDrawerPedestal(parent, pedLeftX, dw, pedD, underTopY, glideH, mats) {
        const pedCenterX = pedLeftX + dw / 2;
        const sideH = underTopY - glideH;
        const pedZ = 0;
        const bodyMeta = { id: 'body', group: 'body', label: ar ? 'الجسم والأرجل' : 'Frame & legs' };
        const backMeta = { id: 'back', group: 'back', label: ar ? 'الضهر' : 'Back panel' };

        addPanel(parent, pedLeftX + T / 2, glideH + sideH / 2, pedZ, T, sideH, pedD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addPanel(parent, pedLeftX + dw - T / 2, glideH + sideH / 2, pedZ, T, sideH, pedD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);

        addGlide(parent, pedLeftX + T / 2, pedD / 2 - 0.04, glideH, mats.glide);
        addGlide(parent, pedLeftX + T / 2, -pedD / 2 + 0.04, glideH, mats.glide);
        addGlide(parent, pedLeftX + dw - T / 2, pedD / 2 - 0.04, glideH, mats.glide);
        addGlide(parent, pedLeftX + dw - T / 2, -pedD / 2 + 0.04, glideH, mats.glide);
        addFloorContactAO(parent, pedCenterX, pedZ, dw, pedD, 0.52);

        const kickH = 0.042;
        const innerW = dw - T * 2;
        const frontThick = T;
        const bodyBottomY = glideH + kickH;
        addPanel(parent, pedCenterX, bodyBottomY + T / 2, pedZ, innerW, T, pedD - 0.01, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta);
        addPanel(parent, pedCenterX, glideH + kickH / 2, pedD / 2 - 0.032, innerW, kickH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addPanel(parent, pedCenterX, bodyBottomY + (underTopY - bodyBottomY) / 2, -pedD / 2 + T_BCK / 2 + 0.004, innerW, underTopY - bodyBottomY, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta);

        const drawersBottomY = bodyBottomY + T;
        const drawersH = underTopY - drawersBottomY;
        const frontZ = pedD / 2 - frontThick / 2 - 0.002;
        addPanel(parent, pedCenterX, drawersBottomY + drawersH / 2, frontZ - frontThick / 2 - 0.008, innerW - 0.004, drawersH - 0.004, 0.008, mats.darkGap, 0.0005);

        // Use clean handleless recessed finger slots when all drawers contrast with the body, else sleek chrome handles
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
        const frontW = innerW - 0.005;
        let curY = drawersBottomY + bottomGap;

        drawerSpecs.forEach(ds => {
            const dh = usableH * ds.ratio;
            const cy = curY + dh / 2;
            const meta = { id: ds.id, group: 'drawers', label: ar ? ds.ar : ds.en };
            addPanel(parent, pedCenterX, cy, frontZ, frontW, dh, frontThick, mats.mat(ds.id, 'drawers', 'horiz'), 0.0012, meta);
            if (!allContrast) {
                addChromeHandle(parent, pedCenterX, cy + dh * 0.03, frontZ + frontThick / 2, frontW * 0.38, mats.handle, false);
            }
            curY += dh + gap;
        });
    }

    // -------------------------------------------------------------------------
    // 5. Realistic Furniture Builders (Desk, Desk+Hutch, Bookcase, TV Unit)
    // -------------------------------------------------------------------------
    function buildDesk(parent, W, D, topH, mats) {
        const glideH = 0.005;
        const underTopY = topH - T_TOP;
        const overhangX = 0.014;
        const overhangZ = 0.012;
        const topMeta  = { id: 'top',  group: 'top',  label: ar ? 'سطح المكتب' : 'Desktop' };
        const bodyMeta = { id: 'body', group: 'body', label: ar ? 'الجسم والأرجل' : 'Frame & legs' };
        const backMeta = { id: 'back', group: 'back', label: ar ? 'الضهر' : 'Back panel' };

        addPanel(parent, 0, topH - T_TOP / 2, 0, W, T_TOP, D, mats.mat('top', 'top', 'horiz'), 0.0014, topMeta);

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
            addPanel(parent, colRightX - T / 2, glideH + sideH / 2, 0, T, sideH, baseD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
            addPanel(parent, colCenterX - T / 2, glideH + sideH / 2, baseD / 2 - T / 2, shelfColW - T, sideH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
            addPanel(parent, colCenterX - T / 2, glideH + sideH / 2, -baseD / 2 + T / 2, shelfColW - T, sideH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);

            const shelfInnerD = baseD - T * 2;
            const shelfW = shelfColW - T;
            addPanel(parent, colCenterX - T / 2, glideH + T / 2, 0, shelfW, T, shelfInnerD, mats.mat('side_shelf_1', 'side_shelves', 'horiz'), BEVEL, {
                id: 'side_shelf_1', group: 'side_shelves', label: ar ? 'رف جانبي سفلي' : 'Bottom side shelf'
            });
            for (let i = 1; i <= 2; i++) {
                const sy = glideH + (sideH * i) / 3;
                const sid = `side_shelf_${i + 1}`;
                const lbl = i === 1 ? (ar ? 'رف جانبي أوسط' : 'Middle side shelf') : (ar ? 'رف جانبي علوي' : 'Top side shelf');
                addPanel(parent, colCenterX - T / 2, sy, 0, shelfW, T, shelfInnerD, mats.mat(sid, 'side_shelves', 'horiz'), BEVEL, {
                    id: sid, group: 'side_shelves', label: lbl
                });
            }
            addGlide(parent, colLeftX + 0.03, baseD / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, colLeftX + 0.03, -baseD / 2 + 0.04, glideH, mats.glide);
            addGlide(parent, colRightX - T / 2, baseD / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, colRightX - T / 2, -baseD / 2 + 0.04, glideH, mats.glide);
            addFloorContactAO(parent, colCenterX, 0, shelfColW, baseD, 0.50);

            const kneeSpan = pedLeftX - colRightX;
            const kneeCenterX = (colRightX + pedLeftX) / 2;
            const modH = Math.max(0.24, sideH * 0.46);
            addPanel(parent, kneeCenterX, underTopY - modH / 2, -baseD / 2 + 0.05, kneeSpan, modH, T, mats.mat('back', 'back', 'horiz'), BEVEL, backMeta);
        } else {
            const leftX = colLeftX + T / 2;
            addPanel(parent, leftX, glideH + sideH / 2, 0, T, sideH, baseD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
            addGlide(parent, leftX, baseD / 2 - 0.04, glideH, mats.glide);
            addGlide(parent, leftX, -baseD / 2 + 0.04, glideH, mats.glide);
            addFloorContactAO(parent, leftX, 0, 0.05, baseD, 0.48);

            const kneeSpan = pedLeftX - (leftX + T / 2);
            const kneeCenterX = (leftX + T / 2 + pedLeftX) / 2;
            if (kneeSpan > 0.05) {
                const modH = Math.max(0.24, sideH * 0.46);
                addPanel(parent, kneeCenterX, underTopY - modH / 2, -baseD / 2 + 0.05, kneeSpan, modH, T, mats.mat('back', 'back', 'horiz'), BEVEL, backMeta);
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

        addPanel(parent, 0, deskH - T_TOP / 2, 0, W, T_TOP, D, mats.mat('top', 'top', 'horiz'), 0.0014, topMeta);

        const dw = Math.min(0.42, Math.max(0.32, W * 0.30));
        const pedLeftX = W / 2 - 0.008 - dw;
        addDrawerPedestal(parent, pedLeftX, dw, baseD, underTopY, glideH, mats);

        const leftX = -W / 2 + 0.008 + T / 2;
        addPanel(parent, leftX, glideH + sideH / 2, 0, T, sideH, baseD, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addGlide(parent, leftX, baseD / 2 - 0.04, glideH, mats.glide);
        addGlide(parent, leftX, -baseD / 2 + 0.04, glideH, mats.glide);
        addFloorContactAO(parent, leftX, 0, 0.05, baseD, 0.48);

        const kneeLeft = leftX + T / 2;
        const kneeSpan = pedLeftX - kneeLeft;
        const kneeCenterX = (kneeLeft + pedLeftX) / 2;
        if (kneeSpan > 0.05) {
            const modH = Math.max(0.24, sideH * 0.44);
            addPanel(parent, kneeCenterX, underTopY - modH / 2, -baseD / 2 + 0.055, kneeSpan, modH, T, mats.mat('back', 'back', 'horiz'), BEVEL, backMeta);
            addPanel(parent, kneeCenterX, glideH + 0.14, -baseD / 2 + 0.14, kneeSpan, T, 0.16, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta);
        }

        // Full-Width Upper Library Hutch
        const upH = Math.max(0.55, H - deskH);
        const hutchD = Math.min(0.27, Math.max(0.20, D * 0.42));
        const hutchZ = -D / 2 + hutchD / 2 + 0.004;
        const baseY = deskH;
        const crownH = Math.min(0.075, upH * 0.10);

        addPanel(parent, -W / 2 + T / 2, baseY + upH / 2, hutchZ, T, upH, hutchD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta);
        addPanel(parent, W / 2 - T / 2, baseY + upH / 2, hutchZ, T, upH, hutchD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta);
        addPanel(parent, 0, baseY + upH - T / 2, hutchZ, W - T * 2, T, hutchD, mats.mat('hutch_body', 'hutch_body', 'horiz'), BEVEL, hutchBodyMeta);
        addPanel(parent, 0, baseY + upH - crownH / 2, hutchZ + hutchD / 2 - T / 2, W - T * 2, crownH, T, mats.mat('hutch_body', 'hutch_body', 'horiz'), BEVEL, hutchBodyMeta);
        addPanel(parent, 0, baseY + upH / 2, hutchZ - hutchD / 2 + T_BCK / 2 + 0.003, W - T * 1.4, upH - T * 1.2, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta);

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

        addPanel(parent, leftDivX, baseY + innerH / 2, shelfZ, T, innerH, shelfD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta);

        let shelfCounter = 0;
        const leftCubbies = Math.max(3, Math.round(innerH / 0.24));
        const leftCenterX = -innerW / 2 + leftColW / 2;
        for (let i = 1; i < leftCubbies; i++) {
            const sy = baseY + (innerH * i) / leftCubbies;
            const sid = `hutch_shelf_${++shelfCounter}`;
            addPanel(parent, leftCenterX, sy, shelfZ, leftColW, T, shelfD, mats.mat(sid, 'hutch_shelves', 'horiz'), BEVEL, {
                id: sid, group: 'hutch_shelves', label: ar ? `رف جانبي علوي ${i}` : `Left upper shelf ${i}`
            });
        }

        const rightSpanW = innerW - leftColW - T;
        const rightSpanCenterX = leftDivX + T / 2 + rightSpanW / 2;
        const mainShelfId = `hutch_shelf_${++shelfCounter}`;
        addPanel(parent, rightSpanCenterX, upperFloorY, shelfZ, rightSpanW, T, shelfD, mats.mat(mainShelfId, 'hutch_shelves', 'horiz'), BEVEL, {
            id: mainShelfId, group: 'hutch_shelves', label: ar ? 'الرف الرئيسي العلوي' : 'Main upper shelf'
        });

        addPanel(parent, rightDivX, upperFloorY + upperRowH / 2, shelfZ, T, upperRowH, shelfD, mats.mat('hutch_body', 'hutch_body', 'vert'), BEVEL, hutchBodyMeta);

        if (midColW > 0.14) {
            const midCenterX = (leftDivX + T / 2 + rightDivX - T / 2) / 2;
            const midShelves = upperRowH >= 0.44 ? 2 : 1;
            for (let s = 1; s <= midShelves; s++) {
                const sy = upperFloorY + (upperRowH * s) / (midShelves + 1);
                const sid = `hutch_shelf_${++shelfCounter}`;
                addPanel(parent, midCenterX, sy, shelfZ, midColW, T, shelfD, mats.mat(sid, 'hutch_shelves', 'horiz'), BEVEL, {
                    id: sid, group: 'hutch_shelves', label: ar ? `رف أوسط ${s}` : `Center shelf ${s}`
                });
            }
        }

        const cabCenterX = rightDivX + T / 2 + rightCabW / 2;
        const doorH = upperRowH - T * 0.5 - 0.008;
        const doorW = rightCabW - 0.006;
        const doorZ = hutchZ + hutchD / 2 - T / 2 - 0.002;
        const doorContrasts = mats.hexOf('hutch_door', 'hutch_door') !== mats.hexOf('hutch_body', 'hutch_body');
        addPanel(parent, cabCenterX, upperFloorY + upperRowH / 2, doorZ - T / 2 - 0.006, doorW - 0.006, doorH - 0.006, 0.006, mats.darkGap, 0.0005);
        addPanel(parent, cabCenterX, upperFloorY + upperRowH / 2, doorZ, doorW, doorH, T, mats.mat('hutch_door', 'hutch_door', 'horiz'), 0.0012, hutchDoorMeta);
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

        addPanel(parent, -W / 2 + T / 2, glideH + sideH / 2, 0, T, sideH, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addPanel(parent, W / 2 - T / 2, glideH + sideH / 2, 0, T, sideH, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addGlide(parent, -W / 2 + T / 2, D / 2 - 0.04, glideH, mats.glide);
        addGlide(parent, W / 2 - T / 2, D / 2 - 0.04, glideH, mats.glide);
        addGlide(parent, -W / 2 + T / 2, -D / 2 + 0.04, glideH, mats.glide);
        addGlide(parent, W / 2 - T / 2, -D / 2 + 0.04, glideH, mats.glide);
        addFloorContactAO(parent, 0, 0, W, D, 0.54);

        const innerW = W - T * 2;
        addPanel(parent, 0, H - T / 2, 0, innerW, T, D, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta);
        addPanel(parent, 0, baseY + T / 2, 0, innerW, T, D, mats.mat('body', 'body', 'horiz'), BEVEL, bodyMeta);
        addPanel(parent, 0, glideH + kickH / 2, D / 2 - 0.025, innerW, kickH, T, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addPanel(parent, 0, baseY + (H - baseY) / 2, -D / 2 + T_BCK / 2 + 0.005, innerW, H - baseY - T, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta);

        const innerH = H - baseY - T * 2;
        const shelfD = D - 0.014;
        const shelfZ = 0.002;
        const cols = Math.max(1, Math.round(W / 0.65));
        const rows = Math.max(2, Math.round(innerH / 0.34));

        for (let c = 1; c < cols; c++) {
            const x = -innerW / 2 + (innerW * c) / cols;
            addPanel(parent, x, baseY + T + innerH / 2, shelfZ, T, innerH, shelfD, mats.mat('dividers', 'dividers', 'vert'), BEVEL, divMeta);
        }

        const colW = (innerW - T * (cols - 1)) / cols;
        for (let r = 1; r < rows; r++) {
            const y = baseY + T + (innerH * r) / rows;
            for (let c = 0; c < cols; c++) {
                const cx = -innerW / 2 + colW / 2 + c * (colW + T);
                const sid = `case_shelf_${r}_${c + 1}`;
                const lbl = cols > 1
                    ? (ar ? `رف صف ${r} - عمود ${c + 1}` : `Shelf R${r} C${c + 1}`)
                    : (ar ? `رف ${r}` : `Shelf ${r}`);
                addPanel(parent, cx, y, shelfZ, colW, T, shelfD, mats.mat(sid, 'shelves', 'horiz'), BEVEL, {
                    id: sid, group: 'shelves', label: lbl
                });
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

        const legInsetX = Math.min(0.11, W * 0.10);
        const legInsetZ = Math.min(0.065, D * 0.18);
        const legXs = W >= 1.75 ? [-W / 2 + legInsetX, 0, W / 2 - legInsetX] : [-W / 2 + legInsetX, W / 2 - legInsetX];
        legXs.forEach((lx, idx) => {
            const tiltX = lx < -0.05 ? -0.07 : lx > 0.05 ? 0.07 : 0;
            addTaperedLeg(parent, lx, D / 2 - legInsetZ, legH, mats.metal, tiltX, 0.04);
            addTaperedLeg(parent, lx, -D / 2 + legInsetZ, legH, mats.metal, tiltX, -0.04);
            if (idx === 0) {
                addPanel(parent, 0, legH - 0.007, 0, W - legInsetX * 1.7, 0.012, D - legInsetZ * 1.8, mats.darkGap, 0.001);
            }
        });

        const carcassD = D - T;
        const carcassZ = -T / 2;
        addPanel(parent, 0, legH + bodyH - T_TOP / 2, 0, W, T_TOP, D, mats.mat('top', 'top', 'horiz'), 0.0014, topMeta);
        addPanel(parent, 0, legH + T / 2, 0, W, T, D, mats.mat('body', 'body', 'horiz'), 0.0012, bodyMeta);
        addPanel(parent, -W / 2 + T / 2, bodyY, 0, T, bodyH - T_TOP - T, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addPanel(parent, W / 2 - T / 2, bodyY, 0, T, bodyH - T_TOP - T, D, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
        addPanel(parent, 0, bodyY, -D / 2 + T_BCK / 2 + 0.005, W - T * 1.4, bodyH - T * 1.6, T_BCK, mats.mat('back', 'back', 'back'), 0.0008, backMeta);

        const innerW = W - T * 2;
        const innerH = bodyH - T_TOP - T;
        const innerCenterY = legH + T + innerH / 2;
        const cols = Math.max(2, Math.min(4, Math.round(W / 0.56)));
        const colW = (innerW - T * (cols - 1)) / cols;

        for (let c = 1; c < cols; c++) {
            const x = -innerW / 2 + colW * c + T * (c - 0.5);
            addPanel(parent, x, innerCenterY, carcassZ, T, innerH, carcassD - 0.008, mats.mat('body', 'body', 'vert'), BEVEL, bodyMeta);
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
                const doorGap = doorContrasts ? 0.007 : 0.004;
                const doorW = colW - doorGap * 2;
                const doorH = innerH - doorGap * 2;
                const doorZ = D / 2 - T / 2 - 0.002;
                addPanel(parent, cx, innerCenterY, doorZ, doorW, doorH, T, mats.mat(doorId, 'doors', 'horiz'), 0.0012, {
                    id: doorId, group: 'doors', label: doorLabel
                });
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
                        });
                    }
                }
                const portGeo = new THREE.CylinderGeometry(0.022, 0.022, 0.012, 20);
                portGeo.rotateX(Math.PI / 2);
                const port = new THREE.Mesh(portGeo, mats.darkGap);
                port.position.set(cx, innerCenterY + innerH * 0.14, -D / 2 + 0.012);
                parent.add(port);
            }
        }
    }

    // -------------------------------------------------------------------------
    // 6. Real-Scale Architectural Props (Toggleable "ديكور" for True Life Scale!)
    // -------------------------------------------------------------------------
    let showProps = true;

    // Shared prop materials (created once, zero leak)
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
        bookPages: new THREE.MeshStandardMaterial({ color: 0xf4efe6, roughness: 0.85 }),
        soil: new THREE.MeshStandardMaterial({ color: 0x2c221b, roughness: 0.95 }),
        leaf: new THREE.MeshPhysicalMaterial({ color: 0x3b633c, roughness: 0.46, clearcoat: 0.25, side: THREE.DoubleSide })
    };

    // Subtle soft wallpaper glow on laptop display so it feels alive without looking loud
    const screenCanvas = document.createElement('canvas');
    screenCanvas.width = 256; screenCanvas.height = 160;
    const scCtx = screenCanvas.getContext('2d');
    const scGrad = scCtx.createLinearGradient(0, 0, 256, 160);
    scGrad.addColorStop(0, '#0e1b2a');
    scGrad.addColorStop(0.55, '#19354d');
    scGrad.addColorStop(1, '#0c1622');
    scCtx.fillStyle = scGrad;
    scCtx.fillRect(0, 0, 256, 160);
    // Subtle soft warm glow orb on wallpaper
    const orb = scCtx.createRadialGradient(178, 64, 8, 178, 64, 72);
    orb.addColorStop(0, 'rgba(222, 178, 114, 0.34)');
    orb.addColorStop(1, 'rgba(222, 178, 114, 0)');
    scCtx.fillStyle = orb;
    scCtx.fillRect(0, 0, 256, 160);
    const laptopDisplayMat = new THREE.MeshPhysicalMaterial({
        map: new THREE.CanvasTexture(screenCanvas),
        emissiveMap: new THREE.CanvasTexture(screenCanvas),
        emissive: new THREE.Color(0xffffff),
        emissiveIntensity: 0.42,
        roughness: 0.08,
        clearcoat: 0.95,
        clearcoatRoughness: 0.06
    });
    laptopDisplayMat.map.colorSpace = THREE.SRGBColorSpace;
    laptopDisplayMat.emissiveMap.colorSpace = THREE.SRGBColorSpace;

    function addLaptopProp(parent, x, y, z, rotY = 0.06) {
        const g = new THREE.Group();
        g.position.set(x, y, z);
        g.rotation.y = rotY;
        const lw = 0.33, ld = 0.225, baseH = 0.009;

        // Anodized aluminum base
        const base = new THREE.Mesh(new RoundedBoxGeometry(lw, baseH, ld, 2, 0.0025), propMats.aluminum);
        base.position.y = baseH / 2 + 0.001;
        base.castShadow = true;
        base.receiveShadow = true;
        g.add(base);

        // Recessed keyboard well + trackpad
        const kb = new THREE.Mesh(new THREE.BoxGeometry(lw * 0.82, 0.002, ld * 0.46), propMats.keys);
        kb.position.set(0, baseH + 0.0012, -ld * 0.14);
        g.add(kb);
        const pad = new THREE.Mesh(new THREE.BoxGeometry(lw * 0.30, 0.0012, ld * 0.26), propMats.aluminum);
        pad.position.set(0, baseH + 0.0012, ld * 0.27);
        g.add(pad);

        // Hinged screen lid tilted open at 108°
        const lidPivot = new THREE.Group();
        lidPivot.position.set(0, baseH + 0.002, -ld / 2 + 0.004);
        lidPivot.rotation.x = -0.32; // slightly leaned back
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

        const coaster = new THREE.Mesh(new THREE.CylinderGeometry(0.044, 0.044, 0.004, 24), propMats.cork);
        coaster.position.y = 0.002;
        coaster.castShadow = true;
        coaster.receiveShadow = true;
        g.add(coaster);

        const body = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.033, 0.088, 24), propMats.ceramicWhite);
        body.position.y = 0.004 + 0.044;
        body.castShadow = true;
        body.receiveShadow = true;
        g.add(body);

        const liquid = new THREE.Mesh(new THREE.CylinderGeometry(0.032, 0.032, 0.004, 20), propMats.coffee);
        liquid.position.y = 0.084;
        g.add(liquid);

        const handle = new THREE.Mesh(new THREE.TorusGeometry(0.022, 0.0045, 10, 20, Math.PI), propMats.ceramicWhite);
        handle.rotation.z = -Math.PI / 2;
        handle.position.set(0.034, 0.050, 0);
        handle.castShadow = true;
        g.add(handle);

        parent.add(g);
    }

    function addBookStackProp(parent, x, y, z, standing = true, maxH = 0.21) {
        const g = new THREE.Group();
        g.position.set(x, y, z);
        const h1 = Math.min(0.20, maxH * 0.92);
        const h2 = Math.min(0.18, maxH * 0.84);
        const h3 = Math.min(0.21, maxH * 0.96);
        const books = [
            { w: 0.024, h: h1, d: 0.145, mat: propMats.book1 },
            { w: 0.020, h: h2, d: 0.140, mat: propMats.book2 },
            { w: 0.026, h: h3, d: 0.148, mat: propMats.book3 }
        ];
        if (standing) {
            let cx = 0;
            books.forEach((b, idx) => {
                const cover = new THREE.Mesh(new RoundedBoxGeometry(b.w, b.h, b.d, 1, 0.0015), b.mat);
                cover.position.set(cx + b.w / 2, b.h / 2, 0);
                if (idx === 2) { cover.rotation.z = -0.10; cover.position.x += 0.012; }
                cover.castShadow = true;
                cover.receiveShadow = true;
                g.add(cover);
                cx += b.w + 0.002;
            });
        } else {
            let cy = 0;
            books.slice(0, 2).forEach((b, idx) => {
                const cover = new THREE.Mesh(new RoundedBoxGeometry(b.h, b.w, b.d, 1, 0.0015), b.mat);
                cover.position.set(0, cy + b.w / 2, 0);
                cover.rotation.y = idx === 1 ? 0.09 : -0.04;
                cover.castShadow = true;
                cover.receiveShadow = true;
                g.add(cover);
                cy += b.w + 0.001;
            });
        }
        parent.add(g);
    }

    function addMiniPlantProp(parent, x, y, z) {
        const g = new THREE.Group();
        g.position.set(x, y, z);

        const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.038, 0.088, 22), propMats.ceramicSage);
        pot.position.y = 0.044;
        pot.castShadow = true;
        pot.receiveShadow = true;
        g.add(pot);

        const soil = new THREE.Mesh(new THREE.CylinderGeometry(0.044, 0.044, 0.008, 18), propMats.soil);
        soil.position.y = 0.084;
        g.add(soil);

        // Minimalist sculpted snake-plant / architectural succulent leaves
        const leaves = [
            { h: 0.13, w: 0.024, rx: 0.10, rz: 0.06, ry: 0.2, x: 0.00, z: 0.00 },
            { h: 0.11, w: 0.022, rx: -0.16, rz: -0.12, ry: 1.4, x: -0.014, z: 0.01 },
            { h: 0.10, w: 0.020, rx: 0.18, rz: -0.18, ry: 2.6, x: 0.015, z: -0.01 },
            { h: 0.085, w: 0.018, rx: -0.22, rz: 0.16, ry: 4.1, x: -0.01, z: -0.014 },
            { h: 0.095, w: 0.019, rx: 0.14, rz: 0.22, ry: 5.2, x: 0.014, z: 0.012 }
        ];
        leaves.forEach(lf => {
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
        const tvH = tvW * 0.5625; // 16:9 widescreen
        const standH = 0.068;
        const tvZ = -D * 0.06;

        const g = new THREE.Group();
        g.position.set(0, topY, tvZ);

        // Sleek V-shaped dark metal TV legs
        [-tvW * 0.34, tvW * 0.34].forEach(lx => {
            const foot = new THREE.Mesh(new RoundedBoxGeometry(0.014, 0.008, 0.17, 1, 0.002), blackMetalMat);
            foot.position.set(lx, 0.004, 0.01);
            foot.castShadow = true;
            g.add(foot);
            const neck = new THREE.Mesh(new THREE.BoxGeometry(0.014, standH, 0.014), blackMetalMat);
            neck.position.set(lx, standH / 2, -0.01);
            neck.castShadow = true;
            g.add(neck);
        });

        // Razor-thin bezel-less frame + reflective OLED screen glass
        const frame = new THREE.Mesh(new RoundedBoxGeometry(tvW, tvH, 0.018, 2, 0.003), blackMetalMat);
        frame.position.set(0, standH + tvH / 2, -0.012);
        frame.castShadow = true;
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

            // Tuck architectural books + mini succulent plant inside the upper hutch shelves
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

    // -------------------------------------------------------------------------
    // 7. 3D Architectural Dimension Lines + Crisp Projected RTL/LTR Badges
    // -------------------------------------------------------------------------
    let showDimensions = true;
    const dimAnchors = {
        w: new THREE.Vector3(),
        d: new THREE.Vector3(),
        h: new THREE.Vector3()
    };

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
        const geo = new THREE.BufferGeometry().setFromPoints(pts);
        dimGroup.add(new THREE.LineSegments(geo, dimLineMat));
    }

    function buildDimensionLines(W, D, H) {
        disposeGroup(dimGroup);
        const pad = 0.14;
        const tick = 0.028;
        const yFloor = 0.004;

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

        const hx = -W / 2 - pad;
        const hz = -D / 2;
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
        const cw = stage.clientWidth;
        const ch = stage.clientHeight;
        if (!cw || !ch) return;

        ['w', 'd', 'h'].forEach(k => {
            projVec.copy(dimAnchors[k]).project(camera);
            const el = dimLabels[k];
            if (projVec.z > 1) {
                el.style.opacity = '0';
                return;
            }
            const x = (projVec.x * 0.5 + 0.5) * cw;
            const y = (-projVec.y * 0.5 + 0.5) * ch;
            const clampedX = Math.max(36, Math.min(cw - 36, x));
            const clampedY = Math.max(24, Math.min(ch - 52, y));
            el.style.opacity = '1';
            el.style.transform = `translate3d(${clampedX.toFixed(1)}px, ${clampedY.toFixed(1)}px, 0) translate(-50%, -50%)`;
        });
    }

    // -------------------------------------------------------------------------
    // 8. Camera Presets, Smooth Tweening, Zoom & Toolbar
    // -------------------------------------------------------------------------
    let activePreset = 'iso';
    let currentRadius = 2.6;
    let zoomFactor = 1.0;
    let camTween = null;
    let currentCenterY = 0.4;

    const PRESETS = {
        iso:   { az: -0.48, pol: 1.24 }, // Eye-level architectural 3/4 showroom perspective
        front: { az: 0.0,   pol: 1.44 },
        side:  { az: -1.36, pol: 1.36 },
        top:   { az: -0.32, pol: 0.40 }
    };

    function computeFitDistance(W, D, H) {
        const radius = Math.sqrt(W * W + D * D + H * H) * 0.5;
        const fovRad = THREE.MathUtils.degToRad(camera.fov);
        const aspect = Math.max(0.7, camera.aspect || 1.25);
        const hFov = 2 * Math.atan(Math.tan(fovRad / 2) * aspect);
        const minFov = Math.min(fovRad, hFov);
        return (radius / Math.sin(minFov / 2)) * 1.24;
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
            return;
        }
        camTween = {
            startTime: performance.now(),
            duration: 420,
            fromPos: camera.position.clone(),
            toPos: endPos,
            fromTarget: controls.target.clone(),
            toTarget: endTarget
        };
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
        const nextPos = controls.target.clone().add(new THREE.Vector3().setFromSpherical(sph));
        camTween = {
            startTime: performance.now(),
            duration: 240,
            fromPos: camera.position.clone(),
            toPos: nextPos,
            fromTarget: controls.target.clone(),
            toTarget: controls.target.clone()
        };
    }

    controls.addEventListener('start', () => {
        camTween = null;
        if (hintEl) hintEl.classList.add('is-hidden');
    });

    const hintEl = document.createElement('div');
    hintEl.className = 'nb-3d-hint';
    hintEl.innerHTML = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg><span>${ar ? 'اسحب للدوران 360°' : 'Drag to rotate 360°'}</span>`;
    stage.appendChild(hintEl);

    const toolbar = document.createElement('div');
    toolbar.className = 'nb-3d-bar';
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', ar ? 'خيارات العرض ثلاثي الأبعاد' : '3D view controls');

    const viewButtons = [
        { id: 'iso',   label: ar ? 'منظور' : '3/4' },
        { id: 'front', label: ar ? 'أمامي' : 'Front' },
        { id: 'side',  label: ar ? 'جانبي' : 'Side' },
        { id: 'top',   label: ar ? 'علوي' : 'Top' }
    ];

    const presetGroup = document.createElement('div');
    presetGroup.className = 'nb-3d-group';
    const presetBtnMap = {};
    viewButtons.forEach(v => {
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
    propsBtn.title = ar ? 'إظهار أو إخفاء اللابتوب والديكور لتوضيح الحجم الحقيقي' : 'Toggle realistic scale props';
    propsBtn.addEventListener('click', () => {
        showProps = !showProps;
        propsBtn.classList.toggle('is-active', showProps);
        rebuild(false);
    });
    utilGroup.appendChild(propsBtn);

    const dimBtn = document.createElement('button');
    dimBtn.type = 'button';
    dimBtn.className = 'nb-3d-btn is-active';
    dimBtn.textContent = ar ? 'المقاسات' : 'Sizes';
    dimBtn.title = ar ? 'إظهار أو إخفاء خطوط المقاسات' : 'Toggle dimension lines';
    dimBtn.addEventListener('click', () => {
        showDimensions = !showDimensions;
        dimBtn.classList.toggle('is-active', showDimensions);
        dimGroup.visible = showDimensions;
        labelLayer.style.display = showDimensions ? '' : 'none';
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
    stage.appendChild(toolbar);

    // -------------------------------------------------------------------------
    // 9. State Sync, Dynamic Shadow Frustum, Smart Wall Fade & Render Loop
    // -------------------------------------------------------------------------
    function disposeGroup(group) {
        while (group.children.length > 0) {
            const child = group.children[0];
            group.remove(child);
            child.traverse(obj => {
                if (obj.geometry) obj.geometry.dispose();
            });
        }
    }

    const mixToggle = document.getElementById('nbMixToggle');
    const mixPanel = document.getElementById('nbMixPanel');
    const partChipsEl = document.getElementById('nbPartChips');
    const partPaletteEl = document.getElementById('nbPartPalette');
    const activePartLabelEl = document.getElementById('nbActivePartLabel');
    const resetPartsBtn = document.getElementById('nbResetParts');

    // Subtle glowing wireframe highlight box for the clicked/selected 3D part
    const highlightGroup = new THREE.Group();
    scene.add(highlightGroup);
    const highlightLineMat = new THREE.LineBasicMaterial({ color: 0xe6b84c, transparent: true, opacity: 0.95 });

    function flashPartHighlight(targetId) {
        highlightPartId = targetId;
        highlightUntil = performance.now() + 950;
        disposeGroup(highlightGroup);
        if (!targetId) return;
        const defs = PART_DEFS[checked('piece').value] || [];
        const def = defs.find(d => d.id === targetId);
        furnitureGroup.traverse(obj => {
            if (!obj.isMesh || !obj.userData.partId) return;
            const pid = obj.userData.partId;
            const gid = obj.userData.groupId;
            const match = pid === targetId || gid === targetId || (def && def.children && def.children.includes(pid)) || (def && def.prefix && pid.startsWith(def.prefix));
            if (match && obj.geometry) {
                const edges = new THREE.EdgesGeometry(obj.geometry, 35);
                const lines = new THREE.LineSegments(edges, highlightLineMat);
                lines.position.copy(obj.position);
                lines.scale.setScalar(1.008);
                highlightGroup.add(lines);
            }
        });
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

        // If painting a parent group, clear individual child overrides so the whole group takes the new colour cleanly
        if (def && def.children) {
            def.children.forEach(cid => delete partColors[cid]);
        }
        if (def && def.prefix) {
            Object.keys(partColors).forEach(k => { if (k.startsWith(def.prefix)) delete partColors[k]; });
        }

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

        // Ensure activePartId is valid for this piece (can also be a clicked individual sub-part!)
        const isKnownChip = defs.some(d => d.id === activePartId);
        const isClickedSub = Boolean(partLabelRegistry[activePartId]);
        if (!isKnownChip && !isClickedSub && defs.length) {
            activePartId = defs[0].id;
        }

        // Render clickable part chips + any individual clicked sub-part chip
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
                flashPartHighlight(item.id);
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

        // Render 6-colour palette buttons for the currently selected part
        partPaletteEl.innerHTML = '';
        PALETTE.forEach(col => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nb-pal-btn' + (col.hex.toLowerCase() === activeHex.toLowerCase() ? ' is-active' : '');
            btn.innerHTML = `<i class="nb-swatch" style="background:${col.hex}"></i><span>${ar ? col.ar : col.en}</span>`;
            btn.addEventListener('click', () => {
                setPartColor(kind, activePartId, col.hex);
                rebuild(false);
                renderPartCustomizerUI();
                flashPartHighlight(activePartId);
            });
            partPaletteEl.appendChild(btn);
        });
    }

    if (resetPartsBtn) {
        resetPartsBtn.addEventListener('click', () => {
            partColors = {};
            rebuild(false);
            renderPartCustomizerUI();
        });
    }

    // 3D Raycaster: click directly on ANY shelf, drawer, desktop, door, or panel to select & paint it!
    const raycaster = new THREE.Raycaster();
    const pointerNdc = new THREE.Vector2();
    let downX = 0, downY = 0;

    renderer.domElement.addEventListener('pointerdown', e => {
        downX = e.clientX;
        downY = e.clientY;
    });

    renderer.domElement.addEventListener('pointerup', e => {
        const moved = Math.hypot(e.clientX - downX, e.clientY - downY);
        if (moved > 5) return; // User was orbiting 360°, not clicking a part

        const rect = renderer.domElement.getBoundingClientRect();
        pointerNdc.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        pointerNdc.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(pointerNdc, camera);

        const hits = raycaster.intersectObjects(furnitureGroup.children, true);
        const hitMesh = hits.find(h => h.object && h.object.userData && h.object.userData.partId);
        if (!hitMesh) return;

        const pid = hitMesh.object.userData.partId;
        activePartId = pid;
        if (mixToggle && !mixToggle.checked) {
            mixToggle.checked = true;
        }
        renderPartCustomizerUI();
        flashPartHighlight(pid);
    });

    let lastPiece = null;

    function rebuild(reframe = false) {
        const kind = checked('piece').value;
        const colour = checked('colour').value;
        const [wCm, dCm, hCm] = ['w', 'd', 'h'].map(k => +form.elements[k].value);

        ['w', 'd', 'h'].forEach(k => {
            form.elements[k].nextElementSibling.textContent = form.elements[k].value + ' ' + cm;
        });

        const pieceChanged = kind !== lastPiece;
        if (pieceChanged) {
            partColors = {};
            const defs = PART_DEFS[kind] || [];
            activePartId = defs.length > 2 ? defs[2].id : (defs[0] ? defs[0].id : 'body');
        }

        const W = wCm / 100;
        const D = dCm / 100;
        const H = hCm / 100;
        const mats = getMaterials(colour);

        boardIndex = 0;
        partLabelRegistry = {};
        disposeGroup(furnitureGroup);

        if (kind === 'desk') buildDesk(furnitureGroup, W, D, H, mats);
        else if (kind === 'shelf') buildDeskWithShelves(furnitureGroup, W, D, H, mats);
        else if (kind === 'case') buildBookcase(furnitureGroup, W, D, H, mats);
        else if (kind === 'tv') buildTvUnit(furnitureGroup, W, D, H, mats);

        buildProps(kind, W, D, H);

        // Fit directional shadow camera tightly around current piece for maximum shadow sharpness
        const maxDim = Math.max(W, D, H, 1.0);
        const sc = maxDim * 1.15;
        keyLight.shadow.camera.left = -sc;
        keyLight.shadow.camera.right = sc;
        keyLight.shadow.camera.top = sc;
        keyLight.shadow.camera.bottom = -sc;
        keyLight.shadow.camera.updateProjectionMatrix();

        // Position architectural room wall cleanly behind the piece
        wallGroup.position.z = -D / 2 - 0.14;
        broadAoPlane.scale.set(W * 1.55, D * 1.75, 1);

        buildDimensionLines(W, D, H);
        dimLabels.w.textContent = `${wCm} ${cm}`;
        dimLabels.d.textContent = `${dCm} ${cm}`;
        dimLabels.h.textContent = `${hCm} ${cm}`;

        lastPiece = kind;
        renderPartCustomizerUI();

        const visualH = (kind === 'tv' && showProps) ? H + Math.min(W * 0.72, 1.24) * 0.5625 + 0.08 : H;

        if (reframe || pieceChanged) {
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
    }

    function limits() {
        const l = LIMITS[checked('piece').value];
        for (const k of ['w', 'd', 'h']) {
            const i = form.elements[k];
            [i.min, i.max] = l[k];
            i.value = l[k][2];
        }
    }

    function resize() {
        const w = stage.clientWidth || 560;
        const h = stage.clientHeight || 460;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }

    const ro = new ResizeObserver(() => resize());
    ro.observe(stage);
    resize();

    function animate(now) {
        requestAnimationFrame(animate);
        if (camTween) {
            const t = Math.min(1, (now - camTween.startTime) / camTween.duration);
            const ease = 1 - Math.pow(1 - t, 3);
            camera.position.lerpVectors(camTween.fromPos, camTween.toPos, ease);
            controls.target.lerpVectors(camTween.fromTarget, camTween.toTarget, ease);
            if (t >= 1) camTween = null;
        }
        controls.update();

        // Fade back wall smoothly away as user orbits behind the piece so 360° view is never blocked!
        const wallZ = wallGroup.position.z;
        const camForward = camera.position.z - wallZ;
        const wallAlpha = THREE.MathUtils.clamp((camForward - 0.15) / 0.55, 0, 1);
        wallGroup.visible = wallAlpha > 0.02;
        wallMat.opacity = wallAlpha * 0.96;
        skirtMat.opacity = wallAlpha * 0.96;

        // Smoothly fade out the golden selection outline after 950ms
        if (highlightPartId && highlightGroup.children.length) {
            const rem = (highlightUntil - now) / 950;
            if (rem <= 0) {
                disposeGroup(highlightGroup);
                highlightPartId = null;
            } else {
                highlightLineMat.opacity = Math.min(1, rem * 1.6);
            }
        }

        renderer.render(scene, camera);
        updateDimBadges();
    }

    form.addEventListener('input', e => {
        if (e.target.name === 'piece') {
            limits();
            rebuild(true);
        } else {
            if (e.target.name === 'custom_parts') {
                if (!mixToggle.checked) partColors = {};
                rebuild(false);
            } else {
                rebuild(false);
            }
        }
    });

    form.addEventListener('submit', e => {
        e.preventDefault();
        const v = k => form.elements[k].value;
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
            ? `مرحبا Nova Wood، عايز سعر قطعة على مقاسي:\nالقطعة: ${piece}\nالعرض: ${v('w')} سم\nالعمق: ${v('d')} سم\nالارتفاع: ${v('h')} سم\nاللون الأساسي: ${colourText}`
            : `Hello Nova Wood, please price a custom piece:\nPiece: ${piece}\nWidth: ${v('w')} cm\nDepth: ${v('d')} cm\nHeight: ${v('h')} cm\nBase colour: ${colourText}`;
        window.open(`https://wa.me/${form.dataset.wa}?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
    });

    limits();
    rebuild('instant');
    requestAnimationFrame(animate);

    function initSvgFallback() {
        if (!fallbackSvg) return;
        const KX = 0.42, KY = 0.3, T_S = 3;
        const shade = (hex, f) => '#' + [1, 3, 5].map(i => Math.round(parseInt(hex.substr(i, 2), 16) * f).toString(16).padStart(2, '0')).join('');
        function drawSvg() {
            const colour = checked('colour').value;
            const [w, d, h] = ['w', 'd', 'h'].map(k => +form.elements[k].value);
            ['w', 'd', 'h'].forEach(k => { form.elements[k].nextElementSibling.textContent = form.elements[k].value + ' ' + cm; });
            const s = Math.min(400 / (w + d * KX), 320 / (h + d * KY), 3.1);
            const ox = (560 - (w + d * KX) * s) / 2 - 14, oy = 372 - (320 - (h + d * KY) * s) / 2;
            const P = (x, y, z) => [(ox + (x + y * KX) * s).toFixed(1), (oy - (z + y * KY) * s).toFixed(1)].join(',');
            const face = (pts, f) => `<polygon points="${pts.join(' ')}" fill="${shade(colour, f)}" stroke="#0B2233" stroke-width="1.3" stroke-linejoin="round"/>`;
            fallbackSvg.innerHTML =
                face([P(0, 0, h - T_S), P(w, 0, h - T_S), P(w, d, h - T_S), P(0, d, h - T_S)], 1) +
                face([P(w, 0, 0), P(w, d, 0), P(w, d, h - T_S), P(w, 0, h - T_S)], 0.78) +
                face([P(0, 0, 0), P(w, 0, 0), P(w, 0, h - T_S), P(0, 0, h - T_S)], 0.92);
        }
        form.addEventListener('input', e => { if (e.target.name === 'piece') limits(); drawSvg(); });
        limits();
        drawSvg();
    }
})();
