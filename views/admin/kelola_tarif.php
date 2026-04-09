<?php
// File: views/admin/kelola_tarif.php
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
        <h2>💵 Kelola Tarif Parkir</h2>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #eee; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <h4 style="margin-top:0; color: #0d6efd;">➕ Tambah Tarif Baru</h4>
            <form action="../../app/controllers/TarifController.php" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; align-items: end;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: bold; color: #666;">JENIS KENDARAAN</label>
                    <select name="jenis_kendaraan" required style="width: 100%; padding: 12px; border-radius: 8px; border: 2px solid #eee; font-size: 15px; outline: none;">
                        <option value="motor">🏍️ Motor</option>
                        <option value="mobil">🚗 Mobil</option>
                        <option value="lainnya">🚌 Lainnya</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: bold; color: #666;">TARIF PER JAM (Rp)</label>
                    <input type="number" name="tarif_per_jam" required placeholder="Contoh: 2000" style="width: 100%; padding: 12px; border-radius: 8px; border: 2px solid #eee; font-size: 15px; outline: none; box-sizing: border-box;">
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" name="btn_simpan" class="btn-login" style="margin:0; padding: 12px; flex: 2;">💾 Simpan</button>
                    
                </div>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
                <thead>
                    <tr style="background: #343a40; color: white; text-align: left;">
                        <th style="padding: 15px; border: 1px solid #dee2e6; width: 50px;">No</th>
                        <th style="padding: 15px; border: 1px solid #dee2e6;">Jenis Kendaraan</th>
                        <th style="padding: 15px; border: 1px solid #dee2e6;">Tarif Per Jam</th>
                        <th style="padding: 15px; border: 1px solid #dee2e6; width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT * FROM tb_tarif ORDER BY id_tarif DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; border: 1px solid #dee2e6;"><?= $no++; ?></td>
                        <td style="padding: 15px; border: 1px solid #dee2e6; font-weight: bold; text-transform: capitalize;">
                            <?php 
                                if($row['jenis_kendaraan'] == 'motor') echo "🏍️ " . $row['jenis_kendaraan'];
                                elseif($row['jenis_kendaraan'] == 'mobil') echo "🚗 " . $row['jenis_kendaraan'];
                                else echo "🚌 " . $row['jenis_kendaraan'];
                            ?>
                        </td>
                        <td style="padding: 15px; border: 1px solid #dee2e6; color: #198754; font-weight: bold;">
                            Rp <?= number_format($row['tarif_per_jam'], 0, ',', '.'); ?>
                        </td>
                        <td style="padding: 15px; border: 1px solid #dee2e6; text-align: center;">
                            <button onclick="showConfirm('../../app/controllers/TarifController.php?hapus=<?= $row['id_tarif']; ?>', 'Yakin ingin menghapus tarif <?= $row['jenis_kendaraan']; ?>?')" 
                                    style="background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: bold;">
                                🗑️ Hapus
                            </button>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='4' style='padding: 20px; text-align: center; color: #888;'>Belum ada data tarif yang diatur.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['msg'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if ($_GET['msg'] == 'simpan_sukses'): ?>
            showAlert('success', 'Berhasil!', 'Tarif baru berhasil ditambahkan.');
        <?php elseif ($_GET['msg'] == 'hapus_sukses'): ?>
            showAlert('success', 'Berhasil!', 'Data tarif berhasil dihapus.');
        <?php endif; ?>
    });
</script>
<?php endif; ?>