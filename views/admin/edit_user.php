<?php
// File: views/admin/edit_user.php
session_start();
require_once '../../app/config/database.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user = '$id'");
$data = mysqli_fetch_assoc($query);

include '../layouts/header.php';
?>

<div class="navbar">
    <div class="navbar-brand">🅿️ PARKIR-PRO</div>
    <div class="navbar-menu">
        <a href="kelola_user.php">⬅️ Kembali</a>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <div class="card-content" style="max-width: 500px; margin: 0 auto;">
            <h2>✏️ Edit Data User</h2>
            <form action="../../app/controllers/UserController.php" method="POST">
                <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= $data['username']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Password (Isi jika ingin mengganti)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti">
                    <input type="hidden" name="password_lama" value="<?= $data['password']; ?>">
                </div>

                <div class="form-group">
                    <label>Role / Hak Akses</label>
                    <select name="role" required style="width:100%; padding:12px; border:2px solid #eee; border-radius:10px;">
                        <option value="petugas" <?= $data['role'] == 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                        <option value="admin" <?= $data['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button type="submit" name="btn_edit" class="btn-login" style="margin:0; flex: 2;">💾 Simpan Perubahan</button>
                    
                    <a href="kelola_user.php" style="flex: 1; background: #6c757d; color: white; text-decoration: none; padding: 14px; border-radius: 10px; text-align: center; font-size: 14px; font-weight: bold; display: flex; align-items: center; justify-content: center;">🔙 Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>