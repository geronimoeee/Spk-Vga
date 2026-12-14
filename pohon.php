<?php
require __DIR__ . '/lib/app.php';
wajibLogin('admin');

$data = dataLatih();
$pohon = bangunPohon($data);

function gambar(array $simpul): void
{
    if (!isset($simpul['atribut'])) {
        echo '<strong>Kelas ' . e($simpul['kelas']) . '</strong> <span class="redup">(' . (int) $simpul['jumlah'] . ' data)</span>';
        return;
    }
    echo '<span class="redup">cek</span> ' . e(ATRIBUT[$simpul['atribut']]['label']) . '<ul>';
    foreach ($simpul['cabang'] as $nilai => $anak) {
        echo '<li><span class="nilai">' . e($nilai) . ':</span> ';
        gambar($anak);
        echo '</li>';
    }
    echo '</ul>';
}

atas('Pohon keputusan');
?>
<h1>Pohon keputusan C4.5</h1>
<?php if (!$pohon): ?>
    <p class="redup">Data latih masih kosong. <a href="latih.php">Tambah data latih</a></p>
<?php else: ?>
    <div class="stock lembar pohon"><?php gambar($pohon) ?></div>

    <h2>Perhitungan simpul akar</h2>
    <p>Jumlah data <span class="fig"><?= count($data) ?></span>, entropy total <span class="fig"><?= number_format(entropy($data), 4) ?></span>.</p>
    <div class="stock lembar gulir"><table>
        <thead><tr><th>Atribut</th><th>Nilai</th><th class="kanan">Jumlah</th><?php foreach (KELAS as $k): ?><th class="kanan"><?= $k ?></th><?php endforeach ?><th class="kanan">Entropy</th><th class="kanan">Gain</th><th class="kanan">Split info</th><th class="kanan">Gain ratio</th></tr></thead>
        <tbody>
        <?php foreach (ATRIBUT as $kunci => $a):
            $h = hitungAtribut($data, $kunci);
            $pertama = true;
            foreach ($h['rincian'] as $nilai => $r): ?>
                <tr>
                    <td><?= $pertama ? $a['label'] : '' ?></td>
                    <td><?= e($nilai) ?></td>
                    <td class="kanan fig"><?= $r['jumlah'] ?></td>
                    <?php foreach (KELAS as $k): ?><td class="kanan fig"><?= $r['kelas'][$k] ?></td><?php endforeach ?>
                    <td class="kanan fig"><?= number_format($r['entropy'], 4) ?></td>
                    <td class="kanan fig"><?= $pertama ? number_format($h['gain'], 4) : '' ?></td>
                    <td class="kanan fig"><?= $pertama ? number_format($h['splitInfo'], 4) : '' ?></td>
                    <td class="kanan fig"><?= $pertama ? number_format($h['gainRatio'], 4) : '' ?></td>
                </tr>
            <?php $pertama = false; endforeach;
        endforeach ?>
        </tbody>
    </table></div>
<?php endif ?>
<?php bawah();
