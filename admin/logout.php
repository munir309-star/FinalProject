<?php
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    session_destroy();
    session_start();
    session_regenerate_id(true);
    set_flash('sukses', 'Anda sudah logout.');
    redirect('login.php');
}
redirect(is_admin() ? 'index.php' : 'login.php');
