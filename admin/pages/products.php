<?php // File Path: pages/products.php ?>
<?php
$pageTitle = "Manage Catalog | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- FILTER & SEARCH LOGIC ---
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$cat_filter = isset($_GET['cat_id']) && $_GET['cat_id'] !== '' ? intval($_GET['cat_id']) : null;
$brand_filter = isset($_GET['brand_id']) && $_GET['brand_id'] !== '' ? intval($_GET['brand_id']) : null;

$where_clauses = ["p.status != 'deleted'"];
if (!empty($search)) {
    $where_clauses[] = "(p.name LIKE '%$search%' OR p.slug LIKE '%$search%' OR p.short_description LIKE '%$search%')";
}
if ($cat_filter !== null) $where_clauses[] = "p.category_id = $cat_filter";
if ($brand_filter !== null) $where_clauses[] = "p.brand_id = $brand_filter";

$where_sql = "WHERE " . implode(" AND ", $where_clauses);

// --- CRUD LOGIC START ---
$message = ""; $error = "";
$display_path = '../uploads/products/'; 

// 1. Handle Delete (Archive)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("UPDATE products SET status = 'deleted' WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Product deleted successfully!";
    }
}

// 2. Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    $brand_id = isset($_POST['brand_id']) ? intval($_POST['brand_id']) : 0;
    $short_description = mysqli_real_escape_string($conn, $_POST['short_description']);
    $regular_price = floatval($_POST['regular_price']);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : NULL;
    $rating = isset($_POST['rating']) ? floatval($_POST['rating']) : 0.0;
    $reviews_count = isset($_POST['reviews_count']) ? intval($_POST['reviews_count']) : 0;
    $badge_text = mysqli_real_escape_string($conn, $_POST['badge_text']);
    $badge_color = mysqli_real_escape_string($conn, $_POST['badge_color']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = $_POST['status'];

    // Validations
    if ($category_id <= 0 || $brand_id <= 0) {
        $error = "Error: Please select both a Brand and a Category.";
    }
    if (empty($error) && $sale_price !== NULL && $sale_price >= $regular_price) {
        $error = "Error: Offer price must be strictly less than MRP.";
    }

    if (empty($error)) {
        // PROCESS JSON DATA SAFELY
        $highlights = json_encode(array_filter($_POST['highlights'] ?? []), JSON_UNESCAPED_UNICODE);
        
        $desc_blocks = [];
        if(isset($_POST['desc_type'])){
            foreach($_POST['desc_type'] as $idx => $type){
                if(!empty($_POST['desc_content'][$idx])) {
                    $desc_blocks[] = ['type' => $type, 'content' => $_POST['desc_content'][$idx]];
                }
            }
        }
        $long_description = json_encode($desc_blocks, JSON_UNESCAPED_UNICODE);

        $feat_list = [];
        if(isset($_POST['feat_title'])){
            foreach($_POST['feat_title'] as $idx => $ftitle){
                if(!empty($ftitle)) {
                    $feat_list[] = ['title' => $ftitle, 'description' => $_POST['feat_desc'][$idx], 'image' => $_POST['feat_image'][$idx]];
                }
            }
        }
        $features = json_encode($feat_list, JSON_UNESCAPED_UNICODE);

        $conn->begin_transaction();
        try {
            if ($id > 0) {
                // Update Query: 17 parameters
                $sql = "UPDATE products SET category_id=?, brand_id=?, name=?, slug=?, short_description=?, highlights=?, long_description=?, features=?, regular_price=?, sale_price=?, rating=?, reviews_count=?, badge_text=?, badge_color=?, is_featured=?, status=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iissssssdddissisi", $category_id, $brand_id, $name, $slug, $short_description, $highlights, $long_description, $features, $regular_price, $sale_price, $rating, $reviews_count, $badge_text, $badge_color, $is_featured, $status, $id);
            } else {
                // Insert Query: 16 parameters
                $sql = "INSERT INTO products (category_id, brand_id, name, slug, short_description, highlights, long_description, features, regular_price, sale_price, rating, reviews_count, badge_text, badge_color, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iissssssdddissis", $category_id, $brand_id, $name, $slug, $short_description, $highlights, $long_description, $features, $regular_price, $sale_price, $rating, $reviews_count, $badge_text, $badge_color, $is_featured, $status);
            }

            if ($stmt->execute()) {
                $product_id = ($id > 0) ? $id : $conn->insert_id;
                
                // 1. Save Images
                $conn->query("DELETE FROM product_images WHERE product_id = $product_id");
                if (isset($_POST['image_url_assigned'])) {
                    $image_urls = $_POST['image_url_assigned'];
                    $image_indices = $_POST['image_index'] ?? [];
                    
                    foreach($image_urls as $i => $url) {
                        $idx_string = $image_indices[$i] ?? '';
                        $is_primary = (isset($_POST['primary_image']) && $_POST['primary_image'] === $idx_string) ? 1 : 0;
                        
                        if (!empty($url)) {
                            $conn->query("INSERT INTO product_images (product_id, image_url, is_primary, sort_order) VALUES ($product_id, '$url', $is_primary, $i)");
                        }
                    }
                }
                
                // 2. Save Specs
                $conn->query("DELETE FROM product_specifications WHERE product_id = $product_id");
                if (isset($_POST['spec_key'])) {
                    $spec_stmt = $conn->prepare("INSERT INTO product_specifications (product_id, group_name, spec_key, spec_value, sort_order) VALUES (?, ?, ?, ?, ?)");
                    foreach ($_POST['spec_key'] as $idx => $key) {
                        if (!empty($key)) { 
                            $group = !empty($_POST['spec_group'][$idx]) ? $_POST['spec_group'][$idx] : 'General'; 
                            $val = $_POST['spec_value'][$idx];
                            $spec_stmt->bind_param("isssi", $product_id, $group, $key, $val, $idx); 
                            $spec_stmt->execute(); 
                        }
                    }
                }

                // 3. Save Variants
                $conn->query("DELETE FROM product_variants WHERE product_id = $product_id");
                if (isset($_POST['variant_name'])) {
                    $var_stmt = $conn->prepare("INSERT INTO product_variants (product_id, variant_type, variant_name, variant_value, price_adjustment) VALUES (?, ?, ?, ?, ?)");
                    foreach ($_POST['variant_name'] as $idx => $vname) {
                        if (!empty($vname)) { 
                            $type = $_POST['variant_type'][$idx]; 
                            $val = $_POST['variant_value'][$idx]; 
                            $adj = floatval($_POST['variant_adj'][$idx]); 
                            $var_stmt->bind_param("isssd", $product_id, $type, $vname, $val, $adj); 
                            $var_stmt->execute(); 
                        }
                    }
                }
                $conn->commit();
                $message = "Product saved successfully! 🚀";
                
                // Redirect to avoid form resubmission (Using JS to avoid header already sent error)
                echo "<script>window.location.href='products.php?msg=" . urlencode($message) . "';</script>";
                exit();
            }
        } catch (Exception $e) { 
            $conn->rollback(); 
            $error = "System Error: " . $e->getMessage(); 
        }
    }
}

