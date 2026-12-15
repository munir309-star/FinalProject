<?php
require_once __DIR__ . '/../config/koneksi.php';

if (is_admin()) {
    redirect('index.php');
}

$judul = 'Login';
$aktif = '';
$tanpa_menu = true;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (($_SESSION['login_blokir'] ?? 0) > time()) {
        $error = 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $db->prepare("SELECT id, username, password, nama_lengkap FROM admin WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            unset($_SESSION['login_gagal'], $_SESSION['login_blokir']);
            $_SESSION['admin_id'] = (int)$user['id'];
            $_SESSION['admin_nama'] = $user['nama_lengkap'];
            set_flash('sukses', 'Login berhasil. Selamat datang, ' . $user['nama_lengkap'] . '!');
            redirect('index.php');
        }

        $_SESSION['login_gagal'] = ($_SESSION['login_gagal'] ?? 0) + 1;
        if ($_SESSION['login_gagal'] >= 5) {
            $_SESSION['login_blokir'] = time() + 60;
            $_SESSION['login_gagal'] = 0;
        }
        $error = 'Username atau password salah.';
    }
}

include __DIR__ . '/includes/header.php';
?>
    <section class="login-box">
        <h2>Login Admin</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required autofocus autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit">Login</button>
        </form>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
