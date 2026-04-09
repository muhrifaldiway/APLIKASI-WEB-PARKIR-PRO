<?php
// File: views/admin/dashboard.php
session_start();
require_once '../../app/config/database.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?error=belum_login");
    exit();
}

include '../layouts/header.php';

// Ambil Statistik Sederhana
$count_user = mysqli_num_rows(mysqli_query($conn, "SELECT id_user FROM tb_user"));
$count_area = mysqli_num_rows(mysqli_query($conn, "SELECT id_area FROM tb_area_parkir"));
$count_tarif = mysqli_num_rows(mysqli_query($conn, "SELECT id_tarif FROM tb_tarif"));
?>

<?php include '../layouts/admin_navbar.php'; ?>

<div class="main-content">
    <div class="container">
        <div class="welcome-banner">
            <h1 style="margin: 0;">Halo, <?= $_SESSION['nama_lengkap']; ?>! 👋</h1>
            <p style="opacity: 0.9; margin-top: 10px;">Selamat datang di Panel Kendali Administrator. Pantau dan kelola operasional parkir Anda hari ini.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👤</div>
                <div class="stat-info">
                    <h3>Total Petugas</h3>
                    <p><?= $count_user; ?> Akun</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📍</div>
                <div class="stat-info">
                    <h3>Area Parkir</h3>
                    <p><?= $count_area; ?> Titik</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3>Jenis Tarif</h3>
                    <p><?= $count_tarif; ?> Kategori</p>
                </div>
            </div>
        </div>

        <div class="card-content">
            <h3 style="margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;">🚀 Akses Cepat</h3>
            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <a href="kelola_tarif.php" style="flex: 1; text-align: center; padding: 20px; border: 1px solid #eee; border-radius: 10px; text-decoration: none; color: #333;">
                    <div style="font-size: 30px;">⚙️</div>
                    <div style="margin-top: 10px; font-weight: bold;">Atur Tarif</div>
                </a>
                <a href="kelola_area.php" style="flex: 1; text-align: center; padding: 20px; border: 1px solid #eee; border-radius: 10px; text-decoration: none; color: #333;">
                    <div style="font-size: 30px;">🗺️</div>
                    <div style="margin-top: 10px; font-weight: bold;">Kelola Area</div>
                </a>
                <a href="laporan.php" style="flex: 1; text-align: center; padding: 20px; border: 1px solid #eee; border-radius: 10px; text-decoration: none; color: #333;">
                    <div style="font-size: 30px;">📑</div>
                    <div style="margin-top: 10px; font-weight: bold;">Lihat Laporan</div>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'login_sukses'): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        showAlert('success', 'Login Berhasil!', 'Selamat datang kembali, Administrator.');
    });
</script>
<?php endif; ?>