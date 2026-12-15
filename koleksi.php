<?php
require __DIR__ . '/includes/bootstrap.php';

$q        = trim($_GET['q'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');
if (mb_strlen($q) > 60) {
    $q = mb_substr($q, 0, 60);
}
if (!in_array($kategori, daftar_kategori(), true)) {
    $kategori = '';
}

// Visitor hanya melihat gaun yang statusnya 'publish'
$sql = "SELECT * FROM gaun WHERE status = 'publish'";
$types = '';
$params = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $sql .= ' AND (nama LIKE ? OR deskripsi LIKE ? OR warna LIKE ?)';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
if ($kategori !== '') {
    $sql .= ' AND kategori = ?';
    $types .= 's';
    $params[] = $kategori;
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$daftar = db_all($sql, $types, $params);

$pageTitle = 'Royal Gowns';
$active = 'koleksi';
require __DIR__ . '/includes/header.php';
?>
<h2 class="section-title">👑 Royal Gowns Collection 👑</h2>
<p class="section-sub">Koleksi gaun ajaib berkilau milik Princess Elyynsia.</p>

<form class="filter" method="get" action="<?= e(url('koleksi.php')) ?>" role="search">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari gaun, warna, atau kata kunci..." aria-label="Cari gaun" maxlength="60">
    <select name="kategori" aria-label="Kategori">
        <option value="">Semua kategori</option>
        <?php foreach (daftar_kategori() as $k): ?>
            <option value="<?= e($k) ?>"<?= $k === $kategori ? ' selected' : '' ?>><?= e($k) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== '' || $kategori !== ''): ?>
        <a class="btn btn-ghost" href="<?= e(url('koleksi.php')) ?>">Reset</a>
    <?php endif; ?>
</form>

<?php if ($daftar): ?>
    <p class="result-count"><?= count($daftar) ?> gaun ditemukan</p>
    <div class="grid">
        <?php foreach ($daftar as $g) { require __DIR__ . '/includes/card.php'; } ?>
    </div>
<?php else: ?>
    <p class="empty">Tidak ada gaun yang cocok dengan pencarianmu 🌸</p>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
