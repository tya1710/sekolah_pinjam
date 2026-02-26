<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM alat WHERE id_alat = '$id'");
$d = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Alat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border-radius: 10px; border: 1px solid #ddd; box-sizing: border-box; }
        button { background: #1e40af; color: white; border: none; width: 100%; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h3>✏️ Edit Alat</h3>
    <form action="aksi.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_alat" value="<?= $d['id_alat'] ?>">
        
        <label>Nama Alat</label>
        <input type="text" name="nama_alat" value="<?= $d['nama_alat'] ?>" required>
        
        <label>Kategori</label>
        <input type="text" name="kategori" value="<?= $d['kategori'] ?>" required>
        
        <label>Stok</label>
        <input type="number" name="stok" value="<?= $d['stok'] ?>" required>
        
        <label>Ganti Foto (Kosongkan jika tidak ganti)</label>
        <input type="file" name="gambar_alat" accept="image/*">
        
        <button type="submit" name="edit_alat">Simpan Perubahan</button>
        <a href="dashboard.php" style="display:block; text-align:center; margin-top:10px; color:#64748b; text-decoration:none; font-size:12px;">Batal</a>
    </form>
</div>

</body>
</html>