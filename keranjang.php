<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Logika Checkout
if (isset($_POST['checkout'])) {
    $invoice = "ELZ-" . strtoupper(substr(uniqid(), 7));
    $total = $_POST['total_price'];
    $penerima = mysqli_real_escape_string($conn, $_POST['nama_penerima']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);
    $metode = $_POST['metode_bayar'];
    
    $items_array = [];
    $wa_items = "";
    $res = mysqli_query($conn, "SELECT cart.*, products.name FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = '$user_id'");
    
    while($item = mysqli_fetch_assoc($res)) {
        $wa_items .= "- " . $item['name'] . " (" . $item['qty'] . "x)%0A";
        $items_array[] = $item['name'] . " (" . $item['qty'] . "x)";
    }
    $items_string = implode(", ", $items_array);

    if (count($items_array) > 0) {
        $detail_simpan = "Penerima: $penerima | Alamat: $alamat | Metode: $metode | Produk: $items_string";
        mysqli_query($conn, "INSERT INTO orders (user_id, invoice_no, items_detail, total_price, payment_status, shipping_status) 
                            VALUES ('$user_id', '$invoice', '$detail_simpan', '$total', 'Belum Bayar', 'Proses')");
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

        // Redirect ke WA dengan URL Encode Manual untuk keandalan tinggi
        $wa_num = "6282120938936";
        $text = "*PESANAN BARU - ELZIRA BEAUTY*%0A%0A"
              . "Invoice: *$invoice*%0A"
              . "Penerima: $penerima%0A"
              . "Alamat: $alamat%0A%0A"
              . "Pesanan:%0A$wa_items%0A"
              . "Metode: $metode%0A"
              . "Total: *Rp " . number_format($total) . "*";
        
        header("Location: https://api.whatsapp.com/send?phone=$wa_num&text=$text");
        exit();
    }
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Elzira Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffafb; }
        .font-brand { font-family: 'Playfair Display', serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .nav-link { position: relative; transition: all 0.3s; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background: #ec4899; transition: width 0.3s; }
        .nav-link:hover::after { width: 100%; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #fdf2f8; }
        ::-webkit-scrollbar-thumb { background: #f9a8d4; border-radius: 10px; }
    </style>
</head>
<body>

    <nav class="glass sticky top-0 z-50 border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <span class="text-3xl font-brand font-bold text-pink-600 italic">Elzira Beauty</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-8 text-xs font-bold uppercase tracking-widest text-gray-600">
                    <a href="dashboard.php" class="nav-link">Home</a>
                    <a href="keranjang.php" class="nav-link text-pink-600">Keranjang</a>
                    <a href="pesanan.php" class="nav-link">Pesanan</a>
                    <div class="flex items-center gap-3 ml-4 bg-pink-50 px-4 py-2 rounded-full border border-pink-100">
                        <span class="text-pink-600 font-bold">Hi, <?= htmlspecialchars($username) ?></span>
                        <a href="profil.php" class="w-8 h-8 bg-pink-500 rounded-full flex items-center justify-center text-white text-xs shadow-md">👤</a>
                    </div>
                    <a href="logout.php" class="text-red-400 hover:text-red-600 transition">Logout</a>
                </div>

                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-pink-600 focus:outline-none p-2 bg-pink-50 rounded-xl transition active:scale-90">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-md border-t border-pink-50 shadow-xl">
            <div class="px-6 py-8 space-y-4">
                <a href="dashboard.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Home Dashboard</a>
                <a href="keranjang.php" class="block px-6 py-4 text-sm font-bold text-pink-600 bg-pink-50 rounded-2xl">Keranjang Belanja</a>
                <a href="pesanan.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Pesanan Saya</a>
                <a href="profil.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Profil</a>
                <hr class="border-pink-100 my-4">
                <a href="logout.php" class="block px-6 py-4 text-sm font-bold text-red-500 bg-red-50 rounded-2xl text-center">Logout Keluar</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 md:py-12">
        <form method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white p-6 md:p-10 rounded-[2.5rem] shadow-sm border border-pink-50">
                    <h3 class="text-xl font-brand font-bold text-gray-800 italic mb-6">Detail Pengiriman</h3>
                    <div class="space-y-4">
                        <div class="group">
                            <label class="text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1 block">Nama Penerima</label>
                            <input type="text" name="nama_penerima" required class="w-full p-4 bg-gray-50 rounded-2xl border-2 border-transparent focus:border-pink-200 focus:bg-white outline-none transition text-sm">
                        </div>
                        <div class="group">
                            <label class="text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1 block">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" required rows="3" class="w-full p-4 bg-gray-50 rounded-2xl border-2 border-transparent focus:border-pink-200 focus:bg-white outline-none transition text-sm"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 md:p-10 rounded-[2.5rem] shadow-sm border border-pink-50">
                    <h3 class="text-xl font-brand font-bold text-gray-800 italic mb-6">Review Item</h3>
                    <?php
                    $total_all = 0;
                    $res = mysqli_query($conn, "SELECT cart.*, products.name, products.price, products.image FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = '$user_id'");
                    while($c = mysqli_fetch_assoc($res)): 
                        $total_all += ($c['price'] * $c['qty']);
                    ?>
                    <div class="flex items-center gap-4 mb-4 pb-4 border-b border-pink-50">
                        <img src="uploads/<?= $c['image'] ?>" class="w-14 h-14 rounded-xl object-cover">
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-gray-700"><?= $c['name'] ?></h4>
                            <p class="text-[10px] text-pink-500 font-bold uppercase">Qty: <?= $c['qty'] ?></p>
                        </div>
                        <p class="text-sm font-bold text-gray-800">Rp <?= number_format($c['price'] * $c['qty']) ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-gray-900 text-white p-8 md:p-10 rounded-[3rem] shadow-2xl sticky top-28">
                    <h3 class="text-xl font-brand font-bold mb-8 italic">Metode Pembayaran</h3>
                    <div class="space-y-3 mb-10">
                        <label class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl cursor-pointer hover:bg-white/10 transition">
                            <input type="radio" name="metode_bayar" value="Transfer Bank" required class="accent-pink-500 w-4 h-4">
                            <span class="text-sm font-medium">Transfer Bank (BCA/Mandiri)</span>
                        </label>
                        <label class="flex items-center gap-4 p-4 bg-white/5 border border-white/10 rounded-2xl cursor-pointer hover:bg-white/10 transition">
                            <input type="radio" name="metode_bayar" value="E-Wallet" class="accent-pink-500 w-4 h-4">
                            <span class="text-sm font-medium">E-Wallet (Dana/OVO/GoPay)</span>
                        </label>
                    </div>
                    <div class="flex justify-between items-end mb-8">
                        <span class="text-xs uppercase tracking-widest opacity-60">Total Pembayaran</span>
                        <span class="text-3xl font-bold text-pink-400">Rp <?= number_format($total_all) ?></span>
                    </div>
                    <input type="hidden" name="total_price" value="<?= $total_all ?>">
                    <button type="submit" name="checkout" class="w-full bg-pink-500 hover:bg-white hover:text-pink-600 text-white py-5 rounded-2xl font-bold uppercase text-xs tracking-widest transition-all shadow-xl shadow-pink-500/20 active:scale-95">
                        Konfirmasi & Pesan via WA
                    </button>
                </div>
            </div>
        </form>
    </main>
    <script>
        // --- 1. MOBILE MENU TOGGLE LOGIC ---
        const menuBtn = document.getElementById('mobile-menu-button');
        const menuOverlay = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        menuBtn.addEventListener('click', () => {
            menuOverlay.classList.toggle('hidden');
            
            // Perubahan Ikon Burger ke X
            if (menuOverlay.classList.contains('hidden')) {
                menuIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            } else {
                menuIcon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            }
        });
    </script>
</body>
</html>
