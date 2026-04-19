<?php // File Path: pages/brands.php ?>
<?php
$pageTitle = "Manage Brands | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- CRUD LOGIC START ---

$message = "";
$error = "";

// Directory for local uploads - Server side needs to go two levels up to root
$upload_dir = '../../uploads/brands/';
// Path for browser display
$display_path = '../uploads/brands/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 1. Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete physical file if it exists
    $stmt_get = $conn->prepare("SELECT image_url FROM brands WHERE id = ?");
    $stmt_get->bind_param("i", $id);
    $stmt_get->execute();
    $res = $stmt_get->get_result()->fetch_assoc();
    
    if ($res && !empty($res['image_url']) && !filter_var($res['image_url'], FILTER_VALIDATE_URL)) {
        $filename = basename($res['image_url']);
        if (file_exists($upload_dir . $filename)) {
            unlink($upload_dir . $filename);
        }
    }

    $stmt = $conn->prepare("DELETE FROM brands WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Brand deleted successfully!";
    } else {
        $error = "Error deleting brand.";
    }
}

// 2. Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_brand'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $status = $_POST['status'];
    $sort_order = intval($_POST['sort_order']);
    $selected_categories = isset($_POST['categories']) ? $_POST['categories'] : [];
    
    // Default image source from URL input
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

    // Handle Compressed WebP Upload (Base64 from JS)
    if (!empty($_POST['image_base64'])) {
        $base64_string = $_POST['image_base64'];
        $data = explode(',', $base64_string);
        if (isset($data[1])) {
            $image_data = base64_decode($data[1]);
            $filename = $slug . '-' . time() . '.webp';
            $file_path = $upload_dir . $filename;
            
            if (file_put_contents($file_path, $image_data)) {
                $image_url = $filename; 
            }
        }
    }

    // Validation: Check for duplicate slug
    $check_sql = ($id > 0) ? "SELECT id FROM brands WHERE slug = ? AND id != ?" : "SELECT id FROM brands WHERE slug = ?";
    $check_stmt = $conn->prepare($check_sql);
    if ($id > 0) {
        $check_stmt->bind_param("si", $slug, $id);
    } else {
        $check_stmt->bind_param("s", $slug);
    }
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Error: A brand with the slug '/$slug' already exists.";
    } else {
        $conn->begin_transaction();
        try {
            if ($id > 0) {
                $sql = "UPDATE brands SET name=?, slug=?, image_url=?, status=?, sort_order=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssii", $name, $slug, $image_url, $status, $sort_order, $id);
                $brand_id = $id;
            } else {
                $sql = "INSERT INTO brands (name, slug, image_url, status, sort_order) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssi", $name, $slug, $image_url, $status, $sort_order);
            }

            if ($stmt->execute()) {
                if ($id == 0) $brand_id = $conn->insert_id;

                // Sync Category Relations
                $conn->query("DELETE FROM brand_category_relation WHERE brand_id = $brand_id");
                if (!empty($selected_categories)) {
                    $rel_stmt = $conn->prepare("INSERT INTO brand_category_relation (brand_id, category_id) VALUES (?, ?)");
                    foreach ($selected_categories as $cat_id) {
                        $cat_id_int = intval($cat_id);
                        $rel_stmt->bind_param("ii", $brand_id, $cat_id_int);
                        $rel_stmt->execute();
                    }
                }

                $conn->commit();
                $message = "Brand and relations saved successfully!";
            } else {
                throw new Exception("Error executing save query.");
            }
        } catch (Exception $e) {
            $conn->rollback();
            $error = "System Error: " . $e->getMessage();
        }
    }
}

// Fetch all categories for the checkbox list
$all_categories = $conn->query("SELECT id, name FROM categories WHERE status='active' ORDER BY name ASC");

