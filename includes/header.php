<?php
// Layout atas untuk halaman visitor. Set $pageTitle dan $active sebelum include.
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . APP_NAME : APP_NAME;
$active = $active ?? '';
$menu = [
    'home'    => ['index.php',   'Home'],
    'tentang' => ['tentang.php', 'About Princess'],
    'koleksi' => ['koleksi.php', 'Royal Gowns'],
    'kontak'  => ['kontak.php',  'Contact Princess'],
];
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%91%91%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
    <div class="petals" aria-hidden="true">
        <span style="left:10%;animation-duration:7s">🌸</span>
        <span style="left:30%;animation-duration:9s;animation-delay:2s">✨</span>
        <span style="left:55%;animation-duration:6s;animation-delay:1s">🌸</span>
        <span style="left:75%;animation-duration:10s;animation-delay:3s">🍃</span>
        <span style="left:90%;animation-duration:8s;animation-delay:4s">🌸</span>
    </div>

    <header class="site-header">
        <h1 class="brand">Princess World</h1>
        <p class="tagline">Great Vibes — Elegan dan romantis</p>
    </header>

    <nav class="site-nav" aria-label="Menu utama">
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama">☰ Menu</button>
        <ul id="menu-utama">
            <?php foreach ($menu as $key => [$href, $label]): ?>
                <li><a href="<?= e(url($href)) ?>"<?= $active === $key ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <main class="container page">
        <?php flash_render(); ?>
