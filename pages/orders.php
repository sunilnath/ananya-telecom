<?php
// pages/orders.php
session_start();

// Include config and DB
require_once '../includes/config.php';
require_once '../includes/db.php';

// HELPER FUNCTION: To handle full URLs vs Local filenames for images safely
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $folder = 'products', $fallback = 'https://via.placeholder.com/200') {
        if (empty($path)) return $fallback;
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        return rtrim(SITE_LINK, '/') . '/uploads/' . $folder . '/' . ltrim($path, '/');
    }
}

// 1. Auth Guard
if (!isset($_SESSION['user_id'])) {
    header("Location: " . SITE_LINK . "/auth");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Fetch User Data
try {
    $stmtUserFetch = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmtUserFetch->execute([$user_id]);
    $user = $stmtUserFetch->fetch();
    
    if (!$user) {
        session_destroy();
        header("Location: " . SITE_LINK . "/auth");
        exit;
    }
} catch (PDOException $e) {
    die("Connection lost. Please refresh.");
}

// 3. Handle Session Messages properly BEFORE closing session write (BUG FIX)
$success_msg = isset($_SESSION['success_msg']) ? $_SESSION['success_msg'] : '';
if (!empty($success_msg)) {
    unset($_SESSION['success_msg']); // Clear message so it doesn't stick forever
}

// Now it is safe to close session write to prevent locking during heavy DB operations
session_write_close();

// 4. Fetch User Orders
$orders = [];
try {
    $stmtOrders = $pdo->prepare("
        SELECT 
            o.id as order_id, o.total_amount, o.status, o.payment_method, o.created_at,
            oi.variant_info, oi.quantity, oi.price as item_price,
            p.name as product_name, p.slug as product_slug,
            (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC LIMIT 1) as image_url
        FROM orders o
        INNER JOIN order_items oi ON o.id = oi.order_id
        INNER JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC
    ");
    $stmtOrders->execute([$user_id]);
    $raw_orders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);

    // Grouping items by order_id
    foreach ($raw_orders as $row) {
        $oid = $row['order_id'];
        if (!isset($orders[$oid])) {
            $orders[$oid] = [
                'order_id' => $oid,
                'total_amount' => $row['total_amount'],
                'status' => $row['status'],
                'payment_method' => $row['payment_method'],
                'created_at' => $row['created_at'],
                'items' => []
            ];
        }
        $orders[$oid]['items'][] = [
            'product_name' => $row['product_name'],
            'product_slug' => $row['product_slug'],
            'variant_info' => $row['variant_info'],
            'quantity' => $row['quantity'],
            'item_price' => $row['item_price'],
            'image_url' => $row['image_url']
        ];
    }
} catch (PDOException $e) {
    $orders = [];
}

function getStatusStyle($status) {
    $status = strtolower(trim($status));
    switch ($status) {
        case 'pending': return 'bg-amber-50 text-amber-600 border-amber-200';
        case 'processing': 
        case 'confirmed': return 'bg-blue-50 text-blue-600 border-blue-200';
        case 'shipped': return 'bg-indigo-50 text-indigo-600 border-indigo-200';
        case 'delivered': return 'bg-emerald-50 text-emerald-600 border-emerald-200';
        case 'cancelled': return 'bg-red-50 text-red-600 border-red-200';
        default: return 'bg-slate-50 text-slate-600 border-slate-200';
    }
}

// ==========================================
// 🚀 DYNAMIC SEO: NOINDEX FOR ORDERS PAGE
// ==========================================
$seo = [
    'title'       => 'My Orders | Ananya Telecom',
    'description' => 'View and track your order history securely at Ananya Telecom.',
    'robots'      => 'noindex, nofollow', // ❌ PREVENTS GOOGLE FROM INDEXING PRIVATE PAGE
    'url'         => SITE_LINK . '/orders'
];

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 pt-20 sm:pt-28 pb-24 relative z-10">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="mb-10 text-center lg:text-left">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">My Orders</h1>
            <p class="text-slate-500 font-bold">Track and manage your purchases.</p>
        </div>

        <!-- FIX: Added "items-start" and matched gap classes with dashboard.php to fix sticky sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8 items-start">
            <?php include '../includes/profile-nav.php'; ?>

            <div class="lg:col-span-3 space-y-6">
                <?php if ($success_msg): ?>
                    <div class="bg-emerald-50 text-emerald-600 border border-emerald-200 p-4 rounded-xl font-bold flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <?= htmlspecialchars($success_msg) ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <div class="bg-white rounded-[2rem] p-16 border border-slate-200 text-center shadow-sm">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tighter mb-2">No Orders Found</h3>
                        <p class="text-slate-500 font-medium text-sm mb-6">You haven't placed any orders with us yet.</p>
                        <a href="<?= SITE_LINK ?>/shop" class="inline-block bg-blue-600 text-white px-8 py-3.5 rounded-xl font-black uppercase text-[10px] tracking-widest shadow-xl shadow-blue-600/20 hover:bg-slate-900 transition-colors">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <?php foreach($orders as $order): ?>
                        <div class="bg-white rounded-[2rem] border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="bg-slate-50/50 p-5 sm:p-6 border-b border-slate-100 flex flex-wrap justify-between items-center gap-4">
                                <div class="flex gap-6 sm:gap-10">
                                    <div>
                                        <p class="text-[9px] uppercase font-black tracking-widest text-slate-400 mb-0.5">Order ID</p>
                                        <p class="font-black text-sm sm:text-base text-slate-900">#<?= str_pad($order['order_id'], 6, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] uppercase font-black tracking-widest text-slate-400 mb-0.5">Total</p>
                                        <p class="font-black text-sm sm:text-base text-slate-900">₹<?= number_format($order['total_amount'], 2) ?></p>
                                    </div>
                                </div>
                                <span class="px-3 py-1.5 rounded-lg text-[9px] sm:text-[10px] font-black uppercase tracking-widest border <?= getStatusStyle($order['status']) ?>">
                                    <?= htmlspecialchars($order['status']) ?>
                                </span>
                            </div>

                            <div class="p-4 sm:p-6 divide-y divide-slate-100">
                                <?php foreach($order['items'] as $item): ?>
                                    <div class="py-4 first:pt-0 last:pb-0 flex gap-4 sm:gap-6 items-center">
                                        <!-- BUG FIXED: Used resolveImageUrl for safety -->
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-slate-50 rounded-xl border border-slate-100 p-2 shrink-0 flex items-center justify-center">
                                            <img src="<?= htmlspecialchars(resolveImageUrl($item['image_url'], 'products', 'https://via.placeholder.com/200')) ?>" class="max-w-full max-h-full object-contain mix-blend-multiply" alt="<?= htmlspecialchars($item['product_name']) ?>">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <a href="<?= SITE_LINK ?>/product/<?= htmlspecialchars($item['product_slug']) ?>" class="block font-black text-sm sm:text-base text-slate-900 truncate hover:text-blue-600 transition-colors">
                                                <?= htmlspecialchars($item['product_name']) ?>
                                            </a>
                                            <?php if(!empty($item['variant_info'])): ?>
                                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold bg-slate-100 inline-block px-2 py-0.5 rounded mt-1 border border-slate-200"><?= htmlspecialchars($item['variant_info']) ?></p>
                                            <?php endif; ?>
                                            <div class="flex justify-between items-center mt-2 sm:mt-3">
                                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Qty: <?= $item['quantity'] ?></span>
                                                <span class="font-black text-slate-900 text-sm">₹<?= number_format($item['item_price'], 2) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="bg-slate-50/50 p-4 sm:p-5 border-t border-slate-100 flex justify-between items-center">
                                <p class="text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    Paid via: <?= htmlspecialchars($order['payment_method']) ?>
                                </p>
                                <a href="<?= SITE_LINK ?>/invoice?id=<?= $order['order_id'] ?>" target="_blank" class="bg-white text-slate-900 border border-slate-200 hover:border-slate-400 px-4 py-2 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all shadow-sm hover:shadow-md flex items-center gap-1.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Invoice
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>