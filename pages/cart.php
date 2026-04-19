<?php
// pages/cart.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// HELPER FUNCTION: To handle full URLs vs Local filenames for images
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $folder = 'products', $fallback = 'https://via.placeholder.com/200') {
        if (empty($path)) return $fallback;
        // Check if it's already a full URL (http:// or https://)
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        // Otherwise prepend local path based on folder type
        return rtrim(SITE_LINK, '/') . '/uploads/' . $folder . '/' . ltrim($path, '/');
    }
}

// Initialize cart array if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ==========================================
// 1. HANDLE CART ACTIONS (ADD, UPDATE, REMOVE, DIRECT_CHECKOUT)
// ==========================================
if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];
    $is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    // --- SECURE FIX: DIRECT CHECKOUT ACTION ---
    if ($action === 'direct_checkout') {
        $p_id = intval($_REQUEST['id'] ?? 0);
        $v_str = trim($_REQUEST['variant'] ?? '');
        $qty = intval($_REQUEST['quantity'] ?? 1);

        if ($p_id > 0) {
            $_SESSION['direct_checkout'] = [
                'product_id' => $p_id,
                'variant' => $v_str,
                'quantity' => $qty
            ];
            
            if ($is_ajax) {
                echo json_encode(['status' => 'success']);
                exit;
            }
            header("Location: " . SITE_LINK . "/checkout");
            exit;
        }
    }

    // ADD TO CART (Can be called via AJAX or Redirect)
    if ($action === 'add') {
        $p_id = intval($_REQUEST['id'] ?? 0);
        $v_str = trim($_REQUEST['variant'] ?? '');
        $qty = max(1, intval($_REQUEST['quantity'] ?? 1)); // Ensure min 1
        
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
        
        if ($is_ajax) {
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
        if (!$is_ajax) {
            header("Location: " . SITE_LINK . "/cart");
            exit;
        }
    }

    // UPDATE QUANTITY
    if ($action === 'update_qty' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cart_key = $_POST['cart_key'] ?? '';
        $qty = max(1, intval($_POST['quantity'] ?? 1));
        
        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] = $qty;
        }
        if (!$is_ajax) {
            header("Location: " . SITE_LINK . "/cart");
            exit;
        }
    }

    // --- AJAX RESPONSE PROCESSOR FOR REMOVE / UPDATE_QTY ---
    if ($is_ajax && in_array($action, ['remove', 'update_qty'])) {
        $new_subtotal = 0;
        $target_item_total = 0;

        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $item) {
                $stmt = $pdo->prepare("SELECT sale_price, regular_price FROM products WHERE id = ? AND status = 'active'");
                $stmt->execute([$item['product_id']]);
                $p = $stmt->fetch();

                if ($p) {
                    $adj = 0;
                    if (!empty($item['variant'])) {
                        $u_vars = array_filter(array_map('trim', explode('-', $item['variant'])));
                        if (count($u_vars) > 0) {
                            $in_p = implode(',', array_fill(0, count($u_vars), '?'));
                            $params = array_merge([$item['product_id']], $u_vars);
                            $stmtA = $pdo->prepare("SELECT SUM(price_adjustment) FROM product_variants WHERE product_id = ? AND variant_name IN ($in_p)");
                            $stmtA->execute($params);
                            $adj = floatval($stmtA->fetchColumn());
                        }
                    }
                    $bp = $p['sale_price'] > 0 ? $p['sale_price'] : $p['regular_price'];
                    $ip = $bp + $adj;
                    $it = $ip * $item['quantity'];
                    
                    $new_subtotal += $it;
                    
                    // Track specific item total if updated
                    if ($action === 'update_qty' && $key === ($_POST['cart_key'] ?? '')) {
                        $target_item_total = $it;
                    }
                } else {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'cart_count' => count($_SESSION['cart']),
            'subtotal' => $new_subtotal,
            'total' => $new_subtotal, // Adding shipping logic here if needed (e.g., $new_subtotal + shipping)
            'item_total' => $target_item_total
        ]);
        exit;
    }
}

// ==========================================
// 2. FETCH CART ITEM DETAILS FROM DB (PAGE LOAD)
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
            $adjustment = 0;
            $valid_variant_names = [];

            if (!empty($item['variant'])) {
                $user_variants = array_filter(array_map('trim', explode('-', $item['variant'])));
                
                if (count($user_variants) > 0) {
                    $in_placeholders = implode(',', array_fill(0, count($user_variants), '?'));
                    $params = array_merge([$product['id']], $user_variants);
                    
                    $stmtAdj = $pdo->prepare("SELECT variant_name, price_adjustment FROM product_variants WHERE product_id = ? AND variant_name IN ($in_placeholders)");
                    $stmtAdj->execute($params);
                    $db_variants = $stmtAdj->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($db_variants as $dv) {
                        $adjustment += floatval($dv['price_adjustment']);
                        $valid_variant_names[] = $dv['variant_name'];
                    }
                }
            }

            $validated_variant_str = implode(' - ', $valid_variant_names); 
            $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];
            $item_price = $base_price + $adjustment;
            $item_total = $item_price * $item['quantity'];
            
            $subtotal += $item_total;

            $cart_items[$key] = [
                'cart_key' => $key,
                'product_id' => $product['id'],
                'name' => $product['name'],
                'slug' => $product['slug'],
                'thumb' => resolveImageUrl($product['thumb'], 'products'), 
                'variant' => $validated_variant_str,
                'quantity' => $item['quantity'],
                'unit_price' => $item_price,
                'item_total' => $item_total
            ];
        } else {
            unset($_SESSION['cart'][$key]);
        }
    }
}

