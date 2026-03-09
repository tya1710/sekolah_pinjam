<?php 
error_reporting(E_ALL); 
include 'config.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Cek hanya Admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("location: dashboard.php"); 
    exit(); 
}

$user_aktif = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --secondary: #3b82f6;
            --success: #16a34a;
            --danger: #dc2626;
            --bg: #f8fafc;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg); 
            margin: 0; 
            color: #1e293b; 
        }

        .navbar { 
            background: linear-gradient(90deg, var(--primary), var(--secondary)); 
            padding: 15px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            color: white; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }

        .header-page {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add { background: var(--success); color: white; }
        .btn-add:hover { background: #15803d; transform: translateY(-2px); }

        .btn-back { background: #64748b; color: white; }

        /* Card Style */
        .card { 
            background: white; 
            border-radius: 20px; 
            padding: 25px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); 
        }

        /* Table Design */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { 
            text-align: left; 
            padding: 15px; 
            background: #f1f5f9; 
            color: #64748b; 
            font-size: 12px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        tr:hover { background: #fcfcfc; }

        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .badge-admin { background: #fee2e2; color: #991b1b; }
        .badge-guru { background: #dcfce7; color: #166534; }
        .badge-peminjam { background: #e0e7ff; color: #3730a3; }

        .action-icon {
            padding: 8px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            margin-right: 5px;
            transition: 0.2s;
        }
        .action-icon:hover { background: #e2e8f0; }
        .icon-delete:hover { background: #fee2e2; color: var(--danger); }

        /* Modal / Form Overlay */
        #modalUser {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            width: 400px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 24px;
            position: relative;
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: #64748b; }
        .input-form {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-sizing: border-box;
            font-family: inherit;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div style="font-weight: 800; font-size: 18px;">🛠️ Admin Panel</div>
    <div style="font-size: 13px;">Logged as: <b><?= $user_aktif ?></b></div>
</div>

<div class="container">
    <div class="header-page">
        <div>
            <a href="dashboard.php" class="btn btn-back">⬅️ Kembali</a>
            <h2 style="margin-top:15px; font-weight:800;">Kelola Pengguna</h2>
        </div>
        <button onclick="openModal()" class="btn btn-add">+ User Baru</button>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Role</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC");
                while($u = mysqli_fetch_assoc($sql)) : 
                    $role_class = 'badge-' . $u['role'];
                ?>
                <tr>
                    <td><b><?= $u['username'] ?></b></td>
                    <td><?= $u['nama_lengkap'] ?? '-' ?></td>
                    <td><span class="badge <?= $role_class ?>"><?= $u['role'] ?></span></td>
                    <td style="text-align:center;">
                        <a href="edit_pengguna.php?id=<?= $u['id_user'] ?>" class="action-icon" title="Edit">✏️</a>
                        <a href="aksi.php?hapus_user=1&id=<?= $u['id_user'] ?>" 
                           onclick="return confirm('Yakin hapus user ini?')" 
                           class="action-icon icon-delete" title="Hapus">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalUser">
    <div class="modal-content">
        <h3 style="margin-top:0; font-weight:800;">Tambah Pengguna</h3>
        <form action="aksi.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="input-form" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="input-form" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="input-form" required>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="input-form">
                    <option value="peminjam">Peminjam (Siswa)</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="button" onclick="closeModal()" class="btn btn-back" style="flex:1; justify-content:center;">Batal</button>
                <button type="submit" name="tambah_user" class="btn btn-add" style="flex:1; justify-content:center;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() { document.getElementById('modalUser').style.display = 'block'; }
    function closeModal() { document.getElementById('modalUser').style.display = 'none'; }
    
    // Close modal if clicked outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('modalUser')) closeModal();
    }
</script>

</body>
</html>