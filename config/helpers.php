<?php
date_default_timezone_set('Asia/Makassar'); 

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

if (!function_exists('mb_strlen')) {
    function mb_strlen($teks)
    {
        return preg_match_all('/./us', (string)$teks);
    }
}
if (!function_exists('mb_strimwidth')) {
    function mb_strimwidth($teks, $mulai, $lebar, $penanda = '')
    {
        $huruf = preg_split('//u', (string)$teks, -1, PREG_SPLIT_NO_EMPTY);
        if (count($huruf) <= $lebar) {
            return (string)$teks;
        }
        $sisa = $lebar - mb_strlen($penanda);
        return implode('', array_slice($huruf, $mulai, $sisa)) . $penanda;
    }
}

const WA_NOMOR = '6282354059817';
const KATEGORI = ['Beras', 'Minyak', 'Gula', 'Telur', 'Tepung', 'Susu & Minuman', 'Bumbu Dapur', 'Lainnya'];

function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid()
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function is_admin()
{
    return !empty($_SESSION['admin_id']);
}

function require_admin()
{
    if (!is_admin()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }
}

function simpan_gambar(array $file, &$error)
{
    $error = '';
    $kode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($kode === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($kode !== UPLOAD_ERR_OK) {
        $error = 'Upload gambar gagal. Coba lagi.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $error = 'Ukuran gambar maksimal 2 MB.';
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $boleh = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($boleh[$mime])) {
        $error = 'Format gambar harus JPG, PNG, atau WEBP.';
        return null;
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $boleh[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $nama)) {
        $error = 'Gambar tidak dapat disimpan di folder uploads.';
        return null;
    }
    return $nama;
}

function hapus_gambar($nama)
{
    if ($nama && preg_match('/^[A-Za-z0-9_.-]+$/', $nama)) {
        $path = __DIR__ . '/../uploads/' . $nama;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

function kartu_produk(array $p, $root = '')
{
    if (!empty($p['gambar'])) {
        $img = '<img src="' . e($root) . 'uploads/' . e($p['gambar']) . '" alt="' . e($p['nama']) . '" class="foto-produk">';
    } else {
        $img = '<div class="foto-produk foto-kosong">Tidak ada foto</div>';
    }
    return '<a class="card" href="' . e($root) . 'detail.php?id=' . (int)$p['id'] . '">'
        . $img . '<h4>' . e($p['nama']) . '</h4><p>' . rupiah($p['harga']) . '</p></a>';
}

function tgl($waktu)
{
    return date('d-m-Y H:i', strtotime($waktu));
}
