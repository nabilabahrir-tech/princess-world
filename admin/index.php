<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$stat = db_one("SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'publish'), 0) AS publish,
        COALESCE(SUM(status = 'draft'), 0)   AS draft
    FROM gaun");
$pesanBaru  = db_one('SELECT COUNT(*) AS n FROM pesan WHERE dibaca = 0')['n'];
$gaunTerbaru = db_all('SELECT id, nama, kategori, status, created_at FROM gaun ORDER BY created_at DESC, id DESC LIMIT 5');
$pesanTerbaru = db_all('SELECT id, nama, isi, dibaca, created_at FROM pesan ORDER BY created_at DESC, id DESC LIMIT 5');

$pageTitle = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/../includes/admin_header.php';
?>
<h1 class="admin-title">Dashboard</h1>
<p class="muted">Halo, <?= e($_SESSION['admin_nama']) ?>! Berikut ringkasan istana hari ini.</p>

<div class="stats">
    <div class="stat"><span class="stat-num"><?= (int) $stat['total'] ?></span><span>Total gaun</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $stat['publish'] ?></span><span>Dipublikasikan</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $stat['draft'] ?></span><span>Draft</span></div>
    <div class="stat stat-alt"><span class="stat-num"><?= (int) $pesanBaru ?></span><span>Pesan belum dibaca</span></div>
</div>

<p><a class="btn" href="<?= e(url('admin/tambah.php')) ?>">+ Tambah Gaun Baru</a></p>

<div class="two-col">
    <section class="panel">
        <h2 class="panel-title">Gaun terbaru</h2>
        <?php if ($gaunTerbaru): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Nama</th><th>Kategori</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($gaunTerbaru as $g): ?>
                <tr>
                    <td><a href="<?= e(url('admin/edit.php?id=' . (int) $g['id'])) ?>"><?= e($g['nama']) ?></a></td>
                    <td><?= e($g['kategori']) ?></td>
                    <td><span class="status status-<?= e($g['status']) ?>"><?= e($g['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php else: ?><p class="empty">Belum ada data gaun.</p><?php endif; ?>
        <p class="mt"><a href="<?= e(url('admin/gaun.php')) ?>">Kelola semua gaun &rarr;</a></p>
    </section>

    <section class="panel">
        <h2 class="panel-title">Pesan terbaru</h2>
        <?php if ($pesanTerbaru): ?>
        <ul class="msg-list">
            <?php foreach ($pesanTerbaru as $p): ?>
                <li class="<?= $p['dibaca'] ? '' : 'unread' ?>">
                    <strong><?= e($p['nama']) ?></strong>
                    <span class="muted"><?= e(tanggal($p['created_at'])) ?></span><br>
                    <?= e(mb_strimwidth($p['isi'], 0, 90, '…', 'UTF-8')) ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?><p class="empty">Belum ada pesan masuk.</p><?php endif; ?>
        <p class="mt"><a href="<?= e(url('admin/pesan.php')) ?>">Buka semua pesan &rarr;</a></p>
    </section>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
