<?php
// File: views/petugas/kasir_keluar.php
session_start();
require_once '../../app/config/database.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'petugas') {
    header("Location: ../auth/login.php");
    exit();
}

include '../layouts/header.php';

// Inisialisasi variabel pencarian
$data_ditemukan = false;
$pesan_error = "";

// Jika ada permintaan pencarian plat nomor
if (isset($_GET['cari_plat'])) {
    $plat_cari = strtoupper(mysqli_real_escape_string($conn, $_GET['cari_plat']));
    
    // Query JOIN untuk mendapatkan data transaksi yang masih 'masuk'
    $query_cari = "SELECT t.*, k.plat_nomor, tr.jenis_kendaraan, tr.tarif_per_jam, a.nama_area 
                   FROM tb_transaksi t
                   JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                   JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
                   JOIN tb_area_parkir a ON t.id_area = a.id_area
                   WHERE k.plat_nomor = '$plat_cari' AND t.status = 'masuk'";
                   
    $result_cari = mysqli_query($conn, $query_cari);
    
    if (mysqli_num_rows($result_cari) > 0) {
        $data_parkir = mysqli_fetch_assoc($result_cari);
        $data_ditemukan = true;
        
        // Kalkulasi Durasi Sementara untuk Tampilan
        $waktu_masuk = strtotime($data_parkir['waktu_masuk']);
        $waktu_sekarang = strtotime(date('Y-m-d H:i:s'));
        $selisih_detik = $waktu_sekarang - $waktu_masuk;
        
        // Pembulatan ke atas (minimal 1 jam)
        $durasi_jam = ceil($selisih_detik / 3600);
        if ($durasi_jam < 1) $durasi_jam = 1; 
        
        $total_biaya = $durasi_jam * $data_parkir['tarif_per_jam'];
    } else {
        $pesan_error = "Kendaraan dengan Plat '$plat_cari' tidak ditemukan atau sudah keluar.";
    }
}
?>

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
        <h2 style="text-align: center;">Proses Kendaraan Keluar</h2>
        
        <form action="" method="GET" style="display: flex; gap: 10px; margin-bottom: 30px;">
            <input type="text" name="cari_plat" placeholder="Masukkan Plat Nomor (Cth: DN 1234 XY)" 
                   required autocomplete="off" style="flex: 1; padding: 10px; font-size: 16px; text-transform: uppercase;">
            <button type="submit" class="btn" style="width: auto;">🔍 Cari Kendaraan</button>
        </form>

        <?php if ($pesan_error != ""): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <?php if ($data_ditemukan): ?>
            <div style="background: #e9ecef; padding: 20px; border-radius: 8px;">
                <h4 style="margin-top: 0;">Rincian Parkir</h4>
                <p><strong>Plat Nomor :</strong> <?= $data_parkir['plat_nomor']; ?></p>
                <p><strong>Jenis Kendaraan :</strong> <?= ucfirst($data_parkir['jenis_kendaraan']); ?></p>
                <p><strong>Area Parkir :</strong> <?= $data_parkir['nama_area']; ?></p>
                <p><strong>Waktu Masuk :</strong> <?= $data_parkir['waktu_masuk']; ?></p>
                <hr style="border: 0; border-top: 1px solid #ccc; margin: 15px 0;">
                <p><strong>Durasi Parkir :</strong> <span style="font-size: 18px; color: #dc3545; font-weight: bold;"><?= $durasi_jam; ?> Jam</span></p>
                <p><strong>Total Biaya :</strong> <span style="font-size: 20px; color: #198754; font-weight: bold;">Rp <?= number_format($total_biaya, 0, ',', '.'); ?></span></p>

                <form action="../../app/controllers/TransaksiController.php" method="POST" style="margin-top: 20px;">
                    <input type="hidden" name="id_transaksi" value="<?= $data_parkir['id_transaksi']; ?>">
                    <input type="hidden" name="durasi_jam" value="<?= $durasi_jam; ?>">
                    <input type="hidden" name="biaya_total" value="<?= $total_biaya; ?>">
                    
                    <button type="submit" name="btn_keluar" class="btn" style="background-color: #198754; font-size: 18px; padding: 15px;">
                    ✅ Selesaikan & Cetak Struk
                    </button>
                </form>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include '../layouts/footer.php'; ?>