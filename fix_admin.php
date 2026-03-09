<?php
include 'config.php';

// Kita hapus dulu user admin yang lama agar tidak bentrok
mysqli_query($conn, "DELETE FROM users WHERE username='admin'");

// Kita buat password baru "admin123" yang di-hash dengan benar
$password_baru = password_hash('admin123', PASSWORD_DEFAULT);

// Masukkan ke database
$query = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('admin', '$password_baru', 'admin')");

if ($query) {
    echo "<h2>✅ Sukses! User Admin telah diperbarui.</h2>";
    echo "<p>Sekarang silakan login di halaman depan dengan:</p>";
    echo "<b>Username:</b> admin<br>";
    echo "<b>Password:</b> admin123<br><br>";
    echo "<a href='index.php'>Ke Halaman Login</a>";
} else {
    echo "Gagal memperbarui: " . mysqli_error($conn);
}
?>