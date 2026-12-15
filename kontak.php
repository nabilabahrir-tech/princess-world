<?php
require __DIR__ . '/includes/bootstrap.php';

$errors = [];
$in = ['nama' => '', 'email' => '', 'isi' => ''];

// Prefill pesan kalau datang dari halaman detail gaun (?gaun=ID)
$gaunId = filter_input(INPUT_GET, 'gaun', FILTER_VALIDATE_INT);
if ($gaunId && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $g = db_one("SELECT nama FROM gaun WHERE id = ? AND status = 'publish'", 'i', [$gaunId]);
    if ($g) {
        $in['isi'] = 'Halo Princess Elyynsia, aku tertarik dengan gaun "' . $g['nama'] . '". ';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors['umum'] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } elseif (!empty($_POST['website'])) {
        // Kolom jebakan (honeypot) untuk bot: manusia tidak akan mengisinya.
        flash_set('success', 'Surat terkirim! 🕊️');
        redirect('kontak.php');
    } else {
        $in = [
            'nama'  => trim($_POST['nama'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'isi'   => trim($_POST['isi'] ?? ''),
        ];
        $n = mb_strlen($in['nama']);
        if ($n < 2 || $n > 60) {
            $errors['nama'] = 'Nama harus 2-60 karakter.';
        }
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($in['email']) > 100) {
            $errors['email'] = 'Format email belum benar.';
        }
        $n = mb_strlen($in['isi']);
        if ($n < 10 || $n > 1000) {
            $errors['isi'] = 'Pesan harus 10-1000 karakter.';
        }
        if (!$errors) {
            db_exec('INSERT INTO pesan (nama, email, isi) VALUES (?, ?, ?)', 'sss', [$in['nama'], $in['email'], $in['isi']]);
            flash_set('success', 'Burung merpati sudah membawa suratmu ke istana. Terima kasih! 🕊️');
            redirect('kontak.php');
        }
    }
}

$pageTitle = 'Contact Princess';
$active = 'kontak';
require __DIR__ . '/includes/header.php';
?>
<h2 class="section-title">👑 Send a Message to the Throne 👑</h2>
<p class="section-sub">Setiap burung merpati membawa kabar, dan setiap surat yang tiba adalah jembatan yang menghubungkan istana kita.</p>

<section class="panel form-card">
    <?php if (isset($errors['umum'])): ?><div class="alert alert-error"><?= e($errors['umum']) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('kontak.php')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="hp-field" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="field">
            <label for="nama">✨ Your Royal Name</label>
            <input type="text" id="nama" name="nama" value="<?= e($in['nama']) ?>" placeholder="Enter your name..." maxlength="60" required>
            <?php if (isset($errors['nama'])): ?><small class="error"><?= e($errors['nama']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="email">💌 Owl Post (Email)</label>
            <input type="email" id="email" name="email" value="<?= e($in['email']) ?>" placeholder="Enter your email..." maxlength="100" required>
            <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="isi">📜 Your Message to Princess Elyynsia</label>
            <textarea id="isi" name="isi" rows="5" placeholder="Write your message here..." maxlength="1000" required><?= e($in['isi']) ?></textarea>
            <?php if (isset($errors['isi'])): ?><small class="error"><?= e($errors['isi']) ?></small><?php endif; ?>
        </div>
        <button class="btn" type="submit">✨ Send Letter ✨</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
