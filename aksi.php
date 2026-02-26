<?php
include 'config.php'; 
// session_start() biasanya sudah ada di config.php
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['role'])) {
    header("location: index.php");
    exit();
}

$role_user = $_SESSION['role'];
$id_user_login = $_SESSION['id_user']; 

// Pastikan folder tujuan ada dan bisa ditulis (writable)
$target_dir = "assets/img/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// --- 1. PROSES BAYAR DENDA (DIUBAH KE SISTEM KONFIRMASI) ---
if(isset($_GET['bayar_denda'])) {
    $id_pjm = $_GET['id_pjm'];
    // Siswa melapor sudah bayar, status berubah jadi 'proses' agar muncul di dashboard Guru
    mysqli_query($conn, "UPDATE peminjaman SET status_bayar = 'proses' WHERE id_peminjaman = '$id_pjm'");
    header("location: dashboard.php?pesan=menunggu_konfirmasi_guru");
    exit();
}

// --- LOGIKA GURU KONFIRMASI LUNAS (TAMBAHAN BARU) ---
if(isset($_GET['konfirmasi_lunas'])) {
    $id_pjm = $_GET['id_pjm'];
    // Guru menyetujui, denda jadi 0 dan status lunas
    mysqli_query($conn, "UPDATE peminjaman SET denda = 0, status_bayar = 'lunas' WHERE id_peminjaman = '$id_pjm'");
    header("location: dashboard.php?pesan=denda_berhasil_dilunasi");
    exit();
}

