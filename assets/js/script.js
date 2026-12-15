document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.konfirmasi)) {
                e.preventDefault();
            }
        });
    });

    var inputFoto = document.querySelector('input[type=file][data-preview]');
    if (inputFoto) {
        var img = document.getElementById(inputFoto.dataset.preview);
        inputFoto.addEventListener('change', function () {
            var file = inputFoto.files[0];
            if (!file) { return; }
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                inputFoto.value = '';
                return;
            }
            img.src = URL.createObjectURL(file);
            img.classList.add('ada');
        });
    }

    var formKontak = document.getElementById('form-kontak');
    if (formKontak) {
        formKontak.addEventListener('submit', function (e) {
            var galat = [];
            if (formKontak.nama.value.trim().length < 2) {
                galat.push('Nama minimal 2 karakter.');
            }
            if (!/^[0-9+\-\s]{8,20}$/.test(formKontak.hp.value.trim())) {
                galat.push('No. HP harus 8-20 karakter (angka, +, -).');
            }
            if (formKontak.pesan.value.trim().length < 10) {
                galat.push('Pesan minimal 10 karakter.');
            }
            if (galat.length) {
                e.preventDefault();
                alert(galat.join('\n'));
            }
        });
    }
});
