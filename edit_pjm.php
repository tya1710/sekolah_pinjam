<?php
include 'config.php';
session_start();
if($_SESSION['role'] != 'admin') { exit("Akses Ditolak"); }

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id'"));

if(isset($_POST['update_pjm'])) {
    $status = $_POST['status_pjm'];
    $denda = $_POST['denda'];
    mysqli_query($conn, "UPDATE peminjaman SET status_pjm='$status', denda='$denda' WHERE id_peminjaman='$id'");
    header("location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Aktivitas</title></head>
<body style="font-family: sans-serif; padding: 40px; background: #f1f5f9;">
    <div style="max-width: 400px; background: white; padding: 20px; border-radius: 15px; margin: auto;">
        <h3>Edit Data Peminjaman</h3>
        <form method="POST">
            <label>Status:</label><br>
            <select name="status_pjm" style="width:100%; padding:8px; margin:10px 0;">
                <option value="pending" <?= ($data['status_pjm'] == 'pending' ? 'selected' : '') ?>>Pending</option>
                <option value="disetujui" <?= ($data['status_pjm'] == 'disetujui' ? 'selected' : '') ?>>Disetujui</option>
                <option value="selesai" <?= ($data['status_pjm'] == 'selesai' ? 'selected' : '') ?>>Selesai</option>
            </select><br>
            <label>Denda (Rp):</label><br>
            <input type="number" name="denda" value="<?= $data['denda'] ?>" style="width:100%; padding:8px; margin:10px 0;"><br>
            <button type="submit" name="update_pjm" style="background: blue; color: white; border: none; padding: 10px; width: 100%; border-radius: 8px;">Simpan Perubahan</button>
            <a href="dashboard.php" style="display:block; text-align:center; margin-top:10px; color:gray; font-size:12px;">Batal</a>
        </form>
    </div>
</body>
</html>