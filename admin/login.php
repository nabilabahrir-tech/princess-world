<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_admin()) {
    redirect('admin/index.php');
}

$error = '';
$username = '';
$maxGagal = 5;
$kunci = 60; // detik

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_valid()) {
        $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } elseif (($_SESSION['lock_until'] ?? 0) > time()) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($_SESSION['lock_until'] - time()) . ' detik.';
    } else {
        $admin = $username !== '' ? db_one('SELECT * FROM admin WHERE username = ?', 's', [$username]) : null;
        // Selalu menjalankan password_verify supaya waktu respons sama, ada atau tidaknya username.
        $hash = $admin['password_hash'] ?? '$2y$10$yPPQYlt6iX0oq5Y3QwQSK.JWIm93SNCaA2.eHu/Za.1gIJb5jpx2C';
        $ok = password_verify($password, $hash) && $admin;

        if ($ok) {
            session_regenerate_id(true);   // cegah session fixation
            $_SESSION['admin_id']    = (int) $admin['id'];
            $_SESSION['admin_nama']  = $admin['nama'];
            $_SESSION['last_active'] = time();
            unset($_SESSION['login_gagal'], $_SESSION['lock_until']);
            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                db_exec('UPDATE admin SET password_hash = ? WHERE id = ?', 'si', [password_hash($password, PASSWORD_DEFAULT), $admin['id']]);
            }
            flash_set('success', 'Selamat datang kembali, ' . $admin['nama'] . '! 👑');
            redirect('admin/index.php');
        }

        $_SESSION['login_gagal'] = ($_SESSION['login_gagal'] ?? 0) + 1;
        if ($_SESSION['login_gagal'] >= $maxGagal) {
            $_SESSION['lock_until'] = time() + $kunci;
            $_SESSION['login_gagal'] = 0;
        }
        $error = 'Username atau password salah.';
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin | <?= e(APP_NAME) ?></title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%91%91%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="login-page">
    <div class="petals" aria-hidden="true">
        <span style="left:12%;animation-duration:7s">🌸</span>
        <span style="left:40%;animation-duration:9s;animation-delay:2s">✨</span>
        <span style="left:68%;animation-duration:6s;animation-delay:1s">🌸</span>
        <span style="left:88%;animation-duration:10s;animation-delay:3s">🍃</span>
    </div>
    <main class="login-card">
        <h1 class="script">Princess World</h1>
        <p class="muted center">Royal Chamber &mdash; khusus admin</p>

        <?php flash_render(); ?>
        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

        <form method="post" action="<?= e(url('admin/login.php')) ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="field">
                <label for="username">👑 Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" maxlength="30" required autofocus>
            </div>
            <div class="field">
                <label for="password">🔑 Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-block" type="submit">Masuk ke Istana ✨</button>
        </form>
        <p class="center mt"><a href="<?= e(url('index.php')) ?>">&larr; Kembali ke situs</a></p>
    </main>
</body>
</html>
