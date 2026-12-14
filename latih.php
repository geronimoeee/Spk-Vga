<?php
require __DIR__ . '/lib/app.php';
wajibLogin('admin');

$opsiKelas = array_combine(KELAS, KELAS);
$galat = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    if (isset($_POST['hapus'])) {
        query('DELETE FROM data_latih WHERE id_latih = ?', [(int) $_POST['hapus']]);
        pesan('Data latih dihapus. Pohon keputusan dihitung ulang.');
        pergi('latih.php');
    }
    $input = bacaAtribut($_POST);
    $kelas = $_POST['kelas'] ?? '';
    if (!$input || !isset($opsiKelas[$kelas])) {
        $galat = 'Lengkapi semua pilihan.';
    } else {
        query('INSERT INTO data_latih (budget, kebutuhan, resolusi, psu, kelas) VALUES (?, ?, ?, ?, ?)',
            [$input['budget'], $input['kebutuhan'], $input['resolusi'], $input['psu'], $kelas]);
        pesan('Data latih ditambahkan. Pohon keputusan dihitung ulang.');
        pergi('latih.php');
    }
}

$daftar = dataLatih();

atas('Data latih');
?>
<h1>Data latih</h1>
<p class="redup">Pohon keputusan dibangun dari data ini.</p>
<form method="post" action="latih.php" class="stock lembar baris">
    <?= inputToken() ?>
    <?php if ($galat): ?><p class="galat penuh" role="alert"><?= e($galat) ?></p><?php endif ?>
    <?php foreach (ATRIBUT as $kunci => $a): ?>
        <label><?= $a['label'] ?> <?= pilihan($kunci, array_combine(array_keys($a['nilai']), array_keys($a['nilai'])), $_POST[$kunci] ?? null) ?></label>
    <?php endforeach ?>
    <label>Kelas VGA <?= pilihan('kelas', $opsiKelas, $_POST['kelas'] ?? null) ?></label>
    <button class="btn btn--ink">Tambah data</button>
</form>

<?php if (!$daftar): ?>
    <p class="redup">Belum ada data latih. Tambahkan lewat formulir di atas.</p>
<?php else: ?>
    <div class="stock lembar gulir"><table>
        <thead><tr><th class="kanan">No</th><?php foreach (ATRIBUT as $a): ?><th><?= $a['label'] ?></th><?php endforeach ?><th>Kelas VGA</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $i => $d): ?>
            <tr>
                <td class="kanan fig"><?= $i + 1 ?></td>
                <?php foreach (ATRIBUT as $kunci => $a): ?><td><?= e($d[$kunci]) ?></td><?php endforeach ?>
                <td><?= e($d['kelas']) ?></td>
                <td>
                    <form method="post" action="latih.php" onsubmit="return confirm('Hapus data latih ini?')">
                        <?= inputToken() ?>
                        <button class="tautan" name="hapus" value="<?= (int) $d['id_latih'] ?>">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
<?php endif ?>
<?php bawah();
