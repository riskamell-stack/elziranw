<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// --- LOGIKA BATALKAN PESANAN ---
if (isset($_GET['cancel'])) {
    $order_id = $_GET['cancel'];
    // Ambil status pesanan dulu untuk validasi
    $check = mysqli_query($conn, "SELECT payment_status FROM orders WHERE id = '$order_id' AND user_id = '$user_id'");
    $data = mysqli_fetch_assoc($check);

    if ($data && $data['payment_status'] == 'Belum Bayar') {
        mysqli_query($conn, "DELETE FROM orders WHERE id = '$order_id'");
        echo "<script>alert('Pesanan berhasil dibatalkan.'); window.location.href='pesanan.php';</script>";
    } else {
        echo "<script>alert('Pesanan tidak dapat dibatalkan karena sudah diproses/dibayar.'); window.location.href='pesanan.php';</script>";
    }
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | Elzira Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffafb; }
        .font-brand { font-family: 'Playfair Display', serif; }
        .card-shadow { box-shadow: 0 10px 30px -15px rgba(244, 114, 182, 0.1); }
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
                    <a href="keranjang.php" class="nav-link">Keranjang</a>
                    <a href="pesanan.php" class="nav-link text-pink-600">Pesanan</a>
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
                <a href="keranjang.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Keranjang Belanja</a>
                <a href="pesanan.php" class="block px-6 py-4 text-sm font-bold text-pink-600 bg-pink-50 rounded-2xl">Pesanan Saya</a>
                <a href="profil.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Profil</a>
                <hr class="border-pink-100 my-4">
                <a href="logout.php" class="block px-6 py-4 text-sm font-bold text-red-500 bg-red-50 rounded-2xl text-center">Logout Keluar</a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <div class="mb-10">
            <h2 class="text-3xl font-brand font-bold text-gray-800 italic">My Orders</h2>
            <p class="text-[10px] font-bold text-pink-400 uppercase tracking-[0.3em]">Track or manage your orders</p>
        </div>

        <div class="space-y-8">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY id DESC");
            if(mysqli_num_rows($res) > 0):
                while($row = mysqli_fetch_assoc($res)):
                    // Memecah detail
                    $details = explode(" | ", $row['items_detail']);
            ?>
            <div class="bg-white rounded-[2.5rem] border border-pink-50 card-shadow overflow-hidden">
                <div class="bg-gray-50 px-8 py-4 flex justify-between items-center border-b border-pink-50">
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Invoice: <span class="text-gray-800">#<?= $row['invoice_no'] ?></span></span>
                    <div class="flex items-center gap-3">
                        <?php if($row['payment_status'] == 'Belum Bayar'): ?>
                            <a href="?cancel=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')" class="text-[9px] font-bold text-red-400 hover:text-red-600 uppercase tracking-tighter bg-red-50 px-3 py-1 rounded-lg transition">Batalkan</a>
                        <?php endif; ?>
                        <span class="text-[10px] font-bold px-4 py-1 rounded-full <?= $row['payment_status'] == 'Sudah Bayar' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-500' ?>">
                            <?= $row['payment_status'] ?>
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <span class="text-lg">👤</span>
                                <div>
                                    <p class="text-[9px] font-bold text-pink-400 uppercase tracking-widest">Penerima</p>
                                    <p class="text-sm font-semibold text-gray-700"><?= isset($details[0]) ? str_replace("Penerima: ", "", $details[0]) : '-' ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="text-lg">📍</span>
                                <div>
                                    <p class="text-[9px] font-bold text-pink-400 uppercase tracking-widest">Alamat Tujuan</p>
                                    <p class="text-[11px] leading-relaxed text-gray-500"><?= isset($details[1]) ? str_replace("Alamat: ", "", $details[1]) : '-' ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col justify-between border-t md:border-t-0 md:border-l border-pink-50 pt-6 md:pt-0 md:pl-8">
                            <div>
                                <p class="text-[9px] font-bold text-pink-400 uppercase tracking-widest mb-3">Produk Dipesan</p>
                                <div class="space-y-2">
                                    <?php 
                                    if(isset($details[3])):
                                        $produk_list = str_replace("Produk: ", "", $details[3]);
                                        $items = explode(", ", $produk_list);
                                        foreach($items as $item):
                                    ?>
                                    <div class="flex items-center gap-3 bg-pink-50/30 p-2 rounded-xl">
                                        <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center text-[10px]">✨</div>
                                        <span class="text-[11px] font-medium text-gray-700"><?= $item ?></span>
                                    </div>
                                    <?php endforeach; endif; ?>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-between items-end">
                                <div>
                                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Total Bayar</p>
                                    <p class="text-xl font-bold text-pink-600">Rp <?= number_format($row['total_price']) ?></p>
                                </div>
                                <div class="text-center px-6 py-2 bg-blue-50 rounded-2xl">
                                    <p class="text-[8px] font-bold text-blue-400 uppercase tracking-widest mb-1">Status</p>
                                    <p class="text-[10px] font-bold text-blue-700 uppercase"><?= $row['shipping_status'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-pink-100">
                <p class="text-gray-400 italic font-brand text-xl">Belum ada history pesanan.</p>
                <a href="dashboard.php" class="inline-block mt-4 text-pink-500 font-bold text-[10px] uppercase underline">Mulai Belanja</a>
            </div>
            <?php endif; ?>
        </div>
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
