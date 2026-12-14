// Model kartu grafis 3D (Three.js): bisa diputar dengan geser dan dibongkar per lapisan.
(function () {
    const kanvas = document.querySelector('[data-kartu3d]');
    if (!kanvas || !window.THREE) return;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas: kanvas, antialias: true, alpha: true });
    } catch (e) {
        // Tanpa WebGL: pakai versi awan titik.
        kanvas.removeAttribute('data-kartu3d');
        kanvas.setAttribute('data-awan', '');
        const s = document.createElement('script');
        s.src = 'assets/awan.js';
        document.body.appendChild(s);
        document.querySelector('[data-bongkar]')?.remove();
        return;
    }
    renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 2));

    const W = n => warnaToken(n).angka;
    const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const scene = new THREE.Scene();
    const kamera = new THREE.PerspectiveCamera(28, 1, 0.1, 100);

    const logam = (warna, kasar = 0.38, metal = 0.75) => new THREE.MeshStandardMaterial({ color: warna, roughness: kasar, metalness: metal });
    const gelap = logam(W('--color-rule-2'));
    const hitam = logam(W('--color-paper-3'), 0.6, 0.4);
    const perak = logam(W('--point-mid'), 0.3, 0.85);
    const nyala = new THREE.MeshBasicMaterial({ color: W('--color-accent') });
    const garis = new THREE.LineBasicMaterial({ color: W('--point-mid'), transparent: true, opacity: 0.55 });

    const kartu = new THREE.Group();
    scene.add(kartu);
    const lapisan = {};
    for (const n of ['papan', 'pendingin', 'penutup', 'kipas']) kartu.add((lapisan[n] = new THREE.Group()));

    const kotak = (grup, w, h, d, x, y, z, bahan, tepi) => {
        const g = new THREE.BoxGeometry(w, h, d);
        const m = new THREE.Mesh(g, bahan);
        m.position.set(x, y, z);
        if (tepi) m.add(new THREE.LineSegments(new THREE.EdgesGeometry(g), garis));
        grup.add(m);
        return m;
    };

    // papan sirkuit, konektor PCIe, braket
    kotak(lapisan.papan, 6, 2.5, 0.07, 0, 0, -0.36, hitam, true);
    for (let i = 0; i < 34; i++) {
        if (i === 9) continue;
        kotak(lapisan.papan, 0.05, 0.26, 0.04, -1.9 + i * 0.082, -1.38, -0.36, nyala);
    }
    for (let i = 0; i < 7; i++) kotak(lapisan.papan, 1.6 - (i % 3) * 0.35, 0.018, 0.01, 1.7, -0.9 + i * 0.3, -0.405, nyala);
    kotak(lapisan.papan, 0.8, 0.8, 0.1, 0, 0, -0.29, perak, true);
    kotak(lapisan.papan, 0.09, 3.05, 0.85, -3.12, -0.1, 0, perak, true);

    // sirip pendingin dan pipa panas
    for (let i = 0; i < 46; i++) kotak(lapisan.pendingin, 0.035, 2.34, 0.4, -2.82 + i * 0.125, 0, -0.07, perak);
    for (const y of [-0.75, 0, 0.75]) {
        const pipa = new THREE.Mesh(new THREE.CylinderGeometry(0.075, 0.075, 5.8, 16), logam(W('--color-ink-2'), 0.2, 1));
        pipa.rotation.z = Math.PI / 2;
        pipa.position.set(0, y, -0.2);
        lapisan.pendingin.add(pipa);
    }

    // penutup depan berlubang dua
    const bentuk = new THREE.Shape();
    const r = 0.22, lx = 3.05, ly = 1.3;
    bentuk.moveTo(-lx + r, -ly);
    bentuk.lineTo(lx - r, -ly);
    bentuk.quadraticCurveTo(lx, -ly, lx, -ly + r);
    bentuk.lineTo(lx, ly - r);
    bentuk.quadraticCurveTo(lx, ly, lx - r, ly);
    bentuk.lineTo(-lx + r, ly);
    bentuk.quadraticCurveTo(-lx, ly, -lx, ly - r);
    bentuk.lineTo(-lx, -ly + r);
    bentuk.quadraticCurveTo(-lx, -ly, -lx + r, -ly);
    const PUSAT = [-1.45, 1.45];
    for (const x of PUSAT) {
        const lubang = new THREE.Path();
        lubang.absarc(x, 0, 1.1, 0, Math.PI * 2, true);
        bentuk.holes.push(lubang);
    }
    const geoTutup = new THREE.ExtrudeGeometry(bentuk, { depth: 0.2, bevelEnabled: true, bevelSize: 0.03, bevelThickness: 0.03, bevelSegments: 2, curveSegments: 48 });
    const tutup = new THREE.Mesh(geoTutup, gelap);
    tutup.position.z = 0.16;
    tutup.add(new THREE.LineSegments(new THREE.EdgesGeometry(geoTutup, 35), garis));
    lapisan.penutup.add(tutup);
    for (const s of [-1, 1]) {
        const strip = kotak(lapisan.penutup, 0.06, 0.9, 0.02, s * 0.12, s * 0.5, 0.41, nyala);
        strip.rotation.z = -0.35;
    }
    kotak(lapisan.penutup, 1.7, 0.045, 0.05, 1.2, 1.31, 0.3, nyala);

    // kipas
    const bilah = new THREE.Shape();
    bilah.moveTo(0.22, -0.09);
    bilah.quadraticCurveTo(0.7, -0.22, 1.0, 0.16);
    bilah.quadraticCurveTo(0.99, 0.34, 0.88, 0.44);
    bilah.quadraticCurveTo(0.62, 0.1, 0.22, 0.1);
    const geoBilah = new THREE.ExtrudeGeometry(bilah, { depth: 0.025, bevelEnabled: false, curveSegments: 24 });
    const bahanBilah = logam(W('--point-lo'), 0.35, 0.65);
    const baling = [];
    for (const x of PUSAT) {
        const rotor = new THREE.Group();
        for (let i = 0; i < 11; i++) {
            const lengan = new THREE.Group();
            lengan.rotation.z = (i / 11) * Math.PI * 2;
            const b = new THREE.Mesh(geoBilah, bahanBilah);
            b.rotation.x = 0.2;
            b.add(new THREE.LineSegments(new THREE.EdgesGeometry(geoBilah, 40), garis));
            lengan.add(b);
            rotor.add(lengan);
        }
        const poros = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.3, 0.16, 40), gelap);
        poros.rotation.x = Math.PI / 2;
        poros.position.z = 0.04;
        rotor.add(poros, new THREE.Mesh(new THREE.TorusGeometry(0.17, 0.014, 8, 48), nyala));
        rotor.children[rotor.children.length - 1].position.z = 0.13;
        rotor.position.set(x, 0, 0.28);
        lapisan.kipas.add(rotor);
        baling.push(rotor);
        const cincin = new THREE.Mesh(new THREE.TorusGeometry(1.13, 0.022, 12, 100), nyala);
        cincin.position.set(x, 0, 0.41);
        lapisan.kipas.add(cincin);
    }

    scene.add(new THREE.HemisphereLight(W('--point-hi'), W('--color-paper'), 0.85));
    const utama = new THREE.DirectionalLight(W('--point-hi'), 1.1);
    utama.position.set(3, 4, 6);
    scene.add(utama);
    const sinyal = new THREE.PointLight(W('--color-accent'), 0.65, 11);
    sinyal.position.set(-2.5, -2.8, 3.6);
    scene.add(sinyal);

    // geser untuk memutar
    let geserY = 0, geserX = 0, seret = null;
    kanvas.addEventListener('pointerdown', e => { seret = [e.clientX, e.clientY]; kanvas.setPointerCapture(e.pointerId); });
    kanvas.addEventListener('pointermove', e => {
        if (!seret) return;
        geserY += (e.clientX - seret[0]) * 0.008;
        geserX = Math.max(-0.8, Math.min(0.8, geserX + (e.clientY - seret[1]) * 0.005));
        seret = [e.clientX, e.clientY];
        if (diam) gambar(performance.now());
    });
    for (const n of ['pointerup', 'pointercancel']) kanvas.addEventListener(n, () => (seret = null));

    let target = 0, bongkar = 0;
    const tombol = document.querySelector('[data-bongkar]');
    tombol?.addEventListener('click', () => {
        target = target ? 0 : 1;
        tombol.textContent = target ? 'Rakit lagi' : 'Bongkar kartu';
        tombol.setAttribute('aria-pressed', String(!!target));
        if (diam) { bongkar = target; gambar(performance.now()); }
    });

    const label = [...kanvas.parentElement.querySelectorAll('[data-titik]')].map(el => ({ el, p: new THREE.Vector3(...el.dataset.titik.split(',').map(Number)) }));
    const v = new THREE.Vector3();

    function ukur() {
        const w = kanvas.clientWidth, h = kanvas.clientHeight;
        if (!w || !h) return;
        renderer.setSize(w, h, false);
        kamera.aspect = w / h;
        const setengah = Math.tan((kamera.fov * Math.PI) / 360);
        kamera.position.z = Math.max(4.2 / (2 * setengah) + 1, 8.4 / (2 * setengah * kamera.aspect));
        kamera.updateProjectionMatrix();
    }

    let lalu = 0;
    function gambar(ms) {
        const t = diam ? 3 : ms / 1000;
        const dt = Math.min(0.05, (ms - lalu) / 1000);
        lalu = ms;
        bongkar += (target - bongkar) * Math.min(1, dt * 5);
        kartu.rotation.y = -0.5 + Math.sin(t * 0.35) * 0.28 + geserY - bongkar * 0.35;
        kartu.rotation.x = 0.22 + geserX;
        kartu.position.y = Math.sin(t * 0.9) * 0.07;
        lapisan.papan.position.z = -bongkar * 1.25;
        lapisan.pendingin.position.z = -bongkar * 0.3;
        lapisan.penutup.position.z = bongkar * 0.75;
        lapisan.kipas.position.z = bongkar * 1.7;
        if (!diam) baling.forEach(b => (b.rotation.z -= dt * 7));
        renderer.render(scene, kamera);
        for (const { el, p } of label) {
            v.copy(p).applyMatrix4(kartu.matrixWorld).project(kamera);
            el.style.transform = `translate(${Math.round((v.x * 0.5 + 0.5) * kanvas.clientWidth)}px, ${Math.round((-v.y * 0.5 + 0.5) * kanvas.clientHeight)}px)`;
            el.classList.toggle('siap', bongkar < 0.2);
        }
    }

    let terlihat = true, raf = 0;
    function putar(ms) {
        gambar(ms);
        raf = terlihat && !diam ? requestAnimationFrame(putar) : 0;
    }
    const mulai = () => { if (!raf) raf = requestAnimationFrame(putar); };
    ukur();
    mulai();
    new ResizeObserver(() => { ukur(); gambar(performance.now()); }).observe(kanvas);
    new IntersectionObserver(([e]) => { terlihat = e.isIntersecting; if (terlihat) mulai(); }).observe(kanvas);
})();
