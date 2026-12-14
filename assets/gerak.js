// GSAP: animasi masuk dan saat digulir. Motion: pantulan pegas saat berinteraksi.
(function () {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const ada = s => document.querySelector(s);

    if (window.gsap) {
        if (window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);
        const gulir = (pemicu, mulai = 'top 78%') => ({ scrollTrigger: { trigger: pemicu, start: mulai, once: true } });
        const naik = { y: 40, opacity: 0, duration: 0.8, ease: 'power3.out', clearProps: 'transform,opacity' };

        // beranda: pembuka hero
        if (ada('.pahlawan')) {
            gsap.timeline({ defaults: { ease: 'power3.out' } })
                .from('.atas__isi > *', { y: -16, opacity: 0, duration: 0.4, stagger: 0.05, clearProps: 'transform,opacity' })
                .from('.pahlawan__teks > *', { y: 36, opacity: 0, duration: 0.7, stagger: 0.1, clearProps: 'transform,opacity' }, '<0.1')
                .from('.pahlawan .awan', { scale: 0.85, opacity: 0, duration: 1.1, clearProps: 'transform,opacity' }, '<');
        }

        if (window.ScrollTrigger) {
            if (ada('.coba__isi')) {
                gsap.from('.saklar fieldset', { ...naik, stagger: 0.1, ...gulir('.coba__isi') });
                gsap.from('.hasil', { ...naik, delay: 0.2, ...gulir('.coba__isi') });
            }
            if (ada('.batang')) {
                gsap.from('.batang i', { scaleX: 0, duration: 1.2, stagger: 0.15, ease: 'power4.out', ...gulir('.batang') });
                // angka gain ratio menghitung naik
                document.querySelectorAll('.batang b').forEach((el, i) => {
                    const akhir = parseFloat(el.textContent.replace(',', '.'));
                    const n = { v: 0 };
                    const tulis = () => (el.textContent = n.v.toFixed(4).replace('.', ','));
                    gsap.to(n, { v: akhir, duration: 1.2, delay: i * 0.15, ease: 'power4.out', onStart: tulis, onUpdate: tulis, ...gulir('.batang') });
                });
            }
            if (ada('.daftar')) gsap.from('.daftar tbody tr', { x: -32, opacity: 0, duration: 0.5, stagger: 0.05, ease: 'power2.out', clearProps: 'transform,opacity', ...gulir('.daftar .gulir', 'top 85%') });
            if (ada('.tutup')) gsap.from('.tutup__isi > *', { ...naik, stagger: 0.12, ...gulir('.tutup', 'top 90%') });
        }

        // aplikasi: panel, baris tabel, dan angka dashboard
        if (ada('.bar')) {
            gsap.from('main .angka > div', { y: 24, opacity: 0, duration: 0.5, stagger: 0.08, ease: 'power3.out', clearProps: 'transform,opacity' });
            gsap.from('main tbody tr', { x: -20, opacity: 0, duration: 0.35, stagger: { amount: 0.5 }, ease: 'power2.out', clearProps: 'transform,opacity' });
            document.querySelectorAll('.angka dd').forEach(el => {
                gsap.from(el, { textContent: 0, duration: 1, ease: 'power2.out', snap: { textContent: 1 } });
            });
        }
    }

    // Lenis: gulir halus di beranda, disinkronkan dengan ScrollTrigger
    if (window.Lenis && ada('.pahlawan')) {
        const lenis = new Lenis({ anchors: true, lerp: 0.09 });
        if (window.gsap && window.ScrollTrigger) {
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add(waktu => lenis.raf(waktu * 1000));
            gsap.ticker.lagSmoothing(0);
        } else {
            const putar = waktu => { lenis.raf(waktu); requestAnimationFrame(putar); };
            requestAnimationFrame(putar);
        }
    }

    if (window.Motion) {
        const { animate, stagger } = Motion;
        const pegas = { type: 'spring', stiffness: 420, damping: 18 };

        // pilihan di beranda: tombol membal, hasil masuk bergiliran
        ada('#saklar')?.addEventListener('change', e => {
            animate(e.target.nextElementSibling, { scale: [0.86, 1] }, pegas);
            animate('#kelas', { scale: [0.7, 1] }, pegas);
            animate('#cocok li', { opacity: [0, 1], x: [28, 0] }, { delay: stagger(0.07), duration: 0.4 });
        });

        // tombol bongkar dan menu aplikasi membal saat ditekan
        document.querySelectorAll('[data-bongkar], .bar nav a').forEach(el => {
            el.addEventListener('pointerdown', () => animate(el, { scale: 0.92 }, { duration: 0.1 }));
            for (const n of ['pointerup', 'pointerleave']) el.addEventListener(n, () => animate(el, { scale: 1 }, pegas));
        });
    }
})();
