<?php
require __DIR__ . '/lib/app.php';
wajibLogin('admin');

$opsiKelas = array_combine(KELAS, KELAS);
$galat = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    if (isset($_POST['hapus'])) {
        query('DELETE FROM vga WHERE id_vga = ?', [(int) $_POST['hapus']]);
        pesan('VGA dihapus.');
        pergi('vga.php');
    }
    $id = (int) ($_POST['id_vga'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $kelas = $_POST['kelas'] ?? '';
    $vram = (int) ($_POST['vram'] ?? 0);
    $daya = (int) ($_POST['daya_psu'] ?? 0);
    $harga = (int) ($_POST['harga'] ?? 0);
    if ($nama === '' || !isset($opsiKelas[$kelas]) || $vram < 1 || $daya < 1 || $harga < 1) {
        $galat = 'Lengkapi semua kolom. VRAM, daya, dan harga harus lebih dari 0.';
    } else {
        if ($id) {
            query('UPDATE vga SET nama = ?, kelas = ?, vram = ?, daya_psu = ?, harga = ? WHERE id_vga = ?', [$nama, $kelas, $vram, $daya, $harga, $id]);
        } else {
            query('INSERT INTO vga (nama, kelas, vram, daya_psu, harga) VALUES (?, ?, ?, ?, ?)', [$nama, $kelas, $vram, $daya, $harga]);
        }
        pesan('Data VGA disimpan.');
        pergi('vga.php');
    }
}

$ubah = isset($_GET['ubah']) ? (query('SELECT * FROM vga WHERE id_vga = ?', [(int) $_GET['ubah']])->fetch() ?: null) : null;
$isi = $galat ? $_POST : ($ubah ?? []);
$daftar = query("SELECT * FROM vga ORDER BY FIELD(kelas, 'Entry', 'Menengah', 'Tinggi'), harga")->fetchAll();

atas('Data VGA');
?>
<h1>Data VGA</h1>
<form method="post" action="vga.php" class="stock lembar baris">
    <?= inputToken() ?>
    <input type="hidden" name="id_vga" value="<?= (int) ($isi['id_vga'] ?? 0) ?>">
    <?php if ($galat): ?><p class="galat penuh" role="alert"><?= e($galat) ?></p><?php endif ?>
    <label>Nama VGA <input name="nama" required maxlength="80" value="<?= e($isi['nama'] ?? '') ?>"></label>
    <label>Kelas <?= pilihan('kelas', $opsiKelas, $isi['kelas'] ?? null) ?></label>
    <label>VRAM (GB) <input name="vram" type="number" min="1" required value="<?= e($isi['vram'] ?? '') ?>"></label>
    <label>PSU minimal (W) <input name="daya_psu" type="number" min="1" required value="<?= e($isi['daya_psu'] ?? '') ?>"></label>
    <label>Harga (Rp) <input name="harga" type="number" min="1" required value="<?= e($isi['harga'] ?? '') ?>"></label>
    <button class="btn btn--ink"><?= !empty($isi['id_vga']) ? 'Simpan perubahan' : 'Tambah VGA' ?></button>
    <?php if (!empty($isi['id_vga'])): ?><a href="vga.php">Batal</a><?php endif ?>
</form>

<?php if (!$daftar): ?>
    <p class="redup">Belum ada VGA. Tambahkan lewat formulir di atas.</p>
<?php else: ?>
    <div class="stock lembar gulir"><table>
        <thead><tr><th>Nama</th><th>Kelas</th><th class="kanan">VRAM</th><th class="kanan">PSU minimal</th><th class="kanan">Harga</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $v): ?>
            <tr>
                <td><?= e($v['nama']) ?></td><td><?= e($v['kelas']) ?></td>
                <td class="kanan fig"><?= (int) $v['vram'] ?> GB</td><td class="kanan fig"><?= (int) $v['daya_psu'] ?> W</td><td class="kanan fig"><?= rupiah($v['harga']) ?></td>
                <td class="aksi">
                    <a href="vga.php?ubah=<?= (int) $v['id_vga'] ?>">Ubah</a>
                    <form method="post" action="vga.php" onsubmit="return confirm('Hapus VGA ini?')">
                        <?= inputToken() ?>
                        <button class="tautan" name="hapus" value="<?= (int) $v['id_vga'] ?>">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
<?php endif ?>
<?php bawah();
