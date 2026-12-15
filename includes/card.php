<?php
// Kartu satu gaun. Variabel yang dibutuhkan: $g (satu baris tabel gaun).
?>
<article class="gown-card">
    <a class="gown-img" href="<?= e(url('detail.php?id=' . (int) $g['id'])) ?>">
        <img src="<?= e(gambar_url($g['gambar'])) ?>" alt="<?= e($g['nama']) ?>" loading="lazy">
    </a>
    <div class="gown-body">
        <span class="chip"><?= e($g['kategori']) ?></span>
        <h3><a href="<?= e(url('detail.php?id=' . (int) $g['id'])) ?>"><?= e($g['nama']) ?></a></h3>
        <p class="price"><?= e(rupiah($g['harga'])) ?></p>
        <a class="btn btn-sm" href="<?= e(url('detail.php?id=' . (int) $g['id'])) ?>">Lihat Detail</a>
    </div>
</article>
