<?php
require __DIR__ . '/lib/app.php';
$u = wajibLogin('pelanggan');

$galat = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $input = bacaAtribut($_POST);
    $pohon = bangunPohon(dataLatih());
    if (!$input) {
        $galat = 'Lengkapi keempat pilihan terlebih dahulu.';
    } elseif (!$pohon) {
        $galat = 'Data latih masih kosong. Minta admin toko mengisinya.';
    } else {
        $hasil = klasifikasi($pohon, $input);
        query('INSERT INTO konsultasi (id_user, budget, kebutuhan, resolusi, psu, kelas_hasil) VALUES (?, ?, ?, ?, ?, ?)',
            [$u['id_user'], $input['budget'], $input['kebutuhan'], $input['resolusi'], $input['psu'], $hasil['kelas']]);
        pergi('index.php?id=' . db()->lastInsertId());
    }
}

$konsultasi = null;
if (isset($_GET['id'])) {
    $konsultasi = query('SELECT * FROM konsultasi WHERE id_konsultasi = ? AND id_user = ?', [(int) $_GET['id'], $u['id_user']])->fetch() ?: null;
}

atas('Konsultasi');
?>
<h1>Cari VGA yang cocok</h1>
<p class="redup">Jawab empat pertanyaan tentang komputer Anda.</p>

<div class="dua">
    <form method="post" action="index.php" class="stock lembar form">
        <?= inputToken() ?>
        <?php if ($galat): ?><p class="galat" role="alert"><?= e($galat) ?></p><?php endif ?>
        <?php foreach (ATRIBUT as $kunci => $a): ?>
            <label for="<?= $kunci ?>"><?= $a['label'] ?></label>
            <?= pilihan($kunci, $a['nilai'], $_POST[$kunci] ?? $konsultasi[$kunci] ?? null) ?>
        <?php endforeach ?>
        <button class="btn btn--ink">Lihat rekomendasi</button>
    </form>

    <section class="stock lembar" aria-label="Hasil rekomendasi">
        <?php if (!$konsultasi): ?>
            <h2>Belum ada hasil</h2>
            <p class="redup">Isi formulir, lalu tekan Lihat rekomendasi. Jalur keputusan dan daftar VGA muncul di sini.</p>
        <?php else:
            $pohon = bangunPohon(dataLatih());
            $jalur = $pohon ? klasifikasi($pohon, $konsultasi)['jalur'] : [];
            $daftar = query('SELECT * FROM vga WHERE kelas = ? ORDER BY harga', [$konsultasi['kelas_hasil']])->fetchAll();
            ?>
            <h2>Jalur keputusan</h2>
            <ol class="jalur">
                <?php foreach ($jalur as [$atribut, $nilai]): ?>
                    <li><span class="redup"><?= ATRIBUT[$atribut]['label'] ?></span> <strong><?= e(ATRIBUT[$atribut]['nilai'][$nilai]) ?></strong></li>
                <?php endforeach ?>
            </ol>
            <p class="cap"><span class="ceklis" data-ceklis aria-hidden="true"></span><span data-coret="underline">Kelas <?= e($konsultasi['kelas_hasil']) ?></span></p>

            <h2>VGA di kelas ini</h2>
            <?php if (!$daftar): ?>
                <p class="redup">Belum ada VGA di kelas ini.</p>
            <?php else: ?>
                <div class="gulir"><table>
                    <thead><tr><th>Nama</th><th class="kanan">VRAM</th><th class="kanan">PSU minimal</th><th class="kanan">Harga</th></tr></thead>
                    <tbody>
                    <?php foreach ($daftar as $v): ?>
                        <tr><td><?= e($v['nama']) ?></td><td class="kanan fig"><?= (int) $v['vram'] ?> GB</td><td class="kanan fig"><?= (int) $v['daya_psu'] ?> W</td><td class="kanan fig"><?= rupiah($v['harga']) ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                </table></div>
                <p class="redup">Harga adalah data contoh. Tanyakan harga terbaru ke toko.</p>
            <?php endif ?>
        <?php endif ?>
    </section>
</div>
<script src="assets/vendor/rough-notation.iife.js"></script>
<script src="assets/vendor/lottie_light.min.js"></script>
<script src="assets/warna.js"></script>
<script src="assets/efek.js"></script>
<?php bawah();
