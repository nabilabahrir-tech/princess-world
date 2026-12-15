<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$errors = [];
$data = ['nama' => '', 'kategori' => '', 'warna' => '', 'bahan' => '', 'harga' => '', 'deskripsi' => '', 'status' => 'publish'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors['gambar'] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } else {
        $errors = validasi_gaun($_POST, $data);
        $gambar = upload_gambar($_FILES['gambar'] ?? [], $errUpload);
        if ($errUpload !== '') {
            $errors['gambar'] = $errUpload;
        }
        if ($errors) {
            hapus_gambar($gambar);   // jangan tinggalkan file yatim kalau form gagal
        } else {
            db_exec(
                'INSERT INTO gaun (nama, kategori, warna, bahan, harga, deskripsi, gambar, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                'ssssisss',
                [$data['nama'], $data['kategori'], $data['warna'], $data['bahan'], (int) $data['harga'], $data['deskripsi'], $gambar, $data['status']]
            );
            flash_set('success', 'Gaun "' . $data['nama'] . '" berhasil ditambahkan. ✨');
            redirect('admin/gaun.php');
        }
    }
}

$pageTitle = 'Tambah Gaun';
$active = 'gaun';
$gambarLama = null;
$judulTombol = 'Simpan Gaun';
require __DIR__ . '/../includes/admin_header.php';
?>
<h1 class="admin-title">Tambah Gaun</h1>
<?php require __DIR__ . '/../includes/admin_gaun_form.php'; ?>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
