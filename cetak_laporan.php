<?php
error_reporting(0);
include 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Keamanan: Hanya Admin atau Guru yang boleh akses halaman ini
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'guru')) {
    echo "<script>alert('Akses ditolak!'); window.location='dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman - <?= date('d-m-Y') ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; padding: 30px; color: #000; background: #fff; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px 10px; text-align: left; font-size: 12px; }
        th { background: #f0f0f0; text-transform: uppercase; }
        
        .footer { margin-top: 50px; float: right; width: 250px; text-align: center; }
        .ttd-space { height: 80px; }
        
        /* Menghilangkan elemen yang tidak perlu saat dicetak */
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT SEKOLAH</h2>
        <p>SMK NEGERI PEMINJAMAN ALAT</p>
        <p style="font-size: 12px;">Dicetak pada: <?= date('d F Y, H:i') ?> | Oleh: <?= $_SESSION['username'] ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Peminjam</th>
                <th>Nama Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $logs = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat 
                                         FROM peminjaman 
                                         JOIN users ON peminjaman.id_user = users.id_user 
                                         JOIN alat ON peminjaman.id_alat = alat.id_alat 
                                         ORDER BY id_peminjaman DESC");
            
            if(mysqli_num_rows($logs) == 0) {
                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data transaksi.</td></tr>";
            }

            while($l = mysqli_fetch_assoc($logs)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><b><?= ucfirst($l['username']) ?></b></td>
                <td><?= $l['nama_alat'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($l['tgl_pinjam'])) ?></td>
                <td><?= ($l['tgl_kembali']) ? date('d/m/Y H:i', strtotime($l['tgl_kembali'])) : '-' ?></td>
                <td><?= strtoupper($l['status_pjm']) ?></td>
                <td><?= $l['catatan_kondisi'] ?? '-' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer">
        <p><?= date('d F Y') ?></p>
        <p>Mengetahui,</p>
        <p><b>Kepala Sarana Prasarana</b></p>
        <div class="ttd-space"></div>
        <p>( __________________________ )</p>
    </div>

    <div class="no-print" style="margin-top: 50px; border-top: 1px dashed #ccc; padding-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1e40af; color:white; border:none; border-radius:5px; cursor:pointer;">🖨️ Cetak Lagi</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #64748b; color:white; border:none; border-radius:5px; cursor:pointer;">⬅️ Tutup Halaman</button>
    </div>

    <script>
        // Otomatis cetak saat halaman terbuka
        window.onload = function() {
            window.print();
        }
    </script>

</body>
</html>