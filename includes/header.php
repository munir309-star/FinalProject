<?php
$flash = get_flash();
$menu = [
    'beranda' => ['index.php', 'Beranda'],
    'tentang' => ['tentang.php', 'Tentang kami'],
    'produk'  => ['produk.php', 'Produk'],
    'kontak'  => ['kontak.php', 'Kontak'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - Toko Sembako Munir</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="banner">
        <h1>TOKO SEMBAKO MUNIR</h1>
        <p>Menyediakan Kebutuhan Pokok Sehari-hari</p>
    </header>
    <nav>
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">&#9776;</label>
        <ul>
            <?php foreach ($menu as $kunci => [$url, $teks]): ?>
                <li><a href="<?= $url ?>"<?= $aktif === $kunci ? ' class="aktif"' : '' ?>><?= $teks ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <main>
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>
