<?php
// 1. Memulai sesi untuk mengakses data sesi yang ada
session_start();

// 2. Menghapus semua variabel sesi
$_SESSION = array();

// 3. Jika ingin benar-benar menghancurkan sesi, hapus juga cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan sesi di server
session_destroy();

// 5. Alihkan pengguna kembali ke halaman login atau index dengan pesan sukses
header("location: login.php?pesan=logout");
exit;
?>
