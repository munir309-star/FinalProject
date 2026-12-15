<?php
require_once __DIR__ . '/config/koneksi.php';

$judul = 'Produk';
$aktif = 'produk';

$q = trim($_GET['q'] ?? '');
$kat = $_GET['kategori'] ?? '';

$favorit = $db->query("SELECT id, nama, harga, gambar FROM produk WHERE tampil = 1 AND favorit = 1 ORDER BY nama");

$sql = "SELECT id, nama, satuan, harga, stok FROM produk WHERE tampil = 1";
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= " AND nama LIKE ?";
    $tipe .= 's';
    $param[] = '%' . $q . '%';
}
if ($kat !== '' && in_array($kat, KATEGORI, true)) {
    $sql .= " AND kategori = ?";
    $tipe .= 's';
    $param[] = $kat;
}
$sql .= " ORDER BY nama";
$stmt = $db->prepare($sql);
if ($param) {
    $stmt->bind_param($tipe, ...$param);
}
$stmt->execute();
$daftar = $stmt->get_result();

include __DIR__ . '/includes/header.php';
?>
    <section>
       <h2>Katalog Produk &amp; Daftar Harga</h2>
        <p>Berikut adalah daftar barang sembako yang tersedia di toko kami beserta update harganya.</p>

        <?php if ($favorit->num_rows > 0): ?>
        <h3>Produk Favorit</h3>
        <div class="card-container">
            <?php while ($p = $favorit->fetch_assoc()): ?>
                <?= kartu_produk($p) ?>
            <?php endwhile; ?>
        </div>
        <br>
        <?php endif; ?>

        <h3>Daftar Harga Lengkap</h3>
        <form class="cari" method="get" action="produk.php">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama barang...">
            <select name="kategori">
                <option value="">Semua kategori</option>
                <?php foreach (KATEGORI as $k): ?>
                    <option value="<?= e($k) ?>"<?= $kat === $k ? ' selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cari</button>
            <?php if ($q !== '' || $kat !== ''): ?>
                <a class="btn btn-abu" href="produk.php">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Satuan / Ukuran</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($p = $daftar->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($p['nama']) ?></td>
                    <td><?= e($p['satuan']) ?></td>
                    <td><?= rupiah($p['harga']) ?></td>
                    <td>
                        <?php if ($p['stok'] > 0): ?>
                            <span class="label label-hijau">Tersedia</span>
                        <?php else: ?>
                            <span class="label label-merah">Habis</span>
                        <?php endif; ?>
                    </td>
                    <td><a href="detail.php?id=<?= (int)$p['id'] ?>">Lihat</a></td>
                </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                <tr><td colspan="6">Barang tidak ditemukan. Coba kata kunci atau kategori lain.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