// Capture redirect message
if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}

// --- DATA FETCHING FOR AUTOSUGGESTIONS ---
$unique_taglines = []; $unique_highlights = []; $unique_spec_groups = []; $unique_spec_keys = []; $unique_variants = [];

// Fetch Dropdown data safely
$res_t = $conn->query("SELECT DISTINCT short_description FROM products WHERE short_description != '' AND short_description IS NOT NULL");
if($res_t) while($r = $res_t->fetch_assoc()) { $unique_taglines[] = $r['short_description']; }

$res_h = $conn->query("SELECT highlights FROM products WHERE highlights != '[]' AND highlights IS NOT NULL");
if($res_h) while($r = $res_h->fetch_assoc()) {
    $arr = json_decode($r['highlights'], true) ?: [];
    foreach($arr as $h) { if(!in_array($h, $unique_highlights)) $unique_highlights[] = $h; }
}

$res_sg = $conn->query("SELECT DISTINCT group_name FROM product_specifications WHERE group_name != '' AND group_name IS NOT NULL");
if($res_sg) while($r = $res_sg->fetch_assoc()) { $unique_spec_groups[] = $r['group_name']; }

$res_sk = $conn->query("SELECT DISTINCT spec_key FROM product_specifications WHERE spec_key != '' AND spec_key IS NOT NULL");
if($res_sk) while($r = $res_sk->fetch_assoc()) { $unique_spec_keys[] = $r['spec_key']; }

$res_v = $conn->query("SELECT DISTINCT variant_name FROM product_variants WHERE variant_name != '' AND variant_name IS NOT NULL");
if($res_v) while($r = $res_v->fetch_assoc()) { $unique_variants[] = $r['variant_name']; }

$categories_list = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$brands_list = $conn->query("SELECT id, name FROM brands ORDER BY name ASC");

// Fetch Products with detailed joins
$products_query = $conn->query("
    SELECT p.*, c.name as cat_name, b.name as brand_name,
    (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC LIMIT 1) as main_image,
    (SELECT COUNT(*) FROM product_variants WHERE product_id = p.id) as variants_count
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN brands b ON p.brand_id = b.id
    $where_sql ORDER BY p.id DESC
");

if (!function_exists('formatINR')) { function formatINR($amount) { return '₹' . number_format($amount); } }
?>

<!-- DYNAMIC DATALISTS FOR SUGGESTIONS -->
<datalist id="list-taglines"><?php foreach($unique_taglines as $i): ?><option value="<?= htmlspecialchars($i) ?>"><?php endforeach; ?></datalist>
<datalist id="list-highlights"><?php foreach($unique_highlights as $i): ?><option value="<?= htmlspecialchars($i) ?>"><?php endforeach; ?></datalist>
<datalist id="list-spec-groups"><?php foreach($unique_spec_groups as $i): ?><option value="<?= htmlspecialchars($i) ?>"><?php endforeach; ?></datalist>
<datalist id="list-spec-keys"><?php foreach($unique_spec_keys as $i): ?><option value="<?= htmlspecialchars($i) ?>"><?php endforeach; ?></datalist>
<datalist id="list-variants"><?php foreach($unique_variants as $i): ?><option value="<?= htmlspecialchars($i) ?>"><?php endforeach; ?></datalist>
<datalist id="list-badge-colors">
    <option value="bg-rose-500">Solid Red</option>
    <option value="bg-blue-600">Solid Blue</option>
    <option value="bg-emerald-500">Solid Green</option>
    <option value="bg-amber-500">Solid Orange</option>
    <option value="bg-slate-900">Solid Dark</option>
</datalist>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>
<script src="../assets/js/media-selector.js?v=<?= time() ?>"></script>

<!-- Custom Toast Styles -->
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    
    #toast-container {
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        display: flex; flex-direction: column; gap: 10px;
    }
    .toast {
        min-width: 300px; padding: 16px 20px; border-radius: 16px;
        background: white; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        display: flex; align-items: center; gap: 12px;
        transform: translateX(120%); transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-left: 4px solid;
    }
    .toast.show { transform: translateX(0); }
    .toast.error { border-color: #ef4444; }
    .toast.success { border-color: #10b981; }
</style>

<!-- Global Toast Container -->
<div id="toast-container"></div>

<main class="lg:ml-72 min-h-screen bg-slate-50 transition-all font-sans pb-10">
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200 px-6 py-4 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight leading-none">Product Catalog</h1>
                <p class="text-xs font-semibold text-slate-500 mt-1">Manage inventory, pricing, and details</p>
            </div>
        </div>
        <button onclick="openSlideOver()" class="bg-indigo-600 text-white px-6 py-3 rounded-xl text-sm font-black tracking-wide shadow-lg shadow-indigo-600/20 active:scale-95 transition-all flex items-center gap-2 hover:bg-indigo-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            Add New Product
        </button>
    </header>

    <div class="p-6 space-y-6">
        <!-- Search & Filter Bar -->
        <div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-2">
            <form method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-2 w-full">
                <div class="relative w-full md:col-span-2">
                    <svg class="w-5 h-5 absolute left-4 top-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search product name, slug..." class="w-full bg-slate-50 border-none rounded-xl pl-12 pr-5 py-3.5 text-sm font-semibold outline-none focus:bg-indigo-50/50 focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>
                <select name="cat_id" class="bg-slate-50 border-none rounded-xl px-5 py-3.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer">
                    <option value="">All Categories</option>
                    <?php $categories_list->data_seek(0); while($c = $categories_list->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>" <?= $cat_filter == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                    <?php endwhile; ?>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white rounded-xl text-sm font-bold shadow-md hover:bg-slate-800 transition-all">Apply Filters</button>
                    <a href="products.php" title="Reset Filters" class="bg-slate-100 p-3.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-200 transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg></a>
                </div>
            </form>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Product Information</th>
                            <th class="px-6 py-4">Pricing & Stock</th>
                            <th class="px-6 py-4">Status & Rating</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tdbody class="divide-y divide-slate-100">
                        <?php if($products_query->num_rows > 0): while($row = $products_query->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/70 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-white rounded-xl overflow-hidden border border-slate-200 shrink-0 shadow-sm p-1">
                                        <?php 
                                            $img = $row['main_image']; 
                                            $f_img = $img ? ((strpos($img, 'http') === 0) ? $img : (strpos($img, '/') !== false ? '../uploads/'.$img : $display_path.$img)) : 'https://placehold.co/100x100?text=No+Image'; 
                                        ?>
                                        <img src="<?= $f_img ?>" class="w-full h-full object-contain rounded-lg">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded-md text-[10px] font-bold uppercase"><?= htmlspecialchars($row['brand_name'] ?? 'No Brand') ?></span>
                                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded-md text-[10px] font-bold uppercase"><?= htmlspecialchars($row['cat_name'] ?? 'No Category') ?></span>
                                            <?php if($row['is_featured']): ?>
                                                <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-md text-[10px] font-bold uppercase">Featured</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="font-black text-slate-900 text-sm truncate max-w-[280px]" title="<?= htmlspecialchars($row['name']) ?>"><?= htmlspecialchars($row['name']) ?></p>
                                        <p class="text-[11px] font-medium text-slate-400 mt-0.5 truncate max-w-[280px]">Link: /<?= $row['slug'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <?php if($row['sale_price'] && $row['sale_price'] < $row['regular_price']): ?>
                                        <div class="flex items-center gap-2">
                                            <span class="font-black text-emerald-600 text-sm"><?= formatINR($row['sale_price']) ?></span>
                                            <span class="text-xs font-bold text-slate-400 line-through"><?= formatINR($row['regular_price']) ?></span>
                                        </div>
                                        <?php $discount = round((($row['regular_price'] - $row['sale_price']) / $row['regular_price']) * 100); ?>
                                        <span class="text-[10px] font-bold text-emerald-500 bg-emerald-50 px-1.5 py-0.5 rounded w-fit mt-1"><?= $discount ?>% OFF</span>
                                    <?php else: ?>
                                        <span class="font-black text-slate-900 text-sm"><?= formatINR($row['regular_price']) ?></span>
                                    <?php endif; ?>
                                    <span class="text-[10px] font-semibold text-slate-500 mt-1"><?= $row['variants_count'] ?> Variants</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1.5">
                                    <?php if($row['status'] == 'active'): ?>
                                        <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-emerald-500"></div><span class="text-xs font-bold text-slate-700">Live</span></div>
                                    <?php else: ?>
                                        <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-slate-300"></div><span class="text-xs font-bold text-slate-500">Draft</span></div>
                                    <?php endif; ?>
                                    
                                    <div class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        <span class="text-[11px] font-bold text-slate-700"><?= $row['rating'] > 0 ? $row['rating'] : 'N/A' ?></span>
                                        <span class="text-[10px] font-medium text-slate-400">(<?= $row['reviews_count'] ?>)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <?php 
                                        $pid = $row['id'];
                                        $row['specs'] = $conn->query("SELECT * FROM product_specifications WHERE product_id = $pid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
                                        $row['variants'] = $conn->query("SELECT * FROM product_variants WHERE product_id = $pid")->fetch_all(MYSQLI_ASSOC);
                                        $row['images'] = $conn->query("SELECT * FROM product_images WHERE product_id = $pid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <button onclick='editProduct(<?= json_encode($row, JSON_HEX_APOS | JSON_UNESCAPED_UNICODE) ?>)' class="p-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg transition-all shadow-sm tooltip-btn" title="Edit Product">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirmArchive(event, this.href)" class="p-2 bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white rounded-lg transition-all shadow-sm tooltip-btn" title="Archive Product">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-bold text-sm">No products found</p>
                                        <p class="text-slate-400 text-xs mt-1">Try adjusting your filters or add a new product.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tdbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ⚡ PREMIUM SLIDE OVER FORM (Add/Edit) ⚡ -->
    <div id="slideOver" class="fixed inset-0 z-50 invisible">
        <div id="slideOverOverlay" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300" onclick="closeSlideOver()"></div>
        <div id="slideOverContent" class="absolute inset-y-0 right-0 w-full max-w-4xl bg-slate-50 shadow-2xl translate-x-full transition-transform duration-500 ease-in-out overflow-hidden flex flex-col">
            
            <form method="POST" id="productForm" class="flex flex-col h-full" onsubmit="return validateForm(event)">
                <!-- Form Header -->
                <div class="px-8 py-5 border-b border-slate-200 flex items-center justify-between bg-white shrink-0 z-10 shadow-sm">
                    <div>
                        <h2 class="text-xl font-black text-slate-900 tracking-tight" id="formTitle">Add New Product</h2>
                        <p class="text-xs text-slate-500 font-medium mt-0.5" id="formSubtitle">Fill all the details properly to list on website.</p>
                    </div>
                    <button type="button" onclick="closeSlideOver()" class="p-2 bg-slate-100 text-slate-500 hover:bg-rose-50 hover:text-rose-600 rounded-full transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Form Body -->
                <div class="flex-1 overflow-y-auto px-6 py-8 space-y-8 custom-scrollbar pb-32">
                    <input type="hidden" name="id" id="p_id">
                    
                    <!-- Section 1: Basic Info -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                            <span class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center font-black text-xs">1</span>
                            <h3 class="text-sm font-black text-slate-800 uppercase tracking-wide">Basic Information</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Product Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" id="p_name" required oninput="generateSlug(this.value)" placeholder="Example: Apple iPhone 15 Pro Max (256GB, Black Titanium)" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1 font-medium">Tip: Include Brand, Model, Storage and Color for better search.</p>
                            </div>
                            
                            <div class="md:col-span-2 hidden">
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Slug (URL) <span class="text-rose-500">*</span></label>
                                <input type="text" name="slug" id="p_slug" required readonly class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 outline-none">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Brand <span class="text-rose-500">*</span></label>
                                <select name="brand_id" id="p_brand" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all cursor-pointer">
                                    <option value="">-- Select Brand --</option>
                                    <?php $brands_list->data_seek(0); while($b=$brands_list->fetch_assoc()):?><option value="<?=$b['id']?>"><?=$b['name']?></option><?php endwhile;?>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Category <span class="text-rose-500">*</span></label>
                                <select name="category_id" id="p_category" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all cursor-pointer">
                                    <option value="">-- Select Category --</option>
                                    <?php $categories_list->data_seek(0); while($c=$categories_list->fetch_assoc()):?><option value="<?=$c['id']?>"><?=$c['name']?></option><?php endwhile;?>
                                </select>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Short Tagline (Brief Description) <span class="text-rose-500">*</span></label>
                                <input type="text" name="short_description" list="list-taglines" id="p_short_desc" required placeholder="A single catchy line. Example: The ultimate smartphone experience." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:border-indigo-500 outline-none transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Pricing -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 bg-emerald-100 text-emerald-700 rounded-lg flex items-center justify-center font-black text-xs">2</span>
                                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wide">Pricing</h3>
                            </div>
                            <!-- Live Discount Badge -->
                            <div id="live_discount_badge" class="hidden px-3 py-1 bg-emerald-500 text-white text-xs font-black rounded-lg shadow-sm">0% OFF</div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 relative">
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">MRP (Maximum Retail Price) <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3 font-bold text-slate-400">₹</span>
                                    <input type="number" step="1" name="regular_price" id="p_price_val" required placeholder="e.g. 15000" oninput="calcDiscount()" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-4 py-3 text-sm font-black focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all">
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 font-medium">Box pe likha hua original price.</p>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Offer Price (Sale Price)</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3 font-bold text-slate-400">₹</span>
                                    <input type="number" step="1" name="sale_price" id="p_sale_price_val" placeholder="e.g. 12000" oninput="calcDiscount()" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-4 py-3 text-sm font-black focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition-all">
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 font-medium">Grahak ko kitne me bechna hai? (Leave empty if no discount)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Media & Images -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 bg-amber-100 text-amber-700 rounded-lg flex items-center justify-center font-black text-xs">3</span>
                                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wide">Images Gallery</h3>
                            </div>
                            <button type="button" onclick="addImageBox()" class="text-[10px] font-bold text-amber-600 bg-amber-50 px-3 py-1.5 rounded-lg hover:bg-amber-100 transition-colors flex items-center gap-1">+ Add Photo Slot</button>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium -mt-2">First image selected as 'Primary' will be shown on the home page.</p>
                        <div id="imagesContainer" class="grid grid-cols-2 sm:grid-cols-4 gap-4"></div>
                    </div>

                    <!-- Section 4: Specifications & Variants -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                            <span class="w-7 h-7 bg-blue-100 text-blue-700 rounded-lg flex items-center justify-center font-black text-xs">4</span>
                            <h3 class="text-sm font-black text-slate-800 uppercase tracking-wide">Variants & Specs</h3>
                        </div>

                        <!-- Variants -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <label class="text-xs font-bold text-slate-700">Product Variants (Colors, Storage)</label>
                                <button type="button" onclick="addVariantRow()" class="text-[10px] font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-colors">+ Add Variant</button>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <div id="variantsContainer" class="space-y-3"></div>
                                <p id="var_empty_msg" class="text-xs text-slate-400 text-center py-2 italic">No variants added. Click button above to add (e.g. 128GB Storage, Red Color).</p>
                            </div>
                        </div>

                        <!-- Specs -->
                        <div class="space-y-3 pt-4 border-t border-slate-100">
                            <div class="flex justify-between items-center">
                                <label class="text-xs font-bold text-slate-700">Technical Specifications</label>
                                <button type="button" onclick="addSpecRow()" class="text-[10px] font-bold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg hover:bg-slate-200 transition-colors">+ Add Detail</button>
                            </div>
                            <div id="specs-container" class="space-y-2"></div>
                        </div>
                    </div>

                    <!-- Section 5: Experience Builder (Highlights & Features) -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                            <span class="w-7 h-7 bg-rose-100 text-rose-700 rounded-lg flex items-center justify-center font-black text-xs">5</span>
                            <h3 class="text-sm font-black text-slate-800 uppercase tracking-wide">Detailed Description & Features</h3>
                        </div>

                        <!-- Highlights (Chips) -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <label class="text-xs font-bold text-slate-700">Key Highlights (Tags)</label>
                                <button type="button" onclick="addHighlightRow()" class="text-[10px] font-bold text-rose-600 bg-rose-50 px-3 py-1.5 rounded-lg hover:bg-rose-100 transition-colors">+ Add Highlight</button>
                            </div>
                            <div id="highlights-container" class="flex flex-wrap gap-2 p-4 bg-slate-50 rounded-xl border border-slate-200 min-h-[60px]"></div>
                        </div>

                        <!-- Long Description Blocks -->
                        <div class="space-y-3 border-t border-slate-100 pt-4">
                            <div class="flex justify-between items-center">
                                <label class="text-xs font-bold text-slate-700">Paragraphs & Headings</label>
                                <div class="flex gap-2">
                                    <button type="button" onclick="addDescBlock('heading')" class="text-[10px] font-bold text-slate-700 bg-slate-100 px-3 py-1.5 rounded-lg hover:bg-slate-200">+ Heading</button>
                                    <button type="button" onclick="addDescBlock('paragraph')" class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg hover:bg-indigo-100">+ Paragraph</button>
                                </div>
                            </div>
                            <div id="desc-blocks-container" class="space-y-3"></div>
                        </div>

                        <!-- Feature Cards -->
                        <div class="space-y-3 border-t border-slate-100 pt-4">
                            <div class="flex justify-between items-center">
                                <label class="text-xs font-bold text-slate-700">Premium Feature Cards (Icon + Text)</label>
                                <button type="button" onclick="addFeatureRow()" class="text-[10px] font-bold text-slate-700 bg-white border border-slate-200 px-3 py-1.5 rounded-lg hover:bg-slate-50 shadow-sm">+ Add Card</button>
                            </div>
                            <div id="features-container" class="space-y-4"></div>
                        </div>
                    </div>

                    <!-- Section 6: Settings, Ratings & Badges -->
                    <div class="bg-slate-100 p-6 rounded-2xl border border-slate-200 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                            <span class="w-7 h-7 bg-slate-300 text-slate-700 rounded-lg flex items-center justify-center font-black text-xs">6</span>
                            <h3 class="text-sm font-black text-slate-800 uppercase tracking-wide">Visibility, Ratings & Badges</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Rating (Out of 5.0) <span class="text-rose-500">*</span></label>
                                <input type="number" step="0.1" min="0" max="5" name="rating" id="p_rating" required placeholder="e.g. 4.5" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Total Reviews Count <span class="text-rose-500">*</span></label>
                                <input type="number" step="1" min="0" name="reviews_count" id="p_reviews_count" required placeholder="e.g. 120" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Badge Text <span class="text-rose-500">*</span></label>
                                <input type="text" name="badge_text" id="p_badge_text" required placeholder="e.g. New Arrival / Bestseller" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Badge Color Code <span class="text-rose-500">*</span></label>
                                <input type="text" name="badge_color" id="p_badge_color" list="list-badge-colors" required placeholder="e.g. bg-rose-500" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold outline-none focus:border-indigo-500">
                            </div>
                            <div class="flex items-center gap-3 pt-2">
                                <input type="checkbox" name="is_featured" id="p_featured" class="w-5 h-5 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500 cursor-pointer">
                                <label for="p_featured" class="text-sm font-bold text-slate-800 cursor-pointer">Show on Homepage (Featured)</label>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-700 mb-1.5 block">Status <span class="text-rose-500">*</span></label>
                                <select name="status" id="p_status" required class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold outline-none focus:border-indigo-500 cursor-pointer text-emerald-600">
                                    <option value="active" class="text-emerald-600 font-bold">Active (Visible on Website)</option>
                                    <option value="inactive" class="text-slate-500 font-bold">Draft (Hidden)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Footer -->
                <div class="px-6 py-5 border-t border-slate-200 bg-white absolute bottom-0 left-0 right-0 z-20 flex gap-4 shadow-[0_-10px_30px_rgba(0,0,0,0.05)]">
                    <button type="button" onclick="closeSlideOver()" class="flex-1 bg-slate-100 text-slate-600 py-4 rounded-xl font-bold text-sm hover:bg-slate-200 transition-colors">Cancel</button>
                    <button type="submit" name="save_product" class="flex-[2] bg-indigo-600 text-white py-4 rounded-xl font-bold text-sm shadow-lg shadow-indigo-500/30 hover:bg-indigo-700 active:scale-95 transition-all flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    // --- PREMIUM TOAST NOTIFICATION ---
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icon = type === 'success' 
            ? `<div class="bg-emerald-100 text-emerald-500 p-1.5 rounded-full"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>`
            : `<div class="bg-rose-100 text-rose-500 p-1.5 rounded-full"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg></div>`;
            
        toast.innerHTML = `
            ${icon}
            <div class="flex-1">
                <p class="text-sm font-bold text-slate-800">${type === 'success' ? 'Success!' : 'Oops! Error'}</p>
                <p class="text-xs font-medium text-slate-500 mt-0.5">${message}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        `;
        
        container.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10); // animate in
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, 4000); // remove after 4s
    }

    // Show PHP Messages as Toasts
    <?php if($message): ?> showToast("<?= addslashes($message) ?>", "success"); <?php endif; ?>
    <?php if($error): ?> showToast("<?= addslashes($error) ?>", "error"); <?php endif; ?>

    // --- FORM LOGIC & VALIDATION ---
    function generateSlug(text) {
        document.getElementById('p_slug').value = text.toLowerCase().trim().replace(/[^\w\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
    }

    function calcDiscount() {
        const mrpInput = document.getElementById('p_price_val');
        const saleInput = document.getElementById('p_sale_price_val');
        const badge = document.getElementById('live_discount_badge');
        
        let mrp = parseFloat(mrpInput.value);
        let sale = parseFloat(saleInput.value);

        mrpInput.classList.remove('border-rose-500', 'ring-rose-500/20');
        saleInput.classList.remove('border-rose-500', 'ring-rose-500/20');

        if (!isNaN(mrp) && !isNaN(sale) && sale > 0) {
            if (sale >= mrp) {
                // Error visual
                saleInput.classList.add('border-rose-500', 'ring-rose-500/20');
                badge.classList.remove('hidden', 'bg-emerald-500');
                badge.classList.add('bg-rose-500');
                badge.innerText = "Error: Sale > MRP";
            } else {
                // Success visual
                let off = Math.round(((mrp - sale) / mrp) * 100);
                badge.classList.remove('hidden', 'bg-rose-500');
                badge.classList.add('bg-emerald-500');
                badge.innerText = off + "% OFF";
            }
        } else {
            badge.classList.add('hidden');
        }
    }

    function validateForm(e) {
        const mrp = parseFloat(document.getElementById('p_price_val').value);
        const sale = parseFloat(document.getElementById('p_sale_price_val').value);
        const brand = document.getElementById('p_brand').value;
        const cat = document.getElementById('p_category').value;

        if (!brand || !cat) {
            e.preventDefault();
            showToast("Brand or Category select karna zaroori hai.", "error");
            return false;
        }

        if (!isNaN(sale) && sale >= mrp) {
            e.preventDefault();
            showToast(`Offer price (₹${sale}) MRP (₹${mrp}) se kam hona chahiye!`, "error");
            document.getElementById('p_sale_price_val').focus();
            return false;
        }
        
        return true;
    }

    function confirmArchive(e, url) {
        e.preventDefault();
        if(confirm("Are you sure you want to archive this product? It will be hidden from the website.")) {
            window.location.href = url;
        }
    }

    // --- MODAL TOGGLES ---
    window.openSlideOver = function() {
        document.getElementById('productForm').reset();
        document.getElementById('p_id').value = '';
        document.getElementById('formTitle').innerText = 'Add New Product';
        document.getElementById('live_discount_badge').classList.add('hidden');
        
        ['highlights-container', 'desc-blocks-container', 'imagesContainer', 'specs-container', 'features-container', 'variantsContainer'].forEach(id => {
            const container = document.getElementById(id);
            if(container) container.innerHTML = '';
        });
        document.getElementById('var_empty_msg').style.display = 'block';
        
        const so = document.getElementById('slideOver');
        so.classList.remove('invisible');
        setTimeout(() => { 
            document.getElementById('slideOverContent').classList.remove('translate-x-full'); 
            document.getElementById('slideOverOverlay').classList.replace('opacity-0', 'opacity-100'); 
        }, 10);
        addImageBox('', true); // Auto add 1 primary slot
    };

    window.closeSlideOver = function() {
        document.getElementById('slideOverContent').classList.add('translate-x-full'); 
        document.getElementById('slideOverOverlay').classList.replace('opacity-100', 'opacity-0');
        setTimeout(() => document.getElementById('slideOver').classList.add('invisible'), 500);
    };

    // --- DYNAMIC BUILDERS ---
    function addHighlightRow(v = '') {
        const d = document.createElement('div'); 
        d.className = "flex items-center gap-1 bg-white pl-3 pr-1 py-1 rounded-full border border-slate-200 shadow-sm transition-all focus-within:border-indigo-400";
        d.innerHTML = `
            <div class="w-1.5 h-1.5 rounded-full bg-indigo-500"></div>
            <input type="text" name="highlights[]" value="${v}" list="list-highlights" placeholder="e.g. 5000mAh" required class="text-xs font-bold text-slate-700 outline-none border-none p-1 w-24 bg-transparent">
            <button type="button" onclick="this.parentElement.remove()" class="w-6 h-6 rounded-full bg-slate-100 text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-colors flex items-center justify-center">✕</button>`;
        document.getElementById('highlights-container').appendChild(d);
    }

    function addDescBlock(t = 'paragraph', c = '') {
        const d = document.createElement('div'); 
        d.className = "relative p-4 bg-white rounded-xl border border-slate-200 hover:border-indigo-300 transition-all shadow-sm group";
        d.innerHTML = `
            <input type="hidden" name="desc_type[]" value="${t}">
            <div class="flex justify-between items-center mb-2">
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded bg-${t==='heading'?'slate-700':'indigo-400'}"></span> ${t}
                </span>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-rose-400 hover:text-rose-600 bg-rose-50 w-6 h-6 rounded-md flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">✕</button>
            </div>
            ${t==='heading' 
                ? `<input type="text" name="desc_content[]" value="${c.replace(/"/g, '&quot;')}" required placeholder="Enter bold heading here..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 font-bold text-sm focus:border-indigo-500 outline-none">` 
                : `<textarea name="desc_content[]" rows="3" required placeholder="Write description details..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm font-medium focus:border-indigo-500 outline-none resize-none">${c}</textarea>`}
        `;
        document.getElementById('desc-blocks-container').appendChild(d);
    }

    function addFeatureRow(t = '', d = '', i = '') {
        const idx = 'feat_' + Math.random().toString(36).substr(2, 9);
        const div = document.createElement('div'); 
        div.className = "p-4 bg-slate-50 rounded-xl border border-slate-200 relative group transition-all hover:border-indigo-300";
        let featDisp = 'https://placehold.co/150x150?text=Icon';
        if(i) featDisp = (i.startsWith('http') || i.startsWith('data:')) ? i : (i.includes('/') ? '../uploads/' + i : '../uploads/products/' + i);
        div.innerHTML = `
            <button type="button" onclick="this.parentElement.remove()" class="absolute -top-2 -right-2 w-6 h-6 bg-rose-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all shadow-md text-xs z-10">✕</button>
            <div class="flex flex-col sm:flex-row gap-4 items-start relative z-0">
                <div class="w-16 h-16 bg-white rounded-lg overflow-hidden border border-slate-200 shrink-0 cursor-pointer hover:opacity-80 transition-opacity" onclick="MediaSelector.open('val_${idx}', 'prev_${idx}', 'products')" title="Click to change image">
                    <img id="prev_${idx}" src="${featDisp}" class="w-full h-full object-cover">
                    <input type="hidden" name="feat_image[]" id="val_${idx}" value="${i}">
                </div>
                <div class="flex-1 w-full space-y-2">
                    <input type="text" name="feat_title[]" value="${t.replace(/"/g, '&quot;')}" required placeholder="Feature Title (e.g. 4K Camera)" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 font-bold text-xs focus:border-indigo-500 outline-none transition-all">
                    <textarea name="feat_desc[]" rows="2" required placeholder="Short description..." class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-medium focus:border-indigo-500 outline-none resize-none">${d}</textarea>
                </div>
            </div>`;
        document.getElementById('features-container').appendChild(div);
    }

    function addImageBox(v = '', isP = false) {
        // Uniquely identify each image box to avoid media selector collision
        const idx = 'img_' + Math.random().toString(36).substr(2, 9);
        const d = document.createElement('div'); 
        d.className = "p-2 bg-slate-50 border border-slate-200 rounded-xl relative group transition-all hover:border-indigo-300";
        let disp = v ? (v.startsWith('http') ? v : '../uploads/' + v) : 'https://placehold.co/300x300?text=+';
        
        d.innerHTML = `
            <div class="flex justify-between items-center mb-2 px-1 relative z-10">
                <label class="flex items-center gap-1 cursor-pointer">
                    <input type="radio" name="primary_image" value="${idx}" ${isP ? 'checked' : ''} class="w-3 h-3 text-indigo-600 focus:ring-indigo-500 border-slate-300 cursor-pointer">
                    <span class="text-[9px] font-bold uppercase text-slate-500 cursor-pointer">Main</span>
                </label>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-slate-300 hover:text-rose-500 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
            </div>
            <div class="aspect-square w-full rounded-lg overflow-hidden bg-white border border-slate-100 flex items-center justify-center p-1 cursor-pointer hover:bg-slate-50 transition-colors relative z-0" onclick="MediaSelector.open('g_val_${idx}', 'g_prev_${idx}', 'products')">
                <img id="g_prev_${idx}" src="${disp}" class="w-full h-full object-contain">
            </div>
            <input type="hidden" name="image_index[]" value="${idx}">
            <input type="hidden" name="image_url_assigned[]" id="g_val_${idx}" value="${v}">
        `;
        document.getElementById('imagesContainer').appendChild(d);
    }

    function addVariantRow(t = 'storage', n = '', v = '', a = 0) {
        document.getElementById('var_empty_msg').style.display = 'none';
        const idx = 'var_' + Math.random().toString(36).substr(2, 5);
        const d = document.createElement('div'); 
        d.className = "flex flex-wrap md:flex-nowrap gap-2 items-center bg-white p-2.5 rounded-lg border border-slate-200 transition-all hover:border-indigo-300 shadow-sm";
        d.innerHTML = `
            <select name="variant_type[]" onchange="toggleVariantUI('${idx}', this.value)" required class="w-full md:w-24 bg-slate-50 border border-slate-200 rounded-md px-2 py-2 text-[10px] font-bold uppercase outline-none focus:border-indigo-500 cursor-pointer">
                <option value="storage" ${t=='storage'?'selected':''}>Storage</option>
                <option value="color" ${t=='color'?'selected':''}>Color</option>
                <option value="ram" ${t=='ram'?'selected':''}>RAM</option>
            </select>
            <input type="text" name="variant_name[]" list="list-variants" value="${n.replace(/"/g, '&quot;')}" required placeholder="Name (e.g. 128GB)" class="w-full md:flex-1 bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-xs font-semibold focus:border-indigo-500 outline-none">
            <div class="w-full md:w-32 relative flex items-center gap-1">
                <input type="text" name="variant_value[]" id="vv_${idx}" value="${v.replace(/"/g, '&quot;')}" required placeholder="Value" class="w-full bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-xs font-semibold focus:border-indigo-500 outline-none">
                <input type="color" id="cp_${idx}" value="${(t=='color'&&v.startsWith('#'))?v:'#000000'}" oninput="document.getElementById('vv_${idx}').value = this.value" class="w-6 h-6 rounded border-none bg-transparent cursor-pointer shrink-0 ${t==='color'?'':'hidden'}">
            </div>
            <div class="w-full md:w-24 relative">
                <span class="absolute left-2 top-2 text-[10px] font-bold text-slate-400">₹</span>
                <input type="number" step="1" name="variant_adj[]" value="${a}" required placeholder="Extra (+/-)" class="w-full bg-slate-50 border border-slate-200 rounded-md pl-5 pr-2 py-2 text-xs font-semibold outline-none focus:border-emerald-500">
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="w-full md:w-auto p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-md transition-colors"><svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>`;
        document.getElementById('variantsContainer').appendChild(d);
    }

    function toggleVariantUI(id, val) {
        const picker = document.getElementById('cp_' + id);
        if(val === 'color') picker.classList.remove('hidden'); else picker.classList.add('hidden');
    }

    function addSpecRow(g = 'General', k = '', v = '') {
        const d = document.createElement('div'); 
        d.className = "flex flex-wrap md:flex-nowrap gap-2 items-center bg-white p-2 rounded-lg border border-slate-200 shadow-sm hover:border-slate-300 transition-colors";
        d.innerHTML = `
            <input type="text" name="spec_group[]" list="list-spec-groups" value="${g.replace(/"/g, '&quot;')}" required placeholder="Group (e.g. Display)" class="w-full md:w-32 bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-[10px] font-bold outline-none focus:border-slate-400">
            <input type="text" name="spec_key[]" list="list-spec-keys" value="${k.replace(/"/g, '&quot;')}" required placeholder="Name (e.g. Resolution)" class="w-full md:w-1/3 bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-xs font-semibold outline-none focus:border-slate-400">
            <input type="text" name="spec_value[]" value="${v.replace(/"/g, '&quot;')}" required placeholder="Value (e.g. 1080p)" class="w-full md:flex-1 bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-xs font-semibold outline-none focus:border-slate-400">
            <button type="button" onclick="this.parentElement.remove()" class="w-full md:w-auto p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-md transition-colors"><svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>`;
        document.getElementById('specs-container').appendChild(d);
    }

    // --- EDIT PRODUCT DATA POPULATION ---
    window.editProduct = function(d) {
        openSlideOver(); 
        document.getElementById('formTitle').innerText = 'Edit Product Details';
        document.getElementById('formSubtitle').innerText = 'Updating: ' + d.name;
        
        document.getElementById('p_id').value = d.id; 
        document.getElementById('p_name').value = d.name; 
        document.getElementById('p_slug').value = d.slug; 
        document.getElementById('p_category').value = d.category_id; 
        document.getElementById('p_brand').value = d.brand_id; 
        document.getElementById('p_price_val').value = parseFloat(d.regular_price) || ''; 
        document.getElementById('p_sale_price_val').value = (parseFloat(d.sale_price) > 0) ? parseFloat(d.sale_price) : ''; 
        document.getElementById('p_short_desc').value = d.short_description || '';
        document.getElementById('p_status').value = d.status; 
        document.getElementById('p_featured').checked = (d.is_featured == 1);
        document.getElementById('p_badge_text').value = d.badge_text || '';
        document.getElementById('p_badge_color').value = d.badge_color || '';
        
        // Populate Rating & Reviews Count
        document.getElementById('p_rating').value = parseFloat(d.rating) || '';
        document.getElementById('p_reviews_count').value = parseInt(d.reviews_count) || '';

        calcDiscount(); // live update badge

        try {
            // Arrays & JSONs
            if(d.highlights && d.highlights !== 'null') JSON.parse(d.highlights).forEach(h => addHighlightRow(h));
            if(d.long_description && d.long_description !== 'null') JSON.parse(d.long_description).forEach(b => addDescBlock(b.type, b.content));
            if(d.features && d.features !== 'null') JSON.parse(d.features).forEach(f => addFeatureRow(f.title, f.description, f.image));
            
            // Relational Tables
            if(d.specs && d.specs.length > 0) d.specs.forEach(s => addSpecRow(s.group_name, s.spec_key, s.spec_value));
            if(d.variants && d.variants.length > 0) d.variants.forEach(v => addVariantRow(v.variant_type, v.variant_name, v.variant_value, v.price_adjustment));
            
            // Images
            document.getElementById('imagesContainer').innerHTML = '';
            if(d.images && d.images.length > 0) {
                d.images.forEach(img => addImageBox(img.image_url, img.is_primary == 1));
            } else {
                addImageBox('', true);
            }
        } catch(e) { 
            console.error("Data Parse Error", e); 
            showToast("Kuch purana data load karne me issue aaya hai.", "error");
        }
    };
</script>

<?php include '../includes/footer.php'; ?>