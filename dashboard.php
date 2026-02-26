<?php 
error_reporting(E_ALL); 
include 'config.php'; 

if (!isset($_SESSION['role'])) { 
    header("location: index.php"); 
    exit(); 
}

$user = $_SESSION['username'];
$role = $_SESSION['role'];

// --- QUERY STATISTIK REAL-TIME ---
$q_ready = mysqli_query($conn, "SELECT SUM(stok) as total FROM alat");
$ready = mysqli_fetch_assoc($q_ready)['total'] ?? 0;

$q_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_pjm = 'disetujui'");
$dipinjam = mysqli_fetch_assoc($q_pinjam)['total'] ?? 0;

$q_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_pjm = 'pending'");
$pending = mysqli_fetch_assoc($q_pending)['total'] ?? 0;

$q_rusak = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE catatan_kondisi = 'Rusak'");
$rusak = mysqli_fetch_assoc($q_rusak)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Peminjaman Alat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; margin: 0; color: #1e293b; }
        .navbar { background: linear-gradient(90deg, #1e40af, #3b82f6); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; color: white; position: sticky; top: 0; z-index: 100; }
        .navbar-right { display: flex; align-items: center; gap: 20px; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .stat-card { padding: 20px; border-radius: 15px; color: white; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .main-content { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 20px; }
        @media (max-width: 768px) { .main-content { grid-template-columns: 1fr; } }
        
        .card { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: relative; margin-bottom: 20px; }
        .card-title { font-weight: 700; font-size: 16px; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; display: flex; align-items: center; justify-content: space-between; }
        
        .item-list { display: flex; flex-direction: column; gap: 15px; }
        .item-row { display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #f8fafc; padding-bottom: 10px; transition: 0.2s; }
        .item-row:hover { background: #f8fafc; border-radius: 8px; }
        
        .item-img { width: 60px; height: 60px; background: #eff6ff; border-radius: 12px; overflow: hidden; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0; flex-shrink: 0; }
        .item-img img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .item-info { flex: 1; }
        .item-info b { font-size: 14px; display: block; color: #1e293b; text-transform: capitalize; }
        .item-info small { color: #64748b; font-size: 12px; }
        
        .btn-pinjam { background: #1e40af; color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; border: none; cursor: pointer; transition: 0.3s; }
        .btn-pinjam:hover { background: #1d4ed8; }
        .btn-terima { background: #3b82f6; color: white; border: none; padding: 10px 15px; border-radius: 10px; font-weight: 700; font-size: 11px; cursor: pointer; }
        .btn-konfirmasi { background: #f59e0b; color: white; border: none; padding: 10px 15px; border-radius: 10px; font-weight: 800; font-size: 11px; cursor: pointer; text-decoration: none; display: block; width: 100%; text-align: center; }
        
        .input-mini { font-size: 11px; padding: 8px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; width: 100%; box-sizing: border-box; }
        .empty-state { text-align: center; color: #94a3b8; font-size: 13px; padding: 30px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; color: #64748b; font-size: 12px; background: #f8fafc; border-bottom: 2px solid #edf2f7; }
        td { padding: 12px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
    </style>
</head>
<body>

<div class="navbar">
    <div style="font-weight: 800; display: flex; align-items: center; gap: 10px; font-size: 18px;">
        <span>🚀</span> Inventaris Alat
    </div>
    <div class="navbar-right">
        <?php if($role == 'admin') : ?>
            <a href="pengguna.php" style="color:white; text-decoration:none; font-size:12px; background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px;">👥 Kelola User</a>
        <?php endif; ?>
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="text-align: right;">
                <div style="font-weight:700; font-size:13px;"><?= $user ?></div>
                <div style="font-size:10px; opacity: 0.8;"><?= strtoupper($role) ?></div>
            </div>
            <a href="logout.php" title="Keluar" style="text-decoration:none; font-size: 20px;">🚪</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="stats-grid">
        <div class="stat-card" style="background: #2563eb;"><div><small>Tersedia</small><br><b style="font-size: 20px;"><?= $ready ?></b></div><span>📦</span></div>
        <div class="stat-card" style="background: #ef4444;"><div><small>Dipinjam</small><br><b style="font-size: 20px;"><?= $dipinjam ?></b></div><span>🔥</span></div>
        <div class="stat-card" style="background: #f59e0b;"><div><small>Pending</small><br><b style="font-size: 20px;"><?= $pending ?></b></div><span>⏳</span></div>
        <div class="stat-card" style="background: #7c3aed;"><div><small>Rusak</small><br><b style="font-size: 20px;"><?= $rusak ?></b></div><span>⚠️</span></div>
    </div>

    <div class="main-content">
        <div class="card">
            <div class="card-title">
                <span>📦 Katalog Alat</span>
                <?php if($role == 'guru') : ?>
                    <button onclick="toggleAddForm()" style="background:#16a34a; color:white; border:none; padding:6px 15px; border-radius:8px; cursor:pointer; font-size: 11px; font-weight: bold;">+ Tambah Alat</button>
                <?php endif; ?>
            </div>

            <?php if($role == 'guru') : ?>
            <div id="formTambahAlat" style="display:none; margin-bottom:20px; background:#f8fafc; padding:20px; border-radius:15px; border:2px dashed #cbd5e1;">
                <form action="aksi.php" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-bottom:15px;">
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">Nama Alat</label>
                            <input type="text" name="nama_alat" class="input-mini" required>
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">Kategori</label>
                            <input type="text" name="kategori" class="input-mini" required>
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">Jumlah Stok</label>
                            <input type="number" name="stok" class="input-mini" required>
                        </div>
                    </div>
                    <div style="display: flex; gap:10px; align-items:flex-end;">
                        <div style="flex:1;">
                            <label style="font-size:11px; font-weight:700; color:#64748b;">Foto Alat (JPG/PNG):</label>
                            <input type="file" name="gambar_alat" class="input-mini" accept="image/*">
                        </div>
                        <button type="submit" name="tambah_alat" class="btn-terima" style="height:35px;">💾 Simpan Alat</button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="item-list">
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM alat ORDER BY nama_alat ASC");
                if(mysqli_num_rows($sql) == 0) echo "<div class='empty-state'>Belum ada alat terdaftar.</div>";
                while($d = mysqli_fetch_assoc($sql)) : ?>
                <div class="item-row">
                    <div class="item-img">
                        <?php 
                            $nama_file = $d['gambar'];
                            $target_path = "assets/img/" . $nama_file;
                            if (!empty($nama_file) && file_exists($target_path)) {
                                $img_src = $target_path;
                            } else {
                                $img_src = 'assets/img/default.png'; 
                            }
                        ?>
                        <img src="<?= $img_src ?>?v=<?= time() ?>" alt="img" onerror="this.src='assets/img/default.png'">
                    </div>
                    <div class="item-info">
                        <b><?= $d['nama_alat'] ?></b>
                        <small><?= $d['kategori'] ?> • <span style="color:<?= $d['stok'] > 0 ? '#16a34a' : '#dc2626' ?>; font-weight: bold;">Stok: <?= $d['stok'] ?></span></small>
                    </div>
                    <div class="action-btns">
                        <?php if($role == 'guru') : ?>
                            <a href="edit_alat.php?id=<?= $d['id_alat'] ?>" style="text-decoration:none;">✏️</a>
                            <a href="aksi.php?hapus_alat=1&id_alat=<?= $d['id_alat'] ?>" onclick="return confirm('Hapus alat ini?')" style="text-decoration:none; margin-left:10px;">🗑️</a>
                        <?php endif; ?>

                        <?php if($role == 'peminjam' && $d['stok'] > 0) : ?>
                        <form action="aksi.php" method="GET" style="display:flex; gap:5px;">
                            <input type="hidden" name="minta_pinjam" value="1">
                            <input type="hidden" name="id_alat" value="<?= $d['id_alat'] ?>">
                            <input type="number" name="jumlah_pinjam" value="1" min="1" max="<?= $d['stok'] ?>" class="input-mini" style="width:45px;">
                            <button type="submit" class="btn-pinjam">Pinjam</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="card">
            <?php if($role == 'guru') : ?>
                <div class="card-title">⏳ Approval Pinjaman</div>
                <?php
                $q_pjm = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat FROM peminjaman 
                                        JOIN users ON peminjaman.id_user = users.id_user 
                                        JOIN alat ON peminjaman.id_alat = alat.id_alat 
                                        WHERE status_pjm = 'pending'");
                if(mysqli_num_rows($q_pjm) == 0) echo "<div class='empty-state'>Tidak ada permintaan.</div>";
                while($p = mysqli_fetch_assoc($q_pjm)) : ?>
                    <div class="item-row">
                        <div class="item-info">
                            <b><?= $p['nama_alat'] ?></b>
                            <small>Oleh: <?= $p['username'] ?> (Qty: <?= $p['jumlah_pinjam'] ?>)</small>
                        </div>
                        <a href="aksi.php?setujui=1&id_pjm=<?= $p['id_peminjaman'] ?>" class="btn-terima" style="text-decoration:none;">Setujui</a>
                    </div>
                <?php endwhile; ?>

                <div class="card-title" style="margin-top:30px;">🔄 Cek Barang Kembali</div>
                <?php
                $q_ret = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat FROM peminjaman 
                               JOIN users ON peminjaman.id_user = users.id_user 
                               JOIN alat ON peminjaman.id_alat = alat.id_alat 
                               WHERE status_pjm = 'kembali'");
                if(mysqli_num_rows($q_ret) == 0) echo "<div class='empty-state'>Belum ada yang mengembalikan.</div>";
                while($r = mysqli_fetch_assoc($q_ret)) : ?>
                    <div style="background:#fff7ed; padding:15px; border-radius:12px; margin-bottom:10px; border:1px solid #fed7aa;">
                        <small><b><?= $r['username'] ?></b> mengembalikan <b><?= $r['nama_alat'] ?></b></small><br>
                        <small>Kondisi: <b style="color:<?= $r['catatan_kondisi']=='Rusak'?'red':'green' ?>"><?= $r['catatan_kondisi'] ?></b></small><br>
                        
                        <div style="background: #fff; padding: 5px 10px; border-radius: 8px; margin-top: 5px; border: 1px dashed #fdba74;">
                            <small>💬 Ket: <i><?= !empty($r['keterangan_siswa']) ? $r['keterangan_siswa'] : '-' ?></i></small>
                        </div>

                        <form action="aksi.php" method="POST" style="margin-top:10px;">
                            <input type="hidden" name="id_pjm" value="<?= $r['id_peminjaman'] ?>">
                            <input type="hidden" name="id_alat" value="<?= $r['id_alat'] ?>">
                            <input type="number" name="denda_manual" placeholder="Denda (Rp)" class="input-mini" required style="margin-bottom:5px;">
                            <button type="submit" name="konfirmasi_kembali" class="btn-konfirmasi">Selesaikan Transaksi</button>
                        </form>
                    </div>
                <?php endwhile; ?>

                <div class="card-title" style="margin-top:30px;">💰 Konfirmasi Pembayaran Denda</div>
                <?php
                $q_denda = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat FROM peminjaman 
                                       JOIN users ON peminjaman.id_user = users.id_user 
                                       JOIN alat ON peminjaman.id_alat = alat.id_alat 
                                       WHERE denda > 0 AND status_bayar = 'proses'");
                if(mysqli_num_rows($q_denda) == 0) echo "<div class='empty-state'>Tidak ada denda menunggu konfirmasi.</div>";
                while($dn = mysqli_fetch_assoc($q_denda)) : ?>
                    <div style="background:#f0fdf4; padding:15px; border-radius:12px; margin-bottom:10px; border:1px solid #bbf7d0;">
                        <small><b><?= $dn['username'] ?></b> membayar denda <b>Rp <?= number_format($dn['denda']) ?></b></small><br>
                        <small>Alat: <?= $dn['nama_alat'] ?></small>
                        <a href="aksi.php?konfirmasi_lunas=1&id_pjm=<?= $dn['id_peminjaman'] ?>" class="btn-konfirmasi" style="background:#16a34a; margin-top:10px;" onclick="return confirm('Uang sudah diterima?')">✅ Konfirmasi Lunas</a>
                    </div>
                <?php endwhile; ?>
                <?php endif; ?>
            
            <?php if($role == 'peminjam') : ?>
                <div class="card-title">📌 Status Pinjaman Saya</div>
                <?php 
                $my_id = $_SESSION['id_user'];
                $my_pjm = mysqli_query($conn, "SELECT peminjaman.*, alat.nama_alat FROM peminjaman 
          JOIN alat ON peminjaman.id_alat = alat.id_alat 
          WHERE id_user = '$my_id' 
          AND (status_pjm != 'selesai' OR (status_pjm = 'selesai' AND denda > 0 AND status_bayar != 'lunas'))");
                if(mysqli_num_rows($my_pjm) == 0) echo "<div class='empty-state'>Kamu tidak punya pinjaman aktif.</div>";
                while($m = mysqli_fetch_assoc($my_pjm)) : ?>
                    <div style="background:#f8fafc; padding:12px; border-radius:12px; margin-bottom:10px; border:1px solid #e2e8f0;">
                        <b><?= $m['nama_alat'] ?></b> 
                        <span style="font-size:10px; padding:2px 8px; border-radius:10px; background:#e0f2fe; color:#0369a1; margin-left:5px;"><?= strtoupper($m['status_pjm']) ?></span>
                        
                        <?php if($m['denda'] > 0) : ?>
                            <?php if($m['status_bayar'] == 'belum' || $m['status_bayar'] == '') : ?>
                                <div style="margin-top:10px; padding:10px; background:#fef2f2; border-radius:8px; border:1px solid #fee2e2;">
                                    <small style="color:#991b1b;">Denda: <b>Rp <?= number_format($m['denda']) ?></b></small>
                                    <a href="aksi.php?bayar_denda=1&id_pjm=<?= $m['id_peminjaman'] ?>" class="btn-pinjam" style="display:block; text-align:center; background:#dc2626; margin-top:5px; text-decoration:none;">Saya Sudah Bayar</a>
                                </div>
                            <?php elseif($m['status_bayar'] == 'proses') : ?>
                                <div style="margin-top:10px; padding:10px; background:#fffbeb; border-radius:8px; border:1px solid #fef3c7; color:#92400e; font-size:11px; text-align:center;">⏳ Menunggu Konfirmasi Guru</div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if($m['status_pjm'] == 'disetujui') : ?>
                            <form action="aksi.php" method="POST" style="margin-top:10px;">
                                <input type="hidden" name="id_pjm" value="<?= $m['id_peminjaman'] ?>">
                                <select name="kondisi" class="input-mini" style="margin-bottom:5px;">
                                    <option value="Baik">Kondisi Baik</option>
                                    <option value="Rusak">Ada Kerusakan</option>
                                </select>
                                <input type="text" name="keterangan_siswa" placeholder="Catatan tambahan..." class="input-mini" style="margin-bottom:5px;">
                                <button type="submit" name="siswa_kembalikan" class="btn-terima" style="width:100%;">Kembalikan Sekarang</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if($role == 'guru') : ?>
    <div class="card">
        <div class="card-title">📜 Riwayat Transaksi Terakhir</div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>jumlah</th> <th>Kondisi & Catatan</th> <th>Waktu Kembali</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $q_log = mysqli_query($conn, "SELECT peminjaman.*, users.username, alat.nama_alat FROM peminjaman JOIN users ON peminjaman.id_user = users.id_user JOIN alat ON peminjaman.id_alat = alat.id_alat WHERE status_pjm = 'selesai' ORDER BY tgl_kembali DESC LIMIT 5");
                while($l = mysqli_fetch_assoc($q_log)) : ?>
                    <tr>
                        <td><?= $l['username'] ?></td>
                        <td><?= $l['nama_alat'] ?></td>
                        <td><?= $l['jumlah_pinjam'] ?></td> <td>
                            <b style="color:<?= $l['catatan_kondisi']=='Rusak'?'#dc2626':'#16a34a' ?>"><?= $l['catatan_kondisi'] ?></b>
                            <br><small style="color:#64748b"><?= !empty($l['keterangan_siswa']) ? $l['keterangan_siswa'] : '-' ?></small> </td>
                        <td><small><?= date('d M Y, H:i', strtotime($l['tgl_kembali'])) ?></small></td>
                        <td><b>Rp <?= number_format($l['denda']) ?></b> <small>(<?= $l['status_bayar'] ?>)</small></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleAddForm() {
    var x = document.getElementById("formTambahAlat");
    if (x.style.display === "none") {
        x.style.display = "block";
    } else {
        x.style.display = "none";
    }
}
</script>
</body>
</html>