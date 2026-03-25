<?php
// pages/orders.php
session_start();

// Include config and DB
require_once '../includes/config.php';
require_once '../includes/db.php';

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

// Close session write to prevent locking during heavy DB operations
session_write_close();

// 3. Fetch User Orders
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

$success_msg = isset($_SESSION['success_msg']) ? $_SESSION['success_msg'] : '';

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

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 pt-20 sm:pt-28 pb-24 relative z-10">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="mb-10 text-center lg:text-left">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">My Orders</h1>
            <p class="text-slate-500 font-bold">Track and manage your purchases.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <?php include '../includes/profile-nav.php'; ?>

            <div class="lg:col-span-3 space-y-6">
                <?php if ($success_msg): ?>
                    <div class="bg-emerald-50 text-emerald-600 border border-emerald-200 p-4 rounded-xl font-bold">
                        <?= htmlspecialchars($success_msg) ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <div class="bg-white rounded-3xl p-16 border border-slate-200 text-center">
                        <h3 class="text-xl font-black">No Orders Found</h3>
                        <a href="<?= SITE_LINK ?>/shop" class="mt-4 inline-block bg-blue-600 text-white px-8 py-3 rounded-xl font-black uppercase text-xs">Shop Now</a>
                    </div>
                <?php else: ?>
                    <?php foreach($orders as $order): ?>
                        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="bg-slate-50 p-5 border-b border-slate-100 flex flex-wrap justify-between items-center gap-4">
                                <div class="flex gap-6">
                                    <div>
                                        <p class="text-[10px] uppercase font-black text-slate-400">Order ID</p>
                                        <p class="font-black text-sm">#<?= str_pad($order['order_id'], 6, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] uppercase font-black text-slate-400">Total</p>
                                        <p class="font-black text-sm">₹<?= number_format($order['total_amount'], 2) ?></p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase border <?= getStatusStyle($order['status']) ?>">
                                    <?= htmlspecialchars($order['status']) ?>
                                </span>
                            </div>

                            <div class="p-6 divide-y divide-slate-100">
                                <?php foreach($order['items'] as $item): ?>
                                    <div class="py-4 first:pt-0 last:pb-0 flex gap-4 items-center">
                                        <div class="w-20 h-20 bg-slate-50 rounded-xl border border-slate-100 p-2 shrink-0">
                                            <img src="uploads/products/<?= !empty($item['image_url']) ? htmlspecialchars($item['image_url']) : 'https://via.placeholder.com/200' ?>" class="w-full h-full object-contain mix-blend-multiply">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-black text-slate-900 truncate"><?= htmlspecialchars($item['product_name']) ?></p>
                                            <p class="text-xs text-slate-500 font-bold"><?= htmlspecialchars($item['variant_info'] ?? '') ?></p>
                                            <div class="flex justify-between items-center mt-2">
                                                <span class="text-xs font-black text-slate-400 uppercase">Qty: <?= $item['quantity'] ?></span>
                                                <span class="font-black text-slate-900">₹<?= number_format($item['item_price'], 2) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="bg-slate-50/50 p-4 border-t border-slate-100 flex justify-between items-center">
                                <p class="text-[10px] font-black text-slate-400 uppercase">Paid via: <?= htmlspecialchars($order['payment_method']) ?></p>
                                <a href="<?= SITE_LINK ?>/invoice?id=<?= $order['order_id'] ?>" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase">Invoice</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>