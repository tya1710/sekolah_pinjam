<?php
include 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("location: index.php"); exit(); }

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id'");
$u = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 350px; }
        .card-title { font-weight: 800; font-size: 18px; margin-bottom: 20px; color: #1e40af; text-align: center; }
        .input-group { margin-bottom: 15px; }
        label { display: block; font-size: 12px; margin-bottom: 5px; font-weight: 700; color: #64748b; }
        .input-style { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; box-sizing: border-box; }
        .btn-save { width: 100%; background: #1e40af; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 700; cursor: pointer; margin-top: 10px; }
        .btn-cancel { display: block; text-align: center; text-decoration: none; color: #94a3b8; font-size: 13px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-title">✏️ Edit Pengguna</div>
    <form action="aksi.php" method="POST">
        <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
        
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= $u['username'] ?>" class="input-style" required>
        </div>

        <div class="input-group">
            <label>Password Baru (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="input-style" placeholder="********">
        </div>

        <div class="input-group">
            <label>Role</label>
            <select name="role" class="input-style">
                <option value="peminjam" <?= $u['role'] == 'peminjam' ? 'selected' : '' ?>>Siswa</option>
                <option value="guru" <?= $u['role'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>

        <button type="submit" name="edit_user" class="btn-save">Simpan Perubahan</button>
        <a href="pengguna.php" class="btn-cancel">Batal</a>
    </form>
</div>
</body>
</html>