<?php
require __DIR__ . '/lib/app.php';
wajibLogin('admin');

$jumlah = [
    'VGA terdaftar' => query('SELECT COUNT(*) FROM vga')->fetchColumn(),
    'Data latih' => query('SELECT COUNT(*) FROM data_latih')->fetchColumn(),
    'Pelanggan' => query("SELECT COUNT(*) FROM users WHERE role = 'pelanggan'")->fetchColumn(),
    'Konsultasi' => query('SELECT COUNT(*) FROM konsultasi')->fetchColumn(),
];
$terbaru = query('SELECT k.*, u.nama FROM konsultasi k JOIN users u USING (id_user) ORDER BY id_konsultasi DESC LIMIT 10')->fetchAll();

atas('Dashboard admin');
?>
<h1>Dashboard admin</h1>
<dl class="stock lembar angka">
    <?php foreach ($jumlah as $label => $n): ?>
        <div><dt><?= $label ?></dt><dd class="fig"><?= (int) $n ?></dd></div>
    <?php endforeach ?>
</dl>

<h2>Konsultasi terbaru</h2>
<?php if (!$terbaru): ?>
    <p class="redup">Belum ada pelanggan yang berkonsultasi.</p>
<?php else: ?>
    <div class="stock lembar gulir"><table>
        <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Anggaran</th><th>Kebutuhan</th><th>Hasil</th></tr></thead>
        <tbody>
        <?php foreach ($terbaru as $r): ?>
            <tr><td class="fig"><?= e(date('d-m-Y H:i', strtotime($r['tanggal']))) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['budget']) ?></td><td><?= e($r['kebutuhan']) ?></td><td><strong><?= e($r['kelas_hasil']) ?></strong></td></tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
<?php endif ?>
<?php bawah();
