# 👑 Princess World

Aplikasi web katalog gaun princess — **UAS Pemrograman Web Dasar**, UINSI Samarinda (Ganjil 2026-2027).
Dibuat dengan HTML5, CSS3, JavaScript, **PHP Native** (tanpa framework), dan **MySQL**. Tanpa Bootstrap/Tailwind.

## Cara menjalankan (XAMPP / Laragon)

1. Salin folder `princess-world` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan **Apache** dan **MySQL**.
3. Buka phpMyAdmin → tab **Import** → pilih `database/princess_world.sql` → **Go**.
   (database `princess_world` dibuat otomatis beserta data contoh)
4. Buka <http://localhost/princess-world/>
5. Kalau user/password MySQL-mu bukan `root` tanpa password, ubah di `config/config.php`.

Alternatif tanpa Apache: `php -S localhost:8000` di dalam folder ini, lalu buka <http://localhost:8000>.

**Login admin:** <http://localhost/princess-world/admin/login.php>

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

## Fitur

**Visitor (tanpa login)** — `index.php` Home · `tentang.php` About · `koleksi.php` daftar gaun (cari & filter kategori) · `detail.php?id=` detail gaun · `kontak.php` kirim pesan ke admin.
Visitor hanya melihat gaun berstatus **publish**; gaun **draft** hanya terlihat admin.

**Admin** — `admin/login.php` login · `admin/index.php` dashboard · `admin/gaun.php` daftar gaun · `admin/tambah.php` tambah · `admin/edit.php` ubah · `admin/hapus.php` hapus · `admin/pesan.php` pesan masuk · logout.

**CRUD tabel utama:** `gaun` (create, read, update, delete + upload gambar). Tabel lain: `admin`, `pesan`.

## Struktur folder

```
princess-world/
├── index.php, tentang.php, koleksi.php, detail.php, kontak.php   ← halaman visitor
├── admin/            ← login, logout, dashboard, CRUD gaun, pesan
├── includes/         ← bootstrap, db, fungsi bantu, layout (header/footer), form
├── config/config.php ← pengaturan database
├── database/         ← princess_world.sql
├── assets/           ← css, js, img
└── uploads/          ← gambar gaun
```

## Keamanan

- Password admin disimpan sebagai hash **bcrypt** (`password_hash` / `password_verify`), bukan plaintext.
- Semua halaman admin memanggil `require_admin()`; visitor yang membuka URL admin dialihkan ke login.
- Ubah dan hapus data hanya bisa oleh admin, lewat **POST + token CSRF**.
- Semua query memakai **prepared statement** (aman dari SQL injection); semua output di-escape dengan `htmlspecialchars` (aman dari XSS).
- Input divalidasi di server (panjang, format email, angka, pilihan kategori/status).
- Upload gambar dicek tipe MIME asli, ukuran (maks 2 MB), dan diberi nama acak. Folder `uploads/` tidak boleh menjalankan PHP.
- Session: `session_regenerate_id` saat login, cookie HttpOnly + SameSite, logout otomatis setelah 30 menit tidak aktif, penguncian 60 detik setelah 5 kali salah password.

## Push ke GitHub

```bash
git init
git add .
git commit -m "UAS Pemrograman Web Dasar - Princess World"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```

Lalu kumpulkan link repo ke classroom.
