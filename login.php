<?php
include 'config.php';

$message = "";

// PROSES LOGIN
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi Password
        if (password_verify($password, $row['password'])) {
            
            // Simpan Data ke Session
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email']    = $row['email'];
            $_SESSION['role']     = $row['role']; // MENYIMPAN ROLE (admin/user)

            // REDIRECT BERDASARKAN ROLE
            if ($row['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();

        } else {
            $message = "<div class='bg-red-100 text-red-600 p-4 rounded-2xl mb-6 text-xs font-bold text-center'>Password salah!</div>";
        }
    } else {
        $message = "<div class='bg-red-100 text-red-600 p-4 rounded-2xl mb-6 text-xs font-bold text-center'>Email tidak terdaftar!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Elzira Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-brand { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-pink-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-[3rem] shadow-2xl p-10 border border-pink-50">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-brand text-pink-600 font-bold italic mb-2">Elzira Beauty</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.3em]">Portal Masuk</p>
        </div>

        <?= $message; ?>

        <form action="" method="POST" class="space-y-5">
            <div class="space-y-1">
                <input type="email" name="email" required 
                    class="w-full px-6 py-4 bg-pink-50 border-none rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm" 
                    placeholder="Email Anda">
            </div>
            <div class="space-y-1">
                <input type="password" name="password" required 
                    class="w-full px-6 py-4 bg-pink-50 border-none rounded-2xl focus:ring-2 focus:ring-pink-300 outline-none text-sm" 
                    placeholder="Password">
            </div>
            
            <button type="submit" name="login" 
                class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-2xl shadow-xl transition transform active:scale-95 uppercase text-xs tracking-widest">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-10 text-center">
            <p class="text-gray-400 text-xs mb-4">Belum punya akun?</p>
            <a href="register.php" class="inline-block w-full border-2 border-pink-500 text-pink-500 py-3 rounded-2xl text-xs font-bold hover:bg-pink-50 transition uppercase">Daftar Akun Baru</a>
        </div>
        <p class="text-center mt-6 text-gray-500 text-xs">Kunjungi website <a href="index.html" class="text-pink-600 font-bold">Elzira Beauty</a></p>
    </div>
</body>
</html>
