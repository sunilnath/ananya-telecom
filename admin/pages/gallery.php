<?php // File Path: pages/gallery.php ?>
<?php
include_once '../includes/config.php';

// --- CRUD LOGIC START ---
$message = "";
$error = "";

// Directory for local uploads
$upload_dir = '../../uploads/gallery/';
$display_path = '../uploads/gallery/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 1. Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt_img = $conn->prepare("SELECT image_url FROM gallery_items WHERE id = ?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $img_res = $stmt_img->get_result()->fetch_assoc();

    if ($img_res && !empty($img_res['image_url']) && !filter_var($img_res['image_url'], FILTER_VALIDATE_URL)) {
        if (file_exists($upload_dir . $img_res['image_url'])) {
            unlink($upload_dir . $img_res['image_url']);
        }
    }

    $stmt = $conn->prepare("DELETE FROM gallery_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: gallery?success=deleted");
        exit;
    }
}

// 2. Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_gallery'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $sort_order = intval($_POST['sort_order']);
    
    // Check if we are keeping the old image or providing a new URL
    $existing_image = $_POST['existing_image'] ?? '';
    $new_url_input = mysqli_real_escape_string($conn, $_POST['image_url_field'] ?? '');
    
    // Priority 1: New Local Upload (Base64)
    // Priority 2: New External URL
    // Priority 3: Keep Existing Image
    $image_url = !empty($new_url_input) ? $new_url_input : $existing_image;
    
    if (!empty($_POST['image_base64'])) {
        $base64_string = $_POST['image_base64'];
        $data = explode(',', $base64_string);
        if (isset($data[1])) {
            $image_data = base64_decode($data[1]);
            $filename = 'gallery-' . time() . '.webp';
            if (file_put_contents($upload_dir . $filename, $image_data)) {
                $image_url = $filename; 
                // If there was an old local file, delete it to save space
                if(!empty($existing_image) && !filter_var($existing_image, FILTER_VALIDATE_URL)){
                    if(file_exists($upload_dir . $existing_image)) unlink($upload_dir . $existing_image);
                }
            }
        }
    }

    if ($id > 0) {
        $sql = "UPDATE gallery_items SET title=?, image_url=?, category=?, sort_order=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssii", $title, $image_url, $category, $sort_order, $id);
    } else {
        $sql = "INSERT INTO gallery_items (title, image_url, category, sort_order) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $title, $image_url, $category, $sort_order);
    }

    if ($stmt->execute()) {
        header("Location: gallery?success=saved");
        exit;
    }
}

if (isset($_GET['success'])) $message = "Gallery saved successfully!";

// 3. Search & Filter
$cat_filter = mysqli_real_escape_string($conn, $_GET['cat'] ?? '');
$where_sql = !empty($cat_filter) ? "WHERE category = '$cat_filter'" : "";

$gallery = $conn->query("SELECT * FROM gallery_items $where_sql ORDER BY sort_order ASC, created_at DESC");
// Fetch distinct categories for the datalist/filter
$categories_list = $conn->query("SELECT DISTINCT category FROM gallery_items ORDER BY category ASC");

