<?php
include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$id = $_GET['id'];
$ambil = mysqli_query($conn, "SELECT * FROM alat WHERE id_alat = '$id'");
$d = mysqli_fetch_assoc($ambil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat | Inventaris</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
        }
        .glass-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 400px;
            border: 1px solid #e2e8f0;
        }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; color: #1e293b; font-size: 24px; font-weight: 700; }
        .header p { color: #64748b; font-size: 14px; margin-top: 5px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 8px; }
        
        input[type="text"], input[type="number"], input[type="file"] {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.3s;
        }
        input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        
        .btn-save {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        .btn-save:hover { background: #1d4ed8; }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="glass-card">
        <div class="header">
            <h2>✏️ Edit Alat</h2>
            <p>Perbarui informasi detail barang</p>
        </div>
        <form action="aksi.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_alat" value="<?= $d['id_alat'] ?>">
            
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" value="<?= $d['nama_alat'] ?>" required>
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" value="<?= $d['kategori'] ?>" required>
            </div>
            
            <div class="form-group">
                <label>Stok Saat Ini</label>
                <input type="number" name="stok" value="<?= $d['stok'] ?>" required>
            </div>
            
            <div class="form-group">
                <label>Foto Baru (Lewati jika tidak diganti)</label>
                <input type="file" name="gambar_alat">
            </div>
            
            <button type="submit" name="edit_alat" class="btn-save">Simpan Perubahan</button>
            <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        </form>
    </div>
</body>
</html>