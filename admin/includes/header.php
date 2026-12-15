<?php
$tanpa_menu = $tanpa_menu ?? false;
$flash = get_flash();
$belum_dibaca = 0;
if (!$tanpa_menu) {
    $belum_dibaca = (int)$db->query("SELECT COUNT(*) AS n FROM pesan WHERE dibaca = 0")->fetch_assoc()['n'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - Admin Toko Sembako Munir</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="banner">
        <h1>PANEL ADMIN</h1>
        <p>Toko Sembako Munir</p>
    </header>
    <nav>
        <?php if (!$tanpa_menu): ?>
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">&#9776;</label>
        <ul>
            <li><a href="index.php"<?= $aktif === 'dashboard' ? ' class="aktif"' : '' ?>>Dashboard</a></li>
            <li><a href="produk.php"<?= $aktif === 'produk' ? ' class="aktif"' : '' ?>>Kelola Produk</a></li>
            <li><a href="pesan.php"<?= $aktif === 'pesan' ? ' class="aktif"' : '' ?>>Pesan Masuk<?php if ($belum_dibaca): ?><span class="badge"><?= $belum_dibaca ?></span><?php endif; ?></a></li>
            <li><a href="../index.php">Lihat Situs</a></li>
            <li>
                <form method="post" action="logout.php" data-konfirmasi="Yakin ingin logout?">
                    <?= csrf_field() ?>
                    <button type="submit" class="linkbtn">Logout (<?= e($_SESSION['admin_nama'] ?? 'admin') ?>)</button>
                </form>
            </li>
        </ul>
        <?php else: ?>
        <ul><li><a href="../index.php">&laquo; Kembali ke Situs</a></li></ul>
        <?php endif; ?>
    </nav>
    <main>
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>