// Fetch all brands with their associated category IDs
$brands = $conn->query("
    SELECT b.*, GROUP_CONCAT(r.category_id) as category_ids 
    FROM brands b 
    LEFT JOIN brand_category_relation r ON b.id = r.brand_id 
    GROUP BY b.id 
    ORDER BY b.sort_order ASC, b.id DESC
");
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <header class="sticky top-0 z-40 header-glass border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Inventory</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Brands</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button onclick="openSlideOver()" class="bg-blue-600 text-white p-2.5 sm:px-5 sm:py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:block">Add Brand</span>
            </button>
        </div>
    </header>

    <div class="p-4 sm:p-10 space-y-8">
        <?php if($message): ?>
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-bold text-sm"><?php echo $message; ?></span>
        </div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-bold text-sm"><?php echo $error; ?></span>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-6 sm:px-8 py-5">Order</th>
                            <th class="px-6 sm:px-8 py-5">Brand Info</th>
                            <th class="px-6 sm:px-8 py-5 hidden md:table-cell">Slug</th>
                            <th class="px-6 sm:px-8 py-5">Status</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($brands->num_rows > 0): ?>
                            <?php while($row = $brands->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-6 sm:px-8 py-6">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-xs font-black text-slate-400"><?php echo $row['sort_order']; ?></span>
                                </td>
                                <td class="px-6 sm:px-8 py-6">
                                    <div class="flex items-center gap-3 sm:gap-4">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl overflow-hidden border border-slate-100 bg-slate-50 flex-shrink-0">
                                            <?php 
                                                $img_raw = $row['image_url'];
                                                if (strpos($img_raw, 'http') === 0) {
                                                    $final_img = $img_raw;
                                                } elseif (empty($img_raw)) {
                                                    $final_img = 'https://placehold.co/100x100?text=No+Image';
                                                } else {
                                                    $final_img = $display_path . basename($img_raw);
                                                }
                                            ?>
                                            <img src="<?php echo $final_img; ?>" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/100x100?text=Error'">
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 leading-tight text-sm sm:text-base"><?php echo $row['name']; ?></p>
                                            <p class="text-[9px] sm:text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">ID: #<?php echo $row['id']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 sm:px-8 py-6 hidden md:table-cell">
                                    <code class="text-xs bg-slate-100 px-2 py-1 rounded text-blue-600 font-bold">/<?php echo $row['slug']; ?></code>
                                </td>
                                <td class="px-6 sm:px-8 py-6">
                                    <?php if($row['status'] == 'active'): ?>
                                        <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black px-2 sm:px-3 py-1.5 rounded-lg uppercase tracking-widest ring-1 ring-emerald-500/10">Active</span>
                                    <?php else: ?>
                                        <span class="bg-slate-100 text-slate-400 text-[9px] font-black px-2 sm:px-3 py-1.5 rounded-lg uppercase tracking-widest">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-1 sm:gap-2">
                                        <button onclick='editBrand(<?php echo json_encode($row); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this brand?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs">No brands found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Slide-over / Sidebar Form -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <div class="absolute inset-0 overflow-hidden">
            <div id="slideOverBg" onclick="closeSlideOver()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-500 opacity-0"></div>
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div id="slideOverContent" class="pointer-events-auto w-screen max-w-md translate-x-full transition-transform duration-500">
                    <form method="POST" id="brandForm" class="flex h-full flex-col bg-white shadow-2xl">
                        <div class="flex-1 overflow-y-auto px-6 py-8">
                            <div class="flex items-start justify-between mb-8">
                                <h2 class="text-xl font-black text-slate-900 tracking-tight" id="formTitle">Add New Brand</h2>
                                <button type="button" onclick="closeSlideOver()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-500 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <input type="hidden" name="id" id="brand_id">
                            <input type="hidden" name="image_base64" id="brand_image_base64">
                            
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Brand Name</label>
                                    <input type="text" name="name" id="brand_name" required onkeyup="generateSlug(this.value)" placeholder="e.g. Samsung" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">URL Slug</label>
                                    <input type="text" name="slug" id="brand_slug" required placeholder="auto-generated-slug" class="w-full bg-slate-100 border-none rounded-2xl px-5 py-3.5 text-sm font-bold text-blue-600 transition-all outline-none" readonly>
                                </div>

                                <!-- Categories Relationship -->
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Linked Categories</label>
                                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 max-h-40 overflow-y-auto custom-scrollbar">
                                        <div class="grid grid-cols-1 gap-2">
                                            <?php if($all_categories->num_rows > 0): ?>
                                                <?php while($cat = $all_categories->fetch_assoc()): ?>
                                                <label class="flex items-center gap-3 cursor-pointer group">
                                                    <input type="checkbox" name="categories[]" value="<?php echo $cat['id']; ?>" class="category-checkbox w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/20 transition-all">
                                                    <span class="text-sm font-bold text-slate-600 group-hover:text-blue-600 transition-colors"><?php echo $cat['name']; ?></span>
                                                </label>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <p class="text-[10px] text-slate-400 font-bold italic">No active categories found</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-slate-50/50 p-5 rounded-3xl border border-dashed border-slate-200">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 ml-1">Brand Logo/Image</label>
                                    <div class="flex items-center gap-4 mb-5">
                                        <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden flex-shrink-0">
                                            <img id="imagePreview" src="https://placehold.co/200x200?text=Preview" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1">
                                            <p id="uploadStatus" class="text-[10px] font-bold text-slate-400 uppercase mb-2">Select file or enter URL</p>
                                            <input type="file" id="imageUpload" accept="image/*" class="hidden">
                                            <button type="button" onclick="document.getElementById('imageUpload').click()" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-black shadow-sm hover:bg-slate-50 active:scale-95 transition-all">Choose Local File</button>
                                        </div>
                                    </div>
                                    <input type="url" name="image_url" id="brand_image_url" placeholder="Or paste Logo URL (https://...)" oninput="updatePreviewFromUrl(this.value)" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium focus:border-blue-500 transition-all outline-none">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Sort Order</label>
                                        <input type="number" name="sort_order" id="brand_sort" value="0" placeholder="e.g. 1" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white transition-all outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Status</label>
                                        <select name="status" id="brand_status" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm font-bold focus:bg-white transition-all outline-none">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 p-6 bg-slate-50/50">
                            <button type="submit" name="save_brand" class="w-full bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 hover:bg-blue-700 active:scale-[0.98] transition-all">Save Brand</button>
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
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const base64Input = document.getElementById('brand_image_base64');
    const urlInput = document.getElementById('brand_image_url');
    const uploadStatus = document.getElementById('uploadStatus');

    function openSlideOver() {
        document.getElementById('brandForm').reset();
        document.getElementById('brand_id').value = '';
        imagePreview.src = 'https://placehold.co/200x200?text=Preview';
        base64Input.value = '';
        uploadStatus.innerText = 'Select file or enter URL';
        document.getElementById('formTitle').innerText = 'Add New Brand';
        
        // Reset checkboxes
        document.querySelectorAll('.category-checkbox').forEach(cb => cb.checked = false);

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

    function editBrand(data) {
        openSlideOver();
        document.getElementById('formTitle').innerText = 'Edit Brand';
        document.getElementById('brand_id').value = data.id;
        document.getElementById('brand_name').value = data.name;
        document.getElementById('brand_slug').value = data.slug;
        
        // Handle Categories Checkboxes
        if (data.category_ids) {
            const catIds = data.category_ids.split(',');
            document.querySelectorAll('.category-checkbox').forEach(cb => {
                if (catIds.includes(cb.value)) {
                    cb.checked = true;
                }
            });
        }
        
        const imgRaw = data.image_url || '';
        let displayPath = 'https://placehold.co/200x200?text=No+Image';
        
        if (imgRaw.startsWith('http')) {
            displayPath = imgRaw;
            document.getElementById('brand_image_url').value = imgRaw;
        } else if (imgRaw !== '') {
            displayPath = '../uploads/brands/' + imgRaw;
            document.getElementById('brand_image_url').value = '';
        }
        imagePreview.src = displayPath;
        document.getElementById('brand_sort').value = data.sort_order;
        document.getElementById('brand_status').value = data.status;
    }

    function generateSlug(text) {
        const slug = text.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
        document.getElementById('brand_slug').value = slug;
    }

    function updatePreviewFromUrl(url) {
        if(url) {
            imagePreview.src = url;
            base64Input.value = '';
            uploadStatus.innerText = 'Using Remote URL';
        }
    }

    imageUpload.addEventListener('change', async (event) => {
        const file = event.target.files[0];
        if (!file) return;
        uploadStatus.innerText = 'Compressing...';
        const options = { maxSizeMB: 0.2, maxWidthOrHeight: 800, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                base64Input.value = reader.result;
                imagePreview.src = reader.result;
                urlInput.value = '';
                uploadStatus.innerText = 'WebP Ready';
            };
        } catch (error) { uploadStatus.innerText = 'Error'; }
    });
</script>

<style>
    /* Specific scrollbar for category list */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>