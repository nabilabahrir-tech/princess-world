<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    wajib_post();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $aksi = $_POST['aksi'] ?? '';
    if ($id && $aksi === 'baca') {
        db_exec('UPDATE pesan SET dibaca = 1 WHERE id = ?', 'i', [$id]);
        flash_set('success', 'Pesan ditandai sudah dibaca.');
    } elseif ($id && $aksi === 'hapus') {
        db_exec('DELETE FROM pesan WHERE id = ?', 'i', [$id]);
        flash_set('success', 'Pesan dihapus.');
    }
    redirect('admin/pesan.php');
}

$daftar = db_all('SELECT * FROM pesan ORDER BY dibaca ASC, created_at DESC, id DESC');

$pageTitle = 'Pesan Masuk';
$active = 'pesan';
require __DIR__ . '/../includes/admin_header.php';
?>
<h1 class="admin-title">Pesan Masuk</h1>
<p class="muted">Surat dari para visitor yang dikirim lewat halaman Contact Princess.</p>

<?php if ($daftar): ?>
    <?php foreach ($daftar as $p): ?>
        <article class="panel message<?= $p['dibaca'] ? '' : ' unread' ?>">
            <header>
                <div>
                    <strong><?= e($p['nama']) ?></strong>
                    <a href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a>
                </div>
                <span class="muted"><?= e(tanggal($p['created_at'])) ?></span>
            </header>
            <p><?= nl2br(e($p['isi'])) ?></p>
            <div class="actions">
                <?php if (!$p['dibaca']): ?>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <input type="hidden" name="aksi" value="baca">
                        <button class="btn btn-sm btn-ghost" type="submit">Tandai dibaca</button>
                    </form>
                <?php endif; ?>
                <form method="post" data-confirm="Hapus pesan dari <?= e($p['nama']) ?>?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <input type="hidden" name="aksi" value="hapus">
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
<?php else: ?>
    <p class="empty panel">Belum ada pesan masuk 🕊️</p>
<?php endif; ?>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
