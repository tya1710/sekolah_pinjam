<?php 
include 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Filter agar tidak kena hack (SQL Injection)
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);

$login = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);
    
    // Simpan data ke session
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role']; // admin atau peminjam
    
    header("location: dashboard.php");
} else {
    header("location: index.php?pesan=gagal");
}
?>