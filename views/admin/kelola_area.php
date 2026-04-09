<?php
// File: views/admin/kelola_area.php
session_start();
require_once '../../app/config/database.php';

// Proteksi Halaman
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?error=belum_login");
    exit();
}

include '../layouts/header.php';
?>

<?php include '../layouts/admin_navbar.php'; ?>

<div class="main-content">
<div class="container">
    <div class="card-content">
        <h2>📍 Kelola Area Parkir</h2>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #eee; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <h4 style="margin-top:0; color: #0d6efd;">➕ Tambah Lokasi Area Baru</h4>
            <form action="../../app/controllers/AreaController.php" method="POST" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div style="flex: 2; min-width: 250px;">
                    <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: bold; color: #666;">NAMA AREA (MISAL: LANTAI 1, BASEMENT, DLL)</label>
                    <input type="text" name="nama_area" required placeholder="Masukkan nama lokasi area..." style="width: 100%; padding: 12px; border-radius: 8px; border: 2px solid #eee; font-size: 15px; outline: none; box-sizing: border-box;">
                </div>
                <div style="display: flex; gap: 10px; flex: 1; min-width: 200px;">
                    <button type="submit" name="btn_simpan" class="btn-login" style="margin:0; padding: 12px; flex: 2;">💾 Simpan</button>
                </div>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
                <thead>
                    <tr style="background: #343a40; color: white; text-align: left;">
                        <th style="padding: 15px; border: 1px solid #dee2e6; width: 80px;">No</th>
                        <th style="padding: 15px; border: 1px solid #dee2e6;">Nama Lokasi Area Parkir</th>
                        <th style="padding: 15px; border: 1px solid #dee2e6; width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT * FROM tb_area_parkir ORDER BY id_area DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; border: 1px solid #dee2e6;"><?= $no++; ?></td>
                        <td style="padding: 15px; border: 1px solid #dee2e6; font-weight: 600; color: #333;">
                            📍 <?= $row['nama_area']; ?>
                        </td>
                        <td style="padding: 15px; border: 1px solid #dee2e6; text-align: center;">
                            <button onclick="showConfirm('../../app/controllers/AreaController.php?hapus=<?= $row['id_area']; ?>', 'Yakin ingin menghapus Area <?= $row['nama_area']; ?>?')" 
                                    style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: bold; transition: 0.3s;">
                                🗑️ Hapus
                            </button>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='3' style='padding: 30px; text-align: center; color: #888;'>Belum ada data area yang didaftarkan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['msg']) || isset($_GET['error'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'simpan_sukses'): ?>
            showAlert('success', 'Berhasil!', 'Area parkir baru berhasil ditambahkan.');
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'hapus_sukses'): ?>
            showAlert('success', 'Berhasil!', 'Data area berhasil dihapus.');
        <?php elseif (isset($_GET['error']) && $_GET['error'] == 'duplikat'): ?>
            showAlert('warning', 'Gagal!', 'Nama area tersebut sudah ada di database.');
        <?php endif; ?>
    });
</script>
<?php endif; ?>