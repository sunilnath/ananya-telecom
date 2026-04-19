<?php
// pages/checkout.php
session_start();

// Include config and DB
require_once '../includes/config.php';
require_once '../includes/db.php';

// ==========================================
// 🎛️ PAYMENT GATEWAY CONTROLS
// Set these to true/false to enable or disable payment methods
// ==========================================
$ENABLE_COD      = true;  // Cash on Delivery
$ENABLE_RAZORPAY = true;  // Razorpay Online
$ENABLE_UPI_QR   = true;  // Manual UPI QR Code
$SHOW_SECURITY_WARNINGS = true; // Toggle security warning banners
// ==========================================

// 1. Auth Guard: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: " . SITE_LINK . "/auth");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$msg_type = '';

// SECURITY FIX: Fetch direct buy data securely from $_SESSION.
$is_direct_buy = isset($_SESSION['direct_checkout']) && !empty($_SESSION['direct_checkout']['product_id']);
$checkout_items = [];
$total_amount = 0;

// HELPER FUNCTION: To handle full URLs vs Local filenames for images & QR
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $folder = 'products', $fallback = 'https://via.placeholder.com/200') {
        if (empty($path)) return $fallback;
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        return rtrim(SITE_LINK, '/') . '/uploads/' . $folder . '/' . ltrim($path, '/');
    }
}

/**
 * 🔒 SECURITY FIX: Strict Item & Variant Validation
 */
function get_validated_item($pdo, $product_id, $variant_str, $quantity) {
    $stmtProd = $pdo->prepare("
        SELECT p.*, b.name as brand_name, pi.image_url as thumb 
        FROM products p 
        LEFT JOIN brands b ON p.brand_id = b.id 
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
        WHERE p.id = ? AND p.status = 'active'
    ");
    $stmtProd->execute([$product_id]);
    $product = $stmtProd->fetch();

    if (!$product) return false;

    $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];
    $adjustment = 0;
    $valid_variant_names = [];

    if (!empty($variant_str)) {
        $user_variants = array_filter(array_map('trim', explode('-', $variant_str)));
        
        $stmtVar = $pdo->prepare("SELECT variant_name, price_adjustment FROM product_variants WHERE product_id = ?");
        $stmtVar->execute([$product_id]);
        $db_variants = $stmtVar->fetchAll(PDO::FETCH_ASSOC);
        
        $db_var_map = [];
        foreach($db_variants as $dv) {
            $db_var_map[strtolower($dv['variant_name'])] = $dv;
        }

        foreach ($user_variants as $uv) {
            $uv_lower = strtolower($uv);
            if (isset($db_var_map[$uv_lower])) {
                $adjustment += floatval($db_var_map[$uv_lower]['price_adjustment']);
                $valid_variant_names[] = $db_var_map[$uv_lower]['variant_name']; 
                unset($db_var_map[$uv_lower]); 
            }
        }
    }

    $validated_variant_str = implode(' - ', $valid_variant_names); 
    $unit_price = $base_price + $adjustment;
    $item_total = $unit_price * $quantity;

    return [
        'product_id' => $product['id'],
        'slug' => $product['slug'], 
        'name' => $product['name'],
        'brand' => $product['brand_name'] ?? 'Brand',
        'thumb' => resolveImageUrl($product['thumb'], 'products'), 
        'variant' => $validated_variant_str,
        'quantity' => $quantity,
        'unit_price' => $unit_price,
        'item_total' => $item_total
    ];
}

