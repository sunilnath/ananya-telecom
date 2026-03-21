<?php
// pages/shop.php
include '../includes/header.php';
include '../includes/nav.php';

// --- Filter & Sort Logic ---
$category_filter = isset($_GET['cat']) ? $_GET['cat'] : null;
$brand_filters = isset($_GET['brand']) ? (is_array($_GET['brand']) ? $_GET['brand'] : [$_GET['brand']]) : [];
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 200000;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Initialize category name
$category_name = null;

// 1. Fetch All Active Categories for Sidebar
try {
    $stmtCats = $pdo->query("SELECT name, slug FROM categories WHERE status = 'active' ORDER BY sort_order ASC");
    $all_categories = $stmtCats->fetchAll();
    
    // Find the display name for the selected category
    if ($category_filter) {
        foreach ($all_categories as $cat) {
            if ($cat['slug'] === $category_filter) {
                $category_name = $cat['name'];
                break;
            }
        }
    }
} catch (PDOException $e) { $all_categories = []; }

// 2. Fetch All Active Brands for Sidebar
try {
    $stmtBrands = $pdo->query("SELECT name, slug FROM brands WHERE status = 'active' ORDER BY name ASC");
    $all_brands = $stmtBrands->fetchAll();
} catch (PDOException $e) { $all_brands = []; }

// 3. Build Dynamic Product Query
$query = "
    SELECT p.*, c.name as category_name, pi.image_url as thumb
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
    WHERE p.status = 'active'
";

$params = [];

if ($category_filter) {
    $query .= " AND c.slug = :cat ";
    $params['cat'] = $category_filter;
}

if (!empty($brand_filters)) {
    // Handling multiple brands
    $placeholders = [];
    foreach ($brand_filters as $index => $slug) {
        $key = "brand_" . $index;
        $placeholders[] = ":" . $key;
        $params[$key] = $slug;
    }
    $query .= " AND p.brand_id IN (SELECT id FROM brands WHERE slug IN (" . implode(',', $placeholders) . "))";
}

$query .= " AND (CASE WHEN p.sale_price IS NOT NULL THEN p.sale_price ELSE p.regular_price END) BETWEEN :min AND :max ";
$params['min'] = $min_price;
$params['max'] = $max_price;

// Sorting logic
switch ($sort) {
    case 'price-low': $query .= " ORDER BY (CASE WHEN p.sale_price IS NOT NULL THEN p.sale_price ELSE p.regular_price END) ASC"; break;
    case 'price-high': $query .= " ORDER BY (CASE WHEN p.sale_price IS NOT NULL THEN p.sale_price ELSE p.regular_price END) DESC"; break;
    case 'popularity': $query .= " ORDER BY p.reviews_count DESC"; break;
    default: $query .= " ORDER BY p.created_at DESC"; break;
}

