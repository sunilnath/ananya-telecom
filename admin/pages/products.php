<?php // File Path: pages/products.php ?>
<?php
$pageTitle = "Manage Products | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- FILTER & SEARCH LOGIC ---
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$cat_filter = isset($_GET['cat_id']) && $_GET['cat_id'] !== '' ? intval($_GET['cat_id']) : null;
$brand_filter = isset($_GET['brand_id']) && $_GET['brand_id'] !== '' ? intval($_GET['brand_id']) : null;

$where_clauses = [];
if (!empty($search)) {
    $where_clauses[] = "(p.name LIKE '%$search%' OR p.slug LIKE '%$search%' OR p.short_description LIKE '%$search%')";
}
if ($cat_filter !== null) {
    $where_clauses[] = "p.category_id = $cat_filter";
}
if ($brand_filter !== null) {
    $where_clauses[] = "p.brand_id = $brand_filter";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

// --- CRUD LOGIC START ---

$message = "";
$error = "";

// Directory for local uploads
$upload_dir = '../../uploads/products/';
$display_path = '../uploads/products/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 1. Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete physical files from product_images table
    $img_stmt = $conn->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
    $img_stmt->bind_param("i", $id);
    $img_stmt->execute();
    $img_res = $img_stmt->get_result();
    while($img = $img_res->fetch_assoc()) {
        if (!filter_var($img['image_url'], FILTER_VALIDATE_URL)) {
            if (file_exists($upload_dir . $img['image_url'])) {
                unlink($upload_dir . $img['image_url']);
            }
        }
    }

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Product deleted successfully!";
    } else {
        $error = "Error deleting product.";
    }
}

