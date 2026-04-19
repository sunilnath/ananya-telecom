<?php // File Path: pages/about-settings.php ?>
<?php
include_once '../includes/config.php';

// --- SETTINGS & CRUD LOGIC ---
$message = "";
$error = "";

$upload_dir = '../../uploads/about/';
$display_path = '../uploads/about/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 1. Update Main About Settings
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_main'])) {
    $hero_title = mysqli_real_escape_string($conn, $_POST['hero_title']);
    $hero_highlight = mysqli_real_escape_string($conn, $_POST['hero_highlight']);
    $hero_desc = mysqli_real_escape_string($conn, $_POST['hero_desc']);
    $story_badge = mysqli_real_escape_string($conn, $_POST['story_badge']);
    $story_title = mysqli_real_escape_string($conn, $_POST['story_title']);
    $story_highlight = mysqli_real_escape_string($conn, $_POST['story_highlight']);
    $story_p1 = mysqli_real_escape_string($conn, $_POST['story_p1']);
    $story_p2 = mysqli_real_escape_string($conn, $_POST['story_p2']);

    // Image handling
    $story_image = mysqli_real_escape_string($conn, $_POST['existing_story_image']);
    if (!empty($_POST['image_base64'])) {
        $base64_string = $_POST['image_base64'];
        $data = explode(',', $base64_string);
        if (isset($data[1])) {
            $image_data = base64_decode($data[1]);
            $filename = 'story-' . time() . '.webp';
            if (file_put_contents($upload_dir . $filename, $image_data)) {
                $story_image = $filename; 
            }
        }
    }

    $sql = "UPDATE about_settings SET 
            hero_title=?, hero_highlight=?, hero_desc=?, story_image=?, 
            story_badge=?, story_title=?, story_highlight=?, story_p1=?, story_p2=? 
            WHERE id = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $hero_title, $hero_highlight, $hero_desc, $story_image, $story_badge, $story_title, $story_highlight, $story_p1, $story_p2);
    
    if ($stmt->execute()) {
        $message = "About page content updated successfully!";
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

// 2. Handle Stats CRUD
if (isset($_POST['save_stat'])) {
    $sid = intval($_POST['stat_id'] ?? 0);
    $val = mysqli_real_escape_string($conn, $_POST['stat_value']);
    $lbl = mysqli_real_escape_string($conn, $_POST['stat_label']);
    $srt = intval($_POST['sort_order']);

    if ($sid > 0) {
        $stmt = $conn->prepare("UPDATE about_stats SET stat_value=?, stat_label=?, sort_order=? WHERE id=?");
        $stmt->bind_param("ssii", $val, $lbl, $srt, $sid);
    } else {
        $stmt = $conn->prepare("INSERT INTO about_stats (stat_value, stat_label, sort_order) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $val, $lbl, $srt);
    }
    $stmt->execute();
    $message = "Statistic saved successfully!";
}

if (isset($_GET['delete_stat'])) {
    $id = intval($_GET['delete_stat']);
    $conn->query("DELETE FROM about_stats WHERE id = $id");
    $message = "Statistic removed.";
}

// 3. Handle Values CRUD
if (isset($_POST['save_value'])) {
    $vid = intval($_POST['value_id'] ?? 0);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $icon = mysqli_real_escape_string($conn, $_POST['icon_type']);
    $srt = intval($_POST['sort_order']);

    if ($vid > 0) {
        $stmt = $conn->prepare("UPDATE about_values SET title=?, description=?, icon_type=?, sort_order=? WHERE id=?");
        $stmt->bind_param("sssii", $title, $desc, $icon, $srt, $vid);
    } else {
        $stmt = $conn->prepare("INSERT INTO about_values (title, description, icon_type, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $desc, $icon, $srt);
    }
    $stmt->execute();
    $message = "Core value updated!";
}

if (isset($_GET['delete_value'])) {
    $id = intval($_GET['delete_value']);
    $conn->query("DELETE FROM about_values WHERE id = $id");
    $message = "Value entry deleted.";
}

// Fetch Data
$settings = $conn->query("SELECT * FROM about_settings WHERE id = 1")->fetch_assoc();
$stats = $conn->query("SELECT * FROM about_stats ORDER BY sort_order ASC");
$values = $conn->query("SELECT * FROM about_values ORDER BY sort_order ASC");

$pageTitle = "About Page Settings | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">CMS</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">About Us Content</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('aboutMainForm').submit()" class="bg-blue-600 text-white px-5 py-2 sm:py-2.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">
            Save
        </button>
    </header>

    <div class="p-4 sm:p-10 space-y-10">
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
            <!-- Left Side: Core Content -->
            <div class="xl:col-span-2 space-y-10">
                <form method="POST" id="aboutMainForm" class="space-y-10">
                    <input type="hidden" name="update_main" value="1">
                    <input type="hidden" name="image_base64" id="story_image_base64">
                    <input type="hidden" name="existing_story_image" value="<?php echo $settings['story_image']; ?>">

                    <!-- Hero Brand Section -->
                    <section class="bg-white p-6 sm:p-8 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-sm">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Main Hero Header</h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Hero Main Title</label>
                                <input type="text" name="hero_title" value="<?php echo $settings['hero_title']; ?>" placeholder="e.g. Building Khusrupur's" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white focus:border-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Highlighted Title</label>
                                <input type="text" name="hero_highlight" value="<?php echo $settings['hero_highlight']; ?>" placeholder="e.g. Tech Hub." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none text-blue-600 transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Short Introduction</label>
                            <textarea name="hero_desc" rows="3" placeholder="A brief catchy opening statement..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all"><?php echo $settings['hero_desc']; ?></textarea>
                        </div>
                    </section>

                    <!-- Our Story Section -->
                    <section class="bg-white p-6 sm:p-8 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-sm">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Our Journey & Philosophy</h3>
                        </div>

                        <!-- Story Visual Upload -->
                        <div class="mb-8 bg-slate-50/50 p-6 rounded-[2rem] border border-dashed border-slate-200">
                            <div class="flex flex-col sm:flex-row items-center gap-8">
                                <div class="w-full sm:w-64 aspect-[4/3] rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden relative group">
                                    <?php 
                                        $img = $settings['story_image'];
                                        $story_path = (strpos($img, 'http') === 0) ? $img : $display_path . $img;
                                    ?>
                                    <img id="storyPreview" src="<?php echo $story_path; ?>" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer" onclick="document.getElementById('storyUpload').click()">
                                        <span class="text-white text-[10px] font-black uppercase tracking-widest bg-slate-900/60 px-4 py-2 rounded-lg">Change Photo</span>
                                    </div>
                                </div>
                                <div class="flex-1 space-y-4 w-full">
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Story Badge</label>
                                        <input type="text" name="story_badge" value="<?php echo $settings['story_badge']; ?>" placeholder="e.g. Est. 2012" class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 text-sm font-bold focus:border-blue-500 outline-none transition-all">
                                    </div>
                                    <input type="file" id="storyUpload" accept="image/*" class="hidden">
                                    <p id="uploadStatus" class="text-[9px] text-blue-600 font-bold uppercase tracking-widest text-center sm:text-left"></p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-8">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Secondary Title</label>
                                <input type="text" name="story_title" value="<?php echo $settings['story_title']; ?>" placeholder="e.g. A Vision for" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Highlight Word</label>
                                <input type="text" name="story_highlight" value="<?php echo $settings['story_highlight']; ?>" placeholder="e.g. Better Tech." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none text-blue-600">
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Top Narrative Paragraph</label>
                                <textarea name="story_p1" rows="5" placeholder="Start your store's story here..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none leading-relaxed"><?php echo $settings['story_p1']; ?></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Bottom Narrative Paragraph</label>
                                <textarea name="story_p2" rows="5" placeholder="Describe your store philosophy or customer promise..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none leading-relaxed"><?php echo $settings['story_p2']; ?></textarea>
                            </div>
                        </div>
                    </section>
                </form>
            </div>

            <!-- Right Side: Sidebar Dynamic CRUDs -->
            <div class="space-y-10">
                <!-- Achievement Stats -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between px-2">
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">Legacy Counters</h3>
                        <button onclick="openStatModal()" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">+ New Entry</button>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        <?php while($s = $stats->fetch_assoc()): ?>
                            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center justify-between group hover:border-blue-200 transition-all">
                                <div>
                                    <p class="text-2xl font-black text-slate-900 tracking-tighter"><?php echo $s['stat_value']; ?></p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1"><?php echo $s['stat_label']; ?></p>
                                </div>
                                <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                    <button onclick='editStat(<?php echo json_encode($s); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg>
                                    </button>
                                    <a href="?delete_stat=<?php echo $s['id']; ?>" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg" onclick="return confirm('Remove this achievement?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Brand Values -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between px-2">
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">Brand Values</h3>
                        <button onclick="openValueModal()" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">+ Add Card</button>
                    </div>
                    <div class="space-y-4">
                        <?php while($v = $values->fetch_assoc()): ?>
                            <div class="bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm flex items-start gap-4 group hover:border-emerald-200 transition-all">
                                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="flex-1 relative pr-10">
                                    <h4 class="text-sm font-black text-slate-900"><?php echo $v['title']; ?></h4>
                                    <p class="text-[11px] text-slate-500 font-medium line-clamp-2 mt-1 italic"><?php echo $v['description']; ?></p>
                                    <div class="absolute top-0 right-0 flex gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                        <button onclick='editValue(<?php echo json_encode($v); ?>)' class="p-1 text-slate-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg></button>
                                        <a href="?delete_value=<?php echo $v['id']; ?>" class="p-1 text-slate-400 hover:text-red-600" onclick="return confirm('Delete value card?')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg></a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Modal -->
    <div id="statModal" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeStatModal()"></div>
        <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
            <div class="w-screen max-w-md translate-x-full transition-transform duration-500 bg-white shadow-2xl h-full flex flex-col" id="statModalContent">
                <form method="POST" class="flex flex-col h-full">
                    <div class="flex-1 p-8 overflow-y-auto">
                        <div class="flex items-start justify-between mb-10">
                            <div>
                                <h2 class="text-2xl font-black text-slate-900 tracking-tight" id="statTitle">Update Stat</h2>
                                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Global counters</p>
                            </div>
                            <button type="button" onclick="closeStatModal()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <input type="hidden" name="stat_id" id="s_id">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Big Value</label>
                                <input type="text" name="stat_value" id="s_val" required placeholder="e.g. 12+ or 100%" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Description Label</label>
                                <input type="text" name="stat_label" id="s_lbl" required placeholder="e.g. Happy Clients" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Order</label>
                                <input type="number" name="sort_order" id="s_srt" value="1" placeholder="Sorting rank" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all">
                            </div>
                        </div>
                    </div>
                    <div class="p-8 border-t border-slate-100 bg-slate-50/50">
                        <button type="submit" name="save_stat" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-blue-700 transition-all">Publish Stat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Value Modal -->
    <div id="valueModal" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeValueModal()"></div>
        <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
            <div class="w-screen max-w-md translate-x-full transition-transform duration-500 bg-white shadow-2xl h-full flex flex-col" id="valueModalContent">
                <form method="POST" class="flex flex-col h-full">
                    <div class="flex-1 p-8 overflow-y-auto">
                        <div class="flex items-start justify-between mb-10">
                            <div>
                                <h2 class="text-2xl font-black text-slate-900 tracking-tight" id="valueTitle">Update Card</h2>
                                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Brand promises</p>
                            </div>
                            <button type="button" onclick="closeValueModal()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <input type="hidden" name="value_id" id="v_id">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Card Title</label>
                                <input type="text" name="title" id="v_title" required placeholder="e.g. 100% Genuine" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Visual Icon Type</label>
                                <select name="icon_type" id="v_icon" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                    <option value="genuine">Authorized (Checkmark)</option>
                                    <option value="expert">Guidance (Support/Staff)</option>
                                    <option value="support">Service (Care/Repair)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Detailed Description</label>
                                <textarea name="description" id="v_desc" required rows="5" placeholder="Explain the value proposition..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none leading-relaxed"></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Order</label>
                                <input type="number" name="sort_order" id="v_srt" value="1" placeholder="Display rank" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all">
                            </div>
                        </div>
                    </div>
                    <div class="p-8 border-t border-slate-100 bg-slate-50/50">
                        <button type="submit" name="save_value" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-xl">Update Value Card</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    const storyUpload = document.getElementById('storyUpload');
    const storyPreview = document.getElementById('storyPreview');
    const b64Input = document.getElementById('story_image_base64');
    const upStatus = document.getElementById('uploadStatus');

    // Stat Modal Logic
    function openStatModal() {
        document.getElementById('s_id').value = '';
        document.getElementById('s_val').value = '';
        document.getElementById('s_lbl').value = '';
        document.getElementById('s_srt').value = '1';
        document.getElementById('statTitle').innerText = 'Add Stat';
        document.getElementById('statModal').classList.remove('hidden');
        setTimeout(() => { document.getElementById('statModalContent').classList.remove('translate-x-full'); }, 10);
    }
    function closeStatModal() {
        document.getElementById('statModalContent').classList.add('translate-x-full');
        setTimeout(() => { document.getElementById('statModal').classList.add('hidden'); }, 500);
    }
    function editStat(data) {
        openStatModal();
        document.getElementById('statTitle').innerText = 'Edit Stat';
        document.getElementById('s_id').value = data.id;
        document.getElementById('s_val').value = data.stat_value;
        document.getElementById('s_lbl').value = data.stat_label;
        document.getElementById('s_srt').value = data.sort_order;
    }

    // Value Modal Logic
    function openValueModal() {
        document.getElementById('v_id').value = '';
        document.getElementById('v_title').value = '';
        document.getElementById('v_desc').value = '';
        document.getElementById('v_icon').value = 'genuine';
        document.getElementById('v_srt').value = '1';
        document.getElementById('valueTitle').innerText = 'Add Value';
        document.getElementById('valueModal').classList.remove('hidden');
        setTimeout(() => { document.getElementById('valueModalContent').classList.remove('translate-x-full'); }, 10);
    }
    function closeValueModal() {
        document.getElementById('valueModalContent').classList.add('translate-x-full');
        setTimeout(() => { document.getElementById('valueModal').classList.add('hidden'); }, 500);
    }
    function editValue(data) {
        openValueModal();
        document.getElementById('valueTitle').innerText = 'Edit Value';
        document.getElementById('v_id').value = data.id;
        document.getElementById('v_title').value = data.title;
        document.getElementById('v_desc').value = data.description;
        document.getElementById('v_icon').value = data.icon_type;
        document.getElementById('v_srt').value = data.sort_order;
    }

    // Image Compression
    storyUpload.addEventListener('change', async (event) => {
        const file = event.target.files[0];
        if (!file) return;
        upStatus.innerText = 'Optimizing Image...';
        const options = { maxSizeMB: 0.5, maxWidthOrHeight: 1200, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                b64Input.value = reader.result;
                storyPreview.src = reader.result;
                upStatus.innerText = 'Ready (' + (compressedFile.size/1024).toFixed(1) + ' KB)';
            };
        } catch (error) { upStatus.innerText = 'Compression Error'; }
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>