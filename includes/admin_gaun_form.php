<?php
// Form gaun yang dipakai bersama oleh tambah.php dan edit.php.
// Variabel: $data (nilai field), $errors, $gambarLama (nama file atau null), $judulTombol
?>
<form class="panel admin-form" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <?php if (isset($errors['gambar'])): ?><div class="alert alert-error"><?= e($errors['gambar']) ?></div><?php endif; ?>

    <div class="form-grid">
        <div class="field">
            <label for="nama">Nama gaun</label>
            <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>" maxlength="80" required>
            <?php if (isset($errors['nama'])): ?><small class="error"><?= e($errors['nama']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- pilih --</option>
                <?php foreach (daftar_kategori() as $k): ?>
                    <option value="<?= e($k) ?>"<?= $k === $data['kategori'] ? ' selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['kategori'])): ?><small class="error"><?= e($errors['kategori']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="warna">Warna</label>
            <input type="text" id="warna" name="warna" value="<?= e($data['warna']) ?>" maxlength="40" required>
            <?php if (isset($errors['warna'])): ?><small class="error"><?= e($errors['warna']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="bahan">Bahan <span class="muted">(opsional)</span></label>
            <input type="text" id="bahan" name="bahan" value="<?= e($data['bahan']) ?>" maxlength="100">
            <?php if (isset($errors['bahan'])): ?><small class="error"><?= e($errors['bahan']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="harga">Harga (Rp)</label>
            <input type="text" inputmode="numeric" id="harga" name="harga" value="<?= e($data['harga']) ?>" placeholder="contoh: 1500000" required>
            <?php if (isset($errors['harga'])): ?><small class="error"><?= e($errors['harga']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="publish"<?= $data['status'] === 'publish' ? ' selected' : '' ?>>Publish (tampil ke visitor)</option>
                <option value="draft"<?= $data['status'] === 'draft' ? ' selected' : '' ?>>Draft (hanya admin)</option>
            </select>
            <?php if (isset($errors['status'])): ?><small class="error"><?= e($errors['status']) ?></small><?php endif; ?>
        </div>
    </div>

    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="1000" required><?= e($data['deskripsi']) ?></textarea>
        <?php if (isset($errors['deskripsi'])): ?><small class="error"><?= e($errors['deskripsi']) ?></small><?php endif; ?>
    </div>

    <div class="field">
        <label for="gambar">Gambar <span class="muted">(JPG/PNG/WEBP, maks 2 MB<?= $gambarLama ? '; kosongkan jika tidak ingin mengganti' : '' ?>)</span></label>
        <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" data-preview="#preview">
        <div class="preview-box">
            <img id="preview" src="<?= e(gambar_url($gambarLama)) ?>" alt="Pratinjau gambar">
        </div>
    </div>

    <div class="actions">
        <button class="btn" type="submit"><?= e($judulTombol) ?></button>
        <a class="btn btn-ghost" href="<?= e(url('admin/gaun.php')) ?>">Batal</a>
    </div>
</form>
