<?php
// pages/checkout.php
session_start();

// Include config and DB
require_once '../includes/config.php';
require_once '../includes/db.php';

// 1. Auth Guard: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: " . SITE_LINK . "/auth");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$msg_type = '';

// 2. Identify Checkout Mode (Direct Buy vs Cart Checkout)
$is_direct_buy = isset($_GET['id']) && intval($_GET['id']) > 0;
$checkout_items = [];
$total_amount = 0;

try {
    if ($is_direct_buy) {
        // --- MODE 1: DIRECT "BUY NOW" ---
        $product_id = intval($_GET['id']);
        $variant_str = isset($_GET['variant']) ? trim($_GET['variant']) : '';
        
        $stmtProd = $pdo->prepare("
            SELECT p.*, b.name as brand_name, pi.image_url as thumb 
            FROM products p 
            LEFT JOIN brands b ON p.brand_id = b.id 
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
            WHERE p.id = ? AND p.status = 'active'
        ");
        $stmtProd->execute([$product_id]);
        $product = $stmtProd->fetch();

        if ($product) {
            $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];
            $adjustment = 0;

            // Calculate Variant Price
            if (!empty($variant_str)) {
                $variant_parts = array_map('trim', explode('-', $variant_str));
                if (count($variant_parts) > 0) {
                    $in_placeholders = implode(',', array_fill(0, count($variant_parts), '?'));
                    $params = array_merge([$product_id], $variant_parts);
                    $stmtAdj = $pdo->prepare("SELECT SUM(price_adjustment) FROM product_variants WHERE product_id = ? AND variant_name IN ($in_placeholders)");
                    $stmtAdj->execute($params);
                    $adjustment = floatval($stmtAdj->fetchColumn());
                }
            }

            $unit_price = $base_price + $adjustment;
            $total_amount += $unit_price; // Qty is 1 for direct buy

            $checkout_items[] = [
                'product_id' => $product['id'],
                'name' => $product['name'],
                'brand' => $product['brand_name'] ?? 'Brand',
                'thumb' => $product['thumb'] ?: 'https://via.placeholder.com/200',
                'variant' => $variant_str,
                'quantity' => 1,
                'unit_price' => $unit_price,
                'item_total' => $unit_price
            ];
        }
    } else if (!empty($_SESSION['cart'])) {
        // --- MODE 2: CART CHECKOUT ---
        foreach ($_SESSION['cart'] as $cart_key => $item) {
            $stmtProd = $pdo->prepare("
                SELECT p.*, b.name as brand_name, pi.image_url as thumb 
                FROM products p 
                LEFT JOIN brands b ON p.brand_id = b.id 
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
                WHERE p.id = ? AND p.status = 'active'
            ");
            $stmtProd->execute([$item['product_id']]);
            $product = $stmtProd->fetch();

            if ($product) {
                $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];
                $adjustment = 0;

                if (!empty($item['variant'])) {
                    $variant_parts = array_map('trim', explode('-', $item['variant']));
                    if (count($variant_parts) > 0) {
                        $in_placeholders = implode(',', array_fill(0, count($variant_parts), '?'));
                        $params = array_merge([$product['id']], $variant_parts);
                        $stmtAdj = $pdo->prepare("SELECT SUM(price_adjustment) FROM product_variants WHERE product_id = ? AND variant_name IN ($in_placeholders)");
                        $stmtAdj->execute($params);
                        $adjustment = floatval($stmtAdj->fetchColumn());
                    }
                }

                $unit_price = $base_price + $adjustment;
                $item_total = $unit_price * $item['quantity'];
                $total_amount += $item_total;

                $checkout_items[] = [
                    'product_id' => $product['id'],
                    'name' => $product['name'],
                    'brand' => $product['brand_name'] ?? 'Brand',
                    'thumb' => $product['thumb'] ?: 'https://via.placeholder.com/200',
                    'variant' => $item['variant'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $unit_price,
                    'item_total' => $item_total
                ];
            }
        }
    }

    // If no items found to checkout, redirect back to shop
    if (empty($checkout_items)) {
        header("Location: " . SITE_LINK . "/shop");
        exit;
    }

    // Fetch User Addresses
    $stmtAddr = $pdo->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmtAddr->execute([$user_id]);
    $addresses = $stmtAddr->fetchAll();

} catch (PDOException $e) {
    die("Error fetching checkout details.");
}

// 3. Handle Order Placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $address_id = isset($_POST['address_id']) ? intval($_POST['address_id']) : 0;
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'Cash on Delivery';

    if (!$address_id) {
        $message = "Please select a delivery address.";
        $msg_type = "error";
    } else {
        try {
            $pdo->beginTransaction();

            // Insert Order
            $stmtOrder = $pdo->prepare("INSERT INTO orders (user_id, address_id, total_amount, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
            $stmtOrder->execute([$user_id, $address_id, $total_amount, $payment_method]);
            $order_id = $pdo->lastInsertId();

            // Insert All Order Items
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, variant_info, quantity, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($checkout_items as $item) {
                $stmtItem->execute([
                    $order_id, 
                    $item['product_id'], 
                    $item['variant'], 
                    $item['quantity'], 
                    $item['unit_price']
                ]);
            }

            $pdo->commit();

            // Clear Cart if it was a Cart Checkout
            if (!$is_direct_buy) {
                unset($_SESSION['cart']);
            }

            // Redirect to orders page with success message
            $_SESSION['success_msg'] = "Order #{$order_id} placed successfully!";
            header("Location: " . SITE_LINK . "/orders");
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "Failed to place order. Please try again.";
            $msg_type = "error";
        }
    }
}

include '../includes/header.php';
include '../includes/nav.php';
?>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<div class="min-h-screen bg-slate-50 pt-24 sm:pt-32 pb-24 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] left-[-10%] w-[500px] h-[500px] bg-emerald-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header -->
        <div class="mb-8 lg:mb-12 flex items-center justify-between">
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">Secure Checkout</h1>
            <a href="<?= SITE_LINK ?><?= $is_direct_buy ? '/product/' . htmlspecialchars($product['slug']) : '/cart' ?>" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                Go Back
            </a>
        </div>

        <?php if ($message): ?>
            <div class="bg-red-50 text-red-600 border border-red-100 p-4 rounded-2xl text-sm font-bold flex items-center gap-3 shadow-sm mb-8">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="checkout-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- Left Column: Address & Payment -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- 1. Delivery Address Section -->
                <div class="bg-white rounded-[2rem] p-6 sm:p-10 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                            <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold">1</span>
                            Delivery Address
                        </h2>
                        <a href="<?= SITE_LINK ?>/dashboard" target="_blank" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Manage Addresses</a>
                    </div>

                    <?php if(empty($addresses)): ?>
                        <div class="bg-amber-50 border border-amber-100 p-6 rounded-2xl text-center">
                            <p class="text-amber-800 font-bold mb-2">No saved addresses found!</p>
                            <p class="text-xs text-amber-700 mb-4">Please add a delivery address in your dashboard to proceed.</p>
                            <a href="<?= SITE_LINK ?>/dashboard" class="inline-block bg-amber-500 text-white font-black text-[10px] uppercase px-6 py-3 rounded-xl hover:bg-amber-600 transition-colors">Go to Dashboard</a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach($addresses as $index => $addr): ?>
                                <label class="block relative cursor-pointer group">
                                    <input type="radio" name="address_id" value="<?= $addr['id'] ?>" class="peer sr-only" <?= ($addr['is_default'] == 1 || $index == 0) ? 'checked' : '' ?> required>
                                    <div class="border-2 border-slate-100 rounded-2xl p-5 hover:border-blue-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/30 transition-all">
                                        <div class="flex justify-between items-start mb-2">
                                            <div class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded-full border-2 border-slate-300 peer-checked:border-blue-600 peer-checked:border-[5px] transition-all"></div>
                                                <span class="font-black text-slate-900 text-lg"><?= htmlspecialchars($addr['contact_name']) ?></span>
                                                <span class="bg-slate-200 text-slate-700 text-[8px] font-black uppercase tracking-widest px-2 py-0.5 rounded-lg ml-2"><?= htmlspecialchars($addr['address_type']) ?></span>
                                            </div>
                                        </div>
                                        <div class="pl-6">
                                            <p class="text-sm font-medium text-slate-600 leading-relaxed mb-2">
                                                <?= htmlspecialchars($addr['address_line1']) ?><br>
                                                <?php if(!empty($addr['address_line2'])) echo htmlspecialchars($addr['address_line2']) . '<br>'; ?>
                                                <?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> - <?= htmlspecialchars($addr['pincode']) ?>
                                            </p>
                                            <p class="text-xs font-black text-slate-500 tracking-wider">📞 +91 <?= htmlspecialchars($addr['contact_phone']) ?></p>
                                        </div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Payment Method Section -->
                <div class="bg-white rounded-[2rem] p-6 sm:p-10 border border-slate-200 shadow-sm relative">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                            <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold">2</span>
                            Payment Method
                        </h2>
                    </div>

                    <div class="space-y-4">
                        <!-- COD Option -->
                        <label class="block relative cursor-pointer">
                            <input type="radio" name="payment_method" value="Cash on Delivery" class="peer sr-only" checked>
                            <div class="border-2 border-slate-100 rounded-2xl p-5 flex items-center gap-4 hover:border-blue-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/30 transition-all">
                                <div class="w-4 h-4 rounded-full border-2 border-slate-300 peer-checked:border-blue-600 peer-checked:border-[5px] transition-all shrink-0"></div>
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 text-lg">Cash on Delivery</p>
                                    <p class="text-xs font-medium text-slate-500">Pay via cash or UPI when order arrives</p>
                                </div>
                            </div>
                        </label>

                        <!-- Online Payment (Disabled for demo) -->
                        <label class="block relative opacity-50 cursor-not-allowed">
                            <input type="radio" name="payment_method" value="Online" class="peer sr-only" disabled>
                            <div class="border-2 border-slate-100 rounded-2xl p-5 flex items-center gap-4 bg-slate-50">
                                <div class="w-4 h-4 rounded-full border-2 border-slate-300 shrink-0"></div>
                                <div class="w-12 h-12 bg-slate-200 text-slate-400 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 text-lg">Pay Online</p>
                                    <p class="text-xs font-medium text-slate-500">Credit/Debit Card, UPI (Currently Unavailable)</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="bg-white rounded-[2rem] p-6 sm:p-8 border border-slate-200 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.05)]">
                    <h3 class="text-xl font-black text-slate-900 tracking-tighter mb-6 border-b border-slate-100 pb-4">Order Summary</h3>
                    
                    <!-- Multi-Item Preview List -->
                    <div class="max-h-[320px] overflow-y-auto pr-2 custom-scrollbar mb-6 space-y-5 border-b border-slate-100 pb-6">
                        <?php foreach($checkout_items as $item): ?>
                        <div class="flex gap-4 items-center">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-slate-50 rounded-xl p-2 shrink-0 border border-slate-100">
                                <img src="uploads/products/<?= htmlspecialchars($item['thumb']) ?>" class="w-full h-full object-contain mix-blend-multiply">
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 truncate"><?= htmlspecialchars($item['brand']) ?></p>
                                <h4 class="font-black text-slate-900 text-sm truncate leading-tight"><?= htmlspecialchars($item['name']) ?></h4>
                                <?php if(!empty($item['variant'])): ?>
                                    <p class="text-[10px] font-bold text-blue-600 mt-1 bg-blue-50 inline-block px-2 py-0.5 rounded"><?= htmlspecialchars($item['variant']) ?></p>
                                <?php endif; ?>
                                <p class="text-xs font-black text-slate-900 mt-1.5">Qty: <?= $item['quantity'] ?> <span class="text-slate-400 font-medium">×</span> ₹<?= number_format($item['unit_price']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center text-sm font-bold text-slate-600">
                            <span>Subtotal (<?= count($checkout_items) ?> items)</span>
                            <span>₹<?= number_format($total_amount) ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-slate-600">
                            <span>Shipping</span>
                            <span class="text-emerald-600">Free</span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-slate-600">
                            <span>Taxes</span>
                            <span>Included</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="flex justify-between items-end mb-8 pt-4 border-t border-slate-100">
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400">Total Payable</span>
                        <span class="text-3xl font-black text-slate-900 tracking-tighter">₹<?= number_format($total_amount) ?></span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" name="place_order" class="w-full bg-blue-600 text-white font-black text-xs uppercase tracking-widest py-5 rounded-[1.2rem] shadow-xl shadow-blue-600/20 hover:bg-slate-900 active:scale-95 transition-all flex items-center justify-center gap-2 btn-shine <?= empty($addresses) ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        Place Order Now
                    </button>
                    
                    <p class="text-center text-[10px] font-bold text-slate-400 mt-4">By placing this order, you agree to our Terms & Conditions.</p>
                </div>
            </div>

        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>