// Kartu grafis sebagai awan titik: berputar pelan, kipas berputar, garis pindai lewat.
(function () {
    const kanvas = document.querySelector('[data-awan]');
    if (!kanvas) return;
    const ctx = kanvas.getContext('2d');
    const gaya = getComputedStyle(document.documentElement);
    const warna = ['--point-lo', '--point-mid', '--point-hi', '--color-accent'].map(n => gaya.getPropertyValue(n).trim());
    const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const titik = [];
    const T = (x, y, z, c, kipas) => titik.push({ x, y, z, c, kipas });
    const acak = (() => { let s = 7; return () => (s = (s * 16807) % 2147483647) / 2147483647; })();
    const KIPAS = [-1.35, 1.35];
    const R = 1.05;

    // papan sirkuit dan penutup depan
    for (let x = -3; x <= 3; x += 0.075) {
        for (let y = -1.25; y <= 1.25; y += 0.075) {
            T(x + acak() * 0.02, y + acak() * 0.02, -0.38, 0);
            if (KIPAS.every(k => Math.hypot(x - k, y) > R + 0.07) && acak() > 0.25) T(x, y, 0.34, Math.abs(x) < 0.22 ? 1 : 0);
        }
    }
    // rusuk tepi
    for (const z of [-0.38, 0.34]) {
        for (let x = -3; x <= 3; x += 0.022) { T(x, 1.28, z, 2); T(x, -1.28, z, 2); }
        for (let y = -1.28; y <= 1.28; y += 0.022) { T(-3, y, z, 2); T(3, y, z, 2); }
    }
    for (const x of [-3, 3]) for (const y of [-1.28, 1.28]) for (let z = -0.38; z <= 0.34; z += 0.03) T(x, y, z, 2);
    // sirip pendingin
    for (let x = -2.88; x <= 2.9; x += 0.13) {
        for (let z = -0.3; z <= 0.26; z += 0.05) { T(x, 1.27, z, 1); T(x, -1.27, z, 0); }
    }
    // kipas
    for (const k of KIPAS) {
        for (let a = 0; a < Math.PI * 2; a += 0.022) { T(k + Math.cos(a) * R, Math.sin(a) * R, 0.38, 2); T(k + Math.cos(a) * (R + 0.07), Math.sin(a) * (R + 0.07), 0.34, 1); }
        for (let i = 0; i < 260; i++) { const r = Math.sqrt(acak()) * 0.27, a = acak() * Math.PI * 2; T(k + Math.cos(a) * r, Math.sin(a) * r, 0.42, 2, { k, r, a, tetap: true }); }
        for (let b = 0; b < 9; b++) {
            for (let r = 0.3; r < 0.98; r += 0.025) {
                for (let l = 0; l < 0.34; l += 0.045) {
                    const a = (b / 9) * Math.PI * 2 + r * 0.9 + l;
                    T(0, 0, 0.36 + l * 0.12, l < 0.05 ? 2 : 1, { k, r, a });
                }
            }
        }
    }
    // konektor PCIe (sinyal) dan braket
    for (let x = -1.9; x <= 0.9; x += 0.05) {
        if (x > -1.15 && x < -0.98) continue;
        for (let y = -1.62; y <= -1.38; y += 0.04) T(x, y, -0.38, 3);
    }
    for (let y = -1.7; y <= 1.45; y += 0.05) for (let z = -0.45; z <= 0.5; z += 0.07) T(-3.17, y, z, 1);

    let lebar = 0, tinggi = 0, miringX = 0, miringY = 0, terlihat = true, raf = 0;
    const label = [...kanvas.parentElement.querySelectorAll('[data-titik]')].map(el => ({ el, p: el.dataset.titik.split(',').map(Number) }));

    function ukur() {
        const d = Math.min(devicePixelRatio || 1, 2);
        lebar = kanvas.clientWidth; tinggi = kanvas.clientHeight;
        kanvas.width = lebar * d; kanvas.height = tinggi * d;
        ctx.setTransform(d, 0, 0, d, 0, 0);
    }

    function gambar(ms) {
        const t = diam ? 3.2 : ms / 1000;
        const yaw = -0.45 + Math.sin(t * 0.22) * 0.38 + miringX;
        const pitch = 0.3 + miringY;
        const cy = Math.cos(yaw), sy = Math.sin(yaw), cp = Math.cos(pitch), sp = Math.sin(pitch);
        const skala = Math.min(lebar / 6.8, tinggi / 4.4);
        const pindai = ((t % 6.5) / 6.5) * 10 - 5;
        const proyeksi = (x, y, z) => {
            const x1 = x * cy + z * sy, z1 = -x * sy + z * cy;
            const y2 = y * cp - z1 * sp, z2 = y * sp + z1 * cp;
            const f = 11 / (11 - z2);
            return [lebar / 2 + x1 * skala * f, tinggi / 2 - y2 * skala * f, z2, f];
        };
        ctx.clearRect(0, 0, lebar, tinggi);
        for (const p of titik) {
            let x = p.x, y = p.y;
            if (p.kipas) {
                const a = p.kipas.a + (p.kipas.tetap ? 0 : t * 2.1);
                x = p.kipas.k + Math.cos(a) * p.kipas.r;
                y = Math.sin(a) * p.kipas.r;
            }
            const [px, py, z, f] = proyeksi(x, y, p.z);
            const kena = Math.abs(x - pindai) < 0.16;
            ctx.globalAlpha = kena ? 1 : Math.max(0.25, Math.min(1, 0.72 + z * 0.22));
            ctx.fillStyle = warna[kena && p.c !== 3 ? 2 : p.c];
            const s = (kena ? 2.1 : 1.35) * f * Math.max(0.75, skala / 120);
            ctx.fillRect(px, py, s, s);
        }
        ctx.globalAlpha = 1;
        for (const { el, p } of label) {
            const [px, py] = proyeksi(...p);
            el.style.transform = `translate(${Math.round(px)}px, ${Math.round(py)}px)`;
            el.classList.add('siap');
        }
    }

    function putar(ms) {
        gambar(ms);
        raf = terlihat && !diam ? requestAnimationFrame(putar) : 0;
    }
    const mulai = () => { if (!raf) raf = requestAnimationFrame(putar); };

    ukur();
    mulai();
    new ResizeObserver(() => { ukur(); gambar(performance.now()); }).observe(kanvas);
    new IntersectionObserver(([e]) => { terlihat = e.isIntersecting; if (terlihat) mulai(); }).observe(kanvas);
    if (!diam) {
        addEventListener('pointermove', e => {
            miringX = (e.clientX / innerWidth - 0.5) * 0.35;
            miringY = (e.clientY / innerHeight - 0.5) * 0.18;
        }, { passive: true });
    }
})();
