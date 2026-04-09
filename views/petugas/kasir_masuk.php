<?php
// File: views/petugas/kasir_masuk.php
session_start();
require_once '../../app/config/database.php';

// Proteksi Halaman: Pastikan yang login adalah Petugas
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'petugas') {
    header("Location: ../auth/login.php?error=belum_login");
    exit();
}

include '../layouts/header.php';
?>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'login_sukses'): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        showAlert('success', 'Login Berhasil!', 'Selamat bertugas! Silakan catat kendaraan masuk.');
    });
</script>
<?php endif; ?>
<div class="navbar">
    <div class="navbar-brand">Aplikasi Parkir - Petugas</div>
    <div class="navbar-menu">
        <a href="kasir_masuk.php">📥 Kendaraan Masuk</a>
        <a href="kasir_keluar.php">📤 Kendaraan Keluar</a>
        <a href="../../app/controllers/logout.php" class="logout-btn">🔑 Logout</a>
    </div>
</div>

<div class="container">
    <div class="card-content" style="max-width: 600px; margin: 0 auto;">
        <h2 style="text-align: center; margin-bottom: 20px;">Catat Kendaraan Masuk</h2>
        
        <form action="../../app/controllers/TransaksiController.php" method="POST">
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="font-weight: bold;">Plat Nomor Kendaraan</label>
                <input type="text" name="plat_nomor" required placeholder="Contoh: DN 1234 XY" autocomplete="off" style="width: 100%; padding: 12px; font-size: 18px; text-transform: uppercase;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="font-weight: bold;">Jenis Kendaraan</label>
                <select name="id_tarif" required style="width: 100%; padding: 10px; font-size: 16px;">
                    <option value="">-- Pilih Jenis Kendaraan --</option>
                    <?php
                    $q_tarif = mysqli_query($conn, "SELECT * FROM tb_tarif");
                    while($tarif = mysqli_fetch_assoc($q_tarif)) {
                        echo "<option value='{$tarif['id_tarif']}'>".ucfirst($tarif['jenis_kendaraan'])." - Rp ".number_format($tarif['tarif_per_jam'],0,',','.')."/jam</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label style="font-weight: bold;">Area Parkir</label>
                <select name="id_area" required style="width: 100%; padding: 10px; font-size: 16px;">
                    <option value="">-- Pilih Area Parkir --</option>
                    <?php
                    $q_area = mysqli_query($conn, "SELECT * FROM tb_area_parkir");
                    while($area = mysqli_fetch_assoc($q_area)) {
                        echo "<option value='{$area['id_area']}'>{$area['nama_area']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="btn_masuk" class="btn" style="padding: 15px; font-size: 18px;">Catat Kendaraan Masuk</button>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['msg']) || isset($_GET['error'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'masuk_sukses'): ?>
            showAlert('success', 'Berhasil!', 'Kendaraan berhasil dicatat masuk.');
        <?php elseif (isset($_GET['error']) && $_GET['error'] == 'sudah_masuk'): ?>
            showAlert('error', 'Gagal!', 'Kendaraan dengan plat nomor ini masih berada di dalam area parkir (belum keluar).');
        <?php endif; ?>
    });
</script>
<?php endif; ?>