<?php
// Layout admin. Set $pageTitle dan $active sebelum include. Halaman yang memanggil ini
// harus sudah memanggil require_admin().
$pageTitle = isset($pageTitle) ? $pageTitle . ' | Admin ' . APP_NAME : 'Admin ' . APP_NAME;
$active = $active ?? '';
$baru = (int) db_one('SELECT COUNT(*) AS n FROM pesan WHERE dibaca = 0')['n'];
$menu = [
    'dashboard' => ['admin/index.php', '🏰 Dashboard'],
    'gaun'      => ['admin/gaun.php',  '👗 Data Gaun'],
    'pesan'     => ['admin/pesan.php', '💌 Pesan Masuk'],
];
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%91%91%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin">
<div class="admin-wrap">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="script">Princess World</span>
            <small>Royal Chamber</small>
        </div>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-admin">☰ Menu</button>
        <ul id="menu-admin" class="side-menu">
            <?php foreach ($menu as $key => [$href, $label]): ?>
                <li><a href="<?= e(url($href)) ?>"<?= $active === $key ? ' class="active" aria-current="page"' : '' ?>>
                    <?= e($label) ?>
                    <?php if ($key === 'pesan' && $baru > 0): ?><span class="badge"><?= $baru ?></span><?php endif; ?>
                </a></li>
            <?php endforeach; ?>
            <li><a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">🌐 Lihat Situs</a></li>
        </ul>
        <form class="logout-form" method="post" action="<?= e(url('admin/logout.php')) ?>">
            <?= csrf_field() ?>
            <p class="who">Masuk sebagai<br><strong><?= e($_SESSION['admin_nama'] ?? 'Admin') ?></strong></p>
            <button class="btn btn-sm btn-ghost-light" type="submit">Logout</button>
        </form>
    </aside>
    <main class="admin-main">
        <?php flash_render(); ?>
