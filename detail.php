<?php
require __DIR__ . '/includes/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$g = $id ? db_one("SELECT * FROM gaun WHERE id = ? AND status = 'publish'", 'i', [$id]) : null;

if (!$g) {
    http_response_code(404);
    $pageTitle = 'Gaun tidak ditemukan';
    $active = 'koleksi';
    require __DIR__ . '/includes/header.php';
    echo '<p class="empty">Gaun yang kamu cari tidak ada atau belum dipublikasikan. '
       . '<a href="' . e(url('koleksi.php')) . '">Kembali ke koleksi</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$lain = db_all("SELECT * FROM gaun WHERE status = 'publish' AND id <> ? ORDER BY created_at DESC LIMIT 3", 'i', [$g['id']]);

$pageTitle = $g['nama'];
$active = 'koleksi';
require __DIR__ . '/includes/header.php';
?>
<p class="breadcrumb"><a href="<?= e(url('koleksi.php')) ?>">&larr; Kembali ke koleksi</a></p>

<section class="panel detail">
    <div class="detail-img">
        <img src="<?= e(gambar_url($g['gambar'])) ?>" alt="<?= e($g['nama']) ?>">
    </div>
    <div class="detail-info">
        <span class="chip"><?= e($g['kategori']) ?></span>
        <h2 class="script"><?= e($g['nama']) ?></h2>
        <p class="price big"><?= e(rupiah($g['harga'])) ?></p>
        <p><?= nl2br(e($g['deskripsi'])) ?></p>
        <dl class="spec">
            <dt>🎀 Warna</dt><dd><?= e($g['warna']) ?></dd>
            <dt>🧵 Bahan</dt><dd><?= e($g['bahan'] !== '' ? $g['bahan'] : '-') ?></dd>
            <dt>📅 Ditambahkan</dt><dd><?= e(tanggal($g['created_at'])) ?></dd>
        </dl>
        <p>
            <a class="btn" href="<?= e(url('kontak.php?gaun=' . (int) $g['id'])) ?>">💌 Tanya Princess</a>
        </p>
    </div>
</section>

<?php if ($lain): ?>
<section class="section">
    <h2 class="section-title small">Gaun lainnya</h2>
    <div class="grid">
        <?php foreach ($lain as $g) { require __DIR__ . '/includes/card.php'; } ?>
    </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
