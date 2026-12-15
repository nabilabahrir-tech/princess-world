<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
if (!in_array($status, ['publish', 'draft'], true)) {
    $status = '';
}

$sql = 'SELECT * FROM gaun WHERE 1=1';
$types = '';
$params = [];
if ($q !== '') {
    $sql .= ' AND (nama LIKE ? OR kategori LIKE ? OR warna LIKE ?)';
    $like = '%' . addcslashes(mb_substr($q, 0, 60), '%_\\') . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
if ($status !== '') {
    $sql .= ' AND status = ?';
    $types .= 's';
    $params[] = $status;
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$daftar = db_all($sql, $types, $params);

$pageTitle = 'Data Gaun';
$active = 'gaun';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="title-row">
    <h1 class="admin-title">Data Gaun</h1>
    <a class="btn" href="<?= e(url('admin/tambah.php')) ?>">+ Tambah Gaun</a>
</div>

<form class="filter" method="get" role="search">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama, kategori, warna..." aria-label="Cari" maxlength="60">
    <select name="status" aria-label="Status">
        <option value="">Semua status</option>
        <option value="publish"<?= $status === 'publish' ? ' selected' : '' ?>>Publish</option>
        <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Draft</option>
    </select>
    <button class="btn btn-sm" type="submit">Cari</button>
    <?php if ($q !== '' || $status !== ''): ?><a class="btn btn-sm btn-ghost" href="<?= e(url('admin/gaun.php')) ?>">Reset</a><?php endif; ?>
</form>

<section class="panel">
<?php if ($daftar): ?>
    <div class="table-wrap"><table>
        <thead>
            <tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($daftar as $g): ?>
            <tr>
                <td><img class="thumb" src="<?= e(gambar_url($g['gambar'])) ?>" alt=""></td>
                <td><strong><?= e($g['nama']) ?></strong><br><span class="muted"><?= e($g['warna']) ?></span></td>
                <td><?= e($g['kategori']) ?></td>
                <td><?= e(rupiah($g['harga'])) ?></td>
                <td><span class="status status-<?= e($g['status']) ?>"><?= e($g['status']) ?></span></td>
                <td class="row-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= e(url('admin/edit.php?id=' . (int) $g['id'])) ?>">Edit</a>
                    <form method="post" action="<?= e(url('admin/hapus.php')) ?>" data-confirm="Hapus gaun &quot;<?= e($g['nama']) ?>&quot;? Tindakan ini tidak bisa dibatalkan.">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="muted mt"><?= count($daftar) ?> data</p>
<?php else: ?>
    <p class="empty">Tidak ada data gaun yang cocok.</p>
<?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
