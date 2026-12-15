<?php
require __DIR__ . '/includes/bootstrap.php';

$terbaru = db_all("SELECT * FROM gaun WHERE status = 'publish' ORDER BY created_at DESC, id DESC LIMIT 3");
$total   = db_one("SELECT COUNT(*) AS n FROM gaun WHERE status = 'publish'")['n'];

$pageTitle = 'Home';
$active = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-image">
        <img src="<?= e(url('assets/img/istana.jpg')) ?>" alt="Istana putri berwarna pink">
    </div>
    <div class="hero-text">
        <h2 class="script">Welcome to My Little Kingdom</h2>
        <p class="lead">Tempat di mana bintang-bintang turun untuk menghiasi mahkota, dan dongeng bukan lagi sekadar cerita pengantar tidur.</p>
        <h3>Hello, Lovely Princess!</h3>
        <p>Selamat merajut mimpi di kerajaan kecilku. Salam hangat dariku.</p>
        <p><em>Aku Elyynsia, sang pemilik kerajaan kecil ini.</em></p>
        <p>
            <a class="btn" href="<?= e(url('koleksi.php')) ?>">Explore My Kingdom ✨</a>
            <a class="btn btn-ghost" href="<?= e(url('tentang.php')) ?>">Kenalan dulu</a>
        </p>
    </div>
</section>

<section class="section">
    <h2 class="section-title">✨ Fairy Magic Gowns ✨</h2>
    <p class="section-sub">Koleksi terbaru gaun ajaib Princess Elyynsia &mdash; <?= (int) $total ?> gaun sudah tampil di galeri istana.</p>

    <?php if ($terbaru): ?>
        <div class="grid">
            <?php foreach ($terbaru as $g) { require __DIR__ . '/includes/card.php'; } ?>
        </div>
        <p class="center mt"><a class="btn btn-gold" href="<?= e(url('koleksi.php')) ?>">Lihat Semua Koleksi</a></p>
    <?php else: ?>
        <p class="empty">Belum ada gaun yang dipublikasikan. Tunggu kabar dari istana ya 🌸</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
