<?php
require_once __DIR__ . '/config/koneksi.php';

$judul = 'Kontak';
$aktif = 'kontak';
$errors = [];
$nama = $hp = $pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $hp    = trim($_POST['hp'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (!empty($_POST['website'])) {
        set_flash('sukses', 'Pesan Anda sudah terkirim.');
        redirect('kontak.php');
    } else {
        if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
            $errors[] = 'Nama harus 2-100 karakter.';
        }
        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $hp)) {
            $errors[] = 'No. HP harus 8-20 karakter (angka, +, -).';
        }
        if (mb_strlen($pesan) < 10 || mb_strlen($pesan) > 1000) {
            $errors[] = 'Pesan harus 10-1000 karakter.';
        }
    }

    if (!$errors) {
        $stmt = $db->prepare("INSERT INTO pesan (nama, no_hp, isi) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $nama, $hp, $pesan);
        $stmt->execute();
        set_flash('sukses', 'Terima kasih! Pesan Anda sudah terkirim, kami akan segera menghubungi Anda.');
        redirect('kontak.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
    <section>
       <h2>Hubungi Kami</h2>
        <p>Silakan hubungi kami untuk informasi lebih lanjut mengenai stok barang, harga grosir, atau pemesanan langsung.</p>

        <h3>Informasi Toko</h3>
        <p><strong>Alamat:</strong> Jl.Sultan Alimudin Gg.Beringin RT.02 , Sambutan</p>
        <p><strong>No. WhatsApp:</strong> 0823-5405-9817</p>
        <p><strong>Jam Operasional:</strong> Setiap Hari (07.00 - 21.00 WITA)</p>

        <hr style="margin: 20px 0;">

        <h3>Kirim Pesan / Pesanan</h3>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                Pesan belum terkirim:
                <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" action="kontak.php" id="form-kontak" novalidate>
            <?= csrf_field() ?>
            <div class="hp" aria-hidden="true">
                <label for="website">Jangan diisi</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" placeholder="Masukkan nama Anda" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="hp">No. HP / WhatsApp:</label>
                <input type="text" id="hp" name="hp" value="<?= e($hp) ?>" placeholder="Masukkan nomor HP" maxlength="20" required>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan / Daftar Belanjaan:</label>
                <textarea id="pesan" name="pesan" rows="4" maxlength="1000" placeholder="Tuliskan pesan atau pesanan Anda..." required><?= e($pesan) ?></textarea>
            </div>

            <button type="submit">Kirim Pesan</button>
        </form>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
