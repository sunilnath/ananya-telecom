<?php // File Path: pages/privacy-settings.php ?>
<?php
$pageTitle = "Privacy Policy Management | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- CRUD LOGIC START ---
$message = "";
$error = "";

// 1. Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM privacy_policy WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Policy section removed successfully.";
    } else {
        $error = "Failed to delete section.";
    }
}

// 2. Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_policy'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $order = intval($_POST['section_order']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE privacy_policy SET title=?, content=?, section_order=? WHERE id=?");
        $stmt->bind_param("ssii", $title, $content, $order, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO privacy_policy (title, content, section_order) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $order);
    }

    if ($stmt->execute()) {
        $message = "Privacy policy section saved!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Fetch all policy sections
$policy_sections = $conn->query("SELECT * FROM privacy_policy ORDER BY section_order ASC");
?>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all text-slate-800">
    <!-- Header -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2 sm:gap-3">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Compliance</h2>
                <p class="text-sm sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Privacy Settings</p>
            </div>
        </div>
        <button onclick="openSlideOver()" class="bg-slate-900 text-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-widest shadow-lg hover:bg-blue-600 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            <span class="hidden sm:block">Add Section</span>
            <span class="sm:hidden">Add</span>
        </button>
    </header>

    <div class="p-4 sm:p-10 space-y-6 sm:y-8">
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 sm:px-6 py-4 rounded-[1.25rem] sm:rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Table Display -->
        <div class="bg-white rounded-[1.5rem] sm:rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-4 sm:px-8 py-5 w-16 sm:w-20 text-center">Order</th>
                            <th class="px-4 sm:px-8 py-5">Policy Clause</th>
                            <th class="px-4 sm:px-8 py-5 hidden md:table-cell">Last Updated</th>
                            <th class="px-4 sm:px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($policy_sections->num_rows > 0): ?>
                            <?php while($row = $policy_sections->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-4 sm:px-8 py-6">
                                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-slate-100 flex items-center justify-center mx-auto">
                                        <span class="text-xs font-black text-slate-400"><?php echo $row['section_order']; ?></span>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-8 py-6">
                                    <div class="max-w-xs sm:max-w-md">
                                        <p class="font-bold text-slate-900 text-sm mb-1 truncate sm:whitespace-normal"><?php echo $row['title']; ?></p>
                                        <p class="text-[11px] text-slate-500 font-medium line-clamp-2 italic"><?php echo strip_tags($row['content']); ?></p>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-8 py-6 hidden md:table-cell">
                                    <p class="text-xs font-bold text-slate-400 whitespace-nowrap"><?php echo date('d M, Y', strtotime($row['last_updated'])); ?></p>
                                </td>
                                <td class="px-4 sm:px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-1 sm:gap-2">
                                        <button onclick='editPolicy(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Permanently remove this legal section?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="px-8 py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs italic">No privacy policy sections found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Slide-over Management Form -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div id="slideOverBg" onclick="closeSlideOver()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-500 opacity-0"></div>
            <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
                <div id="slideOverContent" class="w-screen max-w-xl translate-x-full transition-transform duration-500">
                    <form method="POST" id="policyForm" class="flex h-full flex-col bg-white shadow-2xl">
                        <div class="flex-1 overflow-y-auto px-4 sm:px-8 py-6 sm:py-8 custom-scrollbar">
                            <div class="flex items-start justify-between mb-8 sm:mb-10">
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="formTitle">Add Policy Section</h2>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Update legal requirements</p>
                                </div>
                                <button type="button" onclick="closeSlideOver()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <input type="hidden" name="id" id="p_id">
                            
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 sm:gap-6">
                                    <div class="sm:col-span-3">
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Section Title</label>
                                        <input type="text" name="title" id="p_title" required placeholder="e.g. Information We Collect" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white focus:border-blue-500 transition-all outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Order</label>
                                        <input type="number" name="section_order" id="p_order" value="1" required placeholder="e.g. 1" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white transition-all outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Section Content</label>
                                    <textarea name="content" id="p_content" required rows="10" sm:rows="12" placeholder="Write the legal clause or policy details here. You can use multiple lines for different points..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-medium focus:bg-white focus:border-blue-500 transition-all outline-none leading-relaxed"></textarea>
                                    <div class="mt-3 p-3 bg-blue-50/50 rounded-xl border border-blue-100/50">
                                        <p class="text-[9px] text-blue-600/80 font-bold uppercase tracking-tight leading-relaxed">
                                            <svg class="w-3 h-3 inline-block mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Pro Tip: Use double enters between paragraphs for better readability on the customer website.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 p-6 sm:p-8 bg-slate-50/50">
                            <button type="submit" name="save_policy" class="w-full bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 hover:bg-blue-700 active:scale-[0.98] transition-all">Save Legal Section</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const slideOver = document.getElementById('slideOver');
    const slideOverBg = document.getElementById('slideOverBg');
    const slideOverContent = document.getElementById('slideOverContent');

    function openSlideOver() {
        document.getElementById('policyForm').reset();
        document.getElementById('p_id').value = '';
        document.getElementById('formTitle').innerText = 'Add Policy Section';
        slideOver.classList.remove('hidden');
        setTimeout(() => {
            slideOverBg.classList.remove('opacity-0');
            slideOverContent.classList.remove('translate-x-full');
        }, 10);
    }

    function closeSlideOver() {
        slideOverBg.classList.add('opacity-0');
        slideOverContent.classList.add('translate-x-full');
        setTimeout(() => { slideOver.classList.add('hidden'); }, 500);
    }

    function editPolicy(data) {
        openSlideOver();
        document.getElementById('formTitle').innerText = 'Edit Policy Section';
        document.getElementById('p_id').value = data.id;
        document.getElementById('p_title').value = data.title;
        document.getElementById('p_order').value = data.section_order;
        
        // Clean literal line breaks for textarea display
        let content = data.content;
        content = content.replace(/\\r\\n/g, '\n').replace(/\\n/g, '\n').replace(/\\r/g, '\n');
        document.getElementById('p_content').value = content;
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>