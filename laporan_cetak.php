<?php
include 'config.php';
// session_start(); // (Sudah ada di config.php)

// Kunci: Jika bukan GURU, tendang balik ke index/dashboard
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'guru') {
    header("location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Alat</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 30px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print" style="margin-bottom: 20px;">
    <button onclick="window.print()">🖨️ Cetak Sekarang</button>
   <a href="dashboard.php" style="text-decoration: none;">
    <button style="cursor: pointer;">
        ⬅️ Kembali
    </button>
</a>
</div>

<div class="header">
    <h2>LAPORAN PEMINJAMAN ALAT</h2>
    <p>Sistem Inventaris Sekolah - Tanggal Cetak: <?= date('d/m/Y H:i') ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Nama Alat</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Kondisi</th>
            <th>Denda</th>
            <th>Status Bayar</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        // Query menggunakan nama kolom tgl_minta & tgl_kembali sesuai database kamu
        $query = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat 
                                    FROM peminjaman 
                                    JOIN users ON peminjaman.id_user = users.id_user 
                                    JOIN alat ON peminjaman.id_alat = alat.id_alat 
                                    WHERE status_pjm = 'selesai' 
                                    ORDER BY tgl_kembali DESC");
        
        while($d = mysqli_fetch_assoc($query)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['username'] ?></td>
            <td><?= $d['nama_alat'] ?></td>
            <td><?= $d['jumlah_pinjam'] ?></td>
            <td><?= date('d/m/Y', strtotime($d['tgl_minta'])) ?></td>
            <td><?= date('d/m/Y', strtotime($d['tgl_kembali'])) ?></td>
            <td><?= $d['catatan_kondisi'] ?></td>
            <td>Rp <?= number_format($d['denda']) ?></td>
            <td><?= strtoupper($d['status_bayar']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div class="footer">
    <p>Dicetak oleh: <?= $_SESSION['username'] ?></p>
    <br><br>
    <p>(_______________________)</p>
    <p>Petugas Inventaris</p>
</div>

</body>
</html>