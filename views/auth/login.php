<?php
// File: views/auth/login.php
session_start();

if (isset($_SESSION['status_login'])) {
    if ($_SESSION['role'] == 'admin') header("Location: ../admin/dashboard.php");
    else header("Location: ../petugas/kasir_masuk.php");
    exit();
}

include '../layouts/header.php';
?>

<div class="login-wrapper">
    <div class="login-container">
        <p style="text-align: center; color: #0d6efd; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 2px; font-size: 12px;">Sistem Manajemen Parkir</p>
        <h2>🔓 Login Sistem</h2>
        
        <form action="../../app/controllers/AuthController.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username..." required autocomplete="off" autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password..." required>
            </div>
            
            <button type="submit" name="btn_login" class="btn-login">🔓 Masuk Sekarang</button>
            
            <div class="register-link">
                <p style="color: #888; font-size: 14px; margin-bottom: 5px;">Belum memiliki akun?</p>
                <a href="register.php" style="text-decoration: none; color: #0d6efd; font-weight: bold; font-size: 14px;">📝 Daftar Petugas Baru</a>
            </div>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['error']) || isset($_GET['msg'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (isset($_GET['error']) && $_GET['error'] == 'password'): ?>
                showAlert('error', 'Login Gagal!', 'Password yang Anda masukkan salah.');
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'username'): ?>
                showAlert('error', 'Login Gagal!', 'Username tidak terdaftar di sistem.');
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'belum_login'): ?>
                showAlert('warning', 'Akses Ditolak!', 'Silakan login terlebih dahulu.');
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'logout'): ?>
                showAlert('success', 'Berhasil Keluar', 'Anda telah berhasil logout dari sistem.');
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'register_sukses'): ?>
                showAlert('success', 'Registrasi Berhasil!', 'Akun Anda telah dibuat. Silakan login.');
            <?php endif; ?>
        });
    </script>
<?php endif; ?>