<?php
require 'db_connect.php';
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO products (category_id, product_name, price, stock_quantity) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['category_id'], $_POST['product_name'], $_POST['price'], $_POST['stock']]);
    echo "<script>alert('Product Added!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insertion - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
        /* Softening the inputs even more */
        input::placeholder { color: #a38d8d; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen">
    
    <form method="POST" class="bg-[#fffcf9] p-12 rounded-[3rem] shadow-[0_20px_50px_rgba(141,119,95,0.15)] border border-[#f3e9dc] w-[500px] text-center">
        
        <h1 class="brand-font text-5xl text-[#5d4037] mb-3 italic">Zelle’s Zephyr</h1>
        <p class="text-sm uppercase tracking-[0.2em] text-[#b08968] mb-10 font-bold">New Product Entry</p>
        
        <div class="space-y-6 text-left">
            <div>
                <label class="text-xs uppercase ml-4 text-[#8d775f] font-bold tracking-wider">Collection</label>
                <select name="category_id" class="w-full mt-2 p-4 bg-[#fdf8f5] border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition appearance-none cursor-pointer">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>"><?= $cat['category_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="text-xs uppercase ml-4 text-[#8d775f] font-bold tracking-wider">Product Details</label>
                <input type="text" name="product_name" placeholder="Name of Product" 
                    class="w-full mt-2 p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition shadow-sm" required>
            </div>
            
            <div class="flex gap-4">
                <div class="w-1/2">
                    <input type="number" step="0.01" name="price" placeholder="Price (₱)" 
                        class="w-full p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition shadow-sm" required>
                </div>
                <div class="w-1/2">
                    <input type="number" name="stock" placeholder="Stock" 
                        class="w-full p-4 bg-white border-2 border-[#eee2d5] rounded-2xl focus:outline-none focus:border-[#d4a373] text-[#5d4037] font-semibold transition shadow-sm" required>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full mt-10 bg-[#8d775f] text-[#fffcf9] py-4 rounded-2xl font-bold text-lg shadow-lg hover:bg-[#5d4037] hover:scale-[1.01] transition-all duration-300 tracking-wide">
            Add to Collection
        </button>
    </form>

</body>
</html>