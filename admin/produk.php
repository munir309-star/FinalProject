<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$judul = 'Kelola Produk';
$aktif = 'produk';
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $stmt = $db->prepare("SELECT * FROM produk WHERE nama LIKE ? ORDER BY id DESC");
    $like = '%' . $q . '%';
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $daftar = $stmt->get_result();
} else {
    $daftar = $db->query("SELECT * FROM produk ORDER BY id DESC");
}

include __DIR__ . '/includes/header.php';
?>
    <section>
        <h2>Kelola Produk</h2>
        <p><a class="btn" href="produk_form.php">+ Tambah Produk</a></p>

        <form class="cari" method="get" action="produk.php">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama produk...">
            <button type="submit">Cari</button>
            <?php if ($q !== ''): ?><a class="btn btn-abu" href="produk.php">Reset</a><?php endif; ?>
        </form>

        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($p = $daftar->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?php if ($p['gambar']): ?>
                            <img class="thumb" src="../uploads/<?= e($p['gambar']) ?>" alt="">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= e($p['nama']) ?><?= $p['favorit'] ? ' <span title="Produk favorit">&#9733;</span>' : '' ?><br><small><?= e($p['satuan']) ?></small></td>
                    <td><?= e($p['kategori']) ?></td>
                    <td><?= rupiah($p['harga']) ?></td>
                    <td><?= (int)$p['stok'] ?></td>
                    <td>
                        <?php if ($p['tampil']): ?>
                            <span class="label label-hijau">Tampil</span>
                        <?php else: ?>
                            <span class="label label-abu">Disembunyikan</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="aksi">
                            <a class="btn btn-kecil" href="produk_form.php?id=<?= (int)$p['id'] ?>">Ubah</a>
                            <form method="post" action="produk_hapus.php" data-konfirmasi="Hapus produk &quot;<?= e($p['nama']) ?>&quot;? Data tidak bisa dikembalikan.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="btn-kecil btn-bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                <tr><td colspan="8">Belum ada data produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
