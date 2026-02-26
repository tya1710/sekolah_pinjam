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

        body::before {
            content: ""; position: absolute; width: 100%; height: 100%;
            background-image: url('https://www.transparenttextures.com/patterns/skulls.png'); 
            opacity: 0.1; z-index: 0;
        }

        .login-wrapper {
            width: 380px; /* Diperkecil dari 450px */
            text-align: center;
            z-index: 1;
        }

        .illustration {
            width: 220px; /* Diperkecil dari 320px */
            margin-bottom: -35px; 
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.15));
            position: relative; z-index: 2;
        }

        .glass-panel {
            background: #ffffff;
            border-radius: 30px;
            padding: 50px 30px 30px; /* Padding dikurangi */
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        h1 { color: #1e40af; font-size: 22px; margin: 0 0 5px; font-weight: 800; }
        .subtitle { color: #1e40af; font-size: 13px; margin-bottom: 25px; font-weight: 600; opacity: 0.8; }

        .input-group { position: relative; margin-bottom: 12px; }
        .input-group span { 
            position: absolute; left: 15px; top: 13px; 
            font-size: 16px; opacity: 0.4; color: #1e40af;
        }
        
        input {
            width: 100%; padding: 12px 15px 12px 45px; 
            border: 2px solid #f1f5f9; border-radius: 12px; 
            font-size: 14px; background: #f8fafc; outline: none;
            transition: 0.3s;
        }
        input:focus { border-color: #3b82f6; background: white; }

        .btn-login {
            width: 100%; padding: 14px; border: none; border-radius: 12px;
            background: linear-gradient(180deg, #ff9e3d 0%, #ff7e00 100%);
            color: white; font-size: 16px; font-weight: 800;
            cursor: pointer; box-shadow: 0 8px 20px rgba(255, 126, 0, 0.3);
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover { transform: translateY(-2px); filter: brightness(1.1); }

        .footer-text { margin-top: 25px; color: rgba(255,255,255,0.9); font-size: 12px; font-weight: 600; }
        .footer-text b { color: white; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <img src="login-icon.png" class="illustration" alt="Ilustrasi Alat">
        <div class="glass-panel">
            <h1>Peminjaman Alat Sekolah</h1>
            <div class="subtitle">Selamat Datang!<br>Silakan Masuk untuk Melanjutkan.</div>

            <form action="cek_login.php" method="POST">
                <div class="input-group">
                    <span>👤</span>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <span>🔒</span>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
        </div>
</body>
</html>