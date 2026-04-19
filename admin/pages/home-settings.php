<?php // File Path: pages/home-settings.php ?>
<?php
include_once '../includes/config.php';

// --- SETTINGS & CRUD LOGIC ---
$message = "";
$error = "";

$upload_dir = '../../uploads/home/';
$display_path = '../uploads/home/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 1. Update Main Home Settings (Hero & Testimonial)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_general'])) {
    $hero_badge = mysqli_real_escape_string($conn, $_POST['hero_badge']);
    $hero_title_1 = mysqli_real_escape_string($conn, $_POST['hero_title_1']);
    $hero_title_highlight = mysqli_real_escape_string($conn, $_POST['hero_title_highlight']);
    $hero_desc = mysqli_real_escape_string($conn, $_POST['hero_desc']);
    $testimonial_quote = mysqli_real_escape_string($conn, $_POST['testimonial_quote']);
    $testimonial_initials = mysqli_real_escape_string($conn, $_POST['testimonial_initials']);
    $testimonial_name = mysqli_real_escape_string($conn, $_POST['testimonial_name']);
    $testimonial_role = mysqli_real_escape_string($conn, $_POST['testimonial_role']);

    // Image handling
    $hero_image = mysqli_real_escape_string($conn, $_POST['existing_hero_image']);
    if (!empty($_POST['image_base64'])) {
        $base64_string = $_POST['image_base64'];
        $data = explode(',', $base64_string);
        if (isset($data[1])) {
            $image_data = base64_decode($data[1]);
            $filename = 'hero-' . time() . '.webp';
            if (file_put_contents($upload_dir . $filename, $image_data)) {
                $hero_image = $filename; 
            }
        }
    }

    $sql = "UPDATE home_settings SET 
            hero_badge=?, hero_title_1=?, hero_title_highlight=?, hero_desc=?, hero_image=?, 
            testimonial_quote=?, testimonial_initials=?, testimonial_name=?, testimonial_role=? 
            WHERE id = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $hero_badge, $hero_title_1, $hero_title_highlight, $hero_desc, $hero_image, $testimonial_quote, $testimonial_initials, $testimonial_name, $testimonial_role);
    
    if ($stmt->execute()) {
        $message = "Home settings successfully updated!";
    } else {
        $error = "Failed to update settings: " . $conn->error;
    }
}

// 2. Handle Feature CRUD (Add/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_feature'])) {
    $fid = isset($_POST['feature_id']) ? intval($_POST['feature_id']) : 0;
    $num = mysqli_real_escape_string($conn, $_POST['number_text']);
    $ftitle = mysqli_real_escape_string($conn, $_POST['title']);
    $fdesc = mysqli_real_escape_string($conn, $_POST['description']);
    $theme = mysqli_real_escape_string($conn, $_POST['color_theme']);
    $sort = intval($_POST['sort_order']);

    if ($fid > 0) {
        $stmt = $conn->prepare("UPDATE home_features SET number_text=?, title=?, description=?, color_theme=?, sort_order=? WHERE id=?");
        $stmt->bind_param("ssssii", $num, $ftitle, $fdesc, $theme, $sort, $fid);
    } else {
        $stmt = $conn->prepare("INSERT INTO home_features (number_text, title, description, color_theme, sort_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $num, $ftitle, $fdesc, $theme, $sort);
    }

    if ($stmt->execute()) {
        $message = "Feature entry saved!";
    }
}

// 3. Handle Feature Delete
if (isset($_GET['delete_feature'])) {
    $id = intval($_GET['delete_feature']);
    $conn->query("DELETE FROM home_features WHERE id = $id");
    $message = "Feature card removed from page.";
}

// Fetch Data
$settings = $conn->query("SELECT * FROM home_settings WHERE id = 1")->fetch_assoc();
$features = $conn->query("SELECT * FROM home_features ORDER BY sort_order ASC");

