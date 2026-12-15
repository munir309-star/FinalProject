<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('error', 'Permintaan tidak valid.');
    redirect('produk.php');
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $db->prepare("SELECT gambar FROM produk WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {
    $del = $db->prepare("DELETE FROM produk WHERE id = ?");
    $del->bind_param('i', $id);
    $del->execute();
    hapus_gambar($row['gambar']);
    set_flash('sukses', 'Produk berhasil dihapus.');
} else {
    set_flash('error', 'Produk tidak ditemukan.');
}
redirect('produk.php');