// 2. Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $category_id = intval($_POST['category_id']);
    $brand_id = intval($_POST['brand_id']);
    $short_description = mysqli_real_escape_string($conn, $_POST['short_description']);
    $long_description = mysqli_real_escape_string($conn, $_POST['long_description']);
    $regular_price = floatval($_POST['regular_price']);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : NULL;
    $badge_text = mysqli_real_escape_string($conn, $_POST['badge_text']);
    $badge_color = mysqli_real_escape_string($conn, $_POST['badge_color']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = $_POST['status'];
    
    // 1. Backend Validation for Pricing
    if ($sale_price !== NULL && $sale_price > $regular_price) {
        $error = "Error: Sale price cannot be greater than regular price.";
    }

    if (empty($error)) {
        $check_sql = ($id > 0) ? "SELECT id FROM products WHERE slug = ? AND id != ?" : "SELECT id FROM products WHERE slug = ?";
        $check_stmt = $conn->prepare($check_sql);
        if ($id > 0) { $check_stmt->bind_param("si", $slug, $id); } else { $check_stmt->bind_param("s", $slug); }
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows > 0) {
            $error = "Error: Slug '/$slug' already exists.";
        } else {
            $conn->begin_transaction();
            try {
                if ($id > 0) {
                    $sql = "UPDATE products SET category_id=?, brand_id=?, name=?, slug=?, short_description=?, long_description=?, regular_price=?, sale_price=?, badge_text=?, badge_color=?, is_featured=?, status=? WHERE id=?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("iissssddssisi", $category_id, $brand_id, $name, $slug, $short_description, $long_description, $regular_price, $sale_price, $badge_text, $badge_color, $is_featured, $status, $id);
                    $product_id = $id;
                } else {
                    $sql = "INSERT INTO products (category_id, brand_id, name, slug, short_description, long_description, regular_price, sale_price, badge_text, badge_color, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("iissssddssis", $category_id, $brand_id, $name, $slug, $short_description, $long_description, $regular_price, $sale_price, $badge_text, $badge_color, $is_featured, $status);
                }

                if ($stmt->execute()) {
                    if ($id == 0) $product_id = $conn->insert_id;

                    // MULTIPLE IMAGES HANDLING
                    $existing_images = $_POST['existing_image'] ?? [];
                    $new_base64_images = $_POST['new_image_base64'] ?? [];
                    $new_url_images = $_POST['new_image_url'] ?? [];
                    $image_indices = $_POST['image_index'] ?? [];
                    $primary_index = $_POST['primary_image'] ?? -1;

                    // Fetch current images to track which ones get deleted
                    $current_imgs_stmt = $conn->query("SELECT id, image_url FROM product_images WHERE product_id = $product_id");
                    $current_imgs = [];
                    while($r = $current_imgs_stmt->fetch_assoc()) {
                        $current_imgs[$r['id']] = $r['image_url'];
                    }

                    // Clear existing images in DB
                    $conn->query("DELETE FROM product_images WHERE product_id = $product_id");

                    $sort_order = 1;
                    for ($i = 0; $i < count($image_indices); $i++) {
                        $orig_index = $image_indices[$i];
                        $is_primary = ($primary_index == $orig_index) ? 1 : 0;
                        $final_url = "";

                        // Prioritize: 1. Existing, 2. Base64 Upload, 3. New URL
                        if (!empty($existing_images[$i])) {
                            $final_url = mysqli_real_escape_string($conn, $existing_images[$i]);
                            $key = array_search($final_url, $current_imgs);
                            if ($key !== false) unset($current_imgs[$key]); // Keep this file, remove from deletion queue
                        } elseif (!empty($new_base64_images[$i])) {
                            $base64_string = $new_base64_images[$i];
                            $data = explode(',', $base64_string);
                            if (isset($data[1])) {
                                $image_data = base64_decode($data[1]);
                                $filename = $slug . '-' . time() . '-' . $i . '.webp';
                                if (file_put_contents($upload_dir . $filename, $image_data)) {
                                    $final_url = $filename;
                                }
                            }
                        } elseif (!empty($new_url_images[$i])) {
                            $final_url = mysqli_real_escape_string($conn, $new_url_images[$i]);
                        }

                        if (!empty($final_url)) {
                            $conn->query("INSERT INTO product_images (product_id, image_url, is_primary, sort_order) VALUES ($product_id, '$final_url', $is_primary, $sort_order)");
                            $sort_order++;
                        }
                    }

                    // Ensure at least one primary image exists if images exist
                    $check_prim = $conn->query("SELECT id FROM product_images WHERE product_id = $product_id AND is_primary = 1");
                    if($check_prim->num_rows == 0) {
                        $conn->query("UPDATE product_images SET is_primary = 1 WHERE product_id = $product_id ORDER BY sort_order LIMIT 1");
                    }

                    // Update Specifications
                    $conn->query("DELETE FROM product_specifications WHERE product_id = $product_id");
                    if (isset($_POST['spec_key']) && is_array($_POST['spec_key'])) {
                        $spec_stmt = $conn->prepare("INSERT INTO product_specifications (product_id, spec_key, spec_value, sort_order) VALUES (?, ?, ?, ?)");
                        foreach ($_POST['spec_key'] as $index => $key) {
                            if (!empty($key)) {
                                $val = $_POST['spec_value'][$index];
                                $sort = $index + 1;
                                $spec_stmt->bind_param("issi", $product_id, $key, $val, $sort);
                                $spec_stmt->execute();
                            }
                        }
                    }

                    // Update Variants
                    $conn->query("DELETE FROM product_variants WHERE product_id = $product_id");
                    if (isset($_POST['variant_name']) && is_array($_POST['variant_name'])) {
                        $var_stmt = $conn->prepare("INSERT INTO product_variants (product_id, variant_type, variant_name, variant_value, price_adjustment) VALUES (?, ?, ?, ?, ?)");
                        foreach ($_POST['variant_name'] as $index => $vname) {
                            if (!empty($vname)) {
                                $type = $_POST['variant_type'][$index];
                                $vval = $_POST['variant_value'][$index];
                                $adj  = floatval($_POST['variant_adj'][$index]);
                                $var_stmt->bind_param("isssd", $product_id, $type, $vname, $vval, $adj);
                                $var_stmt->execute();
                            }
                        }
                    }
                    
                    $conn->commit();
                    $message = "Product saved successfully!";

                    // Cleanup physical files that were removed from the product
                    foreach ($current_imgs as $removed_img) {
                        if (!filter_var($removed_img, FILTER_VALIDATE_URL) && file_exists($upload_dir . $removed_img)) {
                            unlink($upload_dir . $removed_img);
                        }
                    }
                }
            } catch (Exception $e) { $conn->rollback(); $error = "System Error: " . $e->getMessage(); }
        }
    }
}

$categories_list = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$brands_list = $conn->query("SELECT id, name FROM brands ORDER BY name ASC");