// --- 2. KELOLA USER ---
if (isset($_POST['tambah_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 
    $role     = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
    header("location: pengguna.php");
    exit();
}

if (isset($_POST['edit_user'])) {
    $id_user  = $_POST['id_user'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role     = $_POST['role'];
    
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $query = "UPDATE users SET username='$username', password='$password', role='$role' WHERE id_user='$id_user'";
    } else {
        $query = "UPDATE users SET username='$username', role='$role' WHERE id_user='$id_user'";
    }

    mysqli_query($conn, $query);
    header("location: pengguna.php?pesan=update_user_berhasil");
    exit();
}

if (isset($_GET['hapus_user'])) {
    $id_user = $_GET['id_user'];
    if ($id_user == $_SESSION['id_user']) {
        header("location: pengguna.php?pesan=gagal_hapus_diri_sendiri");
    } else {
        mysqli_query($conn, "DELETE FROM peminjaman WHERE id_user = '$id_user'");
        mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id_user'");
        header("location: pengguna.php?pesan=hapus_user_berhasil");
    }
    exit();
}

// --- 3. MANAJEMEN ALAT ---

// TAMBAH ALAT BARU
if (isset($_POST['tambah_alat'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kat  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok = $_POST['stok'];
    
    $nama_gambar = "default.png"; 
    if(!empty($_FILES['gambar_alat']['name'])) {
        $ekstensi_boleh = array('png','jpg','jpeg', 'webp', 'jfif');
        $filename = $_FILES['gambar_alat']['name'];
        $ekstensi = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_tmp = $_FILES['gambar_alat']['tmp_name'];
        
        // Membersihkan nama file dari spasi agar tidak error di URL
        $nama_gambar = time() . "_" . str_replace(' ', '_', $filename);

        if(in_array($ekstensi, $ekstensi_boleh)){
            move_uploaded_file($file_tmp, $target_dir . $nama_gambar);
        }
    }

    mysqli_query($conn, "INSERT INTO alat (nama_alat, kategori, stok, gambar) VALUES ('$nama', '$kat', '$stok', '$nama_gambar')");
    header("location: dashboard.php?pesan=tambah_berhasil");
    exit();
}

// EDIT ALAT
if (isset($_POST['edit_alat'])) {
    $id_alat = $_POST['id_alat'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kat  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok = $_POST['stok'];

    if(!empty($_FILES['gambar_alat']['name'])) {
        $ekstensi_boleh = array('png', 'jpg', 'jpeg', 'webp', 'jfif');
        $filename = $_FILES['gambar_alat']['name'];
        $ekstensi = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_tmp = $_FILES['gambar_alat']['tmp_name'];
        $nama_gambar = time() . "_" . str_replace(' ', '_', $filename);

        if(in_array($ekstensi, $ekstensi_boleh)){
            // Hapus gambar lama jika bukan default
            $lama = mysqli_query($conn, "SELECT gambar FROM alat WHERE id_alat='$id_alat'");
            $rl = mysqli_fetch_assoc($lama);
            if($rl['gambar'] != 'default.png' && file_exists($target_dir . $rl['gambar'])){
                unlink($target_dir . $rl['gambar']);
            }

            move_uploaded_file($file_tmp, $target_dir . $nama_gambar);
            mysqli_query($conn, "UPDATE alat SET nama_alat='$nama', kategori='$kat', stok='$stok', gambar='$nama_gambar' WHERE id_alat='$id_alat'");
        }
    } else {
        mysqli_query($conn, "UPDATE alat SET nama_alat='$nama', kategori='$kat', stok='$stok' WHERE id_alat='$id_alat'");
    }
    header("location: dashboard.php?pesan=update_berhasil");
    exit();
}

// HAPUS ALAT
if (isset($_GET['hapus_alat'])) {
    $id_alat = $_GET['id_alat'];
    
    $data = mysqli_query($conn, "SELECT gambar FROM alat WHERE id_alat='$id_alat'");
    $row = mysqli_fetch_assoc($data);
    if($row['gambar'] != 'default.png' && file_exists($target_dir . $row['gambar'])){
        unlink($target_dir . $row['gambar']);
    }

    mysqli_query($conn, "DELETE FROM alat WHERE id_alat = '$id_alat'");
    header("location: dashboard.php?pesan=hapus_berhasil");
    exit();
}

// --- 4. LOGIKA PINJAM ---
if (isset($_GET['minta_pinjam'])) {
    $id_alat = $_GET['id_alat'];
    $jumlah_pinjam = (isset($_GET['jumlah_pinjam'])) ? intval($_GET['jumlah_pinjam']) : 1;

    $cek_stok = mysqli_query($conn, "SELECT stok FROM alat WHERE id_alat = '$id_alat'");
    $s = mysqli_fetch_assoc($cek_stok);
    
    if ($s['stok'] >= $jumlah_pinjam) {
        mysqli_query($conn, "INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, status_pjm) 
                             VALUES ('$id_user_login', '$id_alat', '$jumlah_pinjam', 'pending')");
        header("location: dashboard.php?pesan=diminta");
    } else {
        header("location: dashboard.php?pesan=stok_tidak_cukup");
    }
    exit();
}

// --- 5. PERSETUJUAN (GURU) ---
if (isset($_GET['setujui'])) {
    $id_pjm = $_GET['id_pjm'];
    
    $q_pjm = mysqli_query($conn, "SELECT id_alat, jumlah_pinjam FROM peminjaman WHERE id_peminjaman = '$id_pjm'");
    $data_pjm = mysqli_fetch_assoc($q_pjm);
    $id_alat = $data_pjm['id_alat'];
    $jml = $data_pjm['jumlah_pinjam'];

    $cek_stok = mysqli_query($conn, "SELECT stok FROM alat WHERE id_alat = '$id_alat'");
    $s = mysqli_fetch_assoc($cek_stok);

    if ($s['stok'] >= $jml) {
        $tenggat = date('Y-m-d H:i:s', strtotime('+3 days')); 
        mysqli_query($conn, "UPDATE peminjaman SET status_pjm='disetujui', tgl_kembali_seharusnya='$tenggat' WHERE id_peminjaman='$id_pjm'");
        mysqli_query($conn, "UPDATE alat SET stok = stok - $jml WHERE id_alat = '$id_alat'");
        header("location: dashboard.php?pesan=disetujui");
    } else {
        header("location: dashboard.php?pesan=gagal_stok_habis");
    }
    exit();
}

// --- 6. SISWA KEMBALIKAN ---
if (isset($_POST['siswa_kembalikan'])) {
    $id_pjm = $_POST['id_pjm'];
    $kondisi = $_POST['kondisi'];
    $keterangan_siswa = mysqli_real_escape_string($conn, $_POST['keterangan_siswa']); 
    $tgl_sekarang = date('Y-m-d H:i:s');

    mysqli_query($conn, "UPDATE peminjaman SET 
        status_pjm = 'kembali', 
        tgl_kembali = '$tgl_sekarang', 
        catatan_kondisi = '$kondisi',
        keterangan_siswa = '$keterangan_siswa' 
        WHERE id_peminjaman = '$id_pjm'");
        
    header("location: dashboard.php?pesan=menunggu_konfirmasi_guru");
    exit();
}

// --- 7. GURU KONFIRMASI SELESAI ---
if (isset($_POST['konfirmasi_kembali'])) {
    $id_pjm = $_POST['id_pjm'];
    $id_alat = $_POST['id_alat'];
    
    // Ambil input denda dari form
    $denda_input = (!empty($_POST['denda_manual'])) ? $_POST['denda_manual'] : 0;

    /* LOGIKA OTOMATIS RIBUAN:
       Jika guru input "200", sistem mengubahnya jadi 200000.
    */
    if ($denda_input > 0 && $denda_input < 1000) {
        $denda = $denda_input * 1000;
    } else {
        $denda = $denda_input;
    }

    $q_pjm = mysqli_query($conn, "SELECT jumlah_pinjam FROM peminjaman WHERE id_peminjaman = '$id_pjm'");
    $data_pjm = mysqli_fetch_assoc($q_pjm);
    $jml = $data_pjm['jumlah_pinjam'];

    // Update denda dan status awal bayar (belum)
    mysqli_query($conn, "UPDATE peminjaman SET status_pjm = 'selesai', denda = '$denda', status_bayar = 'belum' WHERE id_peminjaman = '$id_pjm'");
    mysqli_query($conn, "UPDATE alat SET stok = stok + $jml WHERE id_alat = '$id_alat'");

    header("location: dashboard.php?pesan=selesai");
    exit();
}
?>