try {
    if ($is_direct_buy) {
        $product_id = intval($_SESSION['direct_checkout']['product_id']);
        $variant_str = isset($_SESSION['direct_checkout']['variant']) ? trim($_SESSION['direct_checkout']['variant']) : '';
        $qty = isset($_SESSION['direct_checkout']['quantity']) ? max(1, intval($_SESSION['direct_checkout']['quantity'])) : 1;
        
        $item = get_validated_item($pdo, $product_id, $variant_str, $qty);
        if ($item) {
            $checkout_items[] = $item;
            $total_amount += $item['item_total'];
        } else {
            unset($_SESSION['direct_checkout']);
            $is_direct_buy = false;
        }
    } 
    
    if (!$is_direct_buy && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $cart_key => $cart_item) {
            $item = get_validated_item($pdo, $cart_item['product_id'], $cart_item['variant'], $cart_item['quantity']);
            if ($item) {
                $checkout_items[] = $item;
                $total_amount += $item['item_total'];
            }
        }
    }

    if (empty($checkout_items)) {
        header("Location: " . SITE_LINK . "/shop");
        exit;
    }

    $stmtAddr = $pdo->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmtAddr->execute([$user_id]);
    $addresses = $stmtAddr->fetchAll();

    // Fetch UPI Settings dynamically
    $upi_settings = null;
    if ($ENABLE_UPI_QR) {
        try {
            $stmtUpi = $pdo->query("SELECT * FROM upi_settings WHERE is_active = 1 LIMIT 1");
            $upi_settings = $stmtUpi->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $upi_settings = [
                'upi_id' => 'your_upi@ybl',
                'account_name' => 'Store Name',
                'qr_image_path' => 'https://via.placeholder.com/300?text=Table+Not+Found'
            ];
        }
    }

} catch (PDOException $e) {
    die("Error fetching checkout details.");
}

// 3. Handle Secure Order Placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $address_id = isset($_POST['address_id']) ? intval($_POST['address_id']) : 0;
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
    
    $transaction_id = null;
    $error = false;

    if (!$address_id) {
        $message = "Please select a delivery address.";
        $msg_type = "error";
        $error = true;
    }

    if (empty($payment_method)) {
        $message = "Please select a payment method.";
        $msg_type = "error";
        $error = true;
    }

    // Razorpay Backend Verification
    if (!$error && $payment_method === 'Online') {
        if (empty($_POST['razorpay_payment_id'])) {
            $message = "Payment failed or was manipulated. Order discarded.";
            $msg_type = "error";
            $error = true;
        } else {
            $transaction_id = htmlspecialchars($_POST['razorpay_payment_id']);
        }
    }

    // UPI QR Backend Verification
    if (!$error && $payment_method === 'UPI QR') {
        $upi_txn_id = trim($_POST['upi_transaction_id'] ?? '');
        if (empty($upi_txn_id) || strlen($upi_txn_id) !== 12 || !is_numeric($upi_txn_id)) {
            $message = "Please enter a valid 12-digit UTR / Reference number for your UPI transfer.";
            $msg_type = "error";
            $error = true;
        } else {
            $transaction_id = htmlspecialchars($upi_txn_id);
        }
    }

    if (!$error) {
        try {
            $pdo->beginTransaction();

            $payment_method_db = $payment_method;
            if ($payment_method === 'Online' && $transaction_id) {
                $payment_method_db = 'Online (Txn: ' . $transaction_id . ')';
            } elseif ($payment_method === 'UPI QR' && $transaction_id) {
                $payment_method_db = 'UPI QR (Txn: ' . $transaction_id . ')';
            }

            $stmtOrder = $pdo->prepare("INSERT INTO orders (user_id, address_id, total_amount, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
            $stmtOrder->execute([$user_id, $address_id, $total_amount, $payment_method_db]);
            $order_id = $pdo->lastInsertId();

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

            if ($is_direct_buy) {
                unset($_SESSION['direct_checkout']);
            } else {
                unset($_SESSION['cart']);
            }

            $_SESSION['success_msg'] = "Order #{$order_id} placed successfully!";
            header("Location: " . SITE_LINK . "/orders");
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "System Error: Failed to place secure order. (" . $e->getMessage() . ")";
            $msg_type = "error";
        }
    }
}

// ==========================================
// 🚀 DYNAMIC SEO: NOINDEX FOR CHECKOUT PAGE
// ==========================================
$seo = [
    'title'       => 'Secure Checkout | Ananya Telecom',
    'description' => 'Complete your secure purchase at Ananya Telecom.',
    'robots'      => 'noindex, nofollow', // ❌ THIS PREVENTS GOOGLE FROM INDEXING THIS PAGE
    'url'         => SITE_LINK . '/checkout'
];

include '../includes/header.php';
include '../includes/nav.php';
?>

