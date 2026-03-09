<?php
$koneksi = mysqli_connect("localhost", "root", "", "sekolah_pinjam");

// Ambil ID dari URL
$id = $_GET['id'];

// Query untuk mengubah status menjadi 'lunas'
$update = "UPDATE peminjaman SET status_bayar = 'lunas' WHERE id_peminjaman = '$id'";

if (mysqli_query($koneksi, $update)) {
    echo "<script>alert('Denda berhasil dikonfirmasi!'); window.location='konfirmasi_denda.php';</script>";
} else {
    echo "Gagal konfirmasi: " . mysqli_error($koneksi);
}
?>