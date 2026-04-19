<?php
// pages/invoice.php
session_start();

// Include config and DB
require_once '../includes/config.php';
require_once '../includes/db.php';

// Auth Guard
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized Access. Please log in.");
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$order_id) {
    die("Invalid Order ID.");
}

try {
    // 1. Fetch Order & Delivery Address Details
    $stmtOrder = $pdo->prepare("
        SELECT o.*, a.contact_name, a.contact_phone, a.address_line1, a.address_line2, a.landmark, a.city, a.state, a.pincode 
        FROM orders o 
        JOIN user_addresses a ON o.address_id = a.id 
        WHERE o.id = ? AND o.user_id = ?
    ");
    $stmtOrder->execute([$order_id, $user_id]);
    $order = $stmtOrder->fetch();

    if (!$order) {
        die("Order not found or access denied.");
    }

    // 2. Fetch Order Items
    $stmtItems = $pdo->prepare("
        SELECT oi.*, p.name as product_name
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order_id]);
    $items = $stmtItems->fetchAll();

} catch (PDOException $e) {
    die("Database Error while fetching invoice.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background-color: white !important; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e2e8f0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 p-4 sm:p-8 antialiased">

    <!-- Action Bar (Hidden in Print) -->
    <div class="max-w-4xl mx-auto flex justify-end gap-4 mb-6 no-print">
        <button onclick="window.close()" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 transition-colors">Close</button>
        <button onclick="window.print()" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:bg-blue-700 transition-colors shadow-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print Invoice
        </button>
    </div>

    <!-- Invoice Paper -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 shadow-sm border border-slate-200 rounded-2xl print-border">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start border-b border-slate-100 pb-8 mb-8 gap-6">
            <div>
                <h1 class="font-black text-3xl tracking-tighter text-slate-900 leading-none">ANANYA<span class="text-blue-600 italic">.</span></h1>
                <p class="text-[9px] font-black tracking-[0.3em] text-slate-400 uppercase mb-4">Telecom</p>
                <p class="text-xs text-slate-500 leading-relaxed max-w-xs">
                    <?= htmlspecialchars($settings['address'] ?? 'Ananya Telecom Store, Main Market Area, City Center') ?><br>
                    Phone: <?= htmlspecialchars($settings['contact_phone'] ?? '+91 77799 99458') ?><br>
                    Email: <?= htmlspecialchars($settings['contact_email'] ?? 'telecomananya@gmail.com') ?>
                </p>
            </div>
            <div class="text-left sm:text-right">
                <h2 class="text-3xl font-black text-slate-200 uppercase tracking-widest mb-4">Invoice</h2>
                <div class="text-xs font-bold text-slate-500 space-y-1">
                    <p><span class="text-slate-400 w-20 inline-block">Invoice No:</span> <span class="text-slate-900">#INV-<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span></p>
                    <p><span class="text-slate-400 w-20 inline-block">Order Date:</span> <span class="text-slate-900"><?= date('d M, Y', strtotime($order['created_at'])) ?></span></p>
                    <p><span class="text-slate-400 w-20 inline-block">Order Status:</span> <span class="text-slate-900"><?= htmlspecialchars($order['status']) ?></span></p>
                    <p><span class="text-slate-400 w-20 inline-block">Payment:</span> <span class="text-slate-900"><?= htmlspecialchars($order['payment_method']) ?></span></p>
                </div>
            </div>
        </div>

        <!-- Billing Info -->
        <div class="mb-10">
            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 border-b border-slate-100 pb-2">Billed / Shipped To</h3>
            <p class="text-base font-black text-slate-900 mb-1"><?= htmlspecialchars($order['contact_name']) ?></p>
            <p class="text-sm font-medium text-slate-600 leading-relaxed">
                <?= htmlspecialchars($order['address_line1']) ?><br>
                <?php if(!empty($order['address_line2'])) echo htmlspecialchars($order['address_line2']) . '<br>'; ?>
                <?php if(!empty($order['landmark'])) echo htmlspecialchars($order['landmark']) . '<br>'; ?>
                <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?><br>
                <span class="font-bold text-slate-800 mt-1 inline-block">Phone: +91 <?= htmlspecialchars($order['contact_phone']) ?></span>
            </p>
        </div>

        <!-- Items Table -->
        <div class="mb-10 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-y-2 border-slate-900 text-[10px] font-black uppercase tracking-widest text-slate-500">
                        <th class="py-4 px-2">Description</th>
                        <th class="py-4 px-2 text-center w-24">Qty</th>
                        <th class="py-4 px-2 text-right w-32">Unit Price</th>
                        <th class="py-4 px-2 text-right w-32">Total</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-bold text-slate-700">
                    <?php foreach($items as $item): ?>
                        <tr class="border-b border-slate-100">
                            <td class="py-4 px-2">
                                <p class="text-slate-900 font-black"><?= htmlspecialchars($item['product_name']) ?></p>
                                <?php if(!empty($item['variant_info'])): ?>
                                    <p class="text-[10px] text-slate-500 font-medium mt-0.5"><?= htmlspecialchars($item['variant_info']) ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-2 text-center"><?= $item['quantity'] ?></td>
                            <td class="py-4 px-2 text-right">₹<?= number_format($item['price']) ?></td>
                            <td class="py-4 px-2 text-right text-slate-900">₹<?= number_format($item['price'] * $item['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="flex justify-end mb-12">
            <div class="w-full sm:w-72 space-y-3">
                <div class="flex justify-between text-sm font-bold text-slate-600">
                    <span>Subtotal</span>
                    <span>₹<?= number_format($order['total_amount']) ?></span>
                </div>
                <div class="flex justify-between text-sm font-bold text-slate-600">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-slate-600 border-b border-slate-100 pb-3">
                    <span>Tax</span>
                    <span>Included</span>
                </div>
                <div class="flex justify-between text-xl font-black text-slate-900 pt-2">
                    <span>Grand Total</span>
                    <span>₹<?= number_format($order['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <!-- Footer Notes -->
        <div class="border-t-2 border-slate-900 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs font-bold text-slate-500">
            <p>Thank you for shopping with Ananya Telecom.</p>
            <p>This is a computer generated invoice.</p>
        </div>

    </div>

    <!-- Auto Print Script (Optional: Un-comment to print automatically on open) -->
    <!-- <script> window.onload = function() { window.print(); } </script> -->
</body>
</html>