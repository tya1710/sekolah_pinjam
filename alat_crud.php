<?php 
// 1. WAJIB ADA SESSION START DI PALING ATAS
session_start(); 
include 'config.php'; 

// Cek Role - Pastikan session role sudah ada
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("location: dashboard.php"); 
    exit(); 
}

// --- PROSES TAMBAH / EDIT ALAT ---
if (isset($_POST['simpan_alat'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok = $_POST['stok'];
    $id_alat = $_POST['id_alat'];

    // Urusan Gambar
    $query_img = "";
    if ($_FILES['gambar']['name'] != "") {
        $gambar = time() . "_" . $_FILES['gambar']['name']; // Kasih timestamp biar nama file unik
        move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/img/" . $gambar);
        $query_img = ", gambar='$gambar'";
    }

    if ($id_alat == "") {
        // Mode Tambah
        $gambar_final = ($_FILES['gambar']['name'] != "") ? $gambar : "default.png";
        $q = "INSERT INTO alat (nama_alat, kategori, stok, gambar) VALUES ('$nama', '$kategori', '$stok', '$gambar_final')";
    } else {
        // Mode Edit
        $q = "UPDATE alat SET nama_alat='$nama', kategori='$kategori', stok='$stok' $query_img WHERE id_alat='$id_alat'";
    }
    
    if(mysqli_query($conn, $q)) {
        header("location: alat_crud.php?pesan=berhasil");
    } else {
        die("Error: " . mysqli_error($conn));
    }
}

// --- PROSES HAPUS ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$id'");
    header("location: alat_crud.php?pesan=hapus");
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_e = $_GET['edit'];
    $q_e = mysqli_query($conn, "SELECT * FROM alat WHERE id_alat='$id_e'");
    $edit_data = mysqli_fetch_assoc($q_e);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Alat | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; margin: 0; padding: 20px; color: #1e293b; }
        .container { max-width: 1100px; margin: 0 auto; }
        .card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-back { text-decoration: none; background: #f1f5f9; padding: 10px 20px; border-radius: 12px; color: #64748b; font-weight: 700; font-size: 13px; transition: 0.3s; }
        .btn-back:hover { background: #e2e8f0; }
        
        /* Form Styling */
        .form-box { background: #f8fafc; padding: 20px; border-radius: 20px; margin-bottom: 30px; border: 1px solid #edf2f7; }
        .form-grid { display: grid; grid-template-columns: 2fr 1.5fr 1fr 1.5fr auto; gap: 15px; align-items: end; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; }
        input, select { padding: 12px; border-radius: 12px; border: 1px solid #e2e8f0; font-family: inherit; font-size: 13px; outline: none; transition: 0.3s; }
        input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        
        .btn-save { background: #3b82f6; color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-save:hover { background: #2563eb; transform: translateY(-2px); }
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
        .img-preview { width: 55px; height: 55px; border-radius: 12px; object-fit: cover; background: #f1f5f9; border: 1px solid #eee; }
        .badge-kat { background: #eff6ff; color: #3b82f6; padding: 5px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; }
        .btn-action { text-decoration: none; padding: 8px; border-radius: 10px; transition: 0.2s; display: inline-block; }
        .btn-edit { background: #fef3c7; color: #d97706; margin-right: 5px; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="header">
            <h2 style="margin:0; font-weight: 800;">🔧 Kelola Persediaan Alat</h2>
            <a href="dashboard.php" class="btn-back">← Dashboard</a>
        </div>

        <div class="form-box">
            <form action="" method="POST" enctype="multipart/form-data" class="form-grid">
                <input type="hidden" name="id_alat" value="<?= $edit_data['id_alat'] ?? '' ?>">
                
                <div class="form-group">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat" value="<?= $edit_data['nama_alat'] ?? '' ?>" placeholder="Masukan nama alat..." required>
                </div>
                
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php 
                        $kat_query = mysqli_query($conn, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_assoc($kat_query)){
                            $selected = (isset($edit_data) && $edit_data['kategori'] == $k['nama_kategori']) ? 'selected' : '';
                            echo "<option value='".$k['nama_kategori']."' $selected>".$k['nama_kategori']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?= $edit_data['stok'] ?? '1' ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Foto Alat</label>
                    <input type="file" name="gambar" accept="image/*">
                </div>

                <button type="submit" name="simpan_alat" class="btn-save">
                    <?= isset($edit_data) ? 'Update' : 'Simpan' ?>
                </button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Detail Alat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM alat ORDER BY id_alat DESC");
                if(mysqli_num_rows($res) == 0) echo "<tr><td colspan='5' style='text-align:center; color:#94a3b8;'>Belum ada data alat.</td></tr>";
                while($row = mysqli_fetch_assoc($res)) : ?>
                <tr>
                    <td>
                        <img src="assets/img/<?= $row['gambar'] ?>" class="img-preview" onerror="this.src='assets/img/default.png'">
                    </td>
                    <td>
                        <b style="display:block;"><?= $row['nama_alat'] ?></b>
                        <small style="color:#94a3b8;">ID: #AL-0<?= $row['id_alat'] ?></small>
                    </td>
                    <td><span class="badge-kat"><?= $row['kategori'] ?></span></td>
                    <td><b style="color: <?= $row['stok'] < 3 ? '#ef4444' : '#1e293b' ?>;"><?= $row['stok'] ?> Unit</b></td>
                    <td>
                        <a href="?edit=<?= $row['id_alat'] ?>" class="btn-action btn-edit" title="Ubah">✏️</a>
                        <a href="?hapus=<?= $row['id_alat'] ?>" class="btn-action btn-delete" title="Hapus" onclick="return confirm('Hapus alat ini dari inventaris?')">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>