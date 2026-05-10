<?php
require 'db_connect.php';

$stmt = $pdo->query("SELECT products.*, categories.category_name 
                     FROM products 
                     JOIN categories ON products.category_id = categories.category_id");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Zelle’s Zephyr Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#f8f0e3] p-10 font-sans">
    <h1 class="brand-font text-5xl text-[#5d4037] mb-6 italic">Zelle’s Zephyr Cosmetics Inventory</h1>
    
    <table class="min-w-full bg-[#fffcf9] border border-[#f3e9dc] shadow-sm rounded-[2rem] overflow-hidden">
        <thead class="bg-[#f4e7e7]">
            <tr>
                <th class="p-4 text-left text-[#5d4037] uppercase text-xs tracking-widest">Category</th>
                <th class="p-4 text-left text-[#5d4037] uppercase text-xs tracking-widest">Product Name</th>
                <th class="p-4 text-left text-[#5d4037] uppercase text-xs tracking-widest">Price</th>
                <th class="p-4 text-left text-[#5d4037] uppercase text-xs tracking-widest">Stock</th>
                <th class="p-4 text-left text-[#5d4037] uppercase text-xs tracking-widest">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $row): ?>
            <tr class="border-b border-[#f3e9dc] hover:bg-[#fdf8f5] transition">
                <td class="p-4 text-[#8d775f]"><?= htmlspecialchars($row['category_name']) ?></td>
                <td class="p-4 font-bold text-[#5d4037]"><?= htmlspecialchars($row['product_name']) ?></td>
                <td class="p-4 text-[#8d775f]">₱<?= number_format($row['price'], 2) ?></td>
                <td class="p-4 text-[#8d775f]"><?= $row['stock_quantity'] ?></td>
                <td class="p-4">
                    <a href="updating.php?id=<?= $row['product_id'] ?>" class="text-[#b08968] font-bold hover:underline">Edit</a> | 
                    <a href="javascript:void(0)" 
                       onclick="showDeleteModal(<?= $row['product_id'] ?>, '<?= addslashes(htmlspecialchars($row['product_name'])) ?>')" 
                       class="text-rose-400 font-bold hover:underline">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <br>
    <a href="insertion.php" class="inline-block bg-[#8d775f] text-white px-8 py-3 rounded-2xl font-bold shadow-lg hover:bg-[#5d4037] transition">
        + Add New Product
    </a>

    <div id="deleteModal" class="fixed inset-0 bg-[#5d4037]/40 backdrop-blur-sm hidden flex items-center justify-center z-50">
        <div class="bg-[#fffcf9] p-12 rounded-[3rem] shadow-2xl border border-[#f3e9dc] w-[500px] text-center">
            
            <h2 class="brand-font text-4xl text-[#5d4037] mb-2 italic">Zelle’s Zephyr</h2>
            <p class="text-sm uppercase tracking-[0.2em] text-[#b08968] mb-6 font-bold">Confirm Deletion</p>
            
            <p class="text-[#8d775f] mb-8 leading-relaxed">
                Are you sure you want to remove<br>
                <span id="displayProductName" class="text-[#5d4037] font-bold text-xl italic underline decoration-rose-200"></span>?
            </p>
            
            <form action="deletion.php" method="GET">
                <input type="hidden" name="id" id="deleteProductId">
                
                <div class="text-left mb-8">
                    <label class="text-xs uppercase ml-4 text-[#8d775f] font-bold tracking-wider">Reason for Removing Item</label>
                    <textarea name="reason" placeholder="Why are you deleting this? (e.g. Out of stock, Discontinued)" 
                        class="w-full mt-2 p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition resize-none text-sm" rows="3" required></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="button" onclick="closeDeleteModal()" 
                        class="w-1/2 py-4 rounded-2xl border-2 border-[#eee2d5] text-[#8d775f] font-bold hover:bg-[#fdf8f5] transition">
                        Keep Item
                    </button>
                    <button type="submit" 
                        class="w-1/2 py-4 rounded-2xl bg-[#8d775f] text-white font-bold hover:bg-[#5d4037] transition shadow-lg">
                        Remove
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    
    function showDeleteModal(id, name) {
        document.getElementById('deleteProductId').value = id;
        document.getElementById('displayProductName').innerText = name;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
    </script>
</body>
</html>