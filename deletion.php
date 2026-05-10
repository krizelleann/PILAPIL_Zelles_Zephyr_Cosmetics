<?php
require 'db_connect.php';

$reason = isset($_GET['reason']) ? $_GET['reason'] : "No reason provided";
$id = isset($_GET['id']) ? $_GET['id'] : null;
$productName = "Unknown Product"; // Default if name isn't found
$success = false;

if ($id) {
    try {
       
        $nameStmt = $pdo->prepare("SELECT product_name FROM products WHERE product_id = ?");
        $nameStmt->execute([$id]);
        $product = $nameStmt->fetch();
        if ($product) {
            $productName = $product['product_name'];
        }

        // 2. Now run the delete command
        $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
        if ($stmt->execute([$id])) {
            $success = true;
        }
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deleted - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen">

    <div class="bg-[#fffcf9] p-12 rounded-[3rem] shadow-2xl border border-[#f3e9dc] w-[500px] text-center">
        <h1 class="brand-font text-5xl text-[#5d4037] mb-3 italic">Zelle’s Zephyr</h1>
        
        <?php if ($success): ?>
            <div class="w-20 h-20 bg-rose-100 text-rose-400 rounded-full flex items-center justify-center mx-auto my-6 text-4xl shadow-inner">✓</div>
            
            <h2 class="text-2xl font-bold text-[#5d4037] mb-2 uppercase tracking-wide">Item Removed</h2>
            
            <p class="text-[#8d775f] mb-4 font-medium italic text-lg">
                "<?= htmlspecialchars($productName) ?>" 
            </p>
            
            <p class="text-[#8d775f] mb-6 font-medium">has been successfully removed from your collection.</p>
            
            <div class="bg-[#fdf8f5] p-4 rounded-2xl mb-8 border border-[#eee2d5]">
                <p class="text-[10px] uppercase text-[#b08968] font-bold tracking-widest mb-1">Reason Logged</p>
                <p class="text-sm italic text-[#5d4037]">"<?= htmlspecialchars($reason) ?>"</p>
            </div>
            
            <a href="index.php" class="inline-block bg-[#8d775f] text-white px-10 py-4 rounded-2xl font-bold shadow-lg hover:bg-[#5d4037] transition-all duration-300">
                Return to Collection
            </a>
        <?php else: ?>
            <div class="mt-8 text-center">
                <h2 class="text-2xl font-bold text-red-400 mb-2 tracking-tight">System Error</h2>
                <p class="text-[#8d775f] mb-8 font-medium">We couldn't process the deletion of <?= htmlspecialchars($productName) ?>.</p>
                <a href="index.php" class="text-xs uppercase font-bold tracking-widest text-[#b08968] hover:text-[#5d4037]">Back to Dashboard</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>