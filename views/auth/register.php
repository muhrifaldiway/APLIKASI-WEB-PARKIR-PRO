<?php
// File: views/auth/register.php
session_start();

// Jika sudah login, arahkan ke halaman masing-masing
if (isset($_SESSION['status_login'])) {
    if ($_SESSION['role'] == 'admin') header("Location: ../admin/dashboard.php");
    else header("Location: ../petugas/kasir_masuk.php");
    exit();
}

include '../layouts/header.php';
?>

<div class="login-wrapper">
<div class="login-container">
    <p style="text-align: center; color: #0d6efd; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 2px; font-size: 12px;">Pendaftaran Petugas</p>
    <h2>📝 Registrasi Akun</h2>
    
    <form action="../../app/controllers/AuthController.php" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required autocomplete="off" placeholder="Nama lengkap petugas...">
        </div>
        
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="off" placeholder="Buat username unik...">
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Buat password aman...">
        </div>

        <button type="submit" name="btn_register" class="btn-login">📝 Daftar Sebagai Petugas</button>
        
        <div class="register-link">
            <p style="color: #888; font-size: 14px; margin-bottom: 5px;">Sudah memiliki akun?</p>
            <a href="login.php" style="text-decoration: none; color: #0d6efd; font-weight: bold; font-size: 14px;">🔓 Kembali ke Login</a>
        </div>
    </form>
</div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'username_ada'): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        showAlert('warning', 'Pendaftaran Gagal!', 'Username tersebut sudah digunakan. Silakan cari username lain.');
    });
</script>
<?php endif; ?>