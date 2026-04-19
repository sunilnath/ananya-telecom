<?php // File Path: pages/orders.php ?>
<?php
$pageTitle = "Order Management | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- CRUD LOGIC START ---

$message = "";
$error = "";

// 1. Handle Status Update
if (isset($_POST['update_order_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    if ($stmt->execute()) {
        $message = "Order #$order_id status updated to $new_status";
    } else {
        $error = "Failed to update status.";
    }
}

// 2. Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Order #$id removed from system.";
    }
}

// 3. Search & Filter
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$status_filter = mysqli_real_escape_string($conn, $_GET['status'] ?? '');

$where_clauses = [];
if (!empty($search)) {
    $where_clauses[] = "(u.full_name LIKE '%$search%' OR o.id LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $where_clauses[] = "o.status = '$status_filter'";
}
$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Fetch Orders with User Info
$orders_query = "
    SELECT o.*, u.full_name, u.email, u.phone, 
    (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    $where_sql 
    ORDER BY o.created_at DESC";
$orders = $conn->query($orders_query);

// Stats
$stats_pending = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'Pending'")->fetch_assoc()['count'];
?>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <header class="sticky top-0 z-40 header-glass border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Sales</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Orders</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-100">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span class="text-[10px] font-black text-amber-700 uppercase tracking-widest"><?php echo $stats_pending; ?> Pending</span>
            </div>
        </div>
    </header>

    <div class="p-4 sm:p-10 space-y-6">
        
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Filter & Search Section -->
        <div class="bg-white p-4 sm:p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Search Order</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Order ID or Customer Name..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-10 pr-4 py-3 text-xs font-bold focus:bg-white focus:border-blue-500 transition-all outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Lifecycle Status</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-xs font-bold focus:bg-white outline-none">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php echo $status_filter == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Confirmed" <?php echo $status_filter == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="Shipped" <?php echo $status_filter == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="Delivered" <?php echo $status_filter == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                        <option value="Cancelled" <?php echo $status_filter == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-600 transition-all">Filter</button>
                    <a href="orders" class="bg-slate-100 text-slate-500 p-3 rounded-2xl hover:bg-slate-200 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-6 sm:px-8 py-5">Order ID</th>
                            <th class="px-6 sm:px-8 py-5">Customer</th>
                            <th class="px-6 sm:px-8 py-5 hidden md:table-cell">Details</th>
                            <th class="px-6 sm:px-8 py-5 text-right">Amount</th>
                            <th class="px-6 sm:px-8 py-5">Status</th>
                            <th class="px-8 py-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($orders->num_rows > 0): ?>
                            <?php while($row = $orders->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-6 sm:px-8 py-6">
                                    <span class="font-black text-slate-900 text-sm tracking-tighter">#<?php echo $row['id']; ?></span>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-1"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></p>
                                </td>
                                <td class="px-6 sm:px-8 py-6">
                                    <p class="font-bold text-slate-700 text-sm"><?php echo $row['full_name']; ?></p>
                                    <p class="text-[10px] text-slate-400 mt-1"><?php echo $row['phone']; ?></p>
                                </td>
                                <td class="px-6 sm:px-8 py-6 hidden md:table-cell">
                                    <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-500 text-[9px] font-black uppercase tracking-widest">
                                        <?php echo $row['item_count']; ?> Items
                                    </span>
                                    <p class="text-[10px] text-slate-400 mt-1 font-medium"><?php echo $row['payment_method']; ?></p>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-right">
                                    <p class="font-black text-slate-900 text-sm"><?php echo formatINR($row['total_amount']); ?></p>
                                </td>
                                <td class="px-6 sm:px-8 py-6">
                                    <?php 
                                        $statusClass = match($row['status']) {
                                            'Pending' => 'bg-amber-50 text-amber-600 ring-amber-500/10',
                                            'Confirmed' => 'bg-blue-50 text-blue-600 ring-blue-500/10',
                                            'Shipped' => 'bg-purple-50 text-purple-600 ring-purple-500/10',
                                            'Delivered' => 'bg-emerald-50 text-emerald-600 ring-emerald-500/10',
                                            'Cancelled' => 'bg-red-50 text-red-600 ring-red-500/10',
                                            default => 'bg-slate-100 text-slate-500'
                                        };
                                    ?>
                                    <span class="<?php echo $statusClass; ?> text-[9px] font-black px-2.5 py-1.5 rounded-lg uppercase tracking-widest ring-1">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <?php 
                                            // Fetch Address and Items for JS Modal
                                            $oid = $row['id'];
                                            $addr = $conn->query("SELECT * FROM user_addresses WHERE id = " . $row['address_id'])->fetch_assoc();
                                            $items_q = $conn->query("
                                                SELECT oi.*, p.name, p.slug, 
                                                (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC LIMIT 1) as image 
                                                FROM order_items oi 
                                                JOIN products p ON oi.product_id = p.id 
                                                WHERE oi.order_id = $oid");
                                            $row['items'] = $items_q->fetch_all(MYSQLI_ASSOC);
                                            $row['address'] = $addr;
                                        ?>
                                        <button onclick='viewOrder(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="px-8 py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs italic">No orders found in database</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Order Detail Slide-over -->
    <div id="orderModal" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div id="modalBg" onclick="closeModal()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-500 opacity-0"></div>
            <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
                <div id="modalContent" class="w-screen max-w-2xl translate-x-full transition-transform duration-500">
                    <div class="flex h-full flex-col bg-slate-50 shadow-2xl">
                        <div class="flex-1 overflow-y-auto px-4 sm:px-8 py-8 custom-scrollbar">
                            <!-- Top Header -->
                            <div class="flex items-start justify-between mb-10">
                                <div>
                                    <h2 class="text-3xl font-black text-slate-900 tracking-tighter" id="view_order_id">Order #000</h2>
                                    <p id="view_order_date" class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest"></p>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" onclick="printInvoice()" class="rounded-xl p-2.5 bg-white text-slate-600 hover:text-blue-600 shadow-sm border border-slate-200 transition-all" title="Print Bill">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                    </button>
                                    <button type="button" onclick="closeModal()" class="rounded-xl p-2 text-slate-400 hover:bg-white hover:shadow-sm transition-all">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                                <!-- Customer Info -->
                                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                                    <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-4">Customer Details</p>
                                    <h3 id="view_name" class="font-bold text-slate-900"></h3>
                                    <p id="view_email" class="text-xs text-slate-500 mt-1"></p>
                                    <p id="view_phone" class="text-xs font-bold text-slate-700 mt-3"></p>
                                </div>
                                <!-- Shipping Address -->
                                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                                    <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-4">Shipping Address</p>
                                    <address id="view_address" class="text-xs text-slate-600 not-italic leading-relaxed font-medium"></address>
                                </div>
                            </div>

                            <!-- Item List -->
                            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mb-8">
                                <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/50">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Purchased Items</p>
                                </div>
                                <div id="items_container" class="divide-y divide-slate-50">
                                    <!-- Items injected by JS -->
                                </div>
                                <div class="p-6 bg-slate-50/30">
                                    <div class="flex justify-between items-center">
                                        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">Total Pay</p>
                                        <p id="view_total" class="text-2xl font-black text-slate-900 tracking-tighter"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Management -->
                            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                                <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-4">Lifecycle Update</p>
                                <form method="POST" class="flex gap-3">
                                    <input type="hidden" name="order_id" id="status_order_id">
                                    <select name="status" id="view_status_select" class="flex-1 bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-xs font-black uppercase tracking-widest outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/10">
                                        <option value="Pending">Pending</option>
                                        <option value="Confirmed">Confirmed</option>
                                        <option value="Shipped">Shipped</option>
                                        <option value="Delivered">Delivered</option>
                                        <option value="Cancelled">Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_order_status" class="bg-blue-600 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 transition-all shadow-lg shadow-blue-500/20">Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const modal = document.getElementById('orderModal');
    const modalBg = document.getElementById('modalBg');
    const modalContent = document.getElementById('modalContent');
    const itemsContainer = document.getElementById('items_container');
    let currentOrderData = null;

    function formatCurrency(val) {
        return '₹' + parseFloat(val).toLocaleString('en-IN');
    }

    // Helper to format address block robustly
    function formatAddress(addr) {
        if (!addr) return 'Address not found';
        
        const type = (addr.address_type || 'Address').toUpperCase();
        const streetParts = [];
        if (addr.house_no) streetParts.push(addr.house_no);
        if (addr.area_street) streetParts.push(addr.area_street);
        
        const mainStreet = streetParts.join(', ');
        const landmark = addr.landmark ? addr.landmark + ', ' : '';
        const location = `${landmark}${addr.city || ''}, ${addr.state || ''}`;
        const pin = addr.pincode ? `<br><span class="font-black">PIN: ${addr.pincode}</span>` : '';

        return `
            <span class="font-black text-slate-900">${type}</span><br>
            ${mainStreet}${mainStreet ? '<br>' : ''}
            ${location}${pin}
        `;
    }

    function viewOrder(data) {
        currentOrderData = data;
        document.getElementById('view_order_id').innerText = 'Order #' + data.id;
        document.getElementById('view_order_date').innerText = 'Placed on ' + data.created_at;
        document.getElementById('view_name').innerText = data.full_name;
        document.getElementById('view_email').innerText = data.email;
        document.getElementById('view_phone').innerText = data.phone;
        document.getElementById('view_total').innerText = formatCurrency(data.total_amount);
        document.getElementById('status_order_id').value = data.id;
        document.getElementById('view_status_select').value = data.status;

        // Render Address safely
        document.getElementById('view_address').innerHTML = formatAddress(data.address);

        // Render Items
        itemsContainer.innerHTML = '';
        data.items.forEach(item => {
            const imgPath = item.image.startsWith('http') ? item.image : '../uploads/products/' + item.image;
            const div = document.createElement('div');
            div.className = "p-6 flex items-center gap-4 group";
            div.innerHTML = `
                <img src="${imgPath}" class="w-14 h-14 rounded-xl object-cover border border-slate-100 shadow-sm" onerror="this.src='https://placehold.co/100x100?text=Error'">
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-slate-900 leading-tight">${item.name}</h4>
                    <p class="text-[9px] text-slate-400 font-bold uppercase mt-1 tracking-widest">${item.variant_info || 'Standard Variant'}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-black text-slate-900">${formatCurrency(item.price)}</p>
                    <p class="text-[10px] font-bold text-slate-400 mt-1">x ${item.quantity}</p>
                </div>
            `;
            itemsContainer.appendChild(div);
        });

        modal.classList.remove('hidden');
        setTimeout(() => {
            modalBg.classList.remove('opacity-0');
            modalContent.classList.remove('translate-x-full');
        }, 10);
    }

    function closeModal() {
        modalBg.classList.add('opacity-0');
        modalContent.classList.add('translate-x-full');
        setTimeout(() => { modal.classList.add('hidden'); }, 500);
    }

    // --- PRINT BILL LOGIC ---
    function printInvoice() {
        if (!currentOrderData) return;
        const data = currentOrderData;
        const addr = data.address;
        
        const printWindow = window.open('', '_blank');
        const itemsHtml = data.items.map(item => `
            <tr>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">
                    <strong>${item.name}</strong><br>
                    <small style="color: #666; font-size: 10px; text-transform: uppercase;">${item.variant_info || ''}</small>
                </td>
                <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: center;">${item.quantity}</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right;">${formatCurrency(item.price)}</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right;">${formatCurrency(item.price * item.quantity)}</td>
            </tr>
        `).join('');

        // Prepare safe address components for printing
        const streetLine = [addr.house_no, addr.area_street].filter(Boolean).join(', ');
        const locationLine = [addr.landmark, addr.city, addr.state].filter(Boolean).join(', ');

        const html = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Invoice - Order #${data.id}</title>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px; color: #333; line-height: 1.6; }
                    .header { display: flex; justify-content: space-between; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
                    .logo h1 { margin: 0; font-size: 28px; letter-spacing: -1px; }
                    .logo span { color: #2563eb; }
                    .invoice-info { text-align: right; }
                    .details { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px; }
                    .section-title { font-size: 10px; font-weight: 900; text-transform: uppercase; color: #2563eb; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                    th { background: #f8fafc; text-align: left; padding: 12px; font-size: 12px; text-transform: uppercase; }
                    .total-box { background: #f8fafc; padding: 20px; text-align: right; border-radius: 12px; }
                    .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #999; border-top: 1px solid #eee; padding-top: 20px; }
                    @media print { .no-print { display: none; } body { padding: 20px; } }
                </style>
            </head>
            <body>
                <div class="header">
                    <div class="logo">
                        <h1>ANANYA<span>.</span> TELECOM</h1>
                        <p style="margin: 5px 0 0; font-size: 12px; font-weight: bold; color: #666;">PREMIUM MOBILE STORE</p>
                    </div>
                    <div class="invoice-info">
                        <h2 style="margin: 0;">TAX INVOICE</h2>
                        <p style="margin: 5px 0 0;">Order ID: <strong>#${data.id}</strong></p>
                        <p style="margin: 0;">Date: ${new Date(data.created_at).toLocaleDateString('en-IN', {day: '2-digit', month: 'short', year: 'numeric'})}</p>
                    </div>
                </div>

                <div class="details">
                    <div>
                        <div class="section-title">Billed To</div>
                        <strong style="font-size: 16px;">${data.full_name}</strong><br>
                        ${data.email}<br>
                        Phone: ${data.phone}
                    </div>
                    <div>
                        <div class="section-title">Shipping Address</div>
                        <strong>${(addr.address_type || 'Home').toUpperCase()}</strong><br>
                        ${streetLine}${streetLine ? '<br>' : ''}
                        ${locationLine}<br>
                        PIN: ${addr.pincode || 'N/A'}
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Price</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemsHtml}
                    </tbody>
                </table>

                <div class="total-box">
                    <p style="margin: 0; color: #666; font-size: 14px;">Grand Total</p>
                    <h1 style="margin: 5px 0 0; color: #2563eb;">${formatCurrency(data.total_amount)}</h1>
                    <p style="margin: 10px 0 0; font-size: 11px; font-weight: bold;">Payment Method: ${data.payment_method}</p>
                </div>

                <div class="footer">
                    <p>Thank you for shopping with Ananya Telecom!</p>
                    <p>This is a computer generated invoice. No signature required.</p>
                </div>

                <script>
                    window.onload = function() { 
                        window.print(); 
                        window.onafterprint = function() { window.close(); }; 
                    };
                <\/script>
            </body>
            </html>
        `;

        printWindow.document.write(html);
        printWindow.document.close();
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>