<?php
require_once __DIR__ . '/config/koneksi.php';

$judul = 'Beranda';
$aktif = 'beranda';
$terbaru = $db->query("SELECT id, nama, harga, gambar FROM produk WHERE tampil = 1 ORDER BY created_at DESC, id DESC LIMIT 3");

include __DIR__ . '/includes/header.php';
?>
    <section>
        <h2>selamat datang</h2>
        <div class="bayangan">
        <p>Kami melayani pembelian eceran dan grosir untuk kebutuhan bahan pokok dengan harga terjangkau di wilayah Samarinda.</p>
        <p>Toko Sembako Munir merupakan usaha mikro yang bergerak di bidang penyediaan bahan-bahan pokok untuk kebutuhan sehari-hari keluarga Indonesia, khususnya bagi masyarakat di sekitar wilayah Samarinda. Kami menyediakan berbagai macam kebutuhan dapur mulai dari beras berkualitas super, minyak goreng, gula pasir, telur ayam segar, hingga bermacam tepung dan bumbu dapur lainnya. Semua produk yang kami jual dijamin kualitasnya karena selalu dikontrol secara berkala agar tetap segar dan layak konsumsi.</p>

        <p>Kami berkomitmen untuk memberikan pelayanan yang terbaik, ramah, dan transparan kepada setiap pelanggan. Selain melayani pembelian secara eceran untuk kebutuhan rumah tangga harian, Toko Sembako Munir juga siap melayani pembelian secara grosir atau partai besar bagi Anda yang memiliki usaha warung makan, katering, maupun toko kelontong kecil. Dengan harga yang sangat bersaing dan jaminan timbangan yang tepat, kami berharap dapat menjadi mitra tepercaya dalam memenuhi segala kebutuhan sembako Anda sehari-hari.</p>
        </div>

        <h3>Produk Terbaru</h3>
        <?php if ($terbaru->num_rows > 0): ?>
            <div class="card-container">
                <?php while ($p = $terbaru->fetch_assoc()): ?>
                    <?= kartu_produk($p) ?>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>Belum ada produk yang dipublikasikan.</p>
        <?php endif; ?>
        <p><a class="btn" href="produk.php">Lihat Semua Produk</a></p>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
