<?php
// pages/cart.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// Initialize cart array if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ==========================================
// 1. HANDLE CART ACTIONS (ADD, UPDATE, REMOVE)
// ==========================================
if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];

    // ADD TO CART (Can be called via AJAX or Redirect)
    if ($action === 'add') {
        $p_id = intval($_REQUEST['id'] ?? 0);
        $v_str = trim($_REQUEST['variant'] ?? '');
        $qty = intval($_REQUEST['quantity'] ?? 1);
        
        if ($p_id > 0) {
            $cart_key = $p_id . '_' . md5($v_str); // Unique key per product+variant
            
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += $qty;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'product_id' => $p_id,
                    'variant' => $v_str,
                    'quantity' => $qty
                ];
            }
        }
        
        // If AJAX request, return JSON
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            echo json_encode(['status' => 'success', 'cart_count' => count($_SESSION['cart'])]);
            exit;
        }
        header("Location: " . SITE_LINK . "/cart");
        exit;
    }

    // REMOVE FROM CART
    if ($action === 'remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cart_key = $_POST['cart_key'] ?? '';
        if (isset($_SESSION['cart'][$cart_key])) {
            unset($_SESSION['cart'][$cart_key]);
        }
        header("Location: " . SITE_LINK . "/cart");
        exit;
    }

    // UPDATE QUANTITY
    if ($action === 'update_qty' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cart_key = $_POST['cart_key'] ?? '';
        $qty = max(1, intval($_POST['quantity'] ?? 1));
        
        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] = $qty;
        }
        header("Location: " . SITE_LINK . "/cart");
        exit;
    }
}

// ==========================================
// 2. FETCH CART ITEM DETAILS FROM DB
// ==========================================
$cart_items = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        $stmt = $pdo->prepare("
            SELECT p.*, pi.image_url as thumb 
            FROM products p 
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
            WHERE p.id = ? AND p.status = 'active'
        ");
        $stmt->execute([$item['product_id']]);
        $product = $stmt->fetch();

        if ($product) {
            // Calculate variant adjustments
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

            $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];
            $item_price = $base_price + $adjustment;
            $item_total = $item_price * $item['quantity'];
            
            $subtotal += $item_total;

            $cart_items[$key] = [
                'cart_key' => $key,
                'product_id' => $product['id'],
                'name' => $product['name'],
                'slug' => $product['slug'],
                'thumb' => $product['thumb'] ?: 'https://via.placeholder.com/200',
                'variant' => $item['variant'],
                'quantity' => $item['quantity'],
                'unit_price' => $item_price,
                'item_total' => $item_total
            ];
        } else {
            // If product is deleted/inactive, remove from cart
            unset($_SESSION['cart'][$key]);
        }
    }
}

