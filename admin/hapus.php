<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();   // hanya admin yang boleh menghapus
wajib_post();      // hanya POST + token CSRF, bukan lewat link biasa

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$gaun = $id ? db_one('SELECT id, nama, gambar FROM gaun WHERE id = ?', 'i', [$id]) : null;

if ($gaun) {
    db_exec('DELETE FROM gaun WHERE id = ?', 'i', [$gaun['id']]);
    hapus_gambar($gaun['gambar']);
    flash_set('success', 'Gaun "' . $gaun['nama'] . '" sudah dihapus.');
} else {
    flash_set('error', 'Data gaun tidak ditemukan.');
}
redirect('admin/gaun.php');
