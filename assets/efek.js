// Latar Vanta.js, coretan Rough Notation, dan animasi centang Lottie.
(function () {
    const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sinyal = warnaToken('--color-accent');

    // Vanta.js: jaring titik di belakang hero
    const latar = document.querySelector('[data-vanta]');
    if (latar && window.VANTA && !diam) {
        try {
            VANTA.NET({
                el: latar, THREE: window.THREE,
                color: warnaToken('--point-lo').angka,
                backgroundColor: warnaToken('--color-paper').angka,
                points: 9, maxDistance: 21, spacing: 18,
                mouseControls: true, touchControls: false, gyroControls: false,
            });
        } catch (e) {
            console.warn('Vanta tidak dapat dijalankan:', e.message);
        }
    }

    // Rough Notation: coretan tangan saat elemen masuk layar
    const coretan = new Map();
    if (window.RoughNotation) {
        document.fonts.ready.then(() => {
            document.querySelectorAll('[data-coret]').forEach(el => {
                const a = RoughNotation.annotate(el, {
                    type: el.dataset.coret, color: sinyal.css, strokeWidth: 3, padding: el.dataset.coret === 'circle' ? 6 : 2,
                    multiline: true, animate: !diam, animationDuration: 900,
                });
                coretan.set(el, a);
                const lihat = new IntersectionObserver(([e]) => {
                    if (!e.isIntersecting) return;
                    lihat.disconnect();
                    setTimeout(() => a.show(), diam ? 0 : 1200);
                }, { threshold: 1 });
                lihat.observe(el);
            });
        });
    }

    // Lottie: lingkaran lalu tanda centang
    const tetap = k => ({ a: 0, k });
    const jejak = (dari, sampai) => ({
        ty: 'tm', m: 1, s: tetap(0), o: tetap(0),
        e: { a: 1, k: [{ t: dari, s: [0], o: { x: [0.3], y: [0] }, i: { x: [0.2], y: [1] } }, { t: sampai, s: [100] }] },
    });
    const lapis = (ind, bentuk, dari, sampai) => ({
        ty: 4, ind, ip: 0, op: 60, st: 0,
        ks: { o: tetap(100), r: tetap(0), p: tetap([50, 50, 0]), a: tetap([0, 0, 0]), s: tetap([100, 100, 100]) },
        shapes: [{
            ty: 'gr', it: [
                bentuk, jejak(dari, sampai),
                { ty: 'st', c: tetap([...sinyal.rgb, 1]), o: tetap(100), w: tetap(7), lc: 2, lj: 2 },
                { ty: 'tr', p: tetap([0, 0]), a: tetap([0, 0]), s: tetap([100, 100]), r: tetap(0), o: tetap(100) },
            ],
        }],
    });
    const centang = {
        v: '5.7.0', fr: 60, ip: 0, op: 60, w: 100, h: 100, assets: [],
        layers: [
            lapis(1, { ty: 'sh', ks: tetap({ c: false, v: [[-20, 2], [-6, 16], [22, -13]], i: [[0, 0], [0, 0], [0, 0]], o: [[0, 0], [0, 0], [0, 0]] }) }, 24, 48),
            lapis(2, { ty: 'el', p: tetap([0, 0]), s: tetap([84, 84]) }, 0, 32),
        ],
    };
    const animasi = window.lottie ? [...document.querySelectorAll('[data-ceklis]')].map(container => {
        const a = lottie.loadAnimation({ container, renderer: 'svg', loop: false, autoplay: !diam, animationData: structuredClone(centang) });
        if (diam) a.addEventListener('DOMLoaded', () => a.goToAndStop(59, true));
        return a;
    }) : [];

    // dipanggil saat hasil di beranda berubah
    window.efekHasil = () => {
        if (!diam) animasi.forEach(a => a.goToAndPlay(0, true));
        const a = coretan.get(document.querySelector('[data-hasil]'));
        if (!a) return;
        a.hide();
        setTimeout(() => a.show(), diam ? 0 : 450);
    };
})();
