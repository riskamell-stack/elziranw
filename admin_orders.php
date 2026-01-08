<?php
include 'config.php';

// Proteksi Admin (Sederhana: Memastikan user yang login adalah admin)
// Anda bisa menyesuaikan logika ini jika memiliki kolom 'role' di tabel users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Logika Update Status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $p_status = $_POST['payment_status'];
    $s_status = $_POST['shipping_status'];
    
    mysqli_query($conn, "UPDATE orders SET payment_status = '$p_status', shipping_status = '$s_status' WHERE id = '$order_id'");
    echo "<script>alert('Status pesanan berhasil diperbarui!'); window.location.href='admin_orders.php';</script>";
}

// Logika Hapus Pesanan (Jika diperlukan oleh Admin)
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM orders WHERE id = '$del_id'");
    header("Location: admin_orders.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders | Elzira Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        .font-brand { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>

    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span class="text-2xl font-brand font-bold text-pink-600 italic">Elzira Admin</span>
                <span class="hidden md:inline text-[10px] font-bold bg-pink-100 text-pink-600 px-3 py-1 rounded-full uppercase tracking-widest">Orders Management</span>
            </div>
            <div class="flex gap-6 text-[11px] font-bold uppercase tracking-widest">
                <a href="admin.php" class="text-gray-400 hover:text-pink-600">Kelola Produk</a>
                <a href="logout.php" class="text-red-500">Logout</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="mb-10 flex flex-col md:flex-row justify-between items-end gap-4">
            <div>
                <h2 class="text-3xl font-brand font-bold text-gray-800 italic">Daftar Pesanan Masuk</h2>
                <p class="text-sm text-gray-500 mt-1">Pantau dan kelola pesanan pelanggan Elzira Beauty.</p>
            </div>
            <div class="bg-white px-6 py-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <span class="text-xl">💰</span>
                <div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase">Total Omzet</p>
                    <?php 
                    $total_omzet = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders WHERE payment_status = 'Sudah Bayar'");
                    $omzet = mysqli_fetch_assoc($total_omzet)['total'];
                    ?>
                    <p class="text-lg font-bold text-gray-800">Rp <?= number_format($omzet ?? 0) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">
                            <th class="px-8 py-5">Invoice & Customer</th>
                            <th class="px-8 py-5">Detail Pengiriman & Produk</th>
                            <th class="px-8 py-5 text-center">Status Transaksi</th>
                            <th class="px-8 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        <?php
                        $res = mysqli_query($conn, "SELECT orders.*, users.username FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.id DESC");
                        if(mysqli_num_rows($res) > 0):
                            while($row = mysqli_fetch_assoc($res)):
                                $details = explode(" | ", $row['items_detail']);
                        ?>
                        <tr class="hover:bg-pink-50/10 transition">
                            <td class="px-8 py-6">
                                <span class="font-bold text-pink-600">#<?= $row['invoice_no'] ?></span><br>
                                <span class="text-xs font-semibold text-gray-800"><?= $row['username'] ?></span>
                            </td>

                            <td class="px-8 py-6 min-w-[300px]">
                                <div class="space-y-1">
                                    <p class="text-[11px] font-bold text-gray-700 underline uppercase italic">
                                        <?= isset($details[0]) ? str_replace("Penerima: ", "", $details[0]) : '-' ?>
                                    </p>
                                    <p class="text-[10px] text-gray-500 leading-relaxed italic">
                                        <?= isset($details[1]) ? str_replace("Alamat: ", "", $details[1]) : '-' ?>
                                    </p>
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        <?php 
                                        if(isset($details[3])):
                                            $items = explode(", ", str_replace("Produk: ", "", $details[3]));
                                            foreach($items as $i):
                                        ?>
                                        <span class="text-[9px] bg-white border border-pink-100 text-pink-500 px-2 py-0.5 rounded-md font-medium"><?= $i ?></span>
                                        <?php endforeach; endif; ?>
                                    </div>
                                    <p class="text-[10px] text-gray-400 font-bold mt-2 italic"><?= isset($details[2]) ? $details[2] : '' ?></p>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                <form method="POST" class="flex flex-col gap-2 items-center">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <select name="payment_status" class="w-full text-[10px] font-bold p-2 rounded-xl bg-gray-50 border-none outline-none focus:ring-1 focus:ring-pink-400">
                                        <option <?= $row['payment_status'] == 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                                        <option <?= $row['payment_status'] == 'Sudah Bayar' ? 'selected' : '' ?>>Sudah Bayar</option>
                                    </select>
                                    <select name="shipping_status" class="w-full text-[10px] font-bold p-2 rounded-xl bg-gray-50 border-none outline-none focus:ring-1 focus:ring-pink-400">
                                        <option <?= $row['shipping_status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                                        <option <?= $row['shipping_status'] == 'Dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                        <option <?= $row['shipping_status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <p class="font-bold text-gray-800 text-base mb-2">Rp <?= number_format($row['total_price']) ?></p>
                                <div class="flex justify-end gap-2">
                                    <button type="submit" name="update_status" class="bg-gray-800 text-white text-[9px] font-bold uppercase tracking-widest px-4 py-2 rounded-lg hover:bg-pink-600 transition">Update</button>
                                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus permanen pesanan ini?')" class="bg-red-50 text-red-500 p-2 rounded-lg hover:bg-red-500 hover:text-white transition">🗑️</a>
                                </div>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center text-gray-400 italic">Belum ada pesanan yang masuk.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
