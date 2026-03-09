<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';
// --- LOGIKA TAMBAH ALAT (ADMIN) ---
if (isset($_POST['tambah_alat'])) {
    $nama = $_POST['nama_alat'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    
    // Proses Gambar
    $filename = $_FILES['gambar_alat']['name'];
    $baru = ""; // Default jika tidak ada gambar

    if ($filename != "") {
        $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
        $x = explode('.', $filename);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['gambar_alat']['tmp_name'];
        
        // Buat nama unik agar gambar tidak tertimpa
        $baru = "alat_" . time() . "." . $ekstensi;

        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            // Pindahkan file ke folder assets/img/
            move_uploaded_file($file_tmp, 'assets/img/' . $baru);
        }
    }

    // Pastikan kolom 'gambar' dan 'kategori' ada di query INSERT kamu
    $query = "INSERT INTO alat (nama_alat, kategori, stok, gambar) VALUES ('$nama', '$kategori', '$stok', '$baru')";
    mysqli_query($conn, $query);
    
    header("location: dashboard.php?pesan=berhasil");
    exit();
}

// --- LOGIKA HAPUS ALAT (ADMIN) ---
if (isset($_GET['hapus_alat'])) {
    $id = $_GET['id_alat'];
    
    // Hapus file fisik gambar dari folder agar tidak menumpuk
    $data = mysqli_query($conn, "SELECT gambar FROM alat WHERE id_alat = '$id'");
    $row = mysqli_fetch_assoc($data);
    if (!empty($row['gambar']) && file_exists("assets/img/" . $row['gambar'])) {
        unlink("assets/img/" . $row['gambar']);
    }

    mysqli_query($conn, "DELETE FROM alat WHERE id_alat = '$id'");
    header("location: dashboard.php?pesan=hapus_berhasil");
    exit();
}
// --- LOGIKA HAPUS USER (ADMIN) ---
if (isset($_GET['hapus_user'])) {
    $id = $_GET['id'];

    // 1. Hapus dulu riwayat di tabel peminjaman agar tidak bentrok (Constraint)
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_user = '$id'");

    // 2. Baru hapus user-nya
    $query = "DELETE FROM users WHERE id_user = '$id'";
    mysqli_query($conn, $query);

    header("location: pengguna.php?pesan=hapus_berhasil");
    exit();
}
// --- LOGIKA TAMBAH USER (ADMIN) ---
if (isset($_POST['tambah_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Sebaiknya pakai md5 atau password_hash
    $role     = $_POST['role'];

    // Query simpan ke database
    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        header("location: pengguna.php?pesan=tambah_berhasil");
    } else {
        echo "Gagal simpan: " . mysqli_error($conn);
    }
    exit();
}
// --- LOGIKA EDIT USER ---
if (isset($_POST['edit_user'])) {
    $id = $_POST['id_user'];
    $user = $_POST['username'];
    $role = $_POST['role'];
    $pass = $_POST['password'];

    if (!empty($pass)) {
        // Jika password diisi, update username, role, dan password
        // Gunakan password_hash jika di sistem login kamu pakai enkripsi
        $query = "UPDATE users SET username='$user', password='$pass', role='$role' WHERE id_user='$id'";
    } else {
        // Jika password kosong, update username dan role saja
        $query = "UPDATE users SET username='$user', role='$role' WHERE id_user='$id'";
    }

    mysqli_query($conn, $query);
    header("location: pengguna.php?pesan=update_berhasil");
    exit();
}
// --- LOGIKA EDIT USER (ADMIN) ---
if (isset($_POST['edit_user'])) {
    $id    = $_POST['id_user'];
    $user  = $_POST['username'];
    $role  = $_POST['role'];
    $pass  = $_POST['password'];

    if (!empty($pass)) {
        // Jika password diisi, update semua termasuk password baru
        $query = "UPDATE users SET username='$user', password='$pass', role='$role' WHERE id_user='$id'";
    } else {
        // Jika password kosong, jangan ganggu password lama
        $query = "UPDATE users SET username='$user', role='$role' WHERE id_user='$id'";
    }

    $sql = mysqli_query($conn, $query);
    
    if($sql){
        header("location: pengguna.php?pesan=update_berhasil");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}
// --- LOGIKA APPROVAL PINJAMAN (GURU) ---
if (isset($_GET['setujui'])) {
    $id_pjm = $_GET['id_pjm'];
    
    $data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_pjm'");
    $p = mysqli_fetch_assoc($data);
    $id_alat = $p['id_alat'];
    $qty = $p['jumlah_pinjam'];

    mysqli_query($conn, "UPDATE peminjaman SET status_pjm = 'disetujui' WHERE id_peminjaman = '$id_pjm'");
    mysqli_query($conn, "UPDATE alat SET stok = stok - $qty WHERE id_alat = '$id_alat'");

    header("location: dashboard.php?pesan=disetujui");
    exit();
}

// --- LOGIKA MINTA PINJAM (SISWA) ---
if (isset($_GET['minta_pinjam'])) {
    $id_alat = $_GET['id_alat'];
    $qty = $_GET['jumlah_pinjam'];
    $id_user = $_SESSION['id_user'];

    mysqli_query($conn, "INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_minta, status_pjm) 
                         VALUES ('$id_user', '$id_alat', '$qty', NOW(), 'pending')");
    header("location: dashboard.php?pesan=berhasil_request");
    exit();
}

// --- LOGIKA KEMBALIKAN BARANG (SISWA) ---
if (isset($_POST['siswa_kembalikan'])) {
    $id_pjm = mysqli_real_escape_string($conn, $_POST['id_pjm']); // Amankan ID
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan_siswa'] ?? '';

    // Pastikan $id_pjm tidak kosong sebelum update
    if (!empty($id_pjm)) {
        $query = "UPDATE peminjaman SET 
                  status_pjm = 'kembali', 
                  catatan_kondisi = '$kondisi', 
                  keterangan_siswa = '$keterangan' 
                  WHERE id_peminjaman = '$id_pjm'";
        
        mysqli_query($conn, $query);
        header("location: dashboard.php?pesan=menunggu_cek_guru");
    } else {
        echo "Error: ID Peminjaman tidak ditemukan.";
    }
    exit();
}


// --- LOGIKA KONFIRMASI KEMBALI (GURU) ---
if (isset($_POST['konfirmasi_kembali'])) {
    $id_pjm = mysqli_real_escape_string($conn, $_POST['id_pjm']);
    $id_alat = mysqli_real_escape_string($conn, $_POST['id_alat']);
    $denda = mysqli_real_escape_string($conn, $_POST['denda_manual'] ?? 0);

    if ($denda > 0) {
        // Jika ada denda: Status jadi 'denda', status bayar 'belum lunas'
        // Kita pakai kata 'denda' agar lebih pendek dan aman untuk database
        $query = "UPDATE peminjaman SET 
                  denda = '$denda', 
                  status_pjm = 'denda', 
                  status_bayar = 'belum lunas' 
                  WHERE id_peminjaman = '$id_pjm'";
        mysqli_query($conn, $query);
        
        // Stok dikembalikan agar alat bisa dipinjam orang lain
        mysqli_query($conn, "UPDATE alat SET stok = stok + (SELECT jumlah_pinjam FROM peminjaman WHERE id_peminjaman = '$id_pjm') WHERE id_alat = '$id_alat'");
        
        header("location: dashboard.php?pesan=denda_dikirim");
    } else {
        // Jika tidak ada denda: Langsung selesai
        mysqli_query($conn, "UPDATE peminjaman SET status_pjm = 'selesai', status_bayar = 'lunas', tgl_kembali = NOW() WHERE id_peminjaman = '$id_pjm'");
        mysqli_query($conn, "UPDATE alat SET stok = stok + (SELECT jumlah_pinjam FROM peminjaman WHERE id_peminjaman = '$id_pjm') WHERE id_alat = '$id_alat'");
        
        header("location: dashboard.php?pesan=selesai");
    }
    exit();
}

// --- LOGIKA GURU KONFIRMASI LUNAS ---
if (isset($_GET['bayar_lunas'])) {
    $id_pjm = mysqli_real_escape_string($conn, $_GET['id_pjm']);
    
    // Update jadi selesai dan lunas
    mysqli_query($conn, "UPDATE peminjaman SET status_pjm = 'selesai', status_bayar = 'lunas', tgl_kembali = NOW() WHERE id_peminjaman = '$id_pjm'");
    
    header("location: dashboard.php?pesan=pembayaran_berhasil");
    exit();
}

// --- LOGIKA BAYAR DENDA ---
if (isset($_GET['bayar_denda'])) {
    $id_pjm = $_GET['id_pjm'];
    mysqli_query($conn, "UPDATE peminjaman SET status_bayar = 'lunas' WHERE id_peminjaman = '$id_pjm'");
    header("location: dashboard.php?pesan=denda_lunas");
    exit();
}
// --- LOGIKA EDIT ALAT (ADMIN) ---
if (isset($_POST['edit_alat'])) {
    $id = $_POST['id_alat'];
    $nama = $_POST['nama_alat'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $filename = $_FILES['gambar_alat']['name'];

    if ($filename != "") {
        // 1. Upload gambar baru
        $baru = "alat_" . time() . "_" . $filename;
        move_uploaded_file($_FILES['gambar_alat']['tmp_name'], 'assets/img/' . $baru);
        
        // 2. Update dengan gambar baru
        $query = "UPDATE alat SET nama_alat='$nama', kategori='$kategori', stok='$stok', gambar='$baru' WHERE id_alat='$id'";
    } else {
        // 3. Update tanpa mengubah gambar
        $query = "UPDATE alat SET nama_alat='$nama', kategori='$kategori', stok='$stok' WHERE id_alat='$id'";
    }

    mysqli_query($conn, $query);
    header("location: dashboard.php?pesan=update_berhasil");
    exit();
}
if (isset($_GET['siswa_bayar'])) {
    $id_pjm = $_GET['id_pjm'];
    // Ubah status_bayar jadi menunggu konfirmasi agar guru tahu siswa merasa sudah bayar
    mysqli_query($conn, "UPDATE peminjaman SET status_bayar = 'menunggu konfirmasi' WHERE id_peminjaman = '$id_pjm'");
    header("location: dashboard.php?pesan=menunggu_konfirmasi");
    exit();
}
if (isset($_GET['bayar_lunas'])) {
    $id_pjm = $_GET['id_pjm'];
    // Guru mengonfirmasi, denda selesai, status jadi lunas
    mysqli_query($conn, "UPDATE peminjaman SET 
        status_pjm = 'selesai', 
        status_bayar = 'lunas', 
        tgl_kembali = NOW() 
        WHERE id_peminjaman = '$id_pjm'");
    header("location: dashboard.php?pesan=berhasil_lunas");
    exit();
}
?>