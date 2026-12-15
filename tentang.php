<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'About Princess';
$active = 'tentang';
require __DIR__ . '/includes/header.php';
?>
<section class="panel about">
    <div class="about-text">
        <h2 class="script">About Princess Elyynsia</h2>
        <p>Di dalam dekap keajaiban dan taburan debu bintang, namaku adalah Elyynsia. Penjaga mimpi dan keindahan di singgasana pastelku.</p>
        <p>Hidupku bersemi di antara warna-warna lembut, kelembutan pita, dan keajaiban kecil yang menjelma nyata.</p>
        <p>Karena dongeng terindah bukanlah yang dibaca, melainkan yang kita jalani setiap hari!</p>
        <p class="quote">"Every princess has a story, and this is mine." ♡</p>
    </div>
    <figure class="about-figure">
        <img src="<?= e(url('assets/img/elyynsia.jpg')) ?>" alt="Ilustrasi Princess Elyynsia">
        <figcaption>♡ Princess Elyynsia ♡</figcaption>
    </figure>
</section>

<section class="panel info-card">
    <ul class="info-list">
        <li>👑 <strong>Name:</strong> Elyynsia</li>
        <li>👑 <strong>Nickname:</strong> Elyn</li>
        <li>👑 <strong>Title:</strong> Crown Princess of Magic Kingdom</li>
        <li>✨ <strong>Favorite Color:</strong> Pastel Pink &amp; Gold</li>
        <li>🌸 <strong>Hobby:</strong> Collecting magical dresses &amp; brewing starlight tea</li>
        <li>🪄 <strong>Power/Magic:</strong> Pixie dust sparkles</li>
    </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