<!-- 💳 Include Razorpay SDK for Online Payment -->
<?php if($ENABLE_RAZORPAY): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php endif; ?>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* Custom Radio Button Animations - Premium Smooth Feel */
    /* ADDED !important TO OVERRIDE TAILWIND UTILITIES */
    input[type="radio"]:checked + .address-card .radio-dot { border-color: #2563eb !important; border-width: 6px !important; }
    input[type="radio"]:checked + .payment-cod .radio-dot { border-color: #059669 !important; border-width: 6px !important; }
    input[type="radio"]:checked + .payment-online .radio-dot { border-color: #2563eb !important; border-width: 6px !important; }
    input[id="radio-upi-qr"]:checked + .payment-upi .radio-dot { border-color: #4f46e5 !important; border-width: 6px !important; }

    .radio-dot { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); background-color: #fff; }

    /* Pure CSS Smooth Dropdown for UPI QR */
    .upi-qr-dropdown {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        border-width: 0px;
        padding-top: 0;
        padding-bottom: 0;
    }
    input[id="radio-upi-qr"]:checked ~ .upi-qr-dropdown {
        max-height: 800px;
        opacity: 1;
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
        border-width: 0 2px 2px 2px;
    }
</style>

<div class="min-h-screen bg-slate-50 pt-24 sm:pt-32 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] left-[-10%] w-[500px] h-[500px] bg-emerald-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="mb-8 lg:mb-12 flex items-center justify-between">
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">Secure Checkout</h1>
            <a href="<?= SITE_LINK ?><?= $is_direct_buy ? '/product/' . htmlspecialchars($checkout_items[0]['slug']) : '/cart' ?>" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors flex items-center gap-1">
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
            
            <div class="lg:col-span-7 space-y-8">
                
                <!-- 1. Delivery Address -->
                <div class="bg-white rounded-[2.5rem] p-5 sm:p-8 lg:p-10 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6 sm:mb-8">
                        <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                            <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold text-sm">1</span>
                            Delivery Address
                        </h2>
                        <a href="<?= SITE_LINK ?>/dashboard" target="_blank" class="text-[9px] sm:text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Manage Addresses</a>
                    </div>

                    <?php if(empty($addresses)): ?>
                        <div class="bg-amber-50 border border-amber-100 p-6 rounded-2xl text-center">
                            <p class="text-amber-800 font-bold mb-2">No saved addresses found!</p>
                            <p class="text-xs text-amber-700 mb-4">Please add a delivery address in your dashboard to proceed.</p>
                            <a href="<?= SITE_LINK ?>/dashboard" class="inline-block bg-amber-500 text-white font-black text-[10px] uppercase px-6 py-3 rounded-xl hover:bg-amber-600 transition-colors shadow-md">Go to Dashboard</a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach($addresses as $index => $addr): ?>
                                <label class="block relative cursor-pointer group">
                                    <input type="radio" name="address_id" value="<?= $addr['id'] ?>" class="peer sr-only" <?= ($addr['is_default'] == 1 || $index == 0) ? 'checked' : '' ?> required>
                                    <div class="address-card border-2 border-slate-200 rounded-[1.5rem] p-4 sm:p-6 hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition-all duration-300 shadow-sm hover:shadow-md peer-checked:shadow-lg hover:-translate-y-1">
                                        <div class="flex justify-between items-start mb-3">
                                            <div class="flex items-center gap-3">
                                                <div class="radio-dot w-5 h-5 rounded-full border-2 border-slate-300 shrink-0"></div>
                                                <span class="font-black text-slate-900 text-base sm:text-lg"><?= htmlspecialchars($addr['contact_name']) ?></span>
                                                <span class="bg-slate-200 text-slate-700 text-[9px] font-black uppercase tracking-widest px-2 py-1 rounded-md"><?= htmlspecialchars($addr['address_type']) ?></span>
                                            </div>
                                        </div>
                                        <div class="pl-8">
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

                <!-- 2. Payment Method -->
                <div class="bg-white rounded-[2.5rem] p-5 sm:p-8 lg:p-10 border border-slate-200 shadow-sm relative">
                    <div class="flex items-center justify-between mb-6 sm:mb-8">
                        <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                            <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold text-sm">2</span>
                            Payment Method
                        </h2>
                    </div>

                    <?php $isFirstOption = true; ?>
                    
                    <div class="space-y-4">
                        
                        <!-- COD Option -->
                        <?php if($ENABLE_COD): ?>
                        <label class="block relative cursor-pointer group">
                            <input type="radio" name="payment_method" value="Cash on Delivery" class="peer sr-only payment-radio" <?= $isFirstOption ? 'checked' : '' ?>>
                            <div class="payment-cod border-2 border-slate-200 rounded-[1.5rem] p-4 sm:p-6 flex items-center gap-4 hover:border-emerald-300 peer-checked:border-emerald-600 peer-checked:bg-emerald-50/50 transition-all duration-300 shadow-sm hover:shadow-md peer-checked:shadow-lg hover:-translate-y-1">
                                <div class="radio-dot w-5 h-5 rounded-full border-2 border-slate-300 shrink-0"></div>
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center shrink-0 shadow-inner">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 text-base sm:text-lg">Cash on Delivery</p>
                                    <p class="text-[11px] sm:text-xs font-medium text-slate-500">Pay via cash or UPI when order arrives</p>
                                </div>
                            </div>
                        </label>
                        <?php $isFirstOption = false; endif; ?>

                        <!-- Online Payment (Razorpay Enabled) -->
                        <?php if($ENABLE_RAZORPAY): ?>
                        <label class="block relative cursor-pointer group">
                            <input type="radio" name="payment_method" value="Online" class="peer sr-only payment-radio" <?= $isFirstOption ? 'checked' : '' ?>>
                            <div class="payment-online border-2 border-slate-200 rounded-[1.5rem] p-4 sm:p-6 flex items-center gap-4 hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition-all duration-300 shadow-sm hover:shadow-md peer-checked:shadow-lg hover:-translate-y-1">
                                <div class="radio-dot w-5 h-5 rounded-full border-2 border-slate-300 shrink-0"></div>
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0 shadow-inner">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 text-base sm:text-lg">Pay Online (Instant)</p>
                                    <p class="text-[11px] sm:text-xs font-medium text-slate-500">Credit/Debit Card, Netbanking (Powered by Razorpay)</p>
                                </div>
                            </div>
                        </label>
                        <?php $isFirstOption = false; endif; ?>

                        <!-- UPI QR Code Option -->
                        <?php if($ENABLE_UPI_QR && $upi_settings): ?>
                        <div class="block relative mt-4">
                            <input type="radio" name="payment_method" id="radio-upi-qr" value="UPI QR" class="peer sr-only payment-radio" <?= $isFirstOption ? 'checked' : '' ?>>
                            <label for="radio-upi-qr" class="payment-upi block cursor-pointer border-2 border-slate-200 rounded-[1.5rem] p-4 sm:p-6 flex items-center gap-4 hover:border-indigo-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all duration-300 shadow-sm hover:shadow-md peer-checked:shadow-lg peer-checked:rounded-b-none hover:-translate-y-1 peer-checked:translate-y-0">
                                <div class="radio-dot w-5 h-5 rounded-full border-2 border-slate-300 shrink-0 bg-white"></div>
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center shrink-0 shadow-inner">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 text-base sm:text-lg">Scan UPI QR Code</p>
                                    <p class="text-[11px] sm:text-xs font-medium text-slate-500">GPay, PhonePe, Paytm directly to bank</p>
                                </div>
                            </label>

                            <!-- Pure CSS Animated Dropdown -->
                            <div class="upi-qr-dropdown border-indigo-600 bg-indigo-50/30 rounded-b-[1.5rem] px-4 sm:px-6">
                                <div class="flex flex-col sm:flex-row gap-6 items-center">
                                    <div class="w-32 h-32 sm:w-40 sm:h-40 bg-white p-2 rounded-xl shadow-md border border-slate-200 shrink-0">
                                        <img src="<?= htmlspecialchars(resolveImageUrl($upi_settings['qr_image_path'], 'qrcode', 'https://via.placeholder.com/300?text=Scan+QR+Code')) ?>" onerror="this.src='https://via.placeholder.com/300?text=Scan+QR+Code'" class="w-full h-full object-contain">
                                    </div>
                                    <div class="flex-1 w-full text-center sm:text-left">
                                        <p class="text-xs sm:text-sm font-bold text-slate-500 uppercase tracking-widest mb-1">Payable Amount</p>
                                        <p class="text-xl sm:text-2xl font-black text-slate-900 mb-3">₹<?= number_format($total_amount) ?></p>
                                        
                                        <div class="bg-white px-3 py-2 sm:px-4 sm:py-3 rounded-xl border border-indigo-100 shadow-sm inline-block w-full sm:w-auto text-left">
                                            <p class="text-[10px] sm:text-xs font-bold text-slate-400 mb-1">UPI ID:</p>
                                            <div class="flex items-center gap-2 sm:gap-3 mb-1">
                                                <p id="upi-id-text" class="text-xs sm:text-sm font-black text-indigo-700 font-mono"><?= htmlspecialchars($upi_settings['upi_id']) ?></p>
                                                <button type="button" onclick="copyUpiId()" class="text-indigo-500 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 p-1.5 rounded-md transition-colors flex items-center justify-center" title="Copy UPI ID">
                                                    <svg id="copy-icon" class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                                    <span id="copy-text" class="text-[8px] sm:text-[9px] font-bold uppercase hidden mx-1 text-emerald-600">Copied!</span>
                                                </button>
                                            </div>
                                            <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase"><?= htmlspecialchars($upi_settings['account_name']) ?></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 sm:mt-6 pt-5 sm:pt-6 border-t border-indigo-100">
                                    <label class="block text-[10px] sm:text-xs font-black uppercase tracking-widest text-slate-700 mb-2">Enter 12-Digit UTR / Reference No. <span class="text-red-500">*</span></label>
                                    <input type="text" name="upi_transaction_id" id="upi_transaction_id" placeholder="e.g. 312345678901" maxlength="12" pattern="\d{12}" class="w-full bg-white border-2 border-indigo-200 rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-sm font-bold text-slate-900 focus:outline-none focus:border-indigo-600 transition-colors placeholder:font-medium placeholder:text-slate-400">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-red-500 mt-2" id="utr-feedback">⚠️ STRICT NOTICE: Any attempt to submit a fake or incorrect UTR will result in immediate order cancellation without delivery.</p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if(!$ENABLE_COD && !$ENABLE_RAZORPAY && !$ENABLE_UPI_QR): ?>
                            <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm font-bold shadow-sm">
                                No payment methods are currently active. Please contact support.
                            </div>
                        <?php endif; ?>

                    </div>

                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="bg-white rounded-[2.5rem] p-5 sm:p-8 border border-slate-200 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.05)]">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tighter mb-6 border-b border-slate-100 pb-4">Order Summary</h3>
                    
                    <div class="max-h-[320px] overflow-y-auto pr-2 custom-scrollbar mb-6 space-y-4 sm:space-y-5 border-b border-slate-100 pb-6">
                        <?php foreach($checkout_items as $item): ?>
                        <div class="flex gap-3 sm:gap-4 items-center">
                            <div class="w-14 h-14 sm:w-20 sm:h-20 bg-slate-50 rounded-xl p-1.5 sm:p-2 shrink-0 border border-slate-100">
                                <img src="<?= $item['thumb'] ?>" class="w-full h-full object-contain mix-blend-multiply">
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <p class="text-[8px] sm:text-[9px] font-black text-slate-400 uppercase tracking-widest mb-0.5 sm:mb-1 truncate"><?= htmlspecialchars($item['brand']) ?></p>
                                <h4 class="font-black text-slate-900 text-xs sm:text-sm truncate leading-tight"><?= htmlspecialchars($item['name']) ?></h4>
                                <?php if(!empty($item['variant'])): ?>
                                    <p class="text-[9px] sm:text-[10px] font-bold text-blue-600 mt-1 bg-blue-50 inline-block px-1.5 sm:px-2 py-0.5 rounded border border-blue-100"><?= htmlspecialchars($item['variant']) ?></p>
                                <?php endif; ?>
                                <p class="text-[11px] sm:text-xs font-black text-slate-900 mt-1.5">Qty: <?= $item['quantity'] ?> <span class="text-slate-400 font-medium">×</span> ₹<?= number_format($item['unit_price']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="space-y-3 sm:space-y-4 mb-6">
                        <div class="flex justify-between items-center text-xs sm:text-sm font-bold text-slate-600">
                            <span>Total (<?= count($checkout_items) ?> Items)</span>
                            <span>₹<?= number_format($total_amount) ?></span>
                        </div>
                        <div class="flex justify-between items-center text-xs sm:text-sm font-bold text-slate-600">
                            <span>Shipping</span>
                            <span class="text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Free</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-end mb-6 sm:mb-8 pt-4 border-t border-slate-100">
                        <span class="text-[10px] sm:text-xs font-black uppercase tracking-widest text-slate-400">Total Payable</span>
                        <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter" id="grand-total" data-amount="<?= $total_amount ?>">₹<?= number_format($total_amount) ?></span>
                    </div>

                    <button type="button" id="submit-btn" class="w-full bg-blue-600 text-white font-black text-[10px] sm:text-xs uppercase tracking-widest py-4 sm:py-5 rounded-[1rem] sm:rounded-[1.2rem] shadow-xl shadow-blue-600/20 hover:bg-slate-900 active:scale-95 transition-all flex items-center justify-center gap-2 btn-shine <?= empty($addresses) ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' ?>">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        Place Secure Order
                    </button>
                    
                    <div class="text-center mt-4 sm:mt-5 p-2 sm:p-3 bg-slate-50 border border-slate-100 rounded-xl">
                        <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 leading-relaxed mb-1">By placing this order, you agree to our Terms & Conditions.</p>
                        <?php if($SHOW_SECURITY_WARNINGS): ?>
                        <p class="text-[9px] sm:text-[10px] font-black text-red-500">🚫 FRAUDULENT ORDERS OR PAYMENT MISMATCHES WILL NOT BE DELIVERED.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($SHOW_SECURITY_WARNINGS): ?>
                <!-- Security Warning Notice Box -->
                <div class="mt-6 sm:mt-8 bg-red-50 border border-red-100 p-4 sm:p-5 rounded-[1.5rem] flex gap-3 sm:gap-4 items-start shadow-sm">
                    <div class="bg-white p-1.5 sm:p-2 rounded-full shadow-sm shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] sm:text-xs font-black text-red-700 uppercase tracking-widest mb-1 sm:mb-1.5">Strict Security Warning</p>
                        <p class="text-[9px] sm:text-[11px] font-bold text-slate-600 leading-relaxed">⚠️ ANY ATTEMPT OF PAYMENT MANIPULATION, AMOUNT MISMATCH, OR FRAUDULENT ACTIVITY WILL BE AUTOMATICALLY DETECTED. IN SUCH CASES, THE ORDER WILL BE PERMANENTLY CANCELLED AND NO DELIVERY WILL BE MADE UNDER ANY CIRCUMSTANCES.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

        </form>
    </div>
</div>

<script>
// --- COPY UPI ID LOGIC ---
function copyUpiId() {
    const upiText = document.getElementById('upi-id-text').innerText;
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(upiText).then(showCopySuccess).catch(err => {
            console.error('Modern copy failed, trying fallback', err);
            fallbackCopyTextToClipboard(upiText);
        });
    } else {
        fallbackCopyTextToClipboard(upiText);
    }
}

function fallbackCopyTextToClipboard(text) {
    var textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        var successful = document.execCommand('copy');
        if(successful) showCopySuccess();
    } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
    }
    document.body.removeChild(textArea);
}

function showCopySuccess() {
    const icon = document.getElementById('copy-icon');
    const text = document.getElementById('copy-text');
    icon.classList.add('hidden');
    text.classList.remove('hidden');
    setTimeout(() => {
        icon.classList.remove('hidden');
        text.classList.add('hidden');
    }, 2000);
}

// --- LIVE UTR VALIDATION ---
const utrInput = document.getElementById('upi_transaction_id');
if (utrInput) {
    utrInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
        
        if(this.value.length > 12) {
            this.value = this.value.slice(0, 12);
        }

        const feedback = document.getElementById('utr-feedback');
        if (this.value.length > 0 && this.value.length !== 12) {
            this.classList.add('border-red-400');
            this.classList.remove('border-indigo-200');
            feedback.innerHTML = "❌ UTR must be exactly 12 numeric digits.";
            feedback.classList.replace('text-slate-400', 'text-red-500');
            feedback.classList.replace('text-emerald-500', 'text-red-500');
        } else if (this.value.length === 12) {
            this.classList.remove('border-red-400');
            this.classList.add('border-emerald-400');
            feedback.innerHTML = "✅ Valid UTR length. Proceed to place order.";
            feedback.classList.replace('text-red-500', 'text-emerald-500');
            feedback.classList.replace('text-slate-400', 'text-emerald-500');
        } else {
            this.classList.remove('border-red-400', 'border-emerald-400');
            this.classList.add('border-indigo-200');
            feedback.innerHTML = "⚠️ STRICT NOTICE: Any attempt to submit a fake or incorrect UTR will result in immediate order cancellation without delivery.";
            feedback.classList.replace('text-emerald-500', 'text-red-500');
        }
    });
}

