<?php
// 1. Mulai session untuk mengakses data yang ingin dihapus
session_start();

// 2. Hapus semua variabel session
$_SESSION = array();

// 3. Jika login menggunakan cookie session, hapus juga cookie-nya
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan session secara total
session_destroy();

// 5. Alihkan ke halaman login dengan pesan sukses (opsional)
header("Location: login.php?pesan=logout");
exit;
?>