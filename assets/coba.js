// Penelusuran pohon yang sama dengan lib/c45.php, untuk percobaan di beranda.
(function () {
    const { pohon, vga, label, pendek } = JSON.parse(document.getElementById('muatan').textContent);
    const form = document.getElementById('saklar');
    const el = (tag, teks, kelas) => {
        const n = document.createElement(tag);
        if (teks !== undefined) n.textContent = teks;
        if (kelas) n.className = kelas;
        return n;
    };

    function klasifikasi(input) {
        const jalur = [];
        let simpul = pohon;
        while (simpul.atribut) {
            const nilai = input[simpul.atribut];
            jalur.push([simpul.atribut, nilai]);
            if (!simpul.cabang[nilai]) return { kelas: simpul.mayoritas, jalur };
            simpul = simpul.cabang[nilai];
        }
        return { kelas: simpul.kelas, jalur };
    }

    form.addEventListener('change', () => {
        const { kelas, jalur } = klasifikasi(Object.fromEntries(new FormData(form)));
        document.getElementById('jejak').replaceChildren(...jalur.map(([a, n], i) => {
            const li = el('li', undefined, 'muncul');
            li.style.animationDelay = i * 90 + 'ms';
            li.append(el('span', label[a]), el('b', pendek[a][n]));
            return li;
        }));
        const judul = document.getElementById('kelas');
        judul.textContent = kelas;
        document.getElementById('cocok').replaceChildren(...vga.filter(v => v.kelas === kelas).map(v => {
            const li = el('li');
            li.append(el('span', v.nama), el('span', 'Rp' + Number(v.harga).toLocaleString('id-ID'), 'num'));
            return li;
        }));
        window.efekHasil?.();
    });
})();
