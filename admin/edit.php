<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$gaun = $id ? db_one('SELECT * FROM gaun WHERE id = ?', 'i', [$id]) : null;
if (!$gaun) {
    flash_set('error', 'Data gaun tidak ditemukan.');
    redirect('admin/gaun.php');
}

$errors = [];
$data = [
    'nama' => $gaun['nama'], 'kategori' => $gaun['kategori'], 'warna' => $gaun['warna'],
    'bahan' => $gaun['bahan'], 'harga' => (string) $gaun['harga'],
    'deskripsi' => $gaun['deskripsi'], 'status' => $gaun['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors['gambar'] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } else {
        $errors = validasi_gaun($_POST, $data);
        $gambarBaru = upload_gambar($_FILES['gambar'] ?? [], $errUpload);
        if ($errUpload !== '') {
            $errors['gambar'] = $errUpload;
        }
        if ($errors) {
            hapus_gambar($gambarBaru);
        } else {
            $gambar = $gambarBaru ?: $gaun['gambar'];
            db_exec(
                'UPDATE gaun SET nama = ?, kategori = ?, warna = ?, bahan = ?, harga = ?, deskripsi = ?, gambar = ?, status = ? WHERE id = ?',
                'ssssisssi',
                [$data['nama'], $data['kategori'], $data['warna'], $data['bahan'], (int) $data['harga'], $data['deskripsi'], $gambar, $data['status'], $gaun['id']]
            );
            if ($gambarBaru) {
                hapus_gambar($gaun['gambar']);   // gambar lama dibuang setelah update berhasil
            }
            flash_set('success', 'Gaun "' . $data['nama'] . '" berhasil diperbarui. ✨');
            redirect('admin/gaun.php');
        }
    }
}

$pageTitle = 'Edit Gaun';
$active = 'gaun';
$gambarLama = $gaun['gambar'];
$judulTombol = 'Simpan Perubahan';
require __DIR__ . '/../includes/admin_header.php';
?>
<h1 class="admin-title">Edit Gaun</h1>
<?php require __DIR__ . '/../includes/admin_gaun_form.php'; ?>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