$shipping = 0; // Free shipping
$total = $subtotal + $shipping;

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 pt-24 sm:pt-32 pb-24 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[-10%] left-[-5%] w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] right-[-10%] w-[500px] h-[500px] bg-emerald-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header & Back Button -->
        <div class="mb-8 lg:mb-12">
            <!-- Awesome Back Button for Mobile & Desktop -->
            <a href="<?= SITE_LINK ?>/shop" class="inline-flex items-center gap-1.5 text-[10px] sm:text-xs font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors mb-6 sm:mb-8 group">
                <div class="bg-white p-1.5 rounded-md border border-slate-200 group-hover:border-blue-200 shadow-sm transition-all group-hover:-translate-x-1">
                    <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </div>
                Back to Shop
            </a>
            
            <div class="flex items-end justify-between">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter mb-1 sm:mb-2">Shopping Cart</h1>
                    <p class="text-slate-500 font-bold text-xs sm:text-sm">Review your selected items</p>
                </div>
                <span class="bg-blue-50 text-blue-600 px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg sm:rounded-xl text-[10px] sm:text-xs font-black uppercase tracking-widest border border-blue-100 shrink-0">
                    <?= count($cart_items) ?> Items
                </span>
            </div>
        </div>

        <?php if (empty($cart_items)): ?>
            <!-- Empty Cart State -->
            <div class="bg-white rounded-[2.5rem] p-12 sm:p-20 border border-slate-200 shadow-sm text-center">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-3">Your cart is empty!</h2>
                <p class="text-slate-500 mb-8 max-w-md mx-auto">Looks like you haven't added anything to your cart yet. Let's find some amazing deals for you.</p>
                <a href="<?= SITE_LINK ?>/shop" class="inline-flex items-center gap-2 bg-blue-600 text-white font-black text-xs uppercase tracking-widest px-8 py-4 rounded-[1.2rem] shadow-xl shadow-blue-600/20 hover:bg-slate-900 active:scale-95 transition-all btn-shine">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <!-- Left: Cart Items -->
                <div class="lg:col-span-8 space-y-6">
                    <?php foreach($cart_items as $key => $item): ?>
                        <div class="bg-white p-5 sm:p-6 rounded-[2rem] border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-6 sm:items-center relative group transition-all hover:shadow-lg">
                            
                            <!-- Product Image -->
                            <a href="<?= SITE_LINK ?>/product/<?= $item['slug'] ?>" class="w-24 h-24 sm:w-32 sm:h-32 bg-slate-50 rounded-2xl p-2 shrink-0 border border-slate-100 flex items-center justify-center">
                                <img src="uploads/products/<?= htmlspecialchars($item['thumb']) ?>" class="max-w-full max-h-full object-contain mix-blend-multiply" alt="<?= htmlspecialchars($item['name']) ?>">
                            </a>

                            <!-- Product Details -->
                            <div class="flex-1 min-w-0">
                                <a href="<?= SITE_LINK ?>/product/<?= $item['slug'] ?>" class="block text-lg sm:text-xl font-black text-slate-900 tracking-tight hover:text-blue-600 transition-colors mb-1 truncate">
                                    <?= htmlspecialchars($item['name']) ?>
                                </a>
                                
                                <?php if(!empty($item['variant'])): ?>
                                    <p class="text-xs font-bold text-slate-500 mb-3 bg-slate-100 inline-block px-2.5 py-1 rounded-lg">
                                        <?= htmlspecialchars($item['variant']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-2">
                                    <p class="text-lg font-black text-blue-600">₹<?= number_format($item['unit_price']) ?></p>
                                    
                                    <!-- Quantity Controls -->
                                    <form method="POST" class="flex items-center bg-slate-50 border border-slate-200 rounded-xl p-1">
                                        <input type="hidden" name="action" value="update_qty">
                                        <input type="hidden" name="cart_key" value="<?= $key ?>">
                                        
                                        <button type="button" onclick="updateQty(this, -1)" class="w-8 h-8 flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-200 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                                        </button>
                                        
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="10" readonly class="w-10 text-center bg-transparent font-black text-sm text-slate-900 focus:outline-none qty-input">
                                        
                                        <button type="button" onclick="updateQty(this, 1)" class="w-8 h-8 flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-200 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Item Total & Remove -->
                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-4 mt-4 sm:mt-0 sm:pl-6 sm:border-l border-slate-100">
                                <p class="text-xl font-black text-slate-900 tracking-tighter">₹<?= number_format($item['item_total']) ?></p>
                                
                                <form method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_key" value="<?= $key ?>">
                                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-lg transition-colors flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Remove
                                    </button>
                                </form>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Right: Order Summary -->
                <div class="lg:col-span-4 lg:sticky lg:top-28">
                    <div class="bg-white rounded-[2rem] p-6 sm:p-8 border border-slate-200 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.05)]">
                        <h3 class="text-xl font-black text-slate-900 tracking-tighter mb-6 border-b border-slate-100 pb-4">Order Summary</h3>
                        
                        <div class="space-y-4 border-b border-slate-100 pb-6 mb-6">
                            <div class="flex justify-between items-center text-sm font-bold text-slate-600">
                                <span>Subtotal (<?= count($cart_items) ?> items)</span>
                                <span>₹<?= number_format($subtotal) ?></span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-bold text-slate-600">
                                <span>Estimated Shipping</span>
                                <span class="text-emerald-600">Free</span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-bold text-slate-600">
                                <span>Taxes</span>
                                <span>Included</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-end mb-8">
                            <span class="text-xs font-black uppercase tracking-widest text-slate-400">Total Amount</span>
                            <span class="text-3xl font-black text-slate-900 tracking-tighter">₹<?= number_format($total) ?></span>
                        </div>

                        <!-- Proceed to Checkout -->
                        <a href="<?= SITE_LINK ?>/checkout" class="w-full bg-blue-600 text-white font-black text-xs uppercase tracking-widest py-5 rounded-[1.2rem] shadow-xl shadow-blue-600/20 hover:bg-slate-900 active:scale-95 transition-all flex items-center justify-center gap-2 btn-shine">
                            Proceed to Checkout
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        
                        <!-- Trust Badges -->
                        <div class="mt-6 flex items-center justify-center gap-4 text-slate-400">
                            <div class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg><span class="text-[9px] font-bold uppercase tracking-widest">Secure</span></div>
                            <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                            <div class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="text-[9px] font-bold uppercase tracking-widest">Original</span></div>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // JS to handle Quantity + / - without manual form submission
    function updateQty(btn, change) {
        const form = btn.closest('form');
        const input = form.querySelector('.qty-input');
        let currentVal = parseInt(input.value);
        let newVal = currentVal + change;
        
        if(newVal >= 1 && newVal <= 10) {
            input.value = newVal;
            form.submit(); // Auto-submit form to update session cart
        }
    }
</script>

<?php include '../includes/footer.php'; ?>