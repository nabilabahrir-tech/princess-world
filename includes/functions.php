<?php
// Fungsi-fungsi bantu: escape output, session, CSRF, login admin, upload gambar.

/* ---------- Output & URL ---------- */

function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

function rupiah($n) {
    return 'Rp ' . number_format((int) $n, 0, ',', '.');
}

function tanggal($ts) {
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($ts);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H:i', $t);
}

function gambar_url($file) {
    if ($file && is_file(UPLOAD_DIR . basename($file))) {
        return url('uploads/' . rawurlencode(basename($file)));
    }
    return url('assets/img/placeholder.svg');
}

/* ---------- Flash message ---------- */

function flash_set($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_render() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . '" role="status">' . e($f['msg']) . '</div>';
    }
}

/* ---------- CSRF ---------- */

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid() {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

// Dipakai di halaman yang hanya menerima POST (hapus, logout, dll).
function wajib_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
        http_response_code(400);
        exit('Permintaan tidak valid.');
    }
}

/* ---------- Auth admin ---------- */

function is_admin() {
    if (empty($_SESSION['admin_id'])) {
        return false;
    }
    if (time() - ($_SESSION['last_active'] ?? 0) > SESSION_IDLE) {
        $_SESSION = [];
        return false;
    }
    $_SESSION['last_active'] = time();
    return true;
}

// Semua halaman admin memanggil ini di baris paling atas.
function require_admin() {
    if (!is_admin()) {
        flash_set('error', 'Silakan login sebagai admin terlebih dahulu.');
        redirect('admin/login.php');
    }
}

function admin_logout() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* ---------- Data gaun ---------- */

function daftar_kategori() {
    return ['Ball Gown', 'Tea Dress', 'Winter Gown', 'Fairy Gown'];
}

// Validasi input form gaun. Mengembalikan array error (kosong = valid).
function validasi_gaun(array $in, &$data) {
    $err = [];
    $data = [
        'nama'      => trim($in['nama'] ?? ''),
        'kategori'  => trim($in['kategori'] ?? ''),
        'warna'     => trim($in['warna'] ?? ''),
        'bahan'     => trim($in['bahan'] ?? ''),
        'harga'     => trim($in['harga'] ?? ''),
        'deskripsi' => trim($in['deskripsi'] ?? ''),
        'status'    => trim($in['status'] ?? ''),
    ];
    $len = function ($s) { return mb_strlen($s, 'UTF-8'); };

    if ($len($data['nama']) < 3 || $len($data['nama']) > 80) {
        $err['nama'] = 'Nama gaun harus 3-80 karakter.';
    }
    if (!in_array($data['kategori'], daftar_kategori(), true)) {
        $err['kategori'] = 'Pilih kategori yang tersedia.';
    }
    if ($len($data['warna']) < 2 || $len($data['warna']) > 40) {
        $err['warna'] = 'Warna harus 2-40 karakter.';
    }
    if ($len($data['bahan']) > 100) {
        $err['bahan'] = 'Bahan maksimal 100 karakter.';
    }
    if (!ctype_digit($data['harga']) || (int) $data['harga'] > 99999999) {
        $err['harga'] = 'Harga harus berupa angka (tanpa titik), maksimal 99.999.999.';
    }
    if ($len($data['deskripsi']) < 10 || $len($data['deskripsi']) > 1000) {
        $err['deskripsi'] = 'Deskripsi harus 10-1000 karakter.';
    }
    if (!in_array($data['status'], ['publish', 'draft'], true)) {
        $err['status'] = 'Status tidak valid.';
    }
    return $err;
}

/* ---------- Upload gambar ---------- */

// Mengembalikan nama file baru, atau null jika tidak ada file / gagal (cek $error).
function upload_gambar(array $file, &$error) {
    $error = '';
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE)
            ? 'Ukuran gambar maksimal 2 MB.' : 'Upload gambar gagal, silakan coba lagi.';
        return null;
    }
    if ($file['size'] > MAX_UPLOAD) {
        $error = 'Ukuran gambar maksimal 2 MB.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $boleh = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($boleh[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $error = 'File harus berupa gambar JPG, PNG, atau WEBP.';
        return null;
    }
    $nama = bin2hex(random_bytes(12)) . '.' . $boleh[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $nama)) {
        $error = 'Gagal menyimpan gambar di server.';
        return null;
    }
    return $nama;
}

function hapus_gambar($file) {
    if ($file) {
        $path = UPLOAD_DIR . basename($file);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
