<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Permintaan tidak valid.');
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $aksi = $_POST['aksi'] ?? '';
        if ($aksi === 'baca') {
            $s = $db->prepare("UPDATE pesan SET dibaca = 1 WHERE id = ?");
            $s->bind_param('i', $id);
            $s->execute();
            set_flash('sukses', 'Pesan ditandai sudah dibaca.');
        } elseif ($aksi === 'hapus') {
            $s = $db->prepare("DELETE FROM pesan WHERE id = ?");
            $s->bind_param('i', $id);
            $s->execute();
            set_flash('sukses', 'Pesan dihapus.');
        }
    }
    redirect('pesan.php');
}

$judul = 'Pesan Masuk';
$aktif = 'pesan';
$daftar = $db->query("SELECT * FROM pesan ORDER BY dibaca ASC, created_at DESC, id DESC");

include __DIR__ . '/includes/header.php';
?>
    <section>
        <h2>Pesan Masuk</h2>
        <p>Pesan dan pesanan yang dikirim pengunjung lewat halaman Kontak.</p>

        <?php if ($daftar->num_rows === 0): ?>
            <p>Belum ada pesan masuk.</p>
        <?php endif; ?>

        <?php while ($m = $daftar->fetch_assoc()): ?>
            <div class="pesan<?= $m['dibaca'] ? '' : ' baru' ?>">
                <strong><?= e($m['nama']) ?></strong>
                <small>(<?= e($m['no_hp']) ?>) - <?= e(tgl($m['created_at'])) ?></small>
                <?php if (!$m['dibaca']): ?><span class="label label-merah">Baru</span><?php endif; ?>
                <p><?= nl2br(e($m['isi'])) ?></p>
                <div class="aksi">
                    <?php if (!$m['dibaca']): ?>
                    <form method="post" action="pesan.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                        <input type="hidden" name="aksi" value="baca">
                        <button type="submit" class="btn-kecil">Tandai dibaca</button>
                    </form>
                    <?php endif; ?>
                    <form method="post" action="pesan.php" data-konfirmasi="Hapus pesan dari <?= e($m['nama']) ?>?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <button type="submit" class="btn-kecil btn-bahaya">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
