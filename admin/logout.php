<?php
require __DIR__ . '/../includes/bootstrap.php';

// Logout hanya lewat POST + token CSRF, supaya tidak bisa dipicu dari link/gambar situs lain.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/index.php');
}
wajib_post();
admin_logout();

// Session lama sudah dihancurkan, mulai session baru hanya untuk pesan flash.
session_start();
session_regenerate_id(true);
flash_set('success', 'Kamu sudah logout. Sampai jumpa, Princess! 👋');
redirect('admin/login.php');
