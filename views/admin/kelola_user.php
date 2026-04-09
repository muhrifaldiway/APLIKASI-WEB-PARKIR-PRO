<?php
// File: views/admin/kelola_user.php
session_start();
require_once '../../app/config/database.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include '../layouts/header.php';
?>

<?php include '../layouts/admin_navbar.php'; ?>

<div class="main-content">
    <div class="container">
        <div class="card-content">
            <h2>👥 Manajemen User</h2>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 30px; border: 1px solid #eee;">
                <h4 style="margin-top:0;">➕ Tambah User Baru</h4>
                <form action="../../app/controllers/UserController.php" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
                    <div>
                        <label style="font-size: 12px; font-weight: bold;">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required placeholder="Nama lengkap..." style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold;">Username</label>
                        <input type="text" name="username" required placeholder="Username..." style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold;">Password</label>
                        <input type="password" name="password" required placeholder="Password..." style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold;">Role / Hak Akses</label>
                        <select name="role" required style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" name="btn_simpan" class="btn-login" style="padding:10px; margin:0;">💾 Simpan</button>
                </form>
            </div>

            <table style="width: 100%; border-collapse: collapse; background: white;">
                <thead>
                    <tr style="background: #343a40; color: white; text-align: left;">
                        <th style="padding: 12px; border: 1px solid #dee2e6;">No</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Nama Lengkap</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Username</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Role</th>
                        <th style="padding: 12px; border: 1px solid #dee2e6;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tb_user ORDER BY role ASC, nama_lengkap ASC");
                    while($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $no++; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $row['nama_lengkap']; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $row['username']; ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;">
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; background: <?= $row['role'] == 'admin' ? '#e3f2fd; color: #0d47a1;' : '#f5f5f5; color: #424242;' ?>">
                                <?= strtoupper($row['role']); ?>
                            </span>
                        </td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;">
                            <a href="edit_user.php?id=<?= $row['id_user']; ?>" 
                            style="background:#ffc107; color:black; text-decoration:none; padding:5px 10px; border-radius:4px; font-size:14px;">✏️ Edit</a>

                            <?php if($row['id_user'] != $_SESSION['id_user']): ?>
                                <button onclick="showConfirm('../../app/controllers/UserController.php?hapus=<?= $row['id_user']; ?>', 'Yakin ingin menghapus user <?= $row['nama_lengkap']; ?>?')" 
                                        style="background:#dc3545; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">🗑️ Hapus</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>

<?php if (isset($_GET['msg'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if ($_GET['msg'] == 'simpan_sukses'): ?>
            showAlert('success', 'Berhasil!', 'User baru telah ditambahkan.');
        <?php elseif ($_GET['msg'] == 'hapus_sukses'): ?>
            showAlert('success', 'Berhasil!', 'User telah dihapus dari sistem.');
        <?php elseif ($_GET['msg'] == 'edit_sukses'): ?>
            showAlert('success', 'Berhasil!', 'Data user telah diperbarui.');
        <?php endif; ?>
    });
</script>
<?php endif; ?>