try {
    $stmtItems = $pdo->prepare($query);
    $stmtItems->execute($params);
    $products = $stmtItems->fetchAll();
} catch (PDOException $e) { $products = []; }
?>

    <style>
        .custom-range { -webkit-appearance: none; appearance: none; background: transparent; pointer-events: none; }
        .custom-range:focus { outline: none; }
        .custom-range::-webkit-slider-thumb { pointer-events: auto; -webkit-appearance: none; appearance: none; width: 20px; height: 20px; background: white; border: 2px solid #2563eb; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.15); transition: transform 0.1s; }
        .custom-range::-webkit-slider-thumb:active { transform: scale(1.15); }
        .custom-range::-moz-range-thumb { pointer-events: auto; width: 20px; height: 20px; background: white; border: 2px solid #2563eb; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.15); transition: transform 0.1s; }
        .custom-range::-moz-range-thumb:active { transform: scale(1.15); }
    </style>

    <div class="bg-slate-50 pt-24 sm:pt-32 pb-12 sm:pb-24 min-h-screen">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-6 sm:mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] sm:text-xs font-black uppercase tracking-widest">
                    <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a></li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-slate-900">Shop</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <form action="" method="GET" id="shop-filter-form" class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                
                <!-- Mobile Filter Toggle -->
                <button type="button" id="mobile-filter-btn" class="lg:hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-8 py-3.5 rounded-full font-black text-xs uppercase tracking-widest shadow-2xl z-[150] flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Filters
                </button>

                <!-- Sidebar Filters -->
                <aside id="filter-sidebar" class="fixed lg:sticky top-0 lg:top-28 left-0 h-full lg:h-[calc(100vh-8rem)] w-[280px] lg:w-1/4 max-w-xs bg-white z-[210] lg:z-10 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-y-auto border-r lg:border border-slate-200 lg:rounded-3xl shadow-2xl lg:shadow-sm">
                    <div class="p-5 sm:p-6 flex flex-col h-full">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                            <h2 class="text-lg font-black text-slate-900">Filters</h2>
                            <a href="<?= SITE_LINK ?>/shop" class="text-[10px] font-black uppercase text-blue-600 tracking-widest">Clear</a>
                        </div>

                        <div class="space-y-8 flex-1">
                            <!-- Category Filter -->
                            <div>
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-4">Categories</h3>
                                <div class="space-y-3">
                                    <?php foreach($all_categories as $cat): ?>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="radio" name="cat" value="<?= $cat['slug'] ?>" <?= $category_filter == $cat['slug'] ? 'checked' : '' ?> onchange="this.form.submit()" class="w-5 h-5 border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600"><?= $cat['name'] ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Price Filter -->
                            <div class="border-t border-slate-100 pt-6">
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Price Range</h3>
                                <div class="relative w-full h-1.5 bg-slate-200 rounded-full mb-8 flex items-center">
                                    <div id="slider-track" class="absolute h-full bg-blue-600 rounded-full"></div>
                                    <input type="range" name="min_price" id="price-min" min="0" max="200000" value="<?= $min_price ?>" step="1000" class="absolute w-full h-1.5 custom-range" style="z-index: 5;">
                                    <input type="range" name="max_price" id="price-max" min="0" max="200000" value="<?= $max_price ?>" step="1000" class="absolute w-full h-1.5 custom-range" style="z-index: 4;">
                                </div>
                                <div class="flex items-center justify-between gap-4">
                                    <div class="w-1/2">
                                        <span class="text-[9px] font-black uppercase text-slate-400 block mb-1">Min (₹)</span>
                                        <input type="number" id="input-min" value="<?= $min_price ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2 py-1.5 text-xs font-bold">
                                    </div>
                                    <div class="w-1/2">
                                        <span class="text-[9px] font-black uppercase text-slate-400 block mb-1">Max (₹)</span>
                                        <input type="number" id="input-max" value="<?= $max_price ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2 py-1.5 text-xs font-bold">
                                    </div>
                                </div>
                                <button type="submit" class="w-full mt-4 bg-slate-100 hover:bg-blue-600 hover:text-white py-2 rounded-xl text-[10px] font-black uppercase transition-colors">Apply Price</button>
                            </div>

                            <!-- Brands Filter -->
                            <div class="border-t border-slate-100 pt-6">
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-4">Brands</h3>
                                <div class="space-y-3 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                                    <?php foreach($all_brands as $brand): ?>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" name="brand[]" value="<?= $brand['slug'] ?>" <?= in_array($brand['slug'], $brand_filters) ? 'checked' : '' ?> onchange="this.form.submit()" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1"><?= $brand['name'] ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Products Area -->
                <div class="flex-1">
                    <!-- Top Bar -->
                    <div class="bg-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h1 class="text-xl font-black text-slate-900 tracking-tight">
                                <?= $category_name ? htmlspecialchars($category_name) : 'All Products' ?>
                            </h1>
                            <p class="text-xs text-slate-500 font-bold"><?= count($products) ?> items found</p>
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <select name="sort" onchange="this.form.submit()" class="w-full sm:w-48 bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-xl px-4 py-2.5 focus:outline-none focus:border-blue-600">
                                <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest First</option>
                                <option value="popularity" <?= $sort == 'popularity' ? 'selected' : '' ?>>Popularity</option>
                                <option value="price-low" <?= $sort == 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price-high" <?= $sort == 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6">
                        <?php if (empty($products)): ?>
                            <div class="col-span-full py-20 text-center">
                                <p class="text-slate-400 font-bold">No products found matching your filters.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($products as $p): ?>
                            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl transition-all duration-500 flex flex-col">
                                <div class="relative aspect-[4/5] bg-slate-100 p-4 flex items-center justify-center overflow-hidden">
                                    <?php if($p['badge_text']): ?>
                                        <span class="absolute top-3 left-3 <?= $p['badge_color'] ?> text-white text-[8px] font-black px-2 py-1 rounded-lg uppercase tracking-widest z-10"><?= $p['badge_text'] ?></span>
                                    <?php endif; ?>
                                    <img src="<?= $p['thumb'] ?? 'https://via.placeholder.com/400x500' ?>" alt="Product" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                                </div>
                                <div class="p-4 flex flex-col flex-1">
                                    <div class="flex items-center gap-1 mb-1">
                                        <span class="bg-emerald-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1"><?= $p['rating'] ?> ★</span>
                                        <span class="text-slate-400 text-[10px] font-bold">(<?= $p['reviews_count'] ?>)</span>
                                    </div>
                                    <h3 class="text-sm font-black text-slate-900 leading-tight truncate"><?= htmlspecialchars($p['name']) ?></h3>
                                    <p class="text-[10px] text-slate-500 font-bold mb-3"><?= htmlspecialchars($p['short_description']) ?></p>
                                    <div class="mt-auto">
                                        <div class="flex items-center gap-2 mb-3">
                                            <p class="text-lg font-black text-slate-900">₹<?= number_format($p['sale_price'] ?? $p['regular_price']) ?></p>
                                            <?php if($p['sale_price']): ?>
                                                <p class="text-[10px] text-slate-400 line-through font-bold">₹<?= number_format($p['regular_price']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2 rounded-xl font-black text-[10px] uppercase tracking-widest transition-colors">Details</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Price Slider JS
            const priceMin = document.getElementById('price-min');
            const priceMax = document.getElementById('price-max');
            const inputMin = document.getElementById('input-min');
            const inputMax = document.getElementById('input-max');
            const sliderTrack = document.getElementById('slider-track');
            
            function updateSlider() {
                let minVal = parseInt(priceMin.value);
                let maxVal = parseInt(priceMax.value);
                if (maxVal - minVal < 5000) {
                    if (this.id === "price-min") { priceMin.value = maxVal - 5000; minVal = priceMin.value; }
                    else { priceMax.value = parseInt(minVal) + 5000; maxVal = priceMax.value; }
                }
                inputMin.value = minVal;
                inputMax.value = maxVal;
                const minPercent = (minVal / priceMin.max) * 100;
                const maxPercent = (maxVal / priceMax.max) * 100;
                sliderTrack.style.left = minPercent + '%';
                sliderTrack.style.right = (100 - maxPercent) + '%';
            }
            priceMin.addEventListener('input', updateSlider);
            priceMax.addEventListener('input', updateSlider);
            updateSlider.call(priceMin);

            // Mobile Sidebar Logic
            const mobileBtn = document.getElementById('mobile-filter-btn');
            const sidebar = document.getElementById('filter-sidebar');
            mobileBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        });
    </script>

<?php include '../includes/footer.php'; ?>