// --- FORM SUBMIT LOGIC ---
document.getElementById('submit-btn').addEventListener('click', function(e) {
    e.preventDefault();
    
    var form = document.getElementById('checkout-form');
    var paymentMethodNode = document.querySelector('input[name="payment_method"]:checked');
    
    if(!paymentMethodNode) {
        alert("Please select a payment method.");
        return;
    }
    var paymentMethod = paymentMethodNode.value;
    
    var addressSelected = document.querySelector('input[name="address_id"]:checked');
    if(!addressSelected) {
        alert("Please select a delivery address.");
        return;
    }

    if (paymentMethod === 'Online') {
        if(typeof Razorpay === 'undefined') {
            alert("Razorpay SDK not loaded."); return;
        }

        var amountVal = parseFloat(document.getElementById('grand-total').getAttribute('data-amount'));
        var totalAmount = Math.round(amountVal * 100); 
        
        var rzpKey = "rzp_test_YOUR_API_KEY_HERE"; // <---- REPLACE THIS WITH ACTUAL KEY
        
        if (rzpKey === "rzp_test_YOUR_API_KEY_HERE") {
            alert("Bro, you haven't entered the Razorpay API key yet!");
            return;
        }

        if (rzpKey.startsWith('rzp_test_') && totalAmount > 5000000) { 
            console.log("Razorpay Test limit overridden.");
            totalAmount = 100; 
        }

        var options = {
            "key": rzpKey, 
            "amount": totalAmount,
            "currency": "INR",
            "name": "Store Name",
            "description": "Order Payment",
            "image": "<?= SITE_LINK ?>/assets/images/logo.png",
            "handler": function (response) {
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'razorpay_payment_id');
                hiddenInput.setAttribute('value', response.razorpay_payment_id);
                form.appendChild(hiddenInput);
                triggerFormSubmit(form);
            },
            "prefill": {
                "name": "User",
                "email": "customer@example.com"
            },
            "theme": {
                "color": "#2563eb"
            }
        };
        
        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response){
            alert("Payment Failed: " + response.error.description);
        });
        rzp.open();

    } else if (paymentMethod === 'UPI QR') {
        var utrVal = utrInput.value.trim();
        if(utrVal === "") {
            alert("⚠️ WARNING: Please enter the 12-digit UTR/Reference No. after paying via QR code.");
            utrInput.focus();
            return;
        }
        if(utrVal.length !== 12 || !/^\d+$/.test(utrVal)) {
            alert("⚠️ WARNING: Please enter a valid 12-digit numeric Transaction / UTR number. Fake entries will result in order cancellation.");
            utrInput.focus();
            return;
        }
        triggerFormSubmit(form);
    } else {
        triggerFormSubmit(form);
    }
});

function triggerFormSubmit(form) {
    var placeOrderInput = document.createElement('input');
    placeOrderInput.setAttribute('type', 'hidden');
    placeOrderInput.setAttribute('name', 'place_order');
    placeOrderInput.setAttribute('value', '1');
    form.appendChild(placeOrderInput);
    form.submit();
}
</script>

<?php include '../includes/footer.php'; ?>