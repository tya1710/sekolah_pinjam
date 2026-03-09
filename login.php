<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    // Trim menghapus spasi yang tidak sengaja terketik di keyboard
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);

        // Ganti bagian if (password_verify(...)) dengan ini:
if ($password == $data['password']) {
    // Login Berhasil
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role'];
    header("location: dashboard.php");
} else {
    echo "<script>alert('Password Salah!'); window.location='index.php';</script>";
}
    } else {
        echo "<script>alert('Username [$username] Tidak Ditemukan!'); window.location='index.php';</script>";
    }
}
?>