<?php
include 'config.php';
if($_SESSION['role'] != 'admin') { header("location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas Sistem</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; padding: 40px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .btn-back { text-decoration: none; color: #64748b; font-size: 14px; font-weight: 600; margin-bottom: 20px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f1f5f9; color: #475569; text-align: left; padding: 12px; font-size: 13px; }
        td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #1e293b; }
        .badge-denda { background: #fee2e2; color: #ef4444; padding: 2px 8px; border-radius: 6px; font-weight: bold; font-size: 12px; }
        .badge-free { background: #f0fdf4; color: #16a34a; padding: 2px 8px; border-radius: 6px; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">⬅️ Kembali ke Dashboard</a>
    <h2><span>📜</span> Log Aktivitas Sistem</h2>
    <p style="color: #64748b; font-size: 14px;">Riwayat lengkap pengembalian alat oleh peminjam.</p>

    <table>
        <tr>
            <th>Waktu</th>
            <th>Peminjam</th>
            <th>Aktivitas & Alat</th>
            <th>Status Denda</th>
        </tr>
        <?php
        $sql = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat FROM peminjaman 
               JOIN users ON peminjaman.id_user = users.id_user 
               JOIN alat ON peminjaman.id_alat = alat.id_alat 
               WHERE status_pjm = 'selesai' ORDER BY tgl_kembali DESC");
        
        while($l = mysqli_fetch_assoc($sql)): ?>
            <tr>
                <td style="color: #94a3b8; font-size: 12px;"><?= date('d M Y, H:i', strtotime($l['tgl_kembali'])) ?></td>
                <td><strong><?= ucfirst($l['username']) ?></strong></td>
                <td>Mengembalikan <span style="color: #2563eb;"><?= $l['nama_alat'] ?></span></td>
                <td>
                    <?php if($l['denda'] > 0): ?>
                        <span class="badge-denda">Rp <?= number_format($l['denda']) ?></span>
                    <?php else: ?>
                        <span class="badge-free">Lunas/No Denda</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>