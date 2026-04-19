<?php // File Path: pages/dashboard.php ?>
<?php
$pageTitle = "Admin Dashboard | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// 1. Fetch Dynamic Stats
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'Cancelled'")->fetch_assoc()['total'] ?? 0;
$active_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status IN ('Pending', 'Confirmed', 'Shipped')")->fetch_assoc()['count'] ?? 0;
$new_callbacks = $conn->query("SELECT COUNT(*) as count FROM callback_requests WHERE status = 'new'")->fetch_assoc()['count'] ?? 0;
$total_customers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'")->fetch_assoc()['count'] ?? 0;

// 2. Fetch Recent Orders
$recent_orders_query = $conn->query("
    SELECT o.*, u.full_name, u.profile_image,
    (SELECT p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = o.id LIMIT 1) as product_name
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC LIMIT 5
");

// 3. Fetch Active Callback Requests
$callbacks_query = $conn->query("SELECT * FROM callback_requests WHERE status = 'new' ORDER BY created_at DESC LIMIT 5");
?>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <!-- Main Top Header Bar -->
    <header class="sticky top-0 z-40 header-glass border-b border-slate-200/60 px-6 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2.5 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div class="hidden sm:block">
                <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Management</h2>
                <p class="text-lg font-bold text-slate-800 tracking-tight mt-1">System Overview</p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-6">
            <!-- Search Bar -->
            <div class="relative hidden md:block group">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 group-focus-within:text-blue-500 transition-soft">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" placeholder="Quick search..." class="bg-slate-100/80 border border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl py-2.5 pl-11 pr-4 text-sm transition-all w-48 lg:w-72 outline-none font-medium">
            </div>

            <!-- Profile Info -->
            <div class="flex items-center gap-3 pl-2 sm:pl-6 border-l border-slate-200">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-black text-slate-900 leading-none">Ananya Admin</p>
                    <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-widest mt-1.5 flex items-center justify-end gap-1">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Online
                    </p>
                </div>
                <div class="relative group cursor-pointer">
                    <!-- Path updated to ../ as per previous instruction -->
                    <div class="w-11 h-11 rounded-2xl bg-blue-600 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-blue-500/30 overflow-hidden">
                        AU
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Dashboard Content -->
    <div class="p-6 sm:p-10 space-y-10">
        <!-- Welcome Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">Welcome back, Admin! 👋</h1>
                <p class="text-slate-500 font-medium mt-1">Here's your business at a glance today.</p>
            </div>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <a href="products" class="flex-1 sm:flex-none text-center bg-blue-600 text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-xl shadow-blue-500/25 hover:bg-blue-700 hover:-translate-y-0.5 active:scale-95 transition-all">
                    + New Product
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- Revenue -->
            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-5 relative z-10">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-emerald-500 text-xs font-black bg-emerald-50 px-2.5 py-1 rounded-lg">Realtime</span>
                </div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-widest relative z-10">Total Revenue</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter mt-1 relative z-10"><?php echo formatINR($total_revenue); ?></h3>
            </div>
            
            <!-- Active Orders -->
            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-5 relative z-10">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <span class="text-purple-600 text-xs font-black bg-purple-50 px-2.5 py-1 rounded-lg">Processing</span>
                </div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-widest relative z-10">Active Orders</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter mt-1 relative z-10"><?php echo $active_orders; ?></h3>
            </div>

            <!-- Callbacks -->
            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-5 relative z-10">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                    </div>
                    <span class="text-amber-600 text-xs font-black bg-amber-50 px-2.5 py-1 rounded-lg">New</span>
                </div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-widest relative z-10">New Callbacks</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter mt-1 relative z-10"><?php echo $new_callbacks; ?></h3>
            </div>

            <!-- Customers -->
            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-5 relative z-10">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <span class="text-emerald-600 text-xs font-black bg-emerald-50 px-2.5 py-1 rounded-lg">Active</span>
                </div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-widest relative z-10">Total Customers</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter mt-1 relative z-10"><?php echo $total_customers; ?></h3>
            </div>
        </div>

        <!-- Recent Orders & Callbacks Table -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <div class="xl:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Recent Orders</h3>
                        <p class="text-xs text-slate-400 font-bold mt-1 uppercase tracking-wider">Latest transactions from shop</p>
                    </div>
                    <a href="orders" class="text-blue-600 text-xs font-black hover:underline uppercase tracking-widest">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                                <th class="px-8 py-5">Order ID</th>
                                <th class="px-8 py-5">Customer</th>
                                <th class="px-8 py-5">Item</th>
                                <th class="px-8 py-5">Amount</th>
                                <th class="px-8 py-5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php while($order = $recent_orders_query->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-8 py-6 font-bold text-slate-400 group-hover:text-slate-900 transition-colors">#<?php echo $order['id']; ?></td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <?php if(!empty($order['profile_image'])): ?>
                                            <img src="../uploads/user-profiles/<?php echo $order['profile_image']; ?>" class="w-9 h-9 rounded-xl object-cover border-2 border-white shadow-sm" alt="Profile">
                                        <?php else: ?>
                                            <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm">
                                                <?php echo strtoupper(substr($order['full_name'], 0, 2)); ?>
                                            </div>
                                        <?php endif; ?>
                                        <span class="text-sm font-bold text-slate-700"><?php echo $order['full_name']; ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-sm text-slate-500 font-medium"><?php echo $order['product_name'] ?? 'Multiple Items'; ?></td>
                                <td class="px-8 py-6 text-sm font-black text-slate-900"><?php echo formatINR($order['total_amount']); ?></td>
                                <td class="px-8 py-6">
                                    <?php 
                                        $statusClass = match($order['status']) {
                                            'Delivered' => 'bg-emerald-50 text-emerald-600 ring-emerald-500/10',
                                            'Pending' => 'bg-amber-50 text-amber-600 ring-amber-500/10',
                                            'Shipped' => 'bg-blue-50 text-blue-600 ring-blue-500/10',
                                            'Cancelled' => 'bg-red-50 text-red-600 ring-red-500/10',
                                            default => 'bg-slate-50 text-slate-600 ring-slate-500/10'
                                        };
                                    ?>
                                    <span class="<?php echo $statusClass; ?> text-[9px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest ring-1">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Dynamic Callbacks List -->
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Active Callbacks</h3>
                    <p class="text-xs text-slate-400 font-bold mt-1 uppercase tracking-wider">Respond to inquiries</p>
                </div>
                <div class="flex-1 p-6 space-y-4">
                    <?php if($callbacks_query->num_rows > 0): ?>
                        <?php while($cb = $callbacks_query->fetch_assoc()): ?>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between group hover:border-blue-200 hover:bg-blue-50/30 transition-all cursor-default">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-blue-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-slate-900"><?php echo $cb['full_name']; ?></p>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1"><?php echo timeAgo($cb['created_at']); ?></p>
                                </div>
                            </div>
                            <a href="tel:<?php echo $cb['phone']; ?>" class="bg-blue-600 text-white p-2.5 rounded-xl opacity-0 group-hover:opacity-100 transition-all shadow-lg shadow-blue-500/30 hover:scale-110">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </a>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-10">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-slate-400 text-sm font-bold uppercase tracking-wider">Inbox is Empty</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                    <a href="callbacks" class="block w-full text-center bg-slate-900 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-600 hover:shadow-xl hover:shadow-blue-500/20 transition-all">Manage Requests</a>
                </div>
            </div>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>