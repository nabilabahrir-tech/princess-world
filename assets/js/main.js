// Princess World - JavaScript kecil untuk interaksi halaman.
(function () {
    'use strict';

    // 1. Tombol menu (hamburger) di layar kecil — dipakai di navigasi visitor dan sidebar admin
    document.querySelectorAll('.nav-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var menu = document.getElementById(btn.getAttribute('aria-controls'));
            var open = menu.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    // 2. Konfirmasi sebelum menghapus: <form data-confirm="pesan">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                ev.preventDefault();
            }
        });
    });

    // 3. Pratinjau gambar sebelum diupload + cek ukuran 2 MB di sisi browser
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var img = document.querySelector(input.getAttribute('data-preview'));
            var file = input.files && input.files[0];
            if (!file || !img) { return; }
            if (file.size > 2 * 1024 * 1024) {
                window.alert('Ukuran gambar maksimal 2 MB.');
                input.value = '';
                return;
            }
            img.src = URL.createObjectURL(file);
        });
    });

    // 4. Pesan sukses menghilang sendiri setelah beberapa detik
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .6s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 700);
        }, 5000);
    });
})();
