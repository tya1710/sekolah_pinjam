<?php
include 'config.php';

if (isset($_POST['simpan_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    // Menggunakan password_hash agar aman & sinkron dengan login yang baru
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role     = $_POST['role'];

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $query)) {
        header("location: dashboard.php?pesan=user_ditambah");
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Baru | Smart Inventaris</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .card { 
            background: white; 
            padding: 35px; 
            border-radius: 24px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
            border: 1px solid #e2e8f0;
        }
        .card-header { 
            text-align: center; 
            margin-bottom: 25px; 
        }
        .card-header h2 { 
            font-weight: 800; 
            font-size: 20px; 
            color: #1e293b; 
            margin: 0; 
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        .form-group label { 
            display: block; 
            font-size: 13px; 
            font-weight: 700; 
            color: #475569; 
            margin-bottom: 8px; 
        }
        .input-mini { 
            width: 100%; 
            padding: 12px 16px; 
            border-radius: 12px; 
            border: 1px solid #e2e8f0; 
            font-family: inherit; 
            font-size: 14px; 
            outline: none;
            box-sizing: border-box;
        }
        .input-mini:focus { 
            border-color: #2563eb; 
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); 
        }
        .btn-simpan { 
            background: #2563eb; 
            color: white; 
            width: 100%; 
            padding: 14px; 
            border-radius: 12px; 
            border: none; 
            font-weight: 700; 
            cursor: pointer; 
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-simpan:hover { background: #1d4ed8; }
        .btn-batal { 
            display: block; 
            text-align: center; 
            text-decoration: none; 
            color: #64748b; 
            font-size: 13px; 
            font-weight: 600; 
            margin-top: 15px; 
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>👤 Tambah User Baru</h2>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="input-mini" placeholder="Contoh: chintya" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="input-mini" placeholder="••••••••" required>
        </div>

        <div class="form-group">
            <label>Level Akses</label>
            <select name="role" class="input-mini">
                <option value="peminjam">Siswa (Peminjam)</option>
                <option value="guru">Guru (Verifikator)</option>
                <option value="admin">Administrator</option>
            </select>
        </div>

        <button type="submit" name="simpan_user" class="btn-simpan">
            <i class="fa fa-save"></i> Simpan User
        </button>
        
        <a href="dashboard.php" class="btn-batal">Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>