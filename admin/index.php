<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$judul = 'Dashboard';
$aktif = 'dashboard';

function hitung($db, $sql)
{
    return (int)$db->query($sql)->fetch_assoc()['n'];
}
$total   = hitung($db, "SELECT COUNT(*) AS n FROM produk");
$tampil  = hitung($db, "SELECT COUNT(*) AS n FROM produk WHERE tampil = 1");
$habis   = hitung($db, "SELECT COUNT(*) AS n FROM produk WHERE stok = 0");
$pesanBr = hitung($db, "SELECT COUNT(*) AS n FROM pesan WHERE dibaca = 0");
$pesanTl = hitung($db, "SELECT COUNT(*) AS n FROM pesan");

$terakhir = $db->query("SELECT id, nama, no_hp, isi, dibaca, created_at FROM pesan ORDER BY created_at DESC, id DESC LIMIT 5");

include __DIR__ . '/includes/header.php';
?>
    <section>
        <h2>Dashboard Admin</h2>
        <p>Halo, <strong><?= e($_SESSION['admin_nama']) ?></strong>. Berikut ringkasan data toko.</p>

        <div class="stat-grid">
            <div class="stat"><b><?= $total ?></b>Total produk</div>
            <div class="stat"><b><?= $tampil ?></b>Produk ditampilkan</div>
            <div class="stat"><b><?= $habis ?></b>Stok habis</div>
            <div class="stat"><b><?= $pesanBr ?></b>Pesan belum dibaca</div>
        </div>

        <p>
            <a class="btn" href="produk_form.php">+ Tambah Produk</a>
            <a class="btn btn-abu" href="produk.php">Kelola Produk</a>
        </p>

        <h3>Pesan Terbaru <small>(<?= $pesanTl ?> total)</small></h3>
        <?php if ($terakhir->num_rows === 0): ?>
            <p>Belum ada pesan masuk dari pengunjung.</p>
        <?php else: ?>
            <?php while ($m = $terakhir->fetch_assoc()): ?>
                <div class="pesan<?= $m['dibaca'] ? '' : ' baru' ?>">
                    <strong><?= e($m['nama']) ?></strong> <small>(<?= e($m['no_hp']) ?>) - <?= e(tgl($m['created_at'])) ?></small>
                    <div><?= e(mb_strimwidth($m['isi'], 0, 120, '...')) ?></div>
                </div>
            <?php endwhile; ?>
            <a href="pesan.php">Lihat semua pesan</a>
        <?php endif; ?>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
