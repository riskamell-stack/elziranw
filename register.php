<?php
include 'config.php';

$message = "";

// PROSES BACKEND REGISTER
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $message = "<div class='bg-red-100 text-red-600 p-3 rounded-xl mb-4 text-xs font-bold'>Email sudah terdaftar!</div>";
    } else {
        $query = "INSERT INTO users (username, email, phone, address, password) 
                  VALUES ('$username', '$email', '$phone', '$address', '$password')";
        if (mysqli_query($conn, $query)) {
            header("Location: login.php?status=sukses_reg");
            exit();
        } else {
            $message = "<div class='bg-red-100 text-red-600 p-3 rounded-xl mb-4 text-xs font-bold'>Gagal mendaftar!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Elzira Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
</head>
<body class="bg-pink-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-sm w-full max-w-md rounded-[2.5rem] shadow-2xl p-8 border border-white">
        <div class="text-center mb-6">
            <h1 class="text-4xl font-serif text-pink-600 font-bold italic mb-1">Elzira Beauty</h1>
            <p class="text-gray-400 text-[10px] uppercase tracking-widest font-bold">Create Your Account</p>
        </div>

        <?= $message; ?>

        <form action="" method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username" required class="w-full px-5 py-3 bg-pink-50 rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm">
            <input type="email" name="email" placeholder="Email Address" required class="w-full px-5 py-3 bg-pink-50 rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm">
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="phone" placeholder="Phone Number" required class="w-full px-5 py-3 bg-pink-50 rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm">
                <input type="password" name="password" placeholder="Password" required class="w-full px-5 py-3 bg-pink-50 rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm">
            </div>
            <textarea name="address" placeholder="Full Address" required class="w-full px-5 py-3 bg-pink-50 rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm" rows="2"></textarea>
            
            <button type="submit" name="register" class="w-full bg-pink-500 hover:bg-pink-600 text-white font-bold py-4 rounded-2xl shadow-lg transition transform hover:scale-[1.01] uppercase text-xs tracking-widest">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center mt-6 text-gray-500 text-xs">Sudah punya akun? <a href="login.php" class="text-pink-600 font-bold">Log In</a></p>
        <p class="text-center mt-6 text-gray-500 text-xs">Kunjungi website <a href="index.html" class="text-pink-600 font-bold">Elzira Beauty</a></p>
    </div>
</body>
</html>
