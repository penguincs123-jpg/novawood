/* Nova Wood Cinematic Hero Motion Controller:
   - Seamless multi-shot Ken Burns video-like reel with progress bar & play/pause
   - Subtle 60fps golden sunlit dust motes & volumetric light sweep canvas
   - Smooth mouse-move parallax depth (respects prefers-reduced-motion) */
(function () {
    const hero = document.getElementById('nbHero');
    if (!hero) return;

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const slides = Array.from(hero.querySelectorAll('.nb-cinema-slide'));
    const tabBtns = Array.from(hero.querySelectorAll('.nb-reel-tab'));
    const toggleBtn = hero.querySelector('#nbReelToggle');
    const stage = hero.querySelector('.nb-cinema-stage');
    const canvas = hero.querySelector('#nbHeroCanvas');

    const DURATION = 6500; // ms per cinema shot
    let current = 0;
    let paused = reducedMotion;
    let elapsed = 0;
    let lastTick = performance.now();

    function activateSlide(index) {
        if (!slides.length) return;
        current = (index + slides.length) % slides.length;
        elapsed = 0;

        slides.forEach((el, i) => {
            const isNow = i === current;
            el.classList.toggle('is-active', isNow);
            if (isNow) {
                // Restart Ken Burns motion smoothly on activation
                el.classList.remove('is-running');
                void el.offsetWidth;
                el.classList.add('is-running');
            }
        });

        tabBtns.forEach((btn, i) => {
            const active = i === current;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            const fill = btn.querySelector('.nb-reel-fill');
            if (fill) {
                fill.style.transform = i < current ? 'scaleX(1)' : 'scaleX(0)';
            }
        });
    }

    function setPaused(nextPaused) {
        paused = nextPaused;
        hero.classList.toggle('is-paused', paused);
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
            toggleBtn.dataset.state = paused ? 'paused' : 'playing';
        }
        const vid = hero.querySelector('.nb-cinema-video');
        if (vid) {
            if (paused) vid.pause();
            else vid.play().catch(() => {});
        }
        lastTick = performance.now();
    }

    tabBtns.forEach((btn, i) => {
        btn.addEventListener('click', () => {
            activateSlide(i);
            lastTick = performance.now();
        });
    });

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => setPaused(!paused));
    }

    // Subtle pointer parallax on desktop
    let targetPx = 0, targetPy = 0, curPx = 0, curPy = 0;
    if (!reducedMotion && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
        hero.addEventListener('pointermove', e => {
            const r = hero.getBoundingClientRect();
            const nx = ((e.clientX - r.left) / r.width - 0.5) * 2;
            const ny = ((e.clientY - r.top) / r.height - 0.5) * 2;
            targetPx = nx * -10;
            targetPy = ny * -7;
        });
        hero.addEventListener('pointerleave', () => {
            targetPx = 0;
            targetPy = 0;
        });
    }

    // Ambient sunlit dust motes + gentle warm volumetric beam canvas
    let ctx = null;
    let cw = 0, ch = 0;
    const motes = [];

    function initCanvas() {
        if (!canvas || reducedMotion) return;
        ctx = canvas.getContext('2d');
        const resize = () => {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            cw = hero.clientWidth || 1200;
            ch = hero.clientHeight || 640;
            canvas.width = Math.round(cw * dpr);
            canvas.height = Math.round(ch * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        };
        resize();
        window.addEventListener('resize', resize, { passive: true });

        const count = cw < 700 ? 22 : 42;
        for (let i = 0; i < count; i++) {
            motes.push({
                x: Math.random() * cw,
                y: Math.random() * ch,
                r: 0.9 + Math.random() * 2.2,
                vx: 0.10 + Math.random() * 0.24,
                vy: -0.06 - Math.random() * 0.18,
                phase: Math.random() * Math.PI * 2,
                alpha: 0.16 + Math.random() * 0.38
            });
        }
    }

    function drawAmbient(now) {
        if (!ctx || !cw || !ch) return;
        ctx.clearRect(0, 0, cw, ch);

        // Soft drifting diagonal warm sunbeam shimmer
        const sweep = ((now * 0.00008) % 1);
        const bx = cw * (0.15 + sweep * 0.55);
        const beamGrad = ctx.createRadialGradient(bx, ch * 0.25, 10, bx, ch * 0.35, cw * 0.42);
        beamGrad.addColorStop(0, 'rgba(240, 186, 84, 0.09)');
        beamGrad.addColorStop(0.55, 'rgba(240, 186, 84, 0.03)');
        beamGrad.addColorStop(1, 'rgba(240, 186, 84, 0)');
        ctx.fillStyle = beamGrad;
        ctx.fillRect(0, 0, cw, ch);

        // Floating golden sunlit dust motes
        for (let i = 0; i < motes.length; i++) {
            const m = motes[i];
            if (!paused) {
                m.x += m.vx + Math.sin(now * 0.0005 + m.phase) * 0.08;
                m.y += m.vy;
                if (m.x > cw + 12) m.x = -12;
                if (m.y < -12) { m.y = ch + 12; m.x = Math.random() * cw; }
            }
            const twinkle = 0.55 + 0.45 * Math.sin(now * 0.0018 + m.phase);
            ctx.beginPath();
            ctx.arc(m.x, m.y, m.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255, 224, 160, ${(m.alpha * twinkle).toFixed(3)})`;
            ctx.fill();
        }
    }

    // Pause animation automatically when hero scrolls completely out of view (saves battery/GPU)
    let heroVisible = true;
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => {
            heroVisible = entries[0] ? entries[0].isIntersecting : true;
            lastTick = performance.now();
        }, { threshold: 0.02 });
        io.observe(hero);
    }

    function tick(now) {
        requestAnimationFrame(tick);
        const dt = Math.min(80, now - lastTick);
        lastTick = now;
        if (!heroVisible) return;

        // Smooth parallax interpolation
        if (stage && !reducedMotion) {
            curPx += (targetPx - curPx) * 0.06;
            curPy += (targetPy - curPy) * 0.06;
            stage.style.transform = `translate3d(${curPx.toFixed(2)}px, ${curPy.toFixed(2)}px, 0) scale(1.03)`;
        }

        // Advance cinema reel timer & live progress bar
        if (slides.length > 1 && !paused) {
            elapsed += dt;
            const ratio = Math.min(1, elapsed / DURATION);
            const activeTab = tabBtns[current];
            const fill = activeTab ? activeTab.querySelector('.nb-reel-fill') : null;
            if (fill) fill.style.transform = `scaleX(${ratio.toFixed(4)})`;
            if (elapsed >= DURATION) {
                activateSlide(current + 1);
            }
        }

        drawAmbient(now);
    }

    initCanvas();
    activateSlide(0);
    if (reducedMotion) setPaused(true);
    requestAnimationFrame(tick);
})();
