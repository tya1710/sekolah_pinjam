<?php 
include 'config.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("location: index.php"); 
    exit(); 
}

$user_login = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Semua User | Peminjaman Alat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; margin: 0; color: #1e293b; }
        .navbar { background: linear-gradient(90deg, #1e40af, #3b82f6); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .container { max-width: 850px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card-title { font-weight: 800; font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; }
        
        /* Style Form Tambah */
        .input-group { background: #f8fafc; padding: 20px; border-radius: 15px; border: 1px dashed #cbd5e1; margin-bottom: 25px; display: flex; gap: 10px; flex-wrap: wrap; }
        .input-mini { flex: 1; min-width: 150px; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; font-family: inherit; }
        .btn-save { background: #1e40af; color: white; border: none; padding: 0 25px; border-radius: 10px; font-weight: 700; cursor: pointer; height: 45px; }
        
        /* Style Baris User */
        .user-row { display: flex; align-items: center; justify-content: space-between; padding: 15px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s; }
        .user-row:hover { background: #f8fafc; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-avatar { width: 45px; height: 45px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .badge { padding: 4px 10px; border-radius: 8px; font-size: 10px; font-weight: 800; text-transform: uppercase; display: inline-block; margin-top: 5px; }
        .badge-admin { background: #fee2e2; color: #dc2626; }
        .badge-guru { background: #dcfce7; color: #16a34a; }
        .badge-siswa { background: #e0f2fe; color: #0369a1; }
        .action-btns { display: flex; gap: 15px; align-items: center; }
        .btn-back { text-decoration: none; color: white; font-size: 14px; font-weight: 600; border: 1px solid rgba(255,255,255,0.3); padding: 5px 15px; border-radius: 8px; }
    </style>
</head>
<body>

<div class="navbar">
    <div style="font-weight: 800; display: flex; align-items: center; gap: 10px;"><span>📚</span> Peminjaman Alat Sekolah</div>
    <a href="dashboard.php" class="btn-back">✕ Tutup</a>
</div>

<div class="container">
    <div class="card">
        <div class="card-title">
            <span>👥 Kelola Semua Pengguna</span>
            <small style="font-size: 12px; color: #64748b; font-weight: 400;">Admin, Guru, & Siswa</small>
        </div>

        <form action="aksi.php" method="POST" class="input-group">
            <input type="text" name="username" placeholder="Username" class="input-mini" required>
            <input type="password" name="password" placeholder="Password" class="input-mini" required>
            <select name="role" class="input-mini" style="flex: 0.5;">
                <option value="peminjam">Siswa</option>
                <option value="guru">Guru</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="tambah_user" class="btn-save">Tambah</button>
        </form>

        <div class="user-list">
            <?php
            $sql = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC, username ASC");
            while($u = mysqli_fetch_assoc($sql)) : 
                $badge_class = 'badge-siswa';
                $role_display = 'siswa';
                if($u['role'] == 'admin') { $badge_class = 'badge-admin'; $role_display = 'admin'; }
                if($u['role'] == 'guru') { $badge_class = 'badge-guru'; $role_display = 'guru'; }
            ?>
            <div class="user-row">
                <div class="user-info">
                    <div class="user-avatar">👤</div>
                    <div>
                        <b style="font-size: 14px;"><?= $u['username'] ?></b><br>
                        <span class="badge <?= $badge_class ?>"><?= $role_display ?></span>
                    </div>
                </div>
                
                <div class="action-btns">
                    <a href="edit_pengguna.php?id=<?= $u['id_user'] ?>" style="text-decoration: none; font-size: 16px;" title="Edit">✏️</a>

                    <?php if($u['username'] != $user_login) : ?>
                        <a href="aksi.php?hapus_user=1&id_user=<?= $u['id_user'] ?>" 
                           style="text-decoration: none; font-size: 18px;" 
                           onclick="return confirm('Hapus user ini?')" title="Hapus">🗑️</a>
                    <?php else : ?>
                        <small style="color: #cbd5e1;">Anda</small>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

</body>
</html>