$pageTitle = "Gallery Manager | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <!-- Solid Header (Version Safe) -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2 sm:gap-3">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Media Center</h2>
                <p class="text-sm sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Photo Gallery</p>
            </div>
        </div>
        <button onclick="openSlideOver()" class="bg-blue-600 text-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            <span class="hidden sm:block">Add Visual</span>
            <span class="sm:hidden">Add</span>
        </button>
    </header>

    <div class="p-4 sm:p-10 space-y-8">
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Responsive Category Filter Chips -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 px-1">
            <a href="gallery" class="whitespace-nowrap px-5 py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all <?php echo empty($cat_filter) ? 'bg-slate-900 text-white shadow-xl' : 'bg-white border border-slate-100 text-slate-400 hover:bg-slate-50'; ?>">
                All Media
            </a>
            <?php $categories_list->data_seek(0); while($c = $categories_list->fetch_assoc()): ?>
                <a href="?cat=<?php echo urlencode($c['category']); ?>" class="whitespace-nowrap px-5 py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all <?php echo $cat_filter == $c['category'] ? 'bg-blue-600 text-white shadow-xl shadow-blue-500/20' : 'bg-white border border-slate-100 text-slate-400 hover:bg-slate-50'; ?>">
                    <?php echo htmlspecialchars($c['category']); ?>
                </a>
            <?php endwhile; ?>
        </div>

        <!-- Media Table -->
        <div class="bg-white rounded-[1.5rem] sm:rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-4 sm:px-8 py-5 w-16 text-center">Pos</th>
                            <th class="px-4 sm:px-8 py-5">Visual Preview</th>
                            <th class="px-4 sm:px-8 py-5 hidden lg:table-cell">Category</th>
                            <th class="px-4 sm:px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($gallery->num_rows > 0): ?>
                            <?php while($row = $gallery->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-4 sm:px-8 py-6">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center mx-auto text-[10px] font-black text-slate-400"><?php echo $row['sort_order']; ?></div>
                                </td>
                                <td class="px-4 sm:px-8 py-6">
                                    <div class="flex items-center gap-4 sm:gap-6">
                                        <div class="w-20 h-14 sm:w-24 sm:h-16 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-200">
                                            <?php 
                                                $img_raw = $row['image_url'];
                                                $final_img = (strpos($img_raw, 'http') === 0) ? $img_raw : (empty($img_raw) ? 'https://placehold.co/200x150?text=No+Image' : $display_path . $img_raw);
                                            ?>
                                            <img src="<?php echo $final_img; ?>" class="w-full h-full object-cover transition-transform group-hover:scale-110 duration-700">
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 text-sm truncate max-w-[120px] sm:max-w-xs"><?php echo htmlspecialchars($row['title']); ?></p>
                                            <p class="text-[9px] text-blue-500 font-black uppercase tracking-widest mt-1 lg:hidden"><?php echo htmlspecialchars($row['category']); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-8 py-6 hidden lg:table-cell">
                                    <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-600 text-[9px] font-black uppercase tracking-widest ring-1 ring-blue-500/10"><?php echo htmlspecialchars($row['category']); ?></span>
                                </td>
                                <td class="px-4 sm:px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-1 sm:gap-2">
                                        <button onclick='editItem(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Permanently delete this photo?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="px-8 py-20 text-center text-slate-300 font-black uppercase tracking-widest text-xs italic">Gallery is empty</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Management Slide-over -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeSlideOver()"></div>
        <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
            <div id="slideOverContent" class="w-screen max-w-xl translate-x-full transition-transform duration-500 bg-white shadow-2xl h-full flex flex-col">
                <form method="POST" id="galleryForm" class="flex h-full flex-col">
                    <div class="p-6 sm:p-8 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="formTitle">Add to Gallery</h2>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Update store highlights</p>
                        </div>
                        <button type="button" onclick="closeSlideOver()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-soft">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto px-4 sm:px-8 py-6 sm:py-8 custom-scrollbar space-y-8">
                        <input type="hidden" name="id" id="g_id">
                        <input type="hidden" name="image_base64" id="g_image_base64">
                        <input type="hidden" name="existing_image" id="g_existing_image">
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Media Caption</label>
                                <input type="text" name="title" id="g_title" required placeholder="e.g. New iPhone 16 Pro Launch" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white focus:border-blue-500 transition-all outline-none">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Category (Select or Type New)</label>
                                    <input type="text" name="category" id="g_category" list="cat_suggestions" required placeholder="e.g. Store Interior" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                    <datalist id="cat_suggestions">
                                        <?php $categories_list->data_seek(0); while($c = $categories_list->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($c['category']); ?>">
                                        <?php endwhile; ?>
                                    </datalist>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Sort Order</label>
                                    <input type="number" name="sort_order" id="g_sort" value="1" placeholder="e.g. 1" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                </div>
                            </div>

                            <!-- Image Management Box -->
                            <div class="bg-slate-50/50 p-5 sm:p-6 rounded-[2rem] border border-dashed border-slate-200">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-5 text-center">Visual Media</label>
                                <div class="flex flex-col items-center gap-6">
                                    <div class="w-full aspect-video rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden relative group shrink-0 mx-auto">
                                        <img id="imagePreview" src="https://placehold.co/600x400?text=Select+Visual" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer" onclick="document.getElementById('imageUpload').click()">
                                            <span class="text-white text-[10px] font-black uppercase tracking-widest bg-slate-900/60 px-4 py-2 rounded-lg backdrop-blur-sm">Upload New Photo</span>
                                        </div>
                                    </div>
                                    
                                    <div class="w-full space-y-4">
                                        <div class="text-center">
                                            <input type="file" id="imageUpload" accept="image/*" class="hidden">
                                            <button type="button" onclick="document.getElementById('imageUpload').click()" class="bg-white border border-slate-200 text-slate-700 px-6 py-3 rounded-2xl text-[10px] font-black uppercase shadow-sm hover:bg-slate-50 transition-all">Browse Files</button>
                                            <p id="uploadStatus" class="text-[9px] text-blue-600/80 font-bold mt-2 uppercase tracking-widest">Optimized WebP converter active</p>
                                        </div>
                                        
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.828a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                            </div>
                                            <input type="url" name="image_url_field" id="g_url" placeholder="Or paste direct image URL (https://...)" oninput="updatePreviewFromUrl(this.value)" class="w-full bg-white border border-slate-100 rounded-2xl pl-12 pr-5 py-4 text-[11px] font-bold focus:border-blue-500 transition-all outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-slate-100 p-6 sm:p-8 bg-slate-50/50">
                        <button type="submit" name="save_gallery" class="w-full bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 hover:bg-blue-700 active:scale-[0.98] transition-all">Save To Gallery</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    const slideOver = document.getElementById('slideOver');
    const slideOverContent = document.getElementById('slideOverContent');
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const base64Input = document.getElementById('g_image_base64');
    const existingImgInput = document.getElementById('g_existing_image');
    const urlInput = document.getElementById('g_url');
    const uploadStatus = document.getElementById('uploadStatus');

    function openSlideOver() {
        document.getElementById('galleryForm').reset();
        document.getElementById('g_id').value = '';
        imagePreview.src = 'https://placehold.co/600x400?text=Select+Visual';
        base64Input.value = '';
        existingImgInput.value = '';
        document.getElementById('formTitle').innerText = 'Add to Gallery';
        slideOver.classList.remove('hidden');
        setTimeout(() => { slideOverContent.classList.remove('translate-x-full'); }, 10);
    }

    function closeSlideOver() {
        slideOverContent.classList.add('translate-x-full');
        setTimeout(() => { slideOver.classList.add('hidden'); }, 500);
    }

    function editItem(data) {
        openSlideOver();
        document.getElementById('formTitle').innerText = 'Edit Media Item';
        document.getElementById('g_id').value = data.id;
        document.getElementById('g_title').value = data.title;
        document.getElementById('g_category').value = data.category;
        document.getElementById('g_sort').value = data.sort_order;
        
        const imgRaw = data.image_url || '';
        existingImgInput.value = imgRaw; // Store existing name to prevent loss
        
        let displayPath = 'https://placehold.co/600x400?text=No+Image';
        if (imgRaw.startsWith('http')) {
            displayPath = imgRaw;
            urlInput.value = imgRaw;
        } else if (imgRaw !== '') {
            displayPath = '../uploads/gallery/' + imgRaw;
            urlInput.value = '';
        }
        imagePreview.src = displayPath;
    }

    function updatePreviewFromUrl(url) {
        if(url) {
            imagePreview.src = url;
            base64Input.value = '';
            uploadStatus.innerText = 'Syncing from URL...';
        }
    }

    imageUpload.addEventListener('change', async (event) => {
        const file = event.target.files[0];
        if (!file) return;
        uploadStatus.innerText = 'Compressing...';
        const options = { maxSizeMB: 0.4, maxWidthOrHeight: 1200, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                base64Input.value = reader.result;
                imagePreview.src = reader.result;
                urlInput.value = '';
                uploadStatus.innerText = 'Optimized (' + (compressedFile.size/1024).toFixed(1) + ' KB)';
            };
        } catch (error) { 
            uploadStatus.innerText = 'Error'; 
        }
    });
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<?php include '../includes/footer.php'; ?>