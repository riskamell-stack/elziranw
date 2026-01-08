<?php
include 'config.php';

// Proteksi Halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil data tambahan (opsional jika ada di tabel users)
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

// Hitung total pesanan user untuk statistik profil
$order_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE user_id = '$user_id'");
$order_count = mysqli_fetch_assoc($order_count_query)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Elzira Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffafb; }
        .font-brand { font-family: 'Playfair Display', serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .profile-gradient { background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); }
        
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
                <a href="keranjang.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Keranjang Belanja</a>
                <a href="pesanan.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Pesanan Saya</a>
                <a href="profil.php" class="block px-6 py-4 text-sm font-bold text-pink-600 bg-pink-50 rounded-2xl">Profil Saya</a>
                <hr class="border-pink-100 my-4">
                <a href="logout.php" class="block px-6 py-4 text-sm font-bold text-red-500 bg-red-50 rounded-2xl text-center">Logout Keluar</a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-12">
        
        <div class="relative mb-10 text-center">
            <div class="w-32 h-32 md:w-40 md:h-40 profile-gradient rounded-full mx-auto flex items-center justify-center text-5xl border-8 border-white shadow-xl relative z-10">
                👤
            </div>
            <div class="mt-6">
                <h2 class="text-3xl font-brand font-bold text-gray-800 italic"><?= htmlspecialchars($username) ?></h2>
                <p class="text-[10px] font-bold text-pink-400 uppercase tracking-[0.3em] mt-1">Exclusive Member</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50 transition hover:shadow-md">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 bg-pink-50 rounded-xl flex items-center justify-center text-pink-500">📧</div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Email Terdaftar</p>
                        <p class="text-sm font-bold text-gray-700"><?= isset($user_data['email']) ? $user_data['email'] : 'Email tidak diatur' ?></p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 bg-pink-50 rounded-xl flex items-center justify-center text-pink-500">📅</div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Bergabung Sejak</p>
                        <p class="text-sm font-bold text-gray-700">Januari 2026</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-pink-50 rounded-xl flex items-center justify-center text-pink-500">💎</div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Status Akun</p>
                        <p class="text-sm font-bold text-green-500">Aktif & Terverifikasi</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900 p-8 rounded-[3rem] shadow-2xl text-white flex flex-col justify-center text-center">
                <p class="text-[10px] font-bold text-pink-400 uppercase tracking-[0.4em] mb-4">Shopping Activity</p>
                <h3 class="text-5xl font-brand font-bold mb-2"><?= $order_count ?></h3>
                <p class="text-xs opacity-60 mb-8 font-light leading-relaxed">Total pesanan cantik yang telah Anda lakukan di Elzira Beauty.</p>
                <a href="pesanan.php" class="bg-white text-gray-900 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-pink-500 hover:text-white transition">Lihat Riwayat Belanja</a>
            </div>

        </div>

        <div class="mt-10 bg-white rounded-[3rem] border border-pink-50 overflow-hidden shadow-sm">
            <a href="keranjang.php" class="flex items-center justify-between p-6 hover:bg-pink-50/30 transition border-b border-pink-50">
                <div class="flex items-center gap-4">
                    <span class="text-xl">🛍️</span>
                    <span class="text-sm font-bold text-gray-700">Keranjang Belanja Saya</span>
                </div>
                <span class="text-gray-300">→</span>
            </a>
            <a href="dashboard.php#skin-analyzer" class="flex items-center justify-between p-6 hover:bg-pink-50/30 transition border-b border-pink-50">
                <div class="flex items-center gap-4">
                    <span class="text-xl">✨</span>
                    <span class="text-sm font-bold text-gray-700">AI Skin Analyzer</span>
                </div>
                <span class="text-gray-300">→</span>
            </a>
            <a href="logout.php" class="flex items-center justify-between p-6 hover:bg-red-50 transition">
                <div class="flex items-center gap-4">
                    <span class="text-xl">🚪</span>
                    <span class="text-sm font-bold text-red-500">Keluar dari Akun</span>
                </div>
                <span class="text-red-200">→</span>
            </a>
        </div>

        <footer class="mt-16 text-center">
            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-[0.5em]">&copy; 2026 Elzira Beauty Project</p>
        </footer>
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
