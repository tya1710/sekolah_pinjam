<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Peminjaman Alat Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #4facfe 0%, #0061ff 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        .login-wrapper { width: 380px; text-align: center; z-index: 1; }
        .glass-panel { background: #ffffff; border-radius: 30px; padding: 50px 30px 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        h1 { color: #1e40af; font-size: 22px; margin: 0 0 5px; font-weight: 800; }
        .subtitle { color: #1e40af; font-size: 13px; margin-bottom: 25px; font-weight: 600; opacity: 0.8; }
        .input-group { position: relative; margin-bottom: 12px; }
        .input-group span { position: absolute; left: 15px; top: 13px; font-size: 16px; opacity: 0.4; }
        input { width: 100%; padding: 12px 15px 12px 45px; border: 2px solid #f1f5f9; border-radius: 12px; font-size: 14px; background: #f8fafc; outline: none; }
        .btn-login { width: 100%; padding: 14px; border: none; border-radius: 12px; background: linear-gradient(180deg, #ff9e3d 0%, #ff7e00 100%); color: white; font-size: 16px; font-weight: 800; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="glass-panel">
            <h1>Peminjaman Alat Sekolah</h1>
            <div class="subtitle">Selamat Datang!<br>Silakan Masuk untuk Melanjutkan.</div>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <span>👤</span>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <span>🔒</span>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn-login">Login</button>
            </form>
            
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
                <p style="color: red; font-size: 12px; margin-top: 10px;">Username atau Password Salah!</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>