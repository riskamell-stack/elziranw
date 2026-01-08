<?php
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_to_cart'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];

    // 1. Cek apakah produk sudah ada di keranjang user ini
    $cek = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'");
    
    if (mysqli_num_rows($cek) > 0) {
        // Jika sudah ada, tambahkan jumlahnya (update)
        mysqli_query($conn, "UPDATE cart SET qty = qty + $qty WHERE user_id = '$user_id' AND product_id = '$product_id'");
    } else {
        // Jika belum ada, masukkan data baru (insert)
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, qty) VALUES ('$user_id', '$product_id', '$qty')");
    }

    // Alihkan otomatis ke halaman keranjang
    header("Location: keranjang.php");
    exit();
} else {
    // Jika diakses tanpa menekan tombol
    header("Location: dashboard.php");
    exit();
}
?>
