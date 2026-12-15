<?php
require_once __DIR__ . '/config/koneksi.php';

$aktif = 'produk';
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM produk WHERE id = ? AND tampil = 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) {
    http_response_code(404);
    $judul = 'Produk tidak ditemukan';
    include __DIR__ . '/includes/header.php';
    echo '<section><h2>Produk tidak ditemukan</h2><p>Produk yang Anda cari tidak ada atau sudah tidak ditampilkan.</p>'
        . '<a class="btn" href="produk.php">Kembali ke Produk</a></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$judul = $p['nama'];
$teks_wa = 'Halo Toko Sembako Munir, saya ingin memesan: ' . $p['nama'] . ' (' . $p['satuan'] . ')';
include __DIR__ . '/includes/header.php';
?>
    <section>
        <h2>Detail Produk</h2>
        <div class="detail">
            <?php if (!empty($p['gambar'])): ?>
                <img src="uploads/<?= e($p['gambar']) ?>" alt="<?= e($p['nama']) ?>" class="foto-produk">
            <?php else: ?>
                <div class="foto-produk foto-kosong">Tidak ada foto</div>
            <?php endif; ?>

            <div class="detail-info">
                <h3><?= e($p['nama']) ?></h3>
                <p class="harga-besar"><?= rupiah($p['harga']) ?></p>
                <p><strong>Kategori:</strong> <?= e($p['kategori']) ?></p>
                <p><strong>Satuan / Ukuran:</strong> <?= e($p['satuan']) ?></p>
                <p><strong>Stok:</strong>
                    <?php if ($p['stok'] > 0): ?>
                        <span class="label label-hijau">Tersedia</span>
                    <?php else: ?>
                        <span class="label label-merah">Habis</span>
                    <?php endif; ?>
                </p>
                <?php if (!empty($p['deskripsi'])): ?>
                    <p><?= nl2br(e($p['deskripsi'])) ?></p>
                <?php endif; ?>
                <p>
                    <a class="btn" href="https://wa.me/<?= WA_NOMOR ?>?text=<?= rawurlencode($teks_wa) ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                    <a class="btn btn-abu" href="produk.php">Kembali</a>
                </p>
            </div>
        </div>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