$shipping = 0; 
$total = $subtotal + $shipping;

// ==========================================
// 🚀 DYNAMIC SEO: NOINDEX FOR CART PAGE
// ==========================================
$seo = [
    'title'       => 'Shopping Cart | Ananya Telecom',
    'description' => 'Review your selected items in the Ananya Telecom shopping cart before checkout.',
    'robots'      => 'noindex, nofollow', // ❌ THIS PREVENTS GOOGLE FROM INDEXING THIS PAGE
    'url'         => SITE_LINK . '/cart'
];

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 pt-24 sm:pt-32 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[-10%] left-[-5%] w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] right-[-10%] w-[500px] h-[500px] bg-emerald-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header & Back Button -->
        <div class="mb-8 lg:mb-12">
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
                    <span id="header-cart-count"><?= count($cart_items) ?> Items</span>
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
                                <img src="<?= htmlspecialchars($item['thumb']) ?>" class="max-w-full max-h-full object-contain mix-blend-multiply" alt="<?= htmlspecialchars($item['name']) ?>">
                            </a>

                            <!-- Product Details -->
                            <div class="flex-1 min-w-0">
                                <a href="<?= SITE_LINK ?>/product/<?= $item['slug'] ?>" class="block text-lg sm:text-xl font-black text-slate-900 tracking-tight hover:text-blue-600 transition-colors mb-1 truncate">
                                    <?= htmlspecialchars($item['name']) ?>
                                </a>
                                
                                <?php if(!empty($item['variant'])): ?>
                                    <p class="text-xs font-bold text-slate-500 mb-3 bg-slate-100 inline-block px-2.5 py-1 rounded-lg border border-slate-200">
                                        <?= htmlspecialchars($item['variant']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-2">
                                    <p class="text-lg font-black text-blue-600">₹<?= number_format($item['unit_price']) ?></p>
                                    
                                    <!-- Quantity Controls (Ajaxified) -->
                                    <form method="POST" class="flex items-center bg-slate-50 border border-slate-200 rounded-xl p-1" onsubmit="event.preventDefault();">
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

                            <!-- Item Total & Remove (Ajaxified) -->
                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-4 mt-4 sm:mt-0 sm:pl-6 sm:border-l border-slate-100">
                                <p class="item-total-price text-xl font-black text-slate-900 tracking-tighter">₹<?= number_format($item['item_total']) ?></p>
                                
                                <form method="POST" onsubmit="event.preventDefault();">
                                    <input type="hidden" name="cart_key" value="<?= $key ?>">
                                    <button type="button" class="remove-btn text-[10px] font-black uppercase tracking-widest text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-lg transition-colors flex items-center gap-1.5">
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
                                <span id="summary-count">Subtotal (<?= count($cart_items) ?> items)</span>
                                <span id="summary-subtotal">₹<?= number_format($subtotal) ?></span>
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
                            <span id="summary-total" class="text-3xl font-black text-slate-900 tracking-tighter">₹<?= number_format($total) ?></span>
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
    // AJAX Quantity Update
    function updateQty(btn, change) {
        const form = btn.closest('form');
        const input = form.querySelector('.qty-input');
        const cartKey = form.querySelector('input[name="cart_key"]').value;
        let currentVal = parseInt(input.value);
        let newVal = currentVal + change;
        
        if(newVal >= 1 && newVal <= 10) {
            // Optimistic UI Update
            input.value = newVal;
            
            // Add a brief visual indication
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';

            const formData = new FormData();
            formData.append('action', 'update_qty');
            formData.append('cart_key', cartKey);
            formData.append('quantity', newVal);

            fetch('', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';

                if(data.status === 'success') {
                    // Update exact item total price
                    const itemCard = btn.closest('.group');
                    const priceEl = itemCard.querySelector('.item-total-price');
                    if(priceEl) priceEl.innerText = '₹' + data.item_total.toLocaleString('en-IN');
                    
                    updateCartUI(data);
                }
            })
            .catch(error => {
                console.error("Error updating cart:", error);
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';
            });
        }
    }

    // AJAX Remove Item
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const cartKey = form.querySelector('input[name="cart_key"]').value;
                const itemCard = this.closest('.group');

                // Fade out effect before removing
                itemCard.style.opacity = '0.4';
                itemCard.style.pointerEvents = 'none';

                const formData = new FormData();
                formData.append('action', 'remove');
                formData.append('cart_key', cartKey);

                fetch('', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'success') {
                        if(data.cart_count === 0) {
                            // Easily show empty state by reloading when count drops to 0
                            window.location.reload();
                        } else {
                            itemCard.remove();
                            updateCartUI(data);
                        }
                    }
                })
                .catch(error => console.error("Error removing item:", error));
            });
        });
    });

    // Helper to update all dynamic numbers in the Summary section
    function updateCartUI(data) {
        const headerCount = document.getElementById('header-cart-count');
        const summaryCount = document.getElementById('summary-count');
        const summarySubtotal = document.getElementById('summary-subtotal');
        const summaryTotal = document.getElementById('summary-total');

        if(headerCount) headerCount.innerText = data.cart_count + ' Items';
        if(summaryCount) summaryCount.innerText = 'Subtotal (' + data.cart_count + ' items)';
        if(summarySubtotal) summarySubtotal.innerText = '₹' + data.subtotal.toLocaleString('en-IN');
        if(summaryTotal) summaryTotal.innerText = '₹' + data.total.toLocaleString('en-IN');
    }
</script>

<?php include '../includes/footer.php'; ?>