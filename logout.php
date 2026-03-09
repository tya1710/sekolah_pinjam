<?php
// 1. Hubungkan dengan session yang sedang berjalan
session_start();

// 2. Hapus semua data session (role, username, id_user)
session_unset();

// 3. Hancurkan session dari sistem
session_destroy();

// 4. Arahkan kembali ke halaman login
header("location: index.php");
exit();
?>