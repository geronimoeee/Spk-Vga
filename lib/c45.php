<?php
// Algoritma Decision Tree C4.5: entropy, information gain, split info, gain ratio.

const KELAS = ['Entry', 'Menengah', 'Tinggi'];

const ATRIBUT = [
    'budget' => [
        'label' => 'Anggaran',
        'nilai' => [
            'Rendah' => 'Di bawah Rp3 juta',
            'Sedang' => 'Rp3 juta sampai Rp6 juta',
            'Tinggi' => 'Di atas Rp6 juta',
        ],
    ],
    'kebutuhan' => [
        'label' => 'Kebutuhan utama',
        'nilai' => [
            'Office' => 'Kerja kantor dan belajar',
            'Gaming' => 'Bermain game',
            'Editing' => 'Desain dan edit video',
        ],
    ],
    'resolusi' => [
        'label' => 'Resolusi monitor',
        'nilai' => [
            'HD' => 'HD (1366 x 768)',
            'FHD' => 'Full HD (1920 x 1080)',
            'QHD' => 'QHD (2560 x 1440) atau lebih',
        ],
    ],
    'psu' => [
        'label' => 'Daya power supply',
        'nilai' => [
            'Kecil' => 'Di bawah 450 W',
            'Cukup' => '450 W sampai 650 W',
            'Besar' => 'Di atas 650 W',
        ],
    ],
];

function hitungKelas(array $data): array
{
    $jumlah = array_fill_keys(KELAS, 0);
    foreach ($data as $baris) {
        $jumlah[$baris['kelas']]++;
    }
    return $jumlah;
}

function entropy(array $data): float
{
    $total = count($data);
    $e = 0.0;
    foreach (hitungKelas($data) as $n) {
        if ($n > 0) {
            $p = $n / $total;
            $e -= $p * log($p, 2);
        }
    }
    return $e;
}

function hitungAtribut(array $data, string $atribut): array
{
    $total = count($data);
    $gain = entropy($data);
    $splitInfo = 0.0;
    $rincian = [];

    foreach (array_keys(ATRIBUT[$atribut]['nilai']) as $nilai) {
        $subset = array_values(array_filter($data, fn($b) => $b[$atribut] === $nilai));
        $n = count($subset);
        $rincian[$nilai] = ['jumlah' => $n, 'kelas' => hitungKelas($subset), 'entropy' => entropy($subset), 'data' => $subset];
        if ($n > 0) {
            $p = $n / $total;
            $gain -= $p * $rincian[$nilai]['entropy'];
            $splitInfo -= $p * log($p, 2);
        }
    }

    return [
        'rincian' => $rincian,
        'gain' => $gain,
        'splitInfo' => $splitInfo,
        'gainRatio' => $splitInfo > 0 ? $gain / $splitInfo : 0.0,
    ];
}

function mayoritas(array $data): string
{
    $jumlah = hitungKelas($data);
    arsort($jumlah);
    return array_key_first($jumlah);
}

function bangunPohon(array $data, ?array $atribut = null): ?array
{
    if (!$data) {
        return null;
    }
    $atribut ??= array_keys(ATRIBUT);
    $daun = ['kelas' => mayoritas($data), 'jumlah' => count($data)];

    if (entropy($data) == 0.0 || !$atribut) {
        return $daun;
    }

    $terbaik = null;
    $hasil = null;
    foreach ($atribut as $a) {
        $h = hitungAtribut($data, $a);
        if ($h['gain'] > 1e-9 && ($hasil === null || $h['gainRatio'] > $hasil['gainRatio'])) {
            $terbaik = $a;
            $hasil = $h;
        }
    }
    if ($terbaik === null) {
        return $daun;
    }

    $sisa = array_values(array_diff($atribut, [$terbaik]));
    $cabang = [];
    foreach ($hasil['rincian'] as $nilai => $r) {
        if ($r['jumlah'] > 0) {
            $cabang[$nilai] = bangunPohon($r['data'], $sisa);
        }
    }

    return ['atribut' => $terbaik, 'mayoritas' => $daun['kelas'], 'jumlah' => count($data), 'cabang' => $cabang];
}

function klasifikasi(array $pohon, array $input): array
{
    $jalur = [];
    $simpul = $pohon;
    while (isset($simpul['atribut'])) {
        $atribut = $simpul['atribut'];
        $nilai = $input[$atribut];
        $jalur[] = [$atribut, $nilai];
        if (!isset($simpul['cabang'][$nilai])) {
            return ['kelas' => $simpul['mayoritas'], 'jalur' => $jalur];
        }
        $simpul = $simpul['cabang'][$nilai];
    }
    return ['kelas' => $simpul['kelas'], 'jalur' => $jalur];
}
