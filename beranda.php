<?php
require __DIR__ . '/lib/app.php';

$data = dataLatih();
$pohon = bangunPohon($data);
$vga = query("SELECT nama, kelas, vram, daya_psu, harga FROM vga ORDER BY harga")->fetchAll();
$awal = ['budget' => 'Sedang', 'kebutuhan' => 'Gaming', 'resolusi' => 'FHD', 'psu' => 'Cukup'];
$hasil = $pohon ? klasifikasi($pohon, $awal) : null;
$cocok = $hasil ? array_values(array_filter($vga, fn($v) => $v['kelas'] === $hasil['kelas'])) : [];

$rasio = [];
if ($data) {
    foreach (ATRIBUT as $kunci => $a) {
        $rasio[$a['label']] = hitungAtribut($data, $kunci)['gainRatio'];
    }
    arsort($rasio);
}
$pendek = ['budget' => ['Rendah' => 'Di bawah 3 jt', 'Sedang' => '3 sampai 6 jt', 'Tinggi' => 'Di atas 6 jt'],
    'kebutuhan' => ['Office' => 'Kantor', 'Gaming' => 'Game', 'Editing' => 'Edit video'],
    'resolusi' => ['HD' => 'HD', 'FHD' => 'Full HD', 'QHD' => 'QHD'],
    'psu' => ['Kecil' => 'Di bawah 450 W', 'Cukup' => '450 sampai 650 W', 'Besar' => 'Di atas 650 W']];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pilih VGA - rekomendasi kartu grafis</title>
<link href="https://fonts.googleapis.com/css2?family=Geologica:wght,CRSV,SHRP@200..500,0,0..100&display=swap" rel="stylesheet">
<link href="assets/beranda.css" rel="stylesheet">
</head>
<body>
<header class="atas">
    <nav class="container atas__isi" aria-label="Menu utama">
        <a class="merek" href="beranda.php">Pilih VGA</a>
        <a class="atas__tautan" href="#coba">Coba</a>
        <a class="atas__tautan" href="#daftar">Daftar VGA</a>
        <a class="atas__masuk" href="login.php">Masuk</a>
    </nav>
</header>

<main>
<section class="pahlawan" data-vanta>
    <div class="container pahlawan__isi">
        <div class="pahlawan__teks">
            <h1>VGA yang pas, <span data-coret="underline">tanpa menebak</span>.</h1>
            <p class="lead">Jawab empat pertanyaan, dapat rekomendasi lengkap dengan alasannya.</p>
            <div class="aksi-baris">
                <a class="btn" href="login.php">Mulai konsultasi</a>
                <a class="btn btn--line" href="#coba">Coba tanpa akun</a>
            </div>
        </div>
        <div class="awan">
            <canvas data-kartu3d role="img" aria-label="Model tiga dimensi sebuah kartu grafis, geser untuk memutar"></canvas>
            <button type="button" class="btn btn--line bongkar" data-bongkar aria-pressed="false">Bongkar kartu</button>
            <div class="panggil" data-titik="1.45,1.13,0.41"><span>VGA terdaftar</span><b><?= count($vga) ?></b></div>
            <div class="panggil panggil--bawah panggil--sinyal" data-titik="-0.4,-1.5,-0.36"><span>Data latih</span><b><?= count($data) ?></b></div>
        </div>
    </div>
</section>

