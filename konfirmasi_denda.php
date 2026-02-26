<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "sekolah_pinjam");

// Query untuk mengambil data yang statusnya 'proses'
$query = "SELECT peminjaman.id_peminjaman, siswa.nama_siswa, peminjaman.denda 
          FROM peminjaman 
          JOIN siswa ON peminjaman.id_user = siswa.nis 
          WHERE peminjaman.status_bayar = 'proses'";

$result = mysqli_query($koneksi, $query);
?>

<h2>Daftar Konfirmasi Pembayaran Denda</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Nama Siswa</th>
        <th>Besar Denda</th>
        <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['nama_siswa']; ?></td>
        <td>Rp <?= number_format($row['denda']); ?></td>
        <td>
            <a href="proses_konfirmasi.php?id=<?= $row['id_peminjaman']; ?>" 
               onclick="return confirm('Yakin denda sudah dibayar?')">
               Konfirmasi Lunas
            </a>
        </td>
    </tr>
    <?php } ?>
</table>