<?php
// File: views/admin/laporan.php
session_start();
require_once '../../app/config/database.php';

// Proteksi Halaman: Hanya Admin
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include '../layouts/header.php';
?>

<?php include '../layouts/admin_navbar.php'; ?>

<div class="main-content">
<div class="container" style="max-width: 1200px;">
    <div class="card-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="margin: 0;">📊 Laporan Transaksi</h2>
            <button onclick="window.print()" class="btn-login" style="width: auto; padding: 10px 20px; background: #6c757d;">🖨️ Cetak Laporan</button>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; font-size: 14px; border-radius: 8px; overflow: hidden;">
                <thead>
                    <tr style="background-color: #343a40; color: white; text-align: left;">
                        <th style="padding: 12px; border: 1px solid #dee2e6;">No</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Plat Nomor</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Kendaraan</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Area</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Masuk</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Keluar</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Biaya</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Petugas</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $total_pendapatan = 0;
                    
                    $query = "SELECT t.*, k.plat_nomor, tr.jenis_kendaraan, a.nama_area, u.nama_lengkap AS nama_petugas
                              FROM tb_transaksi t
                              JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                              JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
                              JOIN tb_area_parkir a ON t.id_area = a.id_area
                              JOIN tb_user u ON t.id_user = u.id_user
                              ORDER BY t.id_transaksi DESC";
                              
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            if ($row['status'] == 'keluar') {
                                $total_pendapatan += $row['biaya_total'];
                            }
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $no++; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; font-weight: bold; color: #0d6efd;"><?= $row['plat_nomor']; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= ucfirst($row['jenis_kendaraan']); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $row['nama_area']; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; font-size: 12px;"><?= date('d/m/y H:i', strtotime($row['waktu_masuk'])); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; font-size: 12px;">
                            <?= ($row['waktu_keluar']) ? date('d/m/y H:i', strtotime($row['waktu_keluar'])) : '<span style="color:#aaa;">-</span>'; ?>
                        </td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; font-weight: bold;">
                            <?= ($row['biaya_total']) ? 'Rp '.number_format($row['biaya_total'], 0, ',', '.') : '-'; ?>
                        </td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $row['nama_petugas']; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;">
                            <?php if ($row['status'] == 'masuk'): ?>
                                <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: bold; border: 1px solid #ffeeba;">🅿️ AKTIF</span>
                            <?php else: ?>
                                <span style="background: #d1e7dd; color: #0f5132; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: bold; border: 1px solid #badbcc;">✅ SELESAI</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='9' style='padding: 30px; text-align: center; color: #888;'>Belum ada data transaksi untuk dilaporkan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 30px; background: linear-gradient(to right, #f8f9fa, #e9ecef); padding: 20px; border-radius: 12px; border-left: 5px solid #198754; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="margin: 0; color: #666; font-size: 14px; font-weight: bold; text-transform: uppercase;">Total Pendapatan Terkumpul</p>
                <small style="color: #888;">*Hanya menghitung transaksi dengan status SELESAI</small>
            </div>
            <h2 style="margin: 0; color: #198754; font-size: 32px;">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h2>
        </div>
        
    </div>
</div>
</div>

<style>
@media print {
.navbar, .btn-login, .logout-btn, .no-print { display: none !important; }
.main-content { padding: 0; background: white; }
.card-content { box-shadow: none; border: none; }
body { background: white; }
table { font-size: 10px; } /* Mengecilkan tabel saat diprint agar muat kertas */
}
</style>

<?php include '../layouts/footer.php'; ?>