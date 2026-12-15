<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$aktif = 'produk';
$id = (int)($_GET['id'] ?? 0);
$edit = $id > 0;

$data = [
    'nama' => '', 'kategori' => 'Lainnya', 'satuan' => '', 'harga' => '', 'stok' => '0',
    'deskripsi' => '', 'gambar' => null, 'favorit' => 0, 'tampil' => 1,
];

if ($edit) {
    $stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        set_flash('error', 'Produk tidak ditemukan.');
        redirect('produk.php');
    }
    $data = $row;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $data['nama']      = trim($_POST['nama'] ?? '');
        $data['kategori']  = $_POST['kategori'] ?? '';
        $data['satuan']    = trim($_POST['satuan'] ?? '');
        $data['harga']     = trim($_POST['harga'] ?? '');
        $data['stok']      = trim($_POST['stok'] ?? '');
        $data['deskripsi'] = trim($_POST['deskripsi'] ?? '');
        $data['favorit']   = isset($_POST['favorit']) ? 1 : 0;
        $data['tampil']    = isset($_POST['tampil']) ? 1 : 0;

        if ($data['nama'] === '' || mb_strlen($data['nama']) > 100) {
            $errors[] = 'Nama produk wajib diisi (maksimal 100 karakter).';
        }
        if (!in_array($data['kategori'], KATEGORI, true)) {
            $errors[] = 'Kategori tidak valid.';
        }
        if ($data['satuan'] === '' || mb_strlen($data['satuan']) > 50) {
            $errors[] = 'Satuan / ukuran wajib diisi (maksimal 50 karakter).';
        }
        if (!ctype_digit($data['harga']) || (int)$data['harga'] > 100000000) {
            $errors[] = 'Harga harus berupa angka bulat (tanpa titik atau koma).';
        }
        if (!ctype_digit($data['stok']) || (int)$data['stok'] > 1000000) {
            $errors[] = 'Stok harus berupa angka bulat 0 atau lebih.';
        }
        if (mb_strlen($data['deskripsi']) > 1000) {
            $errors[] = 'Deskripsi maksimal 1000 karakter.';
        }

        $gambarBaru = null;
        if (!$errors) {
            $errUpload = '';
            $gambarBaru = simpan_gambar($_FILES['gambar'] ?? [], $errUpload);
            if ($errUpload !== '') {
                $errors[] = $errUpload;
            }
        }

        if (!$errors) {
            $harga = (int)$data['harga'];
            $stok = (int)$data['stok'];
            $gambar = $gambarBaru ?? $data['gambar'];

            if ($edit) {
                $stmt = $db->prepare("UPDATE produk SET nama=?, kategori=?, satuan=?, harga=?, stok=?, deskripsi=?, gambar=?, favorit=?, tampil=? WHERE id=?");
                $stmt->bind_param('sssiissiii', $data['nama'], $data['kategori'], $data['satuan'], $harga, $stok,
                    $data['deskripsi'], $gambar, $data['favorit'], $data['tampil'], $id);
                $stmt->execute();
                if ($gambarBaru !== null) {
                    hapus_gambar($row['gambar']);
                }
                set_flash('sukses', 'Produk berhasil diperbarui.');
            } else {
                $stmt = $db->prepare("INSERT INTO produk (nama, kategori, satuan, harga, stok, deskripsi, gambar, favorit, tampil) VALUES (?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param('sssiissii', $data['nama'], $data['kategori'], $data['satuan'], $harga, $stok,
                    $data['deskripsi'], $gambar, $data['favorit'], $data['tampil']);
                $stmt->execute();
                set_flash('sukses', 'Produk baru berhasil ditambahkan.');
            }
            redirect('produk.php');
        }
    }
}

$judul = $edit ? 'Ubah Produk' : 'Tambah Produk';
include __DIR__ . '/includes/header.php';
?>
    <section>
        <h2><?= e($judul) ?></h2>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                Data belum bisa disimpan:
                <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" action="produk_form.php<?= $edit ? '?id=' . $id : '' ?>">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nama">Nama Produk:</label>
                <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori:</label>
                <select id="kategori" name="kategori">
                    <?php foreach (KATEGORI as $k): ?>
                        <option value="<?= e($k) ?>"<?= $data['kategori'] === $k ? ' selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="satuan">Satuan / Ukuran:</label>
                <input type="text" id="satuan" name="satuan" value="<?= e($data['satuan']) ?>" maxlength="50" placeholder="contoh: Karung 5 kg" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp):</label>
                <input type="number" id="harga" name="harga" value="<?= e($data['harga']) ?>" min="0" step="1" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok:</label>
                <input type="number" id="stok" name="stok" value="<?= e($data['stok']) ?>" min="0" step="1" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"><?= e($data['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="gambar">Foto Produk (JPG/PNG/WEBP, maks. 2 MB):</label>
                <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" data-preview="preview">
                <img id="preview" class="preview<?= $data['gambar'] ? ' ada' : '' ?>" alt="Pratinjau foto"
                     src="<?= $data['gambar'] ? '../uploads/' . e($data['gambar']) : '' ?>">
                <?php if ($edit): ?><small>Kosongkan jika tidak ingin mengganti foto.</small><?php endif; ?>
            </div>

            <div class="form-group">
                <label class="cek"><input type="checkbox" name="favorit" value="1"<?= $data['favorit'] ? ' checked' : '' ?>> Produk favorit</label>
                <label class="cek"><input type="checkbox" name="tampil" value="1"<?= $data['tampil'] ? ' checked' : '' ?>> Tampilkan ke pengunjung</label>
            </div>

            <button type="submit"><?= $edit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
            <a class="btn btn-abu" href="produk.php">Batal</a>
        </form>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
