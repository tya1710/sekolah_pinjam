<?php
include 'config.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id'");
$u = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User | Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f1f5f9;
            display: flex; justify-content: center; align-items: center; 
            min-height: 100vh; margin: 0;
        }
        .user-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            width: 100%;
            max-width: 380px; /* Ini agar kotak tidak meluber */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            text-align: center;
            box-sizing: border-box; /* Sangat penting agar padding tidak menambah lebar */
        }
        .icon-circle {
            width: 60px; height: 60px; background: #f1f5f9; color: #1e293b;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 24px;
        }
        h2 { color: #1e293b; margin-bottom: 25px; font-size: 22px; }
        
        .input-box { text-align: left; margin-bottom: 15px; width: 100%; }
        .input-box label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 5px; display: block; }
        
        input, select {
            width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0;
            background: #f8fafc; font-family: inherit; box-sizing: border-box; /* Biar rapi */
        }
        input:focus { border-color: #3b82f6; outline: none; background: white; }

        .btn-update {
            width: 100%; padding: 14px; background: #1e293b; color: white; border: none;
            border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-update:hover { background: #334155; }
    </style>
</head>
<body>
    <div class="user-card">
        <div class="icon-circle">👤</div>
        <h2>Edit Pengguna</h2>
        <form action="aksi.php" method="POST">
            <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
            
            <div class="input-box">
                <label>Username</label>
                <input type="text" name="username" value="<?= $u['username'] ?>" required>
            </div>

            <div class="input-box">
                <label>Password Baru</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">
            </div>
            
            <div class="input-box">
                <label>Role Hak Akses</label>
                <select name="role">
                    <option value="peminjam" <?= $u['role'] == 'peminjam' ? 'selected' : '' ?>>Siswa / Peminjam</option>
                    <option value="guru" <?= $u['role'] == 'guru' ? 'selected' : '' ?>>Guru / Staff</option>
                    <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Administrator</option>
                </select>
            </div>

            <button type="submit" name="edit_user" class="btn-update">Update Data User</button>
            <a href="pengguna.php" style="display:block; margin-top:20px; font-size:12px; color:#94a3b8; text-decoration:none;">Batal & Kembali</a>
        </form>
    </div>
</body>
</html>