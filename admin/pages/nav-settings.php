<?php // File Path: pages/nav-settings.php ?>
<?php
include_once '../includes/config.php';

// --- SETTINGS LOGIC START (Must be before any HTML output) ---
$message = "";
$error = "";
$active_tab = $_GET['tab'] ?? 'main';

$upload_dir = '../../uploads/mega-menu/';
$display_path = '../uploads/mega-menu/';
if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }

// 1. Handle Main Nav CRUD
if (isset($_POST['save_nav'])) {
    $id = intval($_POST['nav_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $has_mega = isset($_POST['has_mega_menu']) ? 1 : 0;
    $sort = intval($_POST['sort_order']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE nav_links SET title=?, url=?, has_mega_menu=?, sort_order=? WHERE id=?");
        $stmt->bind_param("ssiii", $title, $url, $has_mega, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO nav_links (title, url, has_mega_menu, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $title, $url, $has_mega, $sort);
    }
    $stmt->execute();
    header("Location: nav-settings?success=1&tab=main");
    exit;
}

if (isset($_GET['delete_nav'])) {
    $id = intval($_GET['delete_nav']);
    $conn->query("DELETE FROM nav_links WHERE id = $id");
    header("Location: nav-settings?success=deleted&tab=main");
    exit;
}

// 2. Handle Mega Menu Links CRUD
if (isset($_POST['save_mega_link'])) {
    $id = intval($_POST['mega_link_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $badge = mysqli_real_escape_string($conn, $_POST['badge_text']);
    $sort = intval($_POST['sort_order']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE mega_menu_links SET title=?, url=?, badge_text=?, sort_order=? WHERE id=?");
        $stmt->bind_param("sssii", $title, $url, $badge, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO mega_menu_links (title, url, badge_text, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $url, $badge, $sort);
    }
    $stmt->execute();
    header("Location: nav-settings?success=1&tab=mega_links");
    exit;
}

if (isset($_GET['delete_mega_link'])) {
    $id = intval($_GET['delete_mega_link']);
    $conn->query("DELETE FROM mega_menu_links WHERE id = $id");
    header("Location: nav-settings?success=deleted&tab=mega_links");
    exit;
}

// 3. Handle Mega Menu Featured Products CRUD
if (isset($_POST['save_mega_prod'])) {
    $id = intval($_POST['mega_prod_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    $prod_url = mysqli_real_escape_string($conn, $_POST['product_url']);
    $sort = intval($_POST['sort_order']);
    
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url_field']);
    if (!empty($_POST['image_base64'])) {
        $data = explode(',', $_POST['image_base64']);
        if (isset($data[1])) {
            $filename = 'featured-' . time() . '.webp';
            if (file_put_contents($upload_dir . $filename, base64_decode($data[1]))) {
                $image_url = $filename;
            }
        }
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE mega_menu_products SET title=?, subtitle=?, image_url=?, product_url=?, sort_order=? WHERE id=?");
        $stmt->bind_param("ssssii", $title, $subtitle, $image_url, $prod_url, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO mega_menu_products (title, subtitle, image_url, product_url, sort_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $subtitle, $image_url, $prod_url, $sort);
    }
    $stmt->execute();
    header("Location: nav-settings?success=1&tab=mega_prods");
    exit;
}

if (isset($_GET['delete_mega_prod'])) {
    $id = intval($_GET['delete_mega_prod']);
    $conn->query("DELETE FROM mega_menu_products WHERE id = $id");
    header("Location: nav-settings?success=deleted&tab=mega_prods");
    exit;
}

if (isset($_GET['success'])) $message = "Navigation data updated successfully!";

// Fetch Data - FIXED SQL SYNTAX ERROR HERE
$nav_links = $conn->query("SELECT * FROM nav_links ORDER BY sort_order ASC");
$mega_links = $conn->query("SELECT * FROM mega_menu_links ORDER BY sort_order ASC");
$mega_prods = $conn->query("SELECT * FROM mega_menu_products ORDER BY sort_order ASC");

// --- UI COMPONENTS ---
$pageTitle = "Navigation Settings | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <!-- Version Safe Header: Removed header-glass backdrop-filter dependency -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">CMS</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1" id="pageMainTitle">Navigation Hub</p>
            </div>
        </div>
        <div id="headerActions">
             <button onclick="handleTabAdd()" class="bg-blue-600 text-white px-5 py-2.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">+ Add New</button>
        </div>
    </header>

    <div class="p-4 sm:p-10">
        <?php if($message): ?>
            <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Responsive Tabs -->
        <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl w-fit mb-10 overflow-x-auto max-w-full no-scrollbar">
            <button onclick="switchTab('main')" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all <?php echo $active_tab == 'main' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'; ?>" data-tab="main">Primary Nav</button>
            <button onclick="switchTab('mega_links')" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all <?php echo $active_tab == 'mega_links' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'; ?>" data-tab="mega_links">Mega Menu Links</button>
            <button onclick="switchTab('mega_prods')" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all <?php echo $active_tab == 'mega_prods' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'; ?>" data-tab="mega_prods">Featured Items</button>
        </div>

        <!-- TAB CONTENT: PRIMARY NAV -->
        <div id="content-main" class="tab-pane <?php echo $active_tab == 'main' ? '' : 'hidden'; ?> animate-in slide-in-from-bottom-4">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead><tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-widest text-slate-400"><th class="px-8 py-5 w-20">Sort</th><th class="px-8 py-5">Title</th><th class="px-8 py-5">Path / URL</th><th class="px-8 py-5">Mega Menu</th><th class="px-8 py-5 text-right">Action</th></tr></thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php while($n = $nav_links->fetch_assoc()): ?>
                                <tr class="hover:bg-slate-50/50 transition-all group">
                                    <td class="px-8 py-6"><span class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-xs font-black text-slate-400"><?php echo $n['sort_order']; ?></span></td>
                                    <td class="px-8 py-6 text-sm font-black text-slate-900"><?php echo $n['title']; ?></td>
                                    <td class="px-8 py-6 text-xs font-mono text-slate-400"><?php echo $n['url']; ?></td>
                                    <td class="px-8 py-6"><?php echo $n['has_mega_menu'] ? '<span class="bg-blue-50 text-blue-600 text-[8px] font-black px-2 py-1 rounded uppercase tracking-widest ring-1 ring-blue-500/10">Active</span>' : '<span class="text-slate-300 text-[8px] font-black uppercase tracking-widest">Off</span>'; ?></td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                            <button onclick='editNav(<?php echo htmlspecialchars(json_encode($n), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg></button>
                                            <a href="?delete_nav=<?php echo $n['id']; ?>" onclick="return confirm('Remove link?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB CONTENT: MEGA MENU LINKS -->
        <div id="content-mega_links" class="tab-pane <?php echo $active_tab == 'mega_links' ? '' : 'hidden'; ?> animate-in slide-in-from-bottom-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while($m = $mega_links->fetch_assoc()): ?>
                    <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center justify-between group relative animate-in zoom-in-95 duration-300">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-black text-slate-900 text-sm tracking-tight"><?php echo $m['title']; ?></h4>
                                <?php if($m['badge_text']): ?>
                                    <span class="bg-amber-100 text-amber-600 text-[7px] font-black px-1.5 py-0.5 rounded uppercase tracking-widest"><?php echo $m['badge_text']; ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="text-[10px] text-slate-400 font-bold truncate"><?php echo $m['url']; ?></p>
                        </div>
                        <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-all ml-4">
                            <button onclick='editMegaLink(<?php echo htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 bg-slate-50 rounded-xl transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg></button>
                            <a href="?delete_mega_link=<?php echo $m['id']; ?>" onclick="return confirm('Remove link?')" class="p-2 text-slate-400 hover:text-red-600 bg-slate-50 rounded-xl transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg></a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- TAB CONTENT: FEATURED ITEMS -->
        <div id="content-mega_prods" class="tab-pane <?php echo $active_tab == 'mega_prods' ? '' : 'hidden'; ?> animate-in slide-in-from-bottom-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($p = $mega_prods->fetch_assoc()): ?>
                    <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm group hover:border-blue-200 transition-all relative">
                        <div class="aspect-square rounded-3xl bg-slate-50 border border-slate-100 overflow-hidden mb-6 relative">
                            <?php 
                                $img_raw = $p['image_url'];
                                $final_img = (strpos($img_raw, 'http') === 0) ? $img_raw : $display_path . $img_raw;
                            ?>
                            <img src="<?php echo $final_img; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-base tracking-tighter"><?php echo $p['title']; ?></h4>
                            <p class="text-xs font-bold text-blue-600 mt-1"><?php echo $p['subtitle']; ?></p>
                        </div>
                        <div class="absolute top-8 right-8 flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                            <button onclick='editMegaProd(<?php echo htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8'); ?>)' class="w-10 h-10 bg-white shadow-xl rounded-full flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg></button>
                            <a href="?delete_mega_prod=<?php echo $p['id']; ?>" onclick="return confirm('Remove featured product?')" class="w-10 h-10 bg-white shadow-xl rounded-full flex items-center justify-center text-slate-400 hover:text-red-600 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg></a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <!-- MODAL CONTAINER -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeSlideOver()"></div>
        <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
            <div id="slideOverContent" class="w-screen max-w-md translate-x-full transition-transform duration-500 bg-white shadow-2xl h-full flex flex-col">
                <!-- Header -->
                <div class="p-8 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight" id="modalTitle">Navigation Link</h2>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1" id="modalSubtitle">Update site structure</p>
                    </div>
                    <button onclick="closeSlideOver()" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>

                <div class="flex-1 overflow-y-auto custom-scrollbar p-8">
                    <!-- Form 1: Main Nav -->
                    <form method="POST" id="navForm" class="space-y-6 hidden">
                        <input type="hidden" name="nav_id" id="n_id">
                        <input type="text" name="title" id="n_title" required placeholder="Link Name (e.g. Shop)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <input type="text" name="url" id="n_url" required placeholder="Link URL (e.g. /shop)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="has_mega_menu" id="n_mega" class="w-5 h-5 rounded border-slate-300 text-blue-600">
                                <span class="text-xs font-black text-slate-600 uppercase tracking-widest">Enable Mega Menu</span>
                            </label>
                        </div>
                        <input type="number" name="sort_order" id="n_sort" value="1" placeholder="Position order" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <button type="submit" name="save_nav" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Save Primary Link</button>
                    </form>

                    <!-- Form 2: Mega Menu Link -->
                    <form method="POST" id="megaLinkForm" class="space-y-6 hidden">
                        <input type="hidden" name="mega_link_id" id="ml_id">
                        <input type="text" name="title" id="ml_title" required placeholder="Link Name (e.g. Apple)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <input type="text" name="url" id="ml_url" required placeholder="Brand URL (e.g. /cat?brand=apple)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <input type="text" name="badge_text" id="ml_badge" placeholder="Optional Badge (e.g. New)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <input type="number" name="sort_order" id="ml_sort" value="1" placeholder="Position order" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <button type="submit" name="save_mega_link" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Save Mega Link</button>
                    </form>

                    <!-- Form 3: Mega Menu Product -->
                    <form method="POST" id="megaProdForm" class="space-y-6 hidden">
                        <input type="hidden" name="mega_prod_id" id="mp_id">
                        <input type="hidden" name="image_base64" id="mp_image_base64">
                        <input type="text" name="title" id="mp_title" required placeholder="Product Name (e.g. iPhone 16)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <input type="text" name="subtitle" id="mp_subtitle" required placeholder="Subtitle / Price (e.g. ₹55,000)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <input type="text" name="product_url" id="mp_url" required placeholder="Product Path (e.g. /product/iphone)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <div class="bg-slate-50/50 p-6 rounded-3xl border border-dashed border-slate-200">
                            <div class="flex items-center gap-4 mb-4">
                                <img id="imagePreview" src="https://placehold.co/200x200?text=Preview" class="w-20 h-20 rounded-2xl object-cover border border-slate-100">
                                <div class="flex-1">
                                    <input type="file" id="imageUpload" accept="image/*" class="hidden">
                                    <button type="button" onclick="document.getElementById('imageUpload').click()" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm">Upload Local</button>
                                </div>
                            </div>
                            <input type="url" name="image_url_field" id="mp_image_url" placeholder="Or enter remote image URL..." class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold focus:border-blue-500 outline-none transition-all">
                        </div>
                        <input type="number" name="sort_order" id="mp_sort" value="1" placeholder="Position order" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                        <button type="submit" name="save_mega_prod" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Save Featured Card</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const slideOver = document.getElementById('slideOver');
    const slideOverContent = document.getElementById('slideOverContent');
    const forms = {
        main: document.getElementById('navForm'),
        mega_links: document.getElementById('megaLinkForm'),
        mega_prods: document.getElementById('megaProdForm')
    };
    const activeTab = '<?php echo $active_tab; ?>';

    function switchTab(tab) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
        document.getElementById('content-' + tab).classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(b => {
            if(b.dataset.tab == tab) { b.classList.add('bg-white', 'text-blue-600', 'shadow-sm'); b.classList.remove('text-slate-500'); }
            else { b.classList.remove('bg-white', 'text-blue-600', 'shadow-sm'); b.classList.add('text-slate-500'); }
        });
        window.history.replaceState(null, null, '?tab=' + tab);
    }

    function openSlideOver(tab) {
        Object.values(forms).forEach(f => f.classList.add('hidden'));
        forms[tab].classList.remove('hidden');
        forms[tab].reset();
        slideOver.classList.remove('hidden');
        setTimeout(() => slideOverContent.classList.remove('translate-x-full'), 10);
    }

    function closeSlideOver() {
        slideOverContent.classList.add('translate-x-full');
        setTimeout(() => slideOver.classList.add('hidden'), 500);
    }

    function handleTabAdd() {
        const tab = new URLSearchParams(window.location.search).get('tab') || 'main';
        document.getElementById('modalTitle').innerText = "Add New " + (tab === 'main' ? "Primary Link" : tab === 'mega_links' ? "Mega Link" : "Featured Product");
        openSlideOver(tab);
    }

    // Edit Helpers
    function editNav(data) {
        openSlideOver('main');
        document.getElementById('modalTitle').innerText = "Edit Primary Link";
        document.getElementById('n_id').value = data.id;
        document.getElementById('n_title').value = data.title;
        document.getElementById('n_url').value = data.url;
        document.getElementById('n_mega').checked = data.has_mega_menu == 1;
        document.getElementById('n_sort').value = data.sort_order;
    }

    function editMegaLink(data) {
        openSlideOver('mega_links');
        document.getElementById('modalTitle').innerText = "Edit Mega Menu Link";
        document.getElementById('ml_id').value = data.id;
        document.getElementById('ml_title').value = data.title;
        document.getElementById('ml_url').value = data.url;
        document.getElementById('ml_badge').value = data.badge_text;
        document.getElementById('ml_sort').value = data.sort_order;
    }

    function editMegaProd(data) {
        openSlideOver('mega_prods');
        document.getElementById('modalTitle').innerText = "Edit Featured Item";
        document.getElementById('mp_id').value = data.id;
        document.getElementById('mp_title').value = data.title;
        document.getElementById('mp_subtitle').value = data.subtitle;
        document.getElementById('mp_url').value = data.product_url;
        document.getElementById('mp_sort').value = data.sort_order;
        const img = data.image_url;
        document.getElementById('imagePreview').src = img.startsWith('http') ? img : '../uploads/mega-menu/' + img;
        document.getElementById('mp_image_url').value = img.startsWith('http') ? img : '';
    }

    // Image Compression
    document.getElementById('imageUpload').addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const options = { maxSizeMB: 0.1, maxWidthOrHeight: 600, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                document.getElementById('mp_image_base64').value = reader.result;
                document.getElementById('imagePreview').src = reader.result;
                document.getElementById('mp_image_url').value = '';
            };
        } catch (error) { console.error(error); }
    });
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<?php include '../includes/footer.php'; ?>