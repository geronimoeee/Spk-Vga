<?php
require __DIR__ . '/lib/app.php';

if (pengguna()) {
    pergi('login.php');
}

$galat = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || !preg_match('/^[A-Za-z0-9_]{4,30}$/', $username)) {
        $galat = 'Isi nama. Username 4 sampai 30 karakter: huruf, angka, atau garis bawah.';
    } elseif (strlen($password) < 8) {
        $galat = 'Password minimal 8 karakter.';
    } elseif (query('SELECT 1 FROM users WHERE username = ?', [$username])->fetch()) {
        $galat = 'Username sudah dipakai. Pilih yang lain.';
    } else {
        query('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)',
            [$nama, $username, password_hash($password, PASSWORD_DEFAULT), 'pelanggan']);
        pesan('Akun dibuat. Silakan masuk.');
        pergi('login.php');
    }
}

atas('Daftar');
?>
<div class="masuk">
    <div class="awan"><canvas data-awan role="img" aria-label="Model titik tiga dimensi sebuah kartu grafis yang berputar"></canvas></div>
    <div class="stock lembar sudut">
        <h1>Daftar akun pelanggan</h1>
        <?php if ($galat): ?><p class="galat" role="alert"><?= e($galat) ?></p><?php endif ?>
        <form method="post" class="form">
            <?= inputToken() ?>
            <label for="nama">Nama</label>
            <input id="nama" name="nama" required maxlength="80" value="<?= e($_POST['nama'] ?? '') ?>">
            <label for="username">Username</label>
            <input id="username" name="username" required maxlength="30" value="<?= e($_POST['username'] ?? '') ?>">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            <button class="btn btn--ink">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
    </div>
</div>
<script src="assets/awan.js"></script>
<?php bawah();
