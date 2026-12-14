<?php
require __DIR__ . '/lib/app.php';
$u = wajibLogin('pelanggan');

$riwayat = query('SELECT * FROM konsultasi WHERE id_user = ? ORDER BY id_konsultasi DESC', [$u['id_user']])->fetchAll();

atas('Riwayat');
?>
<h1>Riwayat konsultasi</h1>
<?php if (!$riwayat): ?>
    <p class="redup">Belum ada konsultasi. <a href="index.php">Mulai konsultasi pertama</a></p>
<?php else: ?>
    <div class="stock lembar gulir"><table>
        <thead><tr><th>Tanggal</th><?php foreach (ATRIBUT as $a): ?><th><?= $a['label'] ?></th><?php endforeach ?><th>Hasil</th><th><span class="visually-hidden">Buka</span></th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td class="fig"><?= e(date('d-m-Y H:i', strtotime($r['tanggal']))) ?></td>
                <?php foreach (ATRIBUT as $kunci => $a): ?><td><?= e($r[$kunci]) ?></td><?php endforeach ?>
                <td><strong><?= e($r['kelas_hasil']) ?></strong></td>
                <td><a href="index.php?id=<?= (int) $r['id_konsultasi'] ?>">Buka</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
<?php endif ?>
<?php bawah();