$pageTitle = "Home Page Settings | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <!-- Header -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">CMS</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Home Configuration</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('generalForm').submit()" class="bg-blue-600 text-white px-5 py-2 sm:py-2.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">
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
            
            <!-- Left Side: Main UI Content -->
            <div class="xl:col-span-2 space-y-10">
                <form method="POST" id="generalForm" class="space-y-10">
                    <input type="hidden" name="update_general" value="1">
                    <input type="hidden" name="image_base64" id="hero_image_base64">
                    <input type="hidden" name="existing_hero_image" value="<?php echo $settings['hero_image']; ?>">

                    <!-- Hero Section Branding -->
                    <section class="bg-white p-6 sm:p-10 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-sm">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Hero Branding</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Hero Badge Text</label>
                                <input type="text" name="hero_badge" value="<?php echo $settings['hero_badge']; ?>" placeholder="e.g. New Arrivals 2024" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white focus:border-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Main Headline 1</label>
                                <input type="text" name="hero_title_1" value="<?php echo $settings['hero_title_1']; ?>" placeholder="e.g. Ananya Telecom" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white focus:border-blue-500 outline-none transition-all">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Headline Highlight</label>
                            <input type="text" name="hero_title_highlight" value="<?php echo $settings['hero_title_highlight']; ?>" placeholder="e.g. Premium Mobiles." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white focus:border-blue-500 outline-none transition-all text-blue-600">
                        </div>

                        <div class="mb-8">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Hero Description</label>
                            <textarea name="hero_desc" rows="3" placeholder="Write a short subheadline for the hero section..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none leading-relaxed"><?php echo $settings['hero_desc']; ?></textarea>
                        </div>

                        <!-- Hero Media -->
                        <div class="bg-slate-50/50 p-6 rounded-[2rem] border border-dashed border-slate-200">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 text-center">Hero Banner Media</label>
                            <div class="flex flex-col sm:flex-row items-center gap-8">
                                <div class="w-full sm:w-48 aspect-square rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden relative group shrink-0">
                                    <?php 
                                        $img = $settings['hero_image'];
                                        $hero_path = (strpos($img, 'http') === 0) ? $img : $display_path . $img;
                                    ?>
                                    <img id="heroPreview" src="<?php echo $hero_path; ?>" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer" onclick="document.getElementById('heroUpload').click()">
                                        <span class="text-white text-[10px] font-black uppercase tracking-widest bg-slate-900/60 px-4 py-2 rounded-lg backdrop-blur-sm">Replace</span>
                                    </div>
                                </div>
                                <div class="flex-1 space-y-4 w-full">
                                    <p class="text-xs text-slate-400 font-medium leading-relaxed text-center sm:text-left">
                                        Use high-res product photos or icons. We'll automatically convert it to optimized WebP.
                                    </p>
                                    <div class="flex flex-col items-center sm:items-start gap-2">
                                        <input type="file" id="heroUpload" accept="image/*" class="hidden">
                                        <button type="button" onclick="document.getElementById('heroUpload').click()" class="bg-white border border-slate-200 text-slate-700 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-sm hover:bg-slate-50 active:scale-95 transition-all">Choose File</button>
                                        <p id="uploadStatus" class="text-[9px] text-blue-600 font-bold uppercase tracking-widest"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section: Top Testimonial -->
                    <section class="bg-white p-6 sm:p-10 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-sm">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Main Testimonial</h3>
                        </div>

                        <div class="mb-6">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Quote Message</label>
                            <textarea name="testimonial_quote" rows="3" placeholder="Enter the customer's testimonial quote..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white transition-all outline-none"><?php echo $settings['testimonial_quote']; ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Initial</label>
                                <input type="text" name="testimonial_initials" value="<?php echo $settings['testimonial_initials']; ?>" maxlength="2" placeholder="e.g. RS" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Client Name</label>
                                <input type="text" name="testimonial_name" value="<?php echo $settings['testimonial_name']; ?>" placeholder="e.g. Rahul Sharma" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Title/Role</label>
                                <input type="text" name="testimonial_role" value="<?php echo $settings['testimonial_role']; ?>" placeholder="e.g. Verified Buyer" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                            </div>
                        </div>
                    </section>
                </form>
            </div>

            <!-- Right Side: Sidebar Dynamic Features -->
            <div class="space-y-6">
                <div class="flex items-center justify-between px-2">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">Feature Highlights</h3>
                    <button onclick="openFeatureModal()" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">+ Add New</button>
                </div>

                <div class="space-y-4">
                    <?php while($f = $features->fetch_assoc()): ?>
                        <div class="bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm flex items-start gap-4 group hover:border-blue-200 transition-all relative">
                            <div class="w-10 h-10 rounded-xl bg-<?php echo $f['color_theme']; ?>-50 text-<?php echo $f['color_theme']; ?>-600 flex items-center justify-center font-black text-xs shrink-0">
                                <?php echo $f['number_text']; ?>
                            </div>
                            <div class="flex-1 pr-12 min-w-0">
                                <h4 class="text-sm font-black text-slate-900 truncate"><?php echo $f['title']; ?></h4>
                                <p class="text-[11px] text-slate-400 font-medium line-clamp-2 mt-1 leading-relaxed"><?php echo $f['description']; ?></p>
                                
                                <div class="absolute top-5 right-5 flex gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                    <button onclick='editFeature(<?php echo json_encode($f); ?>)' class="p-1.5 text-slate-400 hover:text-blue-600 bg-slate-50 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"></path></svg>
                                    </button>
                                    <a href="?delete_feature=<?php echo $f['id']; ?>" onclick="return confirm('Delete this card?')" class="p-1.5 text-slate-400 hover:text-red-600 bg-slate-50 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Card Modal -->
    <div id="featureModal" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div id="modalBg" onclick="closeFeatureModal()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-500 opacity-0"></div>
            <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div id="modalContent" class="w-screen max-w-md translate-x-full transition-transform duration-500">
                    <form method="POST" class="flex h-full flex-col bg-white shadow-2xl">
                        <div class="flex-1 overflow-y-auto px-6 py-8 custom-scrollbar">
                            <div class="flex items-start justify-between mb-10">
                                <div>
                                    <h2 class="text-2xl font-black text-slate-900 tracking-tight" id="modalTitle">Feature Highlights</h2>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Why Choose Us cards</p>
                                </div>
                                <button type="button" onclick="closeFeatureModal()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <input type="hidden" name="feature_id" id="f_id">
                            
                            <div class="space-y-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Card Index</label>
                                        <input type="text" name="number_text" id="f_num" required placeholder="e.g. 01" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Color Style</label>
                                        <select name="color_theme" id="f_theme" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                            <option value="blue">Blue (Primary)</option>
                                            <option value="emerald">Emerald (Success)</option>
                                            <option value="indigo">Indigo (Brand)</option>
                                            <option value="pink">Pink (Accent)</option>
                                            <option value="amber">Amber (Warning)</option>
                                            <option value="purple">Purple (Alt)</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Short Title</label>
                                    <input type="text" name="title" id="f_title" required placeholder="e.g. Authentic Products" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Card Narrative</label>
                                    <textarea name="description" id="f_desc" required rows="3" placeholder="Enter a concise description for this card..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none transition-all"></textarea>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Position Rank</label>
                                    <input type="number" name="sort_order" id="f_sort" value="1" placeholder="Sorting number" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 p-8 bg-slate-50/50">
                            <button type="submit" name="save_feature" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl hover:bg-blue-600 transition-all active:scale-[0.98]">Save Feature Card</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const modal = document.getElementById('featureModal');
    const modalBg = document.getElementById('modalBg');
    const modalContent = document.getElementById('modalContent');
    const heroUpload = document.getElementById('heroUpload');
    const heroPreview = document.getElementById('heroPreview');
    const base64Input = document.getElementById('hero_image_base64');
    const uploadStatus = document.getElementById('uploadStatus');

    function openFeatureModal() {
        document.getElementById('f_id').value = '';
        document.getElementById('f_num').value = '';
        document.getElementById('f_title').value = '';
        document.getElementById('f_desc').value = '';
        document.getElementById('f_theme').value = 'blue';
        document.getElementById('f_sort').value = '1';
        document.getElementById('modalTitle').innerText = 'Add Feature Highlight';
        modal.classList.remove('hidden');
        setTimeout(() => { modalBg.classList.remove('opacity-0'); modalContent.classList.remove('translate-x-full'); }, 10);
    }

    function closeFeatureModal() {
        modalBg.classList.add('opacity-0');
        modalContent.classList.add('translate-x-full');
        setTimeout(() => { modal.classList.add('hidden'); }, 500);
    }

    function editFeature(data) {
        openFeatureModal();
        document.getElementById('modalTitle').innerText = 'Edit Feature Highlight';
        document.getElementById('f_id').value = data.id;
        document.getElementById('f_num').value = data.number_text;
        document.getElementById('f_title').value = data.title;
        document.getElementById('f_desc').value = data.description;
        document.getElementById('f_theme').value = data.color_theme;
        document.getElementById('f_sort').value = data.sort_order;
    }

    heroUpload.addEventListener('change', async (event) => {
        const file = event.target.files[0];
        if (!file) return;
        uploadStatus.innerText = 'Optimizing Image...';
        const options = { maxSizeMB: 0.5, maxWidthOrHeight: 1200, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                base64Input.value = reader.result;
                heroPreview.src = reader.result;
                uploadStatus.innerText = 'Media Ready (' + (compressedFile.size/1024).toFixed(1) + ' KB)';
            };
        } catch (error) { uploadStatus.innerText = 'Compression Error'; }
    });
</script>

<style>
    /* Premium scrollbar for forms */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>