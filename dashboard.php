<?php
include 'config.php';

// Proteksi Halaman: Jika belum login, lempar ke login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Elzira Beauty AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffafb; scroll-behavior: smooth; }
        .font-brand { font-family: 'Playfair Display', serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        
        /* Animasi Garis Scanner */
        .scanner-line {
            height: 3px;
            background: linear-gradient(to right, transparent, #ec4899, transparent);
            width: 100%;
            position: absolute;
            top: 0;
            z-index: 20;
            animation: scan 3s infinite linear;
        }
        @keyframes scan { 0% { top: 0%; } 100% { top: 100%; } }
        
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
                    <a href="dashboard.php" class="nav-link text-pink-600">Home</a>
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
                <a href="dashboard.php" class="block px-6 py-4 text-sm font-bold text-pink-600 bg-pink-50 rounded-2xl">Home Dashboard</a>
                <a href="keranjang.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Keranjang Belanja</a>
                <a href="pesanan.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Pesanan Saya</a>
                <a href="profil.php" class="block px-6 py-4 text-sm font-bold text-gray-600 hover:bg-pink-50 rounded-2xl">Profil & Pengaturan</a>
                <hr class="border-pink-100 my-4">
                <a href="logout.php" class="block px-6 py-4 text-sm font-bold text-red-500 bg-red-50 rounded-2xl text-center">Logout Keluar</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <div class="mb-12 bg-gradient-to-br from-pink-500 via-pink-400 to-rose-400 rounded-[3rem] p-8 md:p-16 text-white relative overflow-hidden shadow-2xl shadow-pink-200">
            <div class="relative z-10 max-w-xl">
                <div class="inline-block bg-white/20 px-4 py-1 rounded-full text-[10px] font-bold tracking-[0.2em] mb-4 border border-white/30 uppercase">Member Elzira Exclusive</div>
                <h2 class="text-4xl md:text-5xl font-brand mb-6 italic leading-tight">Halo, <?= htmlspecialchars($username) ?>!<br>Waktunya Tampil Mempesona.</h2>
                <p class="text-pink-50 opacity-90 mb-8 text-sm md:text-base leading-relaxed">Gunakan fitur Smart AI Skin Analyzer kami untuk mendeteksi kondisi kulitmu dan dapatkan rekomendasi produk yang paling cocok secara instan.</p>
                <a href="#skin-analyzer" class="inline-block bg-white text-pink-600 px-10 py-4 rounded-2xl font-bold uppercase text-xs tracking-widest shadow-lg hover:shadow-white/20 transition-all transform hover:-translate-y-1">Coba AI Scan Sekarang</a>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 text-[18rem] font-brand italic -mb-24 -mr-16 select-none pointer-events-none">Beauty</div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <div id="skin-analyzer" class="lg:col-span-5 scroll-mt-24">
                <div class="bg-white rounded-[3.5rem] p-8 md:p-10 shadow-sm border border-pink-50 relative">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-brand font-bold text-gray-800 italic">Smart AI Analyzer</h3>
                        <span class="w-3 h-3 bg-green-400 rounded-full animate-ping"></span>
                    </div>
                    
                    <div class="relative aspect-square bg-gray-900 rounded-[3rem] overflow-hidden border-8 border-pink-50 shadow-2xl group">
                        <video id="webcam" autoplay playsinline class="w-full h-full object-cover hidden mirror"></video>
                        
                        <div id="scanner-visual" class="hidden absolute inset-0 z-20 pointer-events-none">
                            <div class="scanner-line"></div>
                            <div class="absolute inset-0 bg-pink-500/10"></div>
                        </div>

                        <div id="camera-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-center p-8 bg-gray-50">
                            <div class="w-24 h-24 bg-pink-100 rounded-full flex items-center justify-center text-5xl mb-6 shadow-inner">📸</div>
                            <h4 class="font-bold text-gray-700 mb-2 uppercase tracking-widest text-xs">Akses Kamera</h4>
                            <p class="text-gray-400 text-xs leading-relaxed">Ketuk tombol di bawah untuk memberikan izin akses kamera ke browser Anda.</p>
                        </div>
                    </div>

                    <div class="mt-8 space-y-4">
                        <button id="btn-init" onclick="initCamera()" class="w-full bg-pink-500 hover:bg-pink-600 text-white py-5 rounded-2xl font-bold transition shadow-xl shadow-pink-100 uppercase text-xs tracking-widest active:scale-95">Aktifkan Kamera</button>
                        <button id="btn-scan" onclick="startScan()" class="hidden w-full bg-gray-900 hover:bg-black text-white py-5 rounded-2xl font-bold transition shadow-xl uppercase text-xs tracking-widest active:scale-95">Mulai Pindai Wajah</button>
                    </div>

                    <div id="result-box" class="hidden mt-8 p-6 bg-pink-50 rounded-[2rem] border border-pink-100 animate-pulse transition-all">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-pink-500">✨</span>
                            <p class="text-[10px] font-bold text-pink-500 uppercase tracking-[0.2em]">Hasil Diagnosa AI</p>
                        </div>
                        <h4 id="res-type" class="text-xl font-bold text-gray-800">...</h4>
                        <p id="res-desc" class="text-xs text-gray-500 mt-2 leading-relaxed"></p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex justify-between items-center mb-10 px-2">
                    <div>
                        <h3 class="text-3xl font-brand font-bold text-gray-800 italic">Best Seller</h3>
                        <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest">Pilihan Terbaik Elzira</p>
                    </div>
                    <a href="produk.php" class="bg-white px-6 py-3 rounded-full text-[10px] font-bold text-pink-500 border border-pink-100 shadow-sm hover:bg-pink-50 transition uppercase tracking-widest">Lihat Semua</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
    <?php 
    $products = mysqli_query($conn, "SELECT * FROM products LIMIT 4");
    while($p = mysqli_fetch_assoc($products)): ?>
    <div class="bg-white p-6 rounded-[3rem] shadow-sm hover:shadow-2xl hover:shadow-pink-100 transition-all duration-500 border border-pink-50 group flex flex-col">
        <div class="h-60 bg-pink-50 rounded-[2.5rem] mb-6 relative overflow-hidden">
            <img src="uploads/<?= $p['image'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute top-4 right-4 bg-white/80 backdrop-blur px-3 py-1 rounded-full text-[8px] font-bold text-pink-500 uppercase shadow-sm">Hot Item</div>
        </div>
        <div class="flex-1 px-2">
            <h4 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-pink-600 transition"><?= htmlspecialchars($p['name']) ?></h4>
            <p class="text-xs text-gray-400 mb-4 font-medium italic"><?= htmlspecialchars($p['category']) ?></p>
            
            <div class="flex items-center justify-between mt-auto">
                <p class="text-pink-500 font-bold text-lg">Rp <?= number_format($p['price'], 0, ',', '.') ?></p>
                
                <form action="proses_keranjang.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" name="add_to_cart" class="w-12 h-12 bg-gray-900 text-white rounded-2xl flex items-center justify-center hover:bg-pink-500 transition shadow-lg active:scale-90">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

            </div>
        </div>
    </main>

    <footer class="mt-24 py-16 bg-white border-t border-pink-50 text-center">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-brand font-bold text-pink-600 italic mb-4">Elzira</h2>
            <p class="text-gray-400 text-[10px] uppercase tracking-[0.4em] mb-10">Beauty Make Up Technology</p>
            <div class="flex justify-center space-x-8 text-gray-400 text-[10px] font-bold mb-10">
                <a href="#" class="hover:text-pink-500 transition">Instagram</a>
                <a href="#" class="hover:text-pink-500 transition">TikTok</a>
                <a href="#" class="hover:text-pink-500 transition">Twitter</a>
            </div>
            <p class="text-gray-300 text-[9px] uppercase tracking-widest">&copy; 2026 Elzira Beauty Project. All Rights Reserved.</p>
        </div>
    </footer>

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

        // --- 2. CAMERA & AI LOGIC ---
        const video = document.getElementById('webcam');
        const placeholder = document.getElementById('camera-placeholder');
        const scannerVisual = document.getElementById('scanner-visual');
        const btnInit = document.getElementById('btn-init');
        const btnScan = document.getElementById('btn-scan');
        const resultBox = document.getElementById('result-box');

        async function initCamera() {
            try {
                // Meminta izin kamera
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: 'user' }, 
                    audio: false 
                });
                
                video.srcObject = stream;
                video.onloadedmetadata = () => {
                    video.play();
                    video.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    btnInit.classList.add('hidden');
                    btnScan.classList.remove('hidden');
                };
            } catch (err) {
                console.error("Camera Error:", err);
                alert("Gagal mengakses kamera. Harap izinkan akses kamera pada browser Anda (klik ikon gembok di bar alamat).");
            }
        }

        function startScan() {
            btnScan.innerText = "MENGANALISIS...";
            btnScan.disabled = true;
            scannerVisual.classList.remove('hidden');
            resultBox.classList.add('hidden');

            // Simulasi proses berpikir AI selama 3.5 detik
            setTimeout(() => {
                scannerVisual.classList.add('hidden');
                btnScan.innerText = "PINDAI ULANG";
                btnScan.disabled = false;
                btnScan.classList.replace('bg-gray-900', 'bg-green-600');
                
                // Show Result Data
                resultBox.classList.remove('hidden');
                document.getElementById('res-type').innerText = "Kombinasi Berminyak";
                document.getElementById('res-desc').innerText = "AI mendeteksi produksi sebum berlebih di area hidung & dahi. Kami merekomendasikan produk dengan hasil akhir Matte agar riasanmu tahan lama seharian.";
                resultBox.classList.remove('animate-pulse');
                
                // Auto Scroll ke hasil
                resultBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 3500);
        }
    </script>
</body>
</html>
