<?php // File Path: pages/callbacks.php ?>
<?php
$pageTitle = "Callback Requests | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- CRUD LOGIC START ---

$message = "";
$error = "";

// 1. Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM callback_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Request deleted successfully!";
    } else {
        $error = "Error deleting request.";
    }
}

// 2. Handle Status Update (Quick Action)
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['update_status']);
    $stmt = $conn->prepare("UPDATE callback_requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        $message = "Status updated to " . ucfirst($status);
    }
}

// 3. Filtering & Search
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$status_filter = mysqli_real_escape_string($conn, $_GET['status'] ?? '');

$where_clauses = [];
if (!empty($search)) {
    $where_clauses[] = "(full_name LIKE '%$search%' OR phone LIKE '%$search%' OR message LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $where_clauses[] = "status = '$status_filter'";
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Fetch Requests
$requests = $conn->query("SELECT * FROM callback_requests $where_sql ORDER BY created_at DESC");

// Fetch Stats for Cards
$stats_new = $conn->query("SELECT COUNT(*) as count FROM callback_requests WHERE status = 'new'")->fetch_assoc()['count'];
$stats_contacted = $conn->query("SELECT COUNT(*) as count FROM callback_requests WHERE status = 'contacted'")->fetch_assoc()['count'];
?>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <!-- Header -->
    <header class="sticky top-0 z-40 header-glass border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">CRM</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Callback Requests</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest ring-1 ring-blue-500/10">
                <?php echo $stats_new; ?> New
            </span>
        </div>
    </header>

    <div class="p-4 sm:p-10 space-y-6">
        
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pending</p>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tighter"><?php echo $stats_new; ?></h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Contacted</p>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tighter"><?php echo $stats_contacted; ?></h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Efficiency</p>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tighter">High</h3>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white p-4 sm:p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 items-end">
                <div class="lg:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Search Requests</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name or phone..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-10 pr-4 py-3 text-xs font-bold focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Status</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-xs font-bold focus:bg-white outline-none">
                        <option value="">All Statuses</option>
                        <option value="new" <?php echo $status_filter == 'new' ? 'selected' : ''; ?>>New</option>
                        <option value="contacted" <?php echo $status_filter == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                        <option value="closed" <?php echo $status_filter == 'closed' ? 'selected' : ''; ?>>Closed</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-600 transition-all">Filter</button>
                    <a href="callbacks" class="bg-slate-100 text-slate-500 p-3 rounded-2xl hover:bg-slate-200 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- Content Table -->
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-6 sm:px-8 py-5">Customer Info</th>
                            <th class="px-6 sm:px-8 py-5 hidden md:table-cell">Message Preview</th>
                            <th class="px-6 sm:px-8 py-5">Date</th>
                            <th class="px-6 sm:px-8 py-5">Status</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($requests->num_rows > 0): ?>
                            <?php while($row = $requests->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-6 sm:px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-xs">
                                            <?php echo strtoupper(substr($row['full_name'], 0, 2)); ?>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 leading-tight text-sm"><?php echo $row['full_name']; ?></p>
                                            <a href="tel:<?php echo $row['phone']; ?>" class="text-[10px] font-bold text-blue-600 mt-1 flex items-center gap-1 hover:underline">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                                <?php echo $row['phone']; ?>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-xs text-slate-500 hidden md:table-cell">
                                    <p class="max-w-xs truncate font-medium"><?php echo $row['message']; ?></p>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-xs font-bold text-slate-400">
                                    <?php echo date('d M, h:i A', strtotime($row['created_at'])); ?>
                                </td>
                                <td class="px-6 sm:px-8 py-6">
                                    <?php 
                                        $statusClass = match($row['status']) {
                                            'new' => 'bg-amber-50 text-amber-600 ring-amber-500/10',
                                            'contacted' => 'bg-blue-50 text-blue-600 ring-blue-500/10',
                                            'closed' => 'bg-slate-100 text-slate-500 ring-slate-500/5',
                                            default => 'bg-slate-50 text-slate-400'
                                        };
                                    ?>
                                    <span class="<?php echo $statusClass; ?> text-[9px] font-black px-2.5 py-1.5 rounded-lg uppercase tracking-widest ring-1">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-1 sm:gap-2">
                                        <!-- Call Quick Action -->
                                        <a href="tel:<?php echo $row['phone']; ?>" class="p-2 text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        </a>
                                        <!-- View Modal Trigger -->
                                        <button onclick='viewDetails(<?php echo json_encode($row); ?>)' class="p-2 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                        <!-- Delete Action -->
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Permanently remove this request?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="px-8 py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs italic">No requests found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- View & Update Modal -->
    <div id="viewModal" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div id="modalBg" onclick="closeModal()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-500 opacity-0"></div>
            <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
                <div id="modalContent" class="w-screen max-w-lg translate-x-full transition-transform duration-500">
                    <div class="flex h-full flex-col bg-white shadow-2xl">
                        <div class="flex-1 overflow-y-auto px-8 py-8 custom-scrollbar">
                            <div class="flex items-start justify-between mb-8">
                                <div>
                                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Request Details</h2>
                                    <p id="det_date" class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest"></p>
                                </div>
                                <button type="button" onclick="closeModal()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <div class="space-y-8">
                                <div>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-4">Customer Profile</p>
                                    <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100">
                                        <h3 id="det_name" class="text-lg font-black text-slate-900 tracking-tight"></h3>
                                        <p id="det_phone" class="text-sm font-bold text-slate-500 mt-1"></p>
                                        <a id="det_call" href="#" class="mt-4 inline-flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-blue-600 transition-all">
                                            Call Now
                                        </a>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-4">Inquiry Message</p>
                                    <div class="p-6 bg-blue-50/30 rounded-3xl border border-blue-100 leading-relaxed text-slate-700 font-medium italic">
                                        <p id="det_msg"></p>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-4">Update Status</p>
                                    <div class="grid grid-cols-1 gap-2">
                                        <a id="link_new" href="#" class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl hover:border-amber-500 hover:text-amber-600 transition-all group">
                                            <span class="text-xs font-black uppercase">Mark as New</span>
                                            <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                                        </a>
                                        <a id="link_contacted" href="#" class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl hover:border-blue-500 hover:text-blue-600 transition-all group">
                                            <span class="text-xs font-black uppercase">Mark as Contacted</span>
                                            <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                        </a>
                                        <a id="link_closed" href="#" class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl hover:border-slate-500 hover:text-slate-600 transition-all group">
                                            <span class="text-xs font-black uppercase">Close Request</span>
                                            <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 p-8 bg-slate-50/50 flex justify-between items-center">
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest italic">Ananya CRM System</p>
                            <button onclick="closeModal()" class="text-[10px] font-black text-slate-600 uppercase tracking-widest hover:text-slate-900 transition-all">Dismiss</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const modal = document.getElementById('viewModal');
    const modalBg = document.getElementById('modalBg');
    const modalContent = document.getElementById('modalContent');

    function viewDetails(data) {
        document.getElementById('det_name').innerText = data.full_name;
        document.getElementById('det_phone').innerText = data.phone;
        document.getElementById('det_msg').innerText = data.message;
        document.getElementById('det_date').innerText = "Received: " + data.created_at;
        document.getElementById('det_call').href = "tel:" + data.phone;
        
        // Setup status update links
        document.getElementById('link_new').href = "?update_status=new&id=" + data.id;
        document.getElementById('link_contacted').href = "?update_status=contacted&id=" + data.id;
        document.getElementById('link_closed').href = "?update_status=closed&id=" + data.id;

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
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>