<?php
include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Proteksi Admin
if ($_SESSION['role'] != 'admin') {
    die("<script>alert('Akses Ditolak!'); window.location='login.php';</script>");
}

// PROSES TAMBAH ALAT
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    
    // Setup Folder & Gambar
    $target_dir = "assets/img/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); } // Buat folder jika belum ada

    $file_name = time() . "_" . basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi & Upload
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        mysqli_query($conn, "INSERT INTO alat (nama_alat, gambar) VALUES ('$nama', '$file_name')");
        echo "<script>alert('Berhasil Tambah Alat!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal Upload! Pastikan folder assets/img ada.');</script>";
    }
}
?>

<div style="max-width: 500px; margin: 20px auto; padding: 25px; background: #fff; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
    <h2 style="margin-top:0; color: #1e293b; font-size: 20px;">Tambah Alat Baru</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Nama Alat</label>
            <input type="text" name="nama_alat" placeholder="Contoh: Raket" 
                   style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Foto Alat</label>
            <input type="file" name="gambar" accept="image/*" 
                   style="width: 100%; padding: 8px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px;" required>
        </div>

        <button type="submit" name="tambah" 
                style="width: 100%; background: #2563eb; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Simpan ke Katalog
        </button>
    </form>
</div>