<section class="coba" id="coba">
    <div class="container">
        <h2>Ganti jawaban, lihat keputusannya.</h2>
        <?php if (!$pohon): ?>
            <p class="lead">Data latih masih kosong.</p>
        <?php else: ?>
        <div class="coba__isi">
            <form class="saklar" id="saklar">
                <?php foreach (ATRIBUT as $kunci => $a): ?>
                    <fieldset>
                        <legend><?= $a['label'] ?></legend>
                        <div class="ruas">
                            <?php foreach ($pendek[$kunci] as $nilai => $teks): ?>
                                <label><input type="radio" name="<?= $kunci ?>" value="<?= $nilai ?>"<?= $awal[$kunci] === $nilai ? ' checked' : '' ?>><span><?= $teks ?></span></label>
                            <?php endforeach ?>
                        </div>
                    </fieldset>
                <?php endforeach ?>
            </form>
            <div class="hasil sudut" aria-live="polite">
                <ol class="jejak" id="jejak">
                    <?php foreach ($hasil['jalur'] as [$at, $nl]): ?>
                        <li><span><?= ATRIBUT[$at]['label'] ?></span><b><?= $pendek[$at][$nl] ?></b></li>
                    <?php endforeach ?>
                </ol>
                <p class="temuan"><span class="ceklis" data-ceklis aria-hidden="true"></span><span>Kelas</span> <strong id="kelas" data-coret="underline" data-hasil><?= e($hasil['kelas']) ?></strong></p>
                <ul class="cocok" id="cocok">
                    <?php foreach ($cocok as $v): ?>
                        <li><span><?= e($v['nama']) ?></span><span class="num"><?= rupiah($v['harga']) ?></span></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
        <?php endif ?>
    </div>
</section>

<?php if ($rasio): ?>
<section class="rasio">
    <div class="container rasio__isi">
        <div>
            <h2><?= e(array_key_first($rasio)) ?> ditanya <span data-coret="circle">paling dulu</span>.</h2>
            <p class="lead">Algoritma C4.5 memilih pertanyaan dengan gain ratio tertinggi.</p>
        </div>
        <ol class="batang">
            <?php $maks = max($rasio); foreach ($rasio as $label => $r): ?>
                <li>
                    <span><?= e($label) ?></span>
                    <b class="num"><?= number_format($r, 4, ',', '.') ?></b>
                    <i style="--isi: <?= round($r / $maks, 4) ?>"></i>
                </li>
            <?php endforeach ?>
        </ol>
    </div>
</section>
<?php endif ?>

<section class="daftar" id="daftar">
    <div class="container">
        <h2>Semua VGA yang dinilai.</h2>
        <div class="gulir"><table>
            <thead><tr><th>Nama</th><th>Kelas</th><th class="kanan">VRAM</th><th class="kanan">PSU minimal</th><th class="kanan">Harga contoh</th></tr></thead>
            <tbody>
            <?php foreach ($vga as $v): ?>
                <tr><td><?= e($v['nama']) ?></td><td><?= e($v['kelas']) ?></td><td class="kanan num"><?= (int) $v['vram'] ?> GB</td><td class="kanan num"><?= (int) $v['daya_psu'] ?> W</td><td class="kanan num"><?= rupiah($v['harga']) ?></td></tr>
            <?php endforeach ?>
            </tbody>
        </table></div>
    </div>
</section>

<section class="tutup">
    <div class="container tutup__isi">
        <h2>Simpan hasil konsultasimu.</h2>
        <a class="btn" href="register.php">Buat akun</a>
    </div>
</section>
</main>

<footer class="kaki">
    <div class="container kaki__isi">
        <span class="merek">Pilih VGA</span>
        <p>Proyek Rekayasa Perangkat Lunak, Kelompok 11, Universitas Pamulang.</p>
    </div>
</footer>

<script src="assets/vendor/three.min.js"></script>
<script src="assets/vendor/vanta.net.min.js"></script>
<script src="assets/vendor/rough-notation.iife.js"></script>
<script src="assets/vendor/lottie_light.min.js"></script>
<script src="assets/warna.js"></script>
<script src="assets/kartu3d.js"></script>
<script src="assets/efek.js"></script>
<?php if ($pohon): ?>
<script type="application/json" id="muatan"><?= json_encode(['pohon' => $pohon, 'vga' => $vga, 'label' => array_map(fn($a) => $a['label'], ATRIBUT), 'pendek' => $pendek], JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="assets/coba.js"></script>
<?php endif ?>
<script src="assets/vendor/gsap.min.js"></script>
<script src="assets/vendor/ScrollTrigger.min.js"></script>
<script src="assets/vendor/motion.js"></script>
<script src="assets/vendor/lenis.min.js"></script>
<script src="assets/gerak.js"></script>
</body>
</html>
