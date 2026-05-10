<?php
require 'db_connect.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

$showModal = false; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE products SET product_name = ?, price = ?, stock_quantity = ? WHERE product_id = ?";
    $pdo->prepare($sql)->execute([$_POST['product_name'], $_POST['price'], $_POST['stock'], $id]);
    $showModal = true; // Set flag to true instead of using echo alert
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Updating - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen">
    
    <form method="POST" class="bg-[#fffcf9] p-12 rounded-[3rem] shadow-[0_20px_50px_rgba(141,119,95,0.15)] border border-[#f3e9dc] w-[500px] text-center">
        <h1 class="brand-font text-5xl text-[#5d4037] mb-3 italic">Zelle’s Zephyr</h1>
        <p class="text-sm uppercase tracking-[0.2em] text-[#b08968] mb-10 font-bold">Edit Collection Item</p>
        
        <div class="space-y-6 text-left">
            <div>
                <label class="text-xs uppercase ml-4 text-[#8d775f] font-bold tracking-wider">Product Name</label>
                <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" 
                    class="w-full mt-2 p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition shadow-sm" required>
            </div>
            
            <div class="flex gap-4">
                <div class="w-1/2">
                    <label class="text-xs uppercase ml-4 text-[#8d775f] font-bold tracking-wider">Price (₱)</label>
                    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" 
                        class="w-full mt-2 p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition shadow-sm" required>
                </div>
                <div class="w-1/2">
                    <label class="text-xs uppercase ml-4 text-[#8d775f] font-bold tracking-wider">Stock</label>
                    <input type="number" name="stock" value="<?= $product['stock_quantity'] ?>" 
                        class="w-full mt-2 p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition shadow-sm" required>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full mt-10 bg-[#8d775f] text-[#fffcf9] py-4 rounded-2xl font-bold text-lg shadow-lg hover:bg-[#5d4037] hover:scale-[1.01] transition-all duration-300 tracking-wide">
            Update Collection
        </button>
        
        <a href="index.php" class="block mt-4 text-xs uppercase tracking-widest text-[#b08968] font-bold hover:text-[#8d775f] transition">Cancel Changes</a>
    </form>

    <div id="successModal" class="fixed inset-0 bg-[#5d4037]/40 backdrop-blur-sm <?= $showModal ? 'flex' : 'hidden' ?> items-center justify-center z-50 px-4">
        <div class="bg-[#fffcf9] p-10 rounded-[3rem] shadow-2xl border border-[#f3e9dc] w-full max-w-[400px] text-center">
            <div class="w-20 h-20 bg-rose-100 text-rose-400 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner font-bold">
                ✓
            </div>
            <h2 class="brand-font text-3xl text-[#5d4037] mb-2 italic">Zelle’s Zephyr</h2>
            <p class="text-xs uppercase tracking-widest text-[#b08968] mb-6 font-bold">Update Successful!</p>
            <p class="text-[#8d775f] mb-8 text-sm">Your product information has been saved successfully.</p>
            
            <button onclick="window.location.href='index.php'" class="w-full py-4 rounded-2xl bg-[#8d775f] text-white font-bold hover:bg-[#5d4037] transition shadow-lg">
                Continue
            </button>
        </div>
    </div>

</body>
</html>