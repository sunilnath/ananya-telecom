<?php // File Path: pages/site-settings.php ?>
<?php
include_once '../includes/config.php';

// --- SETTINGS LOGIC START (Must be before any HTML output) ---
$message = "";
$error = "";
$active_tab = $_GET['tab'] ?? 'general';

// 1. Handle General Settings Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $conn->begin_transaction();
    try {
        foreach ($_POST as $key => $value) {
            if (in_array($key, ['update_settings', 'tab'])) continue;
            $safe_key = mysqli_real_escape_string($conn, $key);
            $safe_val = mysqli_real_escape_string($conn, $value);
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $safe_key, $safe_val, $safe_val);
            $stmt->execute();
        }
        $conn->commit();
        header("Location: site-settings?success=1&tab=general");
        exit;
    } catch (Exception $e) { $conn->rollback(); $error = "Update failed: " . $e->getMessage(); }
}

// 2. Handle Social Links CRUD
if (isset($_POST['save_social'])) {
    $id = intval($_POST['social_id']);
    $platform = mysqli_real_escape_string($conn, $_POST['platform']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $icon = $_POST['icon_svg']; 
    $hover = mysqli_real_escape_string($conn, $_POST['hover_bg_color']);
    $sort = intval($_POST['sort_order']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE social_links SET platform=?, url=?, icon_svg=?, hover_bg_color=?, sort_order=? WHERE id=?");
        $stmt->bind_param("ssssii", $platform, $url, $icon, $hover, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO social_links (platform, url, icon_svg, hover_bg_color, sort_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $platform, $url, $icon, $hover, $sort);
    }
    $stmt->execute();
    header("Location: site-settings?success=1&tab=social");
    exit;
}

if (isset($_GET['delete_social'])) {
    $id = intval($_GET['delete_social']);
    $conn->query("DELETE FROM social_links WHERE id = $id");
    header("Location: site-settings?success=1&tab=social");
    exit;
}

// 3. Handle Footer Group CRUD
if (isset($_POST['save_footer_group'])) {
    $id = intval($_POST['group_id']);
    $name = mysqli_real_escape_string($conn, $_POST['group_name']);
    $sort = intval($_POST['sort_order']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE footer_groups SET group_name=?, sort_order=? WHERE id=?");
        $stmt->bind_param("sii", $name, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO footer_groups (group_name, sort_order) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $sort);
    }
    $stmt->execute();
    header("Location: site-settings?success=1&tab=footer");
    exit;
}

if (isset($_GET['delete_footer_group'])) {
    $id = intval($_GET['delete_footer_group']);
    $conn->query("DELETE FROM footer_groups WHERE id = $id");
    header("Location: site-settings?success=1&tab=footer");
    exit;
}

// 4. Handle Footer Link CRUD
if (isset($_POST['save_footer_link'])) {
    $id = intval($_POST['link_id']);
    $gid = intval($_POST['group_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $sort = intval($_POST['sort_order']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE footer_links SET group_id=?, title=?, url=?, sort_order=? WHERE id=?");
        $stmt->bind_param("issii", $gid, $title, $url, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO footer_links (group_id, title, url, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $gid, $title, $url, $sort);
    }
    $stmt->execute();
    header("Location: site-settings?success=1&tab=footer");
    exit;
}

if (isset($_GET['delete_footer_link'])) {
    $id = intval($_GET['delete_footer_link']);
    $conn->query("DELETE FROM footer_links WHERE id = $id");
    header("Location: site-settings?success=1&tab=footer");
    exit;
}

if (isset($_GET['success'])) $message = "Configuration updated successfully!";

// Fetch fresh data
$st_query = $conn->query("SELECT * FROM site_settings");
$st = []; while($row = $st_query->fetch_assoc()) $st[$row['setting_key']] = $row['setting_value'];

$socials = $conn->query("SELECT * FROM social_links ORDER BY sort_order ASC");
$f_groups = $conn->query("SELECT * FROM footer_groups ORDER BY sort_order ASC");
$f_links = $conn->query("SELECT fl.*, fg.group_name FROM footer_links fl JOIN footer_groups fg ON fl.group_id = fg.id ORDER BY fg.sort_order ASC, fl.sort_order ASC");

// --- UI COMPONENTS ---
$pageTitle = "Site Configuration | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">System</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1" id="pageMainTitle">Configuration</p>
            </div>
        </div>
        <div id="headerActions">
            <?php if($active_tab == 'general'): ?>
                <button type="button" onclick="document.getElementById('settingsForm').submit()" class="bg-blue-600 text-white px-6 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">Save</button>
            <?php endif; ?>
        </div>
    </header>

    <div class="p-4 sm:p-10">
        <?php if($message): ?>
            <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Tabs Navigation -->
        <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl w-fit mb-10 overflow-x-auto max-w-full no-scrollbar">
            <button onclick="switchTab('general')" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all <?php echo $active_tab == 'general' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'; ?>" data-tab="general">General</button>
            <button onclick="switchTab('social')" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all <?php echo $active_tab == 'social' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'; ?>" data-tab="social">Social</button>
            <button onclick="switchTab('footer')" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all <?php echo $active_tab == 'footer' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'; ?>" data-tab="footer">Footer</button>
        </div>

        <!-- TAB CONTENT: GENERAL -->
        <div id="content-general" class="tab-pane <?php echo $active_tab == 'general' ? '' : 'hidden'; ?>">
            <form method="POST" id="settingsForm" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <input type="hidden" name="update_settings" value="1">
                
                <section class="bg-white p-6 sm:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        Branding & SEO
                    </h3>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Site Title</label>
                        <input type="text" name="site_title" value="<?php echo htmlspecialchars($st['site_title'] ?? ''); ?>" placeholder="Site Title" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Meta Description</label>
                        <textarea name="meta_description" rows="3" placeholder="SEO search result text..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-medium focus:bg-white outline-none"><?php echo htmlspecialchars($st['meta_description'] ?? ''); ?></textarea>
                    </div>
                </section>

                <section class="bg-white p-6 sm:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                        <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></div>
                        Contact Info
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($st['contact_phone'] ?? ''); ?>" placeholder="Phone" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white outline-none">
                        <input type="email" name="contact_email" value="<?php echo htmlspecialchars($st['contact_email'] ?? ''); ?>" placeholder="Email" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white outline-none">
                    </div>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($st['address'] ?? ''); ?>" placeholder="Store Address" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white outline-none">
                </section>

                <section class="bg-white p-6 sm:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6 lg:col-span-2">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                        <div class="w-8 h-8 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg></div>
                        Footer Branding
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <input type="text" name="footer_slogan" value="<?php echo htmlspecialchars($st['footer_slogan'] ?? ''); ?>" placeholder="Footer Tagline" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white outline-none">
                        <input type="text" name="footer_copyright" value="<?php echo htmlspecialchars($st['footer_copyright'] ?? ''); ?>" placeholder="Copyright Disclaimer" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white outline-none">
                    </div>
                    <textarea name="footer_desc" rows="3" placeholder="A short description for your shop footer..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-medium focus:bg-white outline-none"><?php echo htmlspecialchars($st['footer_desc'] ?? ''); ?></textarea>
                </section>

                <!-- Appearance Section (Preserved Coming Soon) -->
                <!-- <section class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-200 shadow-sm space-y-6 relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-slate-200 text-slate-400 rounded-xl flex items-center justify-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.828 2.828a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg></div>
                            <h3 class="text-xl font-black text-slate-400 tracking-tight">Interface Appearance</h3>
                        </div>
                        <span class="bg-blue-100 text-blue-600 text-[8px] font-black px-2 py-1 rounded uppercase tracking-widest shadow-sm">Coming in v2.0</span>
                    </div>
                    <div class="opacity-40 grayscale pointer-events-none">
                        <div class="flex items-center gap-4 bg-white p-4 rounded-2xl border border-slate-100">
                            <div class="w-12 h-12 rounded-xl shadow-inner overflow-hidden border-2 border-slate-200"><input type="color" value="#2563eb" disabled class="w-[150%] h-[150%] -translate-x-1/4 -translate-y-1/4"></div>
                            <input type="text" value="#2563eb" readonly class="flex-1 bg-transparent border-none text-sm font-black tracking-widest uppercase outline-none text-slate-400">
                        </div>
                    </div>
                </section> -->
            </form>
        </div>

        <!-- TAB CONTENT: SOCIAL MEDIA -->
        <div id="content-social" class="tab-pane <?php echo $active_tab == 'social' ? '' : 'hidden'; ?>">
            <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4 px-4">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest text-center sm:text-left">Public Presence</p>
                <button onclick="openSocialModal()" class="w-full sm:w-auto bg-slate-900 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all">+ Add Profile</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if($socials->num_rows > 0): ?>
                    <?php while($s = $socials->fetch_assoc()): ?>
                        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5 group relative animate-in zoom-in-95 duration-300">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 shadow-inner" style="background: <?php echo $s['hover_bg_color']; ?>1A; color: <?php echo $s['hover_bg_color']; ?>;">
                                <?php echo $s['icon_svg']; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-black text-slate-900 text-sm tracking-tight"><?php echo $s['platform']; ?></h4>
                                <p class="text-[10px] text-slate-400 font-bold truncate mt-1"><?php echo $s['url']; ?></p>
                            </div>
                            <div class="absolute top-4 right-6 flex gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                <button onclick='editSocial(<?php echo htmlspecialchars(json_encode($s), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg></button>
                                <a href="?delete_social=<?php echo $s['id']; ?>&tab=social" onclick="return confirm('Remove social link?')" class="p-2 text-slate-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg></a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full py-20 text-center text-slate-300 font-black uppercase tracking-widest text-xs italic">No social links configured.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- TAB CONTENT: FOOTER NAVIGATION -->
        <div id="content-footer" class="tab-pane <?php echo $active_tab == 'footer' ? '' : 'hidden'; ?>">
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
                <!-- Columns/Groups -->
                <div class="space-y-6">
                    <div class="flex justify-between items-center px-2">
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest">Footer Columns</h3>
                        <button onclick="openGroupModal()" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">+ New Group</button>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        <?php $f_groups->data_seek(0); while($g = $f_groups->fetch_assoc()): ?>
                            <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center justify-between group">
                                <span class="text-xs font-black text-slate-800 uppercase tracking-widest"><?php echo $g['group_name']; ?></span>
                                <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                    <button onclick='editGroup(<?php echo htmlspecialchars(json_encode($g), ENT_QUOTES, 'UTF-8'); ?>)' class="p-1.5 text-slate-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2"></path></svg></button>
                                    <a href="?delete_footer_group=<?php echo $g['id']; ?>&tab=footer" onclick="return confirm('Delete this column and all its links?')" class="p-1.5 text-slate-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path></svg></a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <!-- Links -->
                <div class="xl:col-span-2 space-y-6">
                    <div class="flex flex-col sm:flex-row justify-between items-center px-4 gap-4">
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest">Navigation Links</h3>
                        <button onclick="openLinkModal()" class="w-full sm:w-auto bg-slate-900 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all">+ Add Link</button>
                    </div>
                    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left hidden sm:table">
                                <thead><tr class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest"><th class="px-8 py-5">Title</th><th class="px-8 py-5">Column</th><th class="px-8 py-5">URL</th><th class="px-8 py-5 text-right">Action</th></tr></thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php while($l = $f_links->fetch_assoc()): ?>
                                        <tr class="hover:bg-slate-50/50 transition-all group">
                                            <td class="px-8 py-5 text-xs font-black text-slate-700"><?php echo $l['title']; ?></td>
                                            <td class="px-8 py-5"><span class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase"><?php echo $l['group_name']; ?></span></td>
                                            <td class="px-8 py-5 text-xs font-mono text-slate-400"><?php echo $l['url']; ?></td>
                                            <td class="px-8 py-5 text-right">
                                                <div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                                    <button onclick='editLink(<?php echo htmlspecialchars(json_encode($l), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg></button>
                                                    <a href="?delete_footer_link=<?php echo $l['id']; ?>&tab=footer" class="p-2 text-slate-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg></a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <!-- Mobile Cards View for Links -->
                            <div class="sm:hidden divide-y divide-slate-50">
                                <?php $f_links->data_seek(0); while($l = $f_links->fetch_assoc()): ?>
                                    <div class="p-6 flex flex-col gap-3">
                                        <div class="flex justify-between items-start">
                                            <p class="text-sm font-black text-slate-800"><?php echo $l['title']; ?></p>
                                            <div class="flex gap-2">
                                                <button onclick='editLink(<?php echo htmlspecialchars(json_encode($l), ENT_QUOTES, 'UTF-8'); ?>)' class="p-1 text-blue-600 bg-blue-50 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2"></path></svg></button>
                                                <a href="?delete_footer_link=<?php echo $l['id']; ?>&tab=footer" class="p-1 text-red-600 bg-red-50 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path></svg></a>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="px-2 py-1 rounded bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase tracking-widest"><?php echo $l['group_name']; ?></span>
                                            <span class="text-[10px] font-mono text-slate-400"><?php echo $l['url']; ?></span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GLOBAL SLIDE-OVER MODALS -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeSlideOver()"></div>
        <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
            <div id="slideOverContent" class="w-screen max-w-md translate-x-full transition-transform duration-500 bg-white shadow-2xl h-full">
                <!-- Forms are dynamically switched here -->
                <div id="modal-social-form" class="hidden flex flex-col h-full">
                    <form method="POST" class="flex flex-col h-full">
                        <div class="flex-1 p-8 overflow-y-auto custom-scrollbar">
                            <div class="flex items-center justify-between mb-8">
                                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Social Platform</h2>
                                <button type="button" onclick="closeSlideOver()" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl transition-soft">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <input type="hidden" name="social_id" id="s_id">
                            <div class="space-y-6">
                                <input type="text" name="platform" id="s_platform" required placeholder="Platform Name" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                <input type="text" name="url" id="s_url" required placeholder="Full Profile URL" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                <textarea name="icon_svg" id="s_icon" rows="4" placeholder="SVG Icon Code" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-xs font-mono outline-none"></textarea>
                                <div class="grid grid-cols-2 gap-4">
                                    <div><label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Hover Color</label><input type="color" name="hover_bg_color" id="s_hover" class="w-full h-12 rounded-xl cursor-pointer"></div>
                                    <div><label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Sort Order</label><input type="number" name="sort_order" id="s_sort" value="1" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-3 text-sm font-bold"></div>
                                </div>
                            </div>
                        </div>
                        <div class="p-8 border-t border-slate-100 bg-slate-50/50"><button type="submit" name="save_social" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Save Changes</button></div>
                    </form>
                </div>

                <div id="modal-group-form" class="hidden flex flex-col h-full">
                    <form method="POST" class="flex flex-col h-full">
                        <div class="flex-1 p-8 overflow-y-auto">
                            <div class="flex items-center justify-between mb-8">
                                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Footer Column</h2>
                                <button type="button" onclick="closeSlideOver()" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl transition-soft">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <input type="hidden" name="group_id" id="g_id">
                            <div class="space-y-6">
                                <input type="text" name="group_name" id="g_name" required placeholder="Column Label" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                <input type="number" name="sort_order" id="g_sort" value="1" placeholder="Sort Order" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                            </div>
                        </div>
                        <div class="p-8 border-t border-slate-100 bg-slate-50/50"><button type="submit" name="save_footer_group" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest">Save Group</button></div>
                    </form>
                </div>

                <div id="modal-link-form" class="hidden flex flex-col h-full">
                    <form method="POST" class="flex flex-col h-full">
                        <div class="flex-1 p-8 overflow-y-auto">
                            <div class="flex items-center justify-between mb-8">
                                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Navigation Item</h2>
                                <button type="button" onclick="closeSlideOver()" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl transition-soft">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <input type="hidden" name="link_id" id="l_id">
                            <div class="space-y-6">
                                <select name="group_id" id="l_gid" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none focus:bg-white">
                                    <option value="">Choose Column</option>
                                    <?php $f_groups->data_seek(0); while($g = $f_groups->fetch_assoc()): ?>
                                        <option value="<?php echo $g['id']; ?>"><?php echo $g['group_name']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                                <input type="text" name="title" id="l_title" required placeholder="Link Title" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none focus:bg-white">
                                <input type="text" name="url" id="l_url" required placeholder="URL Path (e.g. /privacy)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none focus:bg-white">
                                <input type="number" name="sort_order" id="l_sort" value="1" placeholder="Sort Order" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none focus:bg-white">
                            </div>
                        </div>
                        <div class="p-8 border-t border-slate-100 bg-slate-50/50"><button type="submit" name="save_footer_link" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Save Link</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const slideOver = document.getElementById('slideOver');
    const slideOverContent = document.getElementById('slideOverContent');

    function switchTab(tab) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
        document.getElementById('content-' + tab).classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(b => {
            if(b.dataset.tab == tab) { b.classList.add('bg-white', 'text-blue-600', 'shadow-sm'); b.classList.remove('text-slate-500'); }
            else { b.classList.remove('bg-white', 'text-blue-600', 'shadow-sm'); b.classList.add('text-slate-500'); }
        });
        
        document.getElementById('headerActions').innerHTML = tab === 'general' ? 
            `<button type="button" onclick="document.getElementById('settingsForm').submit()" class="bg-blue-600 text-white px-6 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">Save Changes</button>` : '';
        
        window.history.replaceState(null, null, '?tab=' + tab);
    }

    function openSlideOver(formId) {
        document.querySelectorAll('#slideOverContent > div').forEach(d => d.classList.add('hidden'));
        document.getElementById('modal-' + formId + '-form').classList.remove('hidden');
        slideOver.classList.remove('hidden');
        setTimeout(() => { slideOverContent.classList.remove('translate-x-full'); }, 10);
    }

    function closeSlideOver() {
        slideOverContent.classList.add('translate-x-full');
        setTimeout(() => { slideOver.classList.add('hidden'); }, 500);
    }

    function openSocialModal() { document.getElementById('s_id').value = ''; document.getElementById('s_platform').value = ''; document.getElementById('s_url').value = ''; document.getElementById('s_icon').value = ''; document.getElementById('s_hover').value = '#2563eb'; document.getElementById('s_sort').value = '1'; openSlideOver('social'); }
    function editSocial(data) { openSocialModal(); document.getElementById('s_id').value = data.id; document.getElementById('s_platform').value = data.platform; document.getElementById('s_url').value = data.url; document.getElementById('s_icon').value = data.icon_svg; document.getElementById('s_hover').value = data.hover_bg_color; document.getElementById('s_sort').value = data.sort_order; }

    function openGroupModal() { document.getElementById('g_id').value = ''; document.getElementById('g_name').value = ''; document.getElementById('g_sort').value = '1'; openSlideOver('group'); }
    function editGroup(data) { openGroupModal(); document.getElementById('g_id').value = data.id; document.getElementById('g_name').value = data.group_name; document.getElementById('g_sort').value = data.sort_order; }

    function openLinkModal() { document.getElementById('l_id').value = ''; document.getElementById('l_gid').value = ''; document.getElementById('l_title').value = ''; document.getElementById('l_url').value = ''; document.getElementById('l_sort').value = '1'; openSlideOver('link'); }
    function editLink(data) { openLinkModal(); document.getElementById('l_id').value = data.id; document.getElementById('l_gid').value = data.group_id; document.getElementById('l_title').value = data.title; document.getElementById('l_url').value = data.url; document.getElementById('l_sort').value = data.sort_order; }
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<?php include '../includes/footer.php'; ?>