$products = $conn->query("
    SELECT p.*, c.name as category_name, b.name as brand_name,
    (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC, sort_order ASC LIMIT 1) as main_image
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN brands b ON p.brand_id = b.id 
    $where_sql
    ORDER BY p.id DESC
");
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <header class="sticky top-0 z-40 header-glass border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Inventory</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Products</p>
            </div>
        </div>
        <button onclick="openSlideOver()" class="bg-blue-600 text-white p-2.5 sm:px-5 sm:py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            <span class="hidden sm:block">Add Product</span>
        </button>
    </header>

    <div class="p-4 sm:p-10 space-y-6">
        
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-rose-50 border border-rose-100 text-rose-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-sm"><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <!-- Search & Filter Bar -->
        <div class="bg-white p-4 sm:p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Search -->
                <div class="md:col-span-1">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Search Products</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Name or description..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-10 pr-4 py-3 text-xs font-bold focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                    </div>
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Category</label>
                    <select name="cat_id" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-xs font-bold focus:bg-white outline-none cursor-pointer">
                        <option value="">All Categories</option>
                        <?php $categories_list->data_seek(0); while($c = $categories_list->fetch_assoc()): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo $cat_filter == $c['id'] ? 'selected' : ''; ?>><?php echo $c['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Brand Filter -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Brand</label>
                    <select name="brand_id" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-xs font-bold focus:bg-white outline-none cursor-pointer">
                        <option value="">All Brands</option>
                        <?php $brands_list->data_seek(0); while($b = $brands_list->fetch_assoc()): ?>
                            <option value="<?php echo $b['id']; ?>" <?php echo $brand_filter == $b['id'] ? 'selected' : ''; ?>><?php echo $b['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg shadow-slate-900/10">Filter</button>
                    <a href="products" class="bg-slate-100 text-slate-500 p-3 rounded-2xl hover:bg-slate-200 transition-all" title="Reset Filters">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-6 sm:px-8 py-5">Product Info</th>
                            <th class="px-6 sm:px-8 py-5 hidden md:table-cell">Brand/Category</th>
                            <th class="px-6 sm:px-8 py-5">Price</th>
                            <th class="px-6 sm:px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($products->num_rows > 0): ?>
                            <?php while($row = $products->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition-all group">
                                <td class="px-6 sm:px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-100 bg-slate-50 flex-shrink-0">
                                            <?php 
                                                $img = $row['main_image'];
                                                $final_img = (strpos($img, 'http') === 0) ? $img : (empty($img) ? 'https://placehold.co/100x100?text=No+Image' : $display_path . $img);
                                            ?>
                                            <img src="<?php echo $final_img; ?>" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 leading-tight text-sm"><?php echo $row['name']; ?></p>
                                            <div class="flex gap-2 mt-1">
                                                <?php if($row['badge_text']): ?>
                                                    <span class="<?php echo $row['badge_color']; ?> text-white text-[8px] px-1.5 py-0.5 rounded font-black uppercase"><?php echo $row['badge_text']; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-xs font-bold text-slate-700 hidden md:table-cell">
                                    <?php echo $row['brand_name']; ?> <span class="text-slate-300 mx-1">/</span> <?php echo $row['category_name']; ?>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-xs">
                                    <p class="font-black text-slate-900"><?php echo formatINR($row['regular_price']); ?></p>
                                    <?php if($row['sale_price']): ?>
                                        <p class="text-emerald-500 font-bold mt-1"><?php echo formatINR($row['sale_price']); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 sm:px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-1 sm:gap-2">
                                        <?php 
                                            $pid = $row['id'];
                                            // Fetch all sub-details for the edit JSON
                                            $s_query = $conn->query("SELECT spec_key, spec_value FROM product_specifications WHERE product_id = $pid ORDER BY sort_order");
                                            $v_query = $conn->query("SELECT variant_type, variant_name, variant_value, price_adjustment FROM product_variants WHERE product_id = $pid");
                                            $i_query = $conn->query("SELECT image_url, is_primary FROM product_images WHERE product_id = $pid ORDER BY sort_order");
                                            
                                            $row['specs'] = $s_query->fetch_all(MYSQLI_ASSOC);
                                            $row['variants'] = $v_query->fetch_all(MYSQLI_ASSOC);
                                            $row['images'] = $i_query->fetch_all(MYSQLI_ASSOC);
                                        ?>
                                        <button onclick='editProduct(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-200">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No products found matching your filters</p>
                                        <a href="products" class="text-blue-600 text-[10px] font-black uppercase tracking-widest hover:underline">Reset All Filters</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Slide-over Form -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div id="slideOverBg" onclick="closeSlideOver()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-500 opacity-0"></div>
            <div class="fixed inset-y-0 right-0 flex max-w-full lg:pl-10">
                <div id="slideOverContent" class="w-screen max-w-2xl translate-x-full transition-transform duration-500">
                    <form method="POST" id="productForm" class="flex h-full flex-col bg-white shadow-2xl" onsubmit="return validateForm()">
                        <div class="flex-1 overflow-y-auto px-4 sm:px-8 py-8 custom-scrollbar">
                            <div class="flex items-start justify-between mb-8">
                                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="formTitle">Add New Product</h2>
                                <button type="button" onclick="closeSlideOver()" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <input type="hidden" name="id" id="p_id">
                            
                            <div class="space-y-8">
                                <!-- Basic Info -->
                                <section>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-4">1. Basic Information</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Product Name</label>
                                            <input type="text" name="name" id="p_name" required onkeyup="generateSlug(this.value)" placeholder="e.g. Apple iPhone 16 Pro Max" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">URL Slug</label>
                                            <input type="text" name="slug" id="p_slug" required placeholder="auto-generated-slug" class="w-full bg-slate-100 border-none rounded-2xl px-4 py-3 text-sm font-bold text-blue-600 outline-none" readonly>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <select name="category_id" id="p_category" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none">
                                            <option value="">Category</option>
                                            <?php $categories_list->data_seek(0); while($c = $categories_list->fetch_assoc()): ?>
                                                <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                        <select name="brand_id" id="p_brand" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none">
                                            <option value="">Brand</option>
                                            <?php $brands_list->data_seek(0); while($b = $brands_list->fetch_assoc()): ?>
                                                <option value="<?php echo $b['id']; ?>"><?php echo $b['name']; ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </section>

                                <!-- Pricing -->
                                <section>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-4">2. Pricing & Marketing</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                        <input type="number" step="0.01" name="regular_price" id="p_price" required placeholder="Regular Price (e.g. 119900)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none">
                                        <input type="number" step="0.01" name="sale_price" id="p_sale_price" placeholder="Sale Price (e.g. 109900)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none">
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <input type="text" name="badge_text" id="p_badge" placeholder="Badge Text (e.g. New Launch)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none">
                                        <div class="relative">
                                            <select name="badge_color" id="p_badge_color" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none">
                                                <option value="">No Color (Default)</option>
                                                <option value="bg-slate-500">Gray</option>
                                                <option value="bg-red-500">Red</option>
                                                <option value="bg-orange-500">Orange</option>
                                                <option value="bg-amber-500">Amber</option>
                                                <option value="bg-yellow-500">Yellow</option>
                                                <option value="bg-lime-500">Lime</option>
                                                <option value="bg-green-500">Green</option>
                                                <option value="bg-emerald-500">Emerald</option>
                                                <option value="bg-teal-500">Teal</option>
                                                <option value="bg-cyan-500">Cyan</option>
                                                <option value="bg-blue-500">Blue</option>
                                                <option value="bg-indigo-500">Indigo</option>
                                                <option value="bg-violet-500">Violet</option>
                                                <option value="bg-purple-500">Purple</option>
                                                <option value="bg-pink-500">Pink</option>
                                                <option value="bg-rose-500">Rose</option>
                                            </select>
                                            <p class="text-[8px] text-slate-400 font-bold mt-1 uppercase tracking-tighter">Select a badge color</p>
                                        </div>
                                    </div>
                                </section>

                                <!-- Advanced Details -->
                                <section>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-4">3. Advanced Features</p>
                                    <div class="mb-6">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Specifications</label>
                                            <button type="button" onclick="addSpecRow()" class="text-[10px] font-black text-blue-600 uppercase hover:underline">+ Add Row</button>
                                        </div>
                                        <div id="specsContainer" class="space-y-3"></div>
                                    </div>
                                    <div class="mb-6">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Variants</label>
                                            <button type="button" onclick="addVariantRow()" class="text-[10px] font-black text-purple-600 uppercase hover:underline">+ Add Variant</button>
                                        </div>
                                        <div id="variantsContainer" class="space-y-3"></div>
                                    </div>
                                </section>

                                <!-- Media & Descriptions -->
                                <section>
                                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-4">4. Media & Descriptions</p>
                                    <textarea name="short_description" id="p_short_desc" rows="2" placeholder="Enter a short, catchy one-liner..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none mb-4"></textarea>
                                    <textarea name="long_description" id="p_long_desc" rows="6" placeholder="Detailed marketing content (HTML supported)..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white transition-all outline-none font-mono text-xs mb-4"></textarea>
                                    
                                    <!-- Multiple Images Section -->
                                    <div class="mb-4 bg-slate-50/50 p-5 rounded-3xl border border-dashed border-slate-200">
                                        <div class="flex items-center justify-between mb-4">
                                            <div>
                                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Product Images</label>
                                                <p class="text-[9px] text-slate-400 font-semibold ml-1">Select the radio button to set the Primary Image.</p>
                                            </div>
                                            <button type="button" onclick="addImageBox()" class="bg-white border border-slate-200 text-blue-600 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase hover:bg-slate-50 transition-all shadow-sm">+ Add Image</button>
                                        </div>
                                        <div id="imagesContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                            <!-- Dynamic Image Blocks will go here -->
                                        </div>
                                    </div>

                                </section>

                                <div class="flex flex-col sm:flex-row items-center gap-6 p-4 bg-slate-50 rounded-2xl">
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" name="is_featured" id="p_featured" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500/20 transition-all">
                                        <span class="text-xs font-black text-slate-600 uppercase tracking-widest">Featured</span>
                                    </label>
                                    <div class="flex-1 w-full text-right">
                                        <select name="status" id="p_status" class="w-full sm:w-auto bg-white border-none rounded-xl px-4 py-2 text-xs font-bold shadow-sm outline-none cursor-pointer">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 p-6 bg-slate-50/50">
                            <button type="submit" name="save_product" class="w-full bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition-all">Save Catalog Entry</button>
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
    const specsContainer = document.getElementById('specsContainer');
    const variantsContainer = document.getElementById('variantsContainer');
    const imagesContainer = document.getElementById('imagesContainer');
    let imageIndexCounter = 0;

    function addImageBox(imgVal = '', type = 'empty', isPrimary = false) {
        const div = document.createElement('div');
        const currentIndex = imageIndexCounter++;
        div.className = "flex flex-col gap-3 p-3 bg-white border border-slate-200 rounded-2xl relative shadow-sm image-box-item";

        let displayPath = 'https://placehold.co/200x200?text=Upload';
        let existingVal = '';
        let urlVal = '';

        if (type === 'existing') {
            existingVal = imgVal;
            displayPath = imgVal.startsWith('http') ? imgVal : '../uploads/products/' + imgVal;
        } else if (type === 'url') {
            urlVal = imgVal;
            displayPath = imgVal;
        }

        // The first image added will be marked as primary by default if no other is checked
        let shouldCheck = isPrimary || (imagesContainer.children.length === 0);

        div.innerHTML = `
            <div class="flex items-center justify-between mb-1">
                <label class="flex items-center gap-2 cursor-pointer bg-slate-50 px-2 py-1 rounded-lg border border-slate-100">
                    <input type="radio" name="primary_image" value="${currentIndex}" ${shouldCheck ? 'checked' : ''} class="w-3.5 h-3.5 text-blue-600 border-slate-300 focus:ring-blue-500 cursor-pointer">
                    <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest mt-0.5">Primary</span>
                </label>
                <button type="button" onclick="this.closest('.image-box-item').remove()" class="text-red-400 hover:text-red-600 p-1 bg-red-50 hover:bg-red-100 rounded-lg transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
            <div class="flex flex-col items-center gap-2">
                <img src="${displayPath}" class="w-full h-24 object-cover rounded-xl bg-slate-50 border border-slate-100 preview-img">
                <p class="upload-status text-[8px] font-bold ${type === 'existing' ? 'text-emerald-500' : 'text-slate-400'} uppercase tracking-wider text-center h-3 w-full truncate">
                    ${type === 'existing' ? 'Saved' : 'Awaiting'}
                </p>
                <input type="file" accept="image/*" class="hidden" onchange="handleImageUpload(this, ${currentIndex})">
                <button type="button" onclick="this.previousElementSibling.click()" class="w-full bg-slate-100 text-slate-600 py-1.5 rounded-xl text-[10px] font-black uppercase hover:bg-slate-200 transition-all border border-slate-200">Select File</button>
            </div>
            <div class="mt-1">
                <input type="hidden" name="existing_image[]" value="${existingVal}">
                <input type="hidden" name="new_image_base64[]" id="base64_${currentIndex}">
                <input type="hidden" name="image_index[]" value="${currentIndex}">
                <input type="url" name="new_image_url[]" value="${urlVal}" placeholder="Or paste URL here..." oninput="updateBoxPreview(this, ${currentIndex})" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-1.5 text-[9px] font-bold outline-none focus:bg-white focus:border-blue-500">
            </div>
        `;
        imagesContainer.appendChild(div);
    }

    async function handleImageUpload(input, index) {
        const box = input.closest('.image-box-item');
        const statusEl = box.querySelector('.upload-status');
        const previewEl = box.querySelector('.preview-img');
        const base64Input = document.getElementById('base64_' + index);
        const urlInput = box.querySelector('input[type="url"]');
        const existingInput = box.querySelector('input[name="existing_image[]"]');

        const file = input.files[0];
        if (!file) return;

        statusEl.innerText = 'Compressing...';
        statusEl.className = "upload-status text-[8px] font-bold text-blue-500 uppercase tracking-wider text-center h-3 w-full truncate";
        
        const options = { maxSizeMB: 0.3, maxWidthOrHeight: 1000, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                base64Input.value = reader.result;
                previewEl.src = reader.result;
                urlInput.value = ''; 
                existingInput.value = ''; 
                statusEl.innerText = 'WebP Ready';
                statusEl.className = "upload-status text-[8px] font-bold text-emerald-500 uppercase tracking-wider text-center h-3 w-full truncate";
            };
        } catch (error) { 
            statusEl.innerText = 'Error'; 
            statusEl.className = "upload-status text-[8px] font-bold text-red-500 uppercase tracking-wider text-center h-3 w-full truncate";
        }
    }

    function updateBoxPreview(input, index) {
        const box = input.closest('.image-box-item');
        const previewEl = box.querySelector('.preview-img');
        const base64Input = document.getElementById('base64_' + index);
        const existingInput = box.querySelector('input[name="existing_image[]"]');
        const statusEl = box.querySelector('.upload-status');

        if(input.value) {
            previewEl.src = input.value;
            base64Input.value = ''; 
            existingInput.value = ''; 
            statusEl.innerText = 'Using URL';
            statusEl.className = "upload-status text-[8px] font-bold text-purple-500 uppercase tracking-wider text-center h-3 w-full truncate";
        } else {
            previewEl.src = 'https://placehold.co/200x200?text=Upload';
            statusEl.innerText = 'Empty';
            statusEl.className = "upload-status text-[8px] font-bold text-slate-400 uppercase tracking-wider text-center h-3 w-full truncate";
        }
    }

    function addSpecRow(key = '', value = '') {
        const div = document.createElement('div');
        div.className = "flex flex-col sm:flex-row gap-2 group p-3 sm:p-0 bg-white sm:bg-transparent rounded-xl border sm:border-none border-slate-100";
        div.innerHTML = `
            <input type="text" name="spec_key[]" value="${key}" placeholder="Key (e.g. RAM)" class="flex-1 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold outline-none focus:bg-white">
            <input type="text" name="spec_value[]" value="${value}" placeholder="Value (e.g. 8GB)" class="flex-1 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold outline-none focus:bg-white">
            <button type="button" onclick="this.parentElement.remove()" class="sm:opacity-0 group-hover:opacity-100 p-2 text-red-400 self-end sm:self-center transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        `;
        specsContainer.appendChild(div);
    }

    function addVariantRow(type='color', name='', val='', adj=0) {
        const div = document.createElement('div');
        div.className = "flex flex-col sm:flex-row gap-2 group items-start sm:items-center p-3 sm:p-0 bg-white sm:bg-transparent rounded-xl border sm:border-none border-slate-100 shadow-sm sm:shadow-none";
        const isColor = type === 'color';
        div.innerHTML = `
            <select name="variant_type[]" onchange="toggleColorPicker(this)" class="w-full sm:w-24 bg-slate-50 border border-slate-100 rounded-xl px-2 py-2 text-[10px] font-bold outline-none">
                <option value="color" ${type === 'color' ? 'selected' : ''}>Color</option>
                <option value="storage" ${type === 'storage' ? 'selected' : ''}>Storage</option>
                <option value="ram" ${type === 'ram' ? 'selected' : ''}>RAM</option>
            </select>
            <input type="text" name="variant_name[]" value="${name}" placeholder="Name" class="flex-1 w-full bg-slate-50 border border-slate-100 rounded-xl px-2 py-2 text-[10px] font-bold outline-none">
            <div class="flex-1 w-full relative flex items-center gap-1">
                <input type="text" name="variant_value[]" value="${val}" placeholder="Value" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2 py-2 text-[10px] font-bold outline-none variant-val-input">
                <input type="color" value="${(isColor && val.startsWith('#')) ? val : '#000000'}" oninput="this.previousElementSibling.value = this.value" class="w-8 h-8 rounded-lg border-none bg-transparent cursor-pointer ${isColor ? '' : 'hidden'} color-picker-input">
            </div>
            <div class="flex w-full sm:w-auto items-center gap-2">
                <input type="number" step="0.01" name="variant_adj[]" value="${adj}" placeholder="+/-" class="w-full sm:w-20 bg-slate-50 border border-slate-100 rounded-xl px-2 py-2 text-[10px] font-bold outline-none">
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="sm:opacity-0 group-hover:opacity-100 p-2 text-red-400 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        `;
        variantsContainer.appendChild(div);
    }

    function toggleColorPicker(select) {
        const row = select.parentElement;
        const picker = row.querySelector('.color-picker-input');
        if (select.value === 'color') { picker.classList.remove('hidden'); } else { picker.classList.add('hidden'); }
    }

    // 2. Frontend Validation for Pricing
    function validateForm() {
        const regPrice = parseFloat(document.getElementById('p_price').value);
        const salePrice = parseFloat(document.getElementById('p_sale_price').value);
        
        if (!isNaN(salePrice) && salePrice > regPrice) {
            alert("Error: Sale Price cannot be greater than Regular Price.");
            return false;
        }
        return true;
    }

    function openSlideOver() {
        document.getElementById('productForm').reset();
        document.getElementById('p_id').value = '';
        specsContainer.innerHTML = '';
        variantsContainer.innerHTML = '';
        
        imagesContainer.innerHTML = '';
        imageIndexCounter = 0;
        addImageBox(); // Add 1 empty image slot by default

        document.getElementById('formTitle').innerText = 'Add New Product';
        slideOver.classList.remove('hidden');
        setTimeout(() => { slideOverBg.classList.remove('opacity-0'); slideOverContent.classList.remove('translate-x-full'); }, 10);
    }

    function closeSlideOver() {
        slideOverBg.classList.add('opacity-0');
        slideOverContent.classList.add('translate-x-full');
        setTimeout(() => { slideOver.classList.add('hidden'); }, 500);
    }

    function cleanDescription(str) {
        if (!str) return '';
        try {
            return JSON.parse('"' + str.replace(/"/g, '\\"') + '"');
        } catch (e) {
            return str.replace(/\\r\\n/g, '\n').replace(/\\n/g, '\n').replace(/\\r/g, '\n').replace(/\\"/g, '"');
        }
    }

    function editProduct(data) {
        openSlideOver();
        document.getElementById('formTitle').innerText = 'Edit Product';
        document.getElementById('p_id').value = data.id;
        document.getElementById('p_name').value = data.name;
        document.getElementById('p_slug').value = data.slug;
        document.getElementById('p_category').value = data.category_id;
        document.getElementById('p_brand').value = data.brand_id;
        document.getElementById('p_short_desc').value = cleanDescription(data.short_description);
        document.getElementById('p_long_desc').value = cleanDescription(data.long_description);
        document.getElementById('p_price').value = data.regular_price;
        document.getElementById('p_sale_price').value = data.sale_price || '';
        document.getElementById('p_badge').value = data.badge_text || '';
        document.getElementById('p_badge_color').value = data.badge_color || '';
        document.getElementById('p_featured').checked = data.is_featured == 1;
        document.getElementById('p_status').value = data.status;
        
        // Populate Images
        imagesContainer.innerHTML = '';
        imageIndexCounter = 0;
        if (data.images && data.images.length > 0) {
            data.images.forEach(img => {
                addImageBox(img.image_url, 'existing', img.is_primary == 1);
            });
        } else {
            addImageBox(); // Fallback empty slot
        }

        if (data.specs) data.specs.forEach(s => addSpecRow(s.spec_key, s.spec_value));
        if (data.variants) data.variants.forEach(v => addVariantRow(v.variant_type, v.variant_name, v.variant_value, v.price_adjustment));
    }

    function generateSlug(text) {
        const slug = text.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
        document.getElementById('p_slug').value = slug;
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>