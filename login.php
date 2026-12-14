<?php
require __DIR__ . '/lib/app.php';

if (pengguna()) {
    wajibLogin('pelanggan');
    pergi('index.php');
}

$galat = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $u = query('SELECT * FROM users WHERE username = ?', [trim($_POST['username'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['pengguna'] = $u;
        pergi($u['role'] === 'admin' ? 'admin.php' : 'index.php');
    }
    $galat = 'Username atau password salah.';
}

atas('Masuk');
?>
<div class="masuk">
    <div class="awan"><canvas data-awan role="img" aria-label="Model titik tiga dimensi sebuah kartu grafis yang berputar"></canvas></div>
    <div class="stock lembar sudut">
        <h1>Masuk ke Pilih VGA</h1>
        <p class="redup">Sistem pendukung keputusan pemilihan VGA komputer.</p>
        <?php if ($galat): ?><p class="galat" role="alert"><?= e($galat) ?></p><?php endif ?>
        <form method="post" class="form">
            <?= inputToken() ?>
            <label for="username">Username</label>
            <input id="username" name="username" required autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <button class="btn btn--ink">Masuk</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar sebagai pelanggan</a></p>
        <p><a href="beranda.php">Kembali ke beranda</a></p>
    </div>
</div>
<script src="assets/awan.js"></script>
<?php bawah();
