<?php 
include 'config.php';
if ($_SESSION['role'] != 'admin') { header("location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kategori | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; padding: 20px; }
        .card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px; margin: auto; }
        .input-group { display: flex; gap: 10px; margin-bottom: 20px; }
        input { flex: 1; padding: 10px; border-radius: 10px; border: 1px solid #ddd; }
        button { background: #1e40af; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 600; }
        .item-kat { display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2 style="margin:0;">🏷️ Kategori Alat</h2>
            <a href="dashboard.php" style="text-decoration:none; color:#64748b; font-size:13px;">Tutup</a>
        </div>

        <form action="aksi.php" method="POST" class="input-group">
            <input type="text" name="nama_kategori" placeholder="Kategori baru..." required>
            <button type="submit" name="tambah_kategori">Tambah</button>
        </form>

        <div class="list">
            <?php
            // Asumsi kamu punya tabel 'kategori', jika tidak, ini akan menampilkan kategori unik dari tabel alat
            $q = mysqli_query($conn, "SELECT DISTINCT kategori FROM alat");
            while($k = mysqli_fetch_assoc($q)) : ?>
                <div class="item-kat">
                    <span><?= $k['kategori'] ?></span>
                    <span style="color:#94a3b8; font-size:11px;">Aktif</span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>