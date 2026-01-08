<?php
include 'config.php';

// Proteksi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

// FUNGSI UPLOAD
function uploadGambar() {
    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];

    if ($error === 4) return "default.jpg"; 

    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensi = explode('.', $namaFile);
    $ekstensi = strtolower(end($ekstensi));

    if (!in_array($ekstensi, $ekstensiValid)) return "default.jpg";

    $namaBaru = uniqid() . '.' . $ekstensi;
    if (!is_dir('uploads')) mkdir('uploads');
    move_uploaded_file($tmpName, 'uploads/' . $namaBaru);
    return $namaBaru;
}

// LOGIKA CRUD
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image = uploadGambar();
    mysqli_query($conn, "INSERT INTO products (name, price, category, image) VALUES ('$name', '$price', '$category', '$image')");
    header("Location: admin.php");
}

if (isset($_POST['edit_product'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $category = $_POST['category'];
    $gambarLama = $_POST['gambarLama'];
    $image = ($_FILES['gambar']['error'] === 4) ? $gambarLama : uploadGambar();
    mysqli_query($conn, "UPDATE products SET name='$name', price='$price', category='$category', image='$image' WHERE id=$id");
    header("Location: admin.php");
}

if (isset($_GET['confirm_delete'])) {
    $id = $_GET['confirm_delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: admin.php");
}

$edit_data = null;
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Produk | Elzira</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffafb; }
        .font-brand { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>
<header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span class="text-2xl font-brand font-bold text-pink-600 italic">Elzira Admin</span>
                <span class="hidden md:inline text-[10px] font-bold bg-pink-100 text-pink-600 px-3 py-1 rounded-full uppercase tracking-widest">Products Management</span>
            </div>
            <div class="flex gap-6 text-[11px] font-bold uppercase tracking-widest">
                <a href="admin_orders.php" class="text-gray-400 hover:text-pink-600">Kelola Pesanan</a>
                <a href="logout.php" class="text-red-500">Logout</a>
            </div>
        </div>
    </header>
    
    <main class="max-w-6xl mx-auto p-4 md:p-10">
        <header class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h2 class="text-2xl md:text-3xl font-brand font-bold text-gray-800 italic">Inventory</h2>
                <p class="text-[9px] font-bold text-pink-400 uppercase tracking-widest">Product Catalog</p>
            </div>
            <input type="text" id="src" onkeyup="filter()" placeholder="Search product..." class="w-full md:w-64 px-4 py-3 bg-white rounded-2xl border border-pink-50 shadow-sm text-xs outline-none">
        </header>
        <button onclick="openModal('modalTambah')" class="bg-pink-500 text-white px-4 py-2 rounded-xl text-[9px] font-bold uppercase tracking-widest">➕ Tambah Produk</button>
        <div class="bg-white rounded-[2rem] shadow-sm border border-pink-50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="table">
                    <thead class="bg-pink-50 text-pink-400 text-[10px] font-bold uppercase tracking-widest">
                        <tr>
                            <th class="p-5 text-left">Product</th>
                            <th class="p-5 text-left hidden md:table-cell">Category</th>
                            <th class="p-5 text-left">Price</th>
                            <th class="p-5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        <?php 
                        $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($res)): ?>
                        <tr class="row-item hover:bg-pink-50/10 transition">
                            <td class="p-5 flex items-center gap-3">
                                <img src="uploads/<?= $row['image'] ?>" class="w-10 h-10 md:w-12 md:h-12 rounded-xl object-cover shadow-sm">
                                <span class="font-bold text-gray-700 text-xs md:text-sm name-tag"><?= $row['name'] ?></span>
                            </td>
                            <td class="p-5 text-[10px] text-gray-400 uppercase hidden md:table-cell"><?= $row['category'] ?></td>
                            <td class="p-5 font-bold text-pink-500 text-xs md:text-sm">Rp<?= number_format($row['price']) ?></td>
                            <td class="p-5 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="?edit_id=<?= $row['id'] ?>" class="p-2 bg-blue-50 text-blue-500 rounded-lg text-xs transition">✏️</a>
                                    <button onclick="askDelete(<?= $row['id'] ?>, '<?= $row['name'] ?>')" class="p-2 bg-red-50 text-red-500 rounded-lg text-xs transition">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modalTambah" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white p-8 rounded-[2.5rem] w-full max-w-md shadow-2xl animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-brand font-bold mb-6 italic">Add New Product</h3>
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="text" name="name" placeholder="Product Name" class="w-full p-4 bg-pink-50/30 rounded-2xl outline-none text-sm" required>
                <input type="number" name="price" placeholder="Price (IDR)" class="w-full p-4 bg-pink-50/30 rounded-2xl outline-none text-sm" required>
                <select name="category" class="w-full p-4 bg-pink-50/30 rounded-2xl outline-none text-sm font-bold text-gray-400">
                    <option>Lipstick</option><option>Serum</option><option>Moisturizer</option>
                </select>
                <div class="border-2 border-dashed border-pink-100 p-4 rounded-2xl text-center">
                    <input type="file" name="gambar" class="text-[10px]">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modalTambah')" class="flex-1 py-3 bg-gray-100 rounded-xl font-bold text-[10px] uppercase">Cancel</button>
                    <button type="submit" name="add_product" class="flex-1 py-3 bg-pink-500 text-white rounded-xl font-bold text-[10px] uppercase">Save</button>
                </div>
            </form>
        </div>
    </div>

    <?php if($edit_data): ?>
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white p-8 rounded-[2.5rem] w-full max-w-md shadow-2xl">
            <h3 class="text-xl font-brand font-bold mb-6 italic text-blue-600">Update Product</h3>
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <input type="hidden" name="gambarLama" value="<?= $edit_data['image'] ?>">
                <input type="text" name="name" value="<?= $edit_data['name'] ?>" class="w-full p-4 bg-blue-50/30 rounded-2xl outline-none text-sm" required>
                <input type="number" name="price" value="<?= $edit_data['price'] ?>" class="w-full p-4 bg-blue-50/30 rounded-2xl outline-none text-sm" required>
                <input type="file" name="gambar" class="text-[10px]">
                <div class="flex gap-3 pt-4">
                    <a href="admin.php" class="flex-1 py-3 bg-gray-100 text-center rounded-xl font-bold text-[10px] uppercase">Cancel</a>
                    <button type="submit" name="edit_product" class="flex-1 py-3 bg-blue-500 text-white rounded-xl font-bold text-[10px] uppercase">Update</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div id="modalHapus" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden flex items-center justify-center z-[60] p-4">
        <div class="bg-white p-8 rounded-[2rem] w-full max-w-xs text-center shadow-2xl">
            <div class="text-3xl mb-4">⚠️</div>
            <h3 class="text-lg font-bold mb-2">Delete Item?</h3>
            <p id="delName" class="text-[10px] text-gray-400 mb-6 font-bold uppercase"></p>
            <div class="flex gap-3">
                <button onclick="closeModal('modalHapus')" class="flex-1 py-3 bg-gray-100 rounded-xl text-[10px] font-bold uppercase">No</button>
                <a id="btnConfirmDel" href="#" class="flex-1 py-3 bg-red-500 text-white rounded-xl text-[10px] font-bold uppercase">Yes</a>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
        function askDelete(id, name) {
            document.getElementById('delName').innerText = name;
            document.getElementById('btnConfirmDel').href = "?confirm_delete=" + id;
            openModal('modalHapus');
        }
        function filter() {
            let val = document.getElementById('src').value.toLowerCase();
            document.querySelectorAll('.row-item').forEach(row => {
                let name = row.querySelector('.name-tag').innerText.toLowerCase();
                row.style.display = name.includes(val) ? "" : "none";
            });
        }
    </script>
</body>
</html>
