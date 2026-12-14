<?php
require __DIR__ . '/c45.php';

session_start();

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $opsi = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    try {
        $server = new PDO('mysql:host=127.0.0.1;charset=utf8mb4', 'root', '', $opsi);
        $ada = $server->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'spk_vga' AND table_name = 'users'")->fetch();
        if (!$ada) {
            // Pemasangan pertama: buat database dari database.sql.
            foreach (explode(";\n", str_replace("\r", '', file_get_contents(__DIR__ . '/../database.sql'))) as $sql) {
                if (trim($sql) !== '') {
                    $server->exec($sql);
                }
            }
        }
        $server->exec('USE spk_vga');
        return $pdo = $server;
    } catch (PDOException $e) {
        http_response_code(500);
        error_log($e->getMessage());
        exit('Database belum bisa dihubungi. Jalankan MySQL dari XAMPP Control Panel, lalu muat ulang halaman ini.');
    }
}

function query(string $sql, array $param = []): PDOStatement
{
    $s = db()->prepare($sql);
    $s->execute($param);
    return $s;
}

function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka): string
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}

function pergi(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function pengguna(): ?array
{
    return $_SESSION['pengguna'] ?? null;
}

function wajibLogin(?string $peran = null): array
{
    $u = pengguna();
    if (!$u) {
        pergi('login.php');
    }
    if ($peran && $u['role'] !== $peran) {
        pergi($u['role'] === 'admin' ? 'admin.php' : 'index.php');
    }
    return $u;
}

function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(16));
}

function inputToken(): string
{
    return '<input type="hidden" name="token" value="' . token() . '">';
}

function cekToken(): void
{
    if (!hash_equals(token(), $_POST['token'] ?? '')) {
        http_response_code(400);
        exit('Sesi formulir sudah kedaluwarsa. Kembali dan muat ulang halaman.');
    }
}

function pesan(?string $teks = null): ?string
{
    if ($teks !== null) {
        $_SESSION['pesan'] = $teks;
        return null;
    }
    $p = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $p;
}

function dataLatih(): array
{
    return query('SELECT * FROM data_latih ORDER BY id_latih')->fetchAll();
}

// Mengambil nilai atribut dari formulir; null bila ada yang tidak sah.
function bacaAtribut(array $sumber): ?array
{
    $hasil = [];
    foreach (ATRIBUT as $kunci => $a) {
        $v = $sumber[$kunci] ?? '';
        if (!is_string($v) || !isset($a['nilai'][$v])) {
            return null;
        }
        $hasil[$kunci] = $v;
    }
    return $hasil;
}

function pilihan(string $nama, array $opsi, ?string $terpilih = null): string
{
    $h = '<select name="' . e($nama) . '" id="' . e($nama) . '" required><option value="">Pilih</option>';
    foreach ($opsi as $nilai => $teks) {
        $s = (string) $nilai === (string) $terpilih ? ' selected' : '';
        $h .= '<option value="' . e($nilai) . '"' . $s . '>' . e($teks) . '</option>';
    }
    return $h . '</select>';
}

function atas(string $judul): void
{
    $u = pengguna();
    $halaman = basename($_SERVER['SCRIPT_NAME']);
    $menu = !$u ? [] : ($u['role'] === 'admin'
        ? ['admin.php' => 'Dashboard', 'vga.php' => 'Data VGA', 'latih.php' => 'Data latih', 'pohon.php' => 'Pohon keputusan']
        : ['index.php' => 'Konsultasi', 'riwayat.php' => 'Riwayat']);
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Pilih VGA</title>
<link href="https://fonts.googleapis.com/css2?family=Geologica:wght,CRSV,SHRP@200..500,0,0..100&display=swap" rel="stylesheet">
<link href="assets/app.css" rel="stylesheet">
</head>
<body>
<?php if ($u): ?>
<header class="bar">
    <div class="container bar__isi">
        <a class="merek" href="<?= $u['role'] === 'admin' ? 'admin.php' : 'index.php' ?>">Pilih VGA</a>
        <nav aria-label="Menu utama">
            <?php foreach ($menu as $url => $teks): ?>
                <a href="<?= $url ?>"<?= $url === $halaman ? ' aria-current="page"' : '' ?>><?= $teks ?></a>
            <?php endforeach ?>
        </nav>
        <form method="post" action="logout.php" class="keluar">
            <?= inputToken() ?>
            <span><?= e($u['nama']) ?></span>
            <button class="btn btn--card btn--kecil">Keluar</button>
        </form>
    </div>
</header>
<?php endif ?>
<main class="container">
<?php if ($p = pesan()): ?><p class="pesan" role="status"><?= e($p) ?></p><?php endif ?>
<?php
}

function bawah(): void
{
    echo '</main>
<script src="assets/vendor/gsap.min.js"></script>
<script src="assets/vendor/ScrollTrigger.min.js"></script>
<script src="assets/vendor/motion.js"></script>
<script src="assets/gerak.js"></script>
</body>
</html>
';
}
