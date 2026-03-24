<?php
// pages/shop.php
session_start();
include '../includes/header.php';
include '../includes/nav.php';

// --- Filter & Sort Logic --- (Logic remains untouched)
$category_filter = isset($_GET['cat']) ? $_GET['cat'] : null;
$brand_filters = isset($_GET['brand']) ? (is_array($_GET['brand']) ? $_GET['brand'] : [$_GET['brand']]) : [];
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 200000;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$category_name = null;

try {
    $stmtCats = $pdo->query("SELECT name, slug, image_url FROM categories WHERE status = 'active' ORDER BY sort_order ASC");
    $all_categories = $stmtCats->fetchAll();
    if ($category_filter) {
        foreach ($all_categories as $cat) {
            if ($cat['slug'] === $category_filter) {
                $category_name = $cat['name'];
                break;
            }
        }
    }
} catch (PDOException $e) { $all_categories = []; }

try {
    $stmtBrands = $pdo->query("SELECT name, slug FROM brands WHERE status = 'active' ORDER BY name ASC");
    $all_brands = $stmtBrands->fetchAll();
} catch (PDOException $e) { $all_brands = []; }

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
    
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    .cat-card:hover .cat-img-wrapper { border-color: #2563eb; transform: translateY(-3px); }
    .cat-card.active .cat-img-wrapper { border-color: #2563eb; background-color: #eff6ff; }

    /* Fix for Mobile Sidebar */
    #filter-sidebar {
        height: 100dvh; 
    }
    
    /* Animation for backdrop */
    .filter-backdrop {
        transition: opacity 0.3s ease;
        pointer-events: none;
        opacity: 0;
    }
    .filter-backdrop.active {
        pointer-events: auto;
        opacity: 1;
    }
</style>

<div class="bg-slate-50 pt-20 sm:pt-28 pb-20 sm:pb-24 min-h-screen">
    <!-- Filter Backdrop (Mobile Only) -->
    <div id="filter-overlay" class="lg:hidden fixed inset-0 bg-slate-900/60 z-[190] filter-backdrop backdrop-blur-sm"></div>

    <div class="max-w-[1400px] mx-auto px-3 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex mb-4 sm:mb-8 px-1" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 sm:space-x-2 text-[9px] sm:text-xs font-black uppercase tracking-widest">
                <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a></li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-slate-900">Shop</span>
                    </div>
                </li>
                <?php if($category_name): ?>
                <li>
                    <div class="flex items-center">
                        <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-blue-600 truncate max-w-[100px] sm:max-w-none"><?= htmlspecialchars($category_name) ?></span>
                    </div>
                </li>
                <?php endif; ?>
            </ol>
        </nav>

        <!-- CATEGORIES CAROUSEL -->
        <div class="mb-6 lg:mb-12">
            <div class="flex items-center justify-between mb-4 sm:mb-5 px-1">
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tighter">Shop by Category</h2>
            </div>
            
            <div class="flex gap-3 sm:gap-6 overflow-x-auto no-scrollbar pb-4 pt-2 snap-x px-1">
                <a href="<?= SITE_LINK ?>/shop" class="cat-card snap-start shrink-0 w-[4.5rem] sm:w-28 flex flex-col items-center gap-2 sm:gap-3 <?= empty($category_filter) ? 'active' : '' ?>">
                    <div class="cat-img-wrapper w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-white border-2 border-slate-200 flex items-center justify-center transition-all duration-300">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 <?= empty($category_filter) ? 'text-blue-600' : 'text-slate-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    </div>
                    <span class="text-[9px] sm:text-xs font-bold text-center leading-tight <?= empty($category_filter) ? 'text-blue-600' : 'text-slate-600' ?>">All</span>
                </a>

               <?php foreach($all_categories as $cat): 
    // Image path logic
    $img_path = $cat['image_url'];
    // Agar URL nahi hai, toh prefix lagao
    if (!filter_var($img_path, FILTER_VALIDATE_URL)) {
        $img_path = "uploads/categories/" . $img_path;
    }
?>
    <a href="<?= SITE_LINK ?>/shop?cat=<?= $cat['slug'] ?>" 
       class="cat-card snap-start shrink-0 w-[4.5rem] sm:w-28 flex flex-col items-center gap-2 sm:gap-3 <?= $category_filter == $cat['slug'] ? 'active' : '' ?>">
        
        <div class="cat-img-wrapper w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-white border-2 border-slate-200 flex items-center justify-center p-1 sm:p-1.5 transition-all duration-300 overflow-hidden">
            <img src="<?= htmlspecialchars($img_path) ?>" 
                 alt="<?= htmlspecialchars($cat['name']) ?>" 
                 class="w-full h-full object-cover rounded-full mix-blend-multiply">
        </div>
        
        <span class="text-[9px] sm:text-xs font-bold text-center leading-tight truncate w-full px-1 <?= $category_filter == $cat['slug'] ? 'text-blue-600' : 'text-slate-600' ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </span>
    </a>
<?php endforeach; ?>
            </div>
        </div>

        <form action="" method="GET" id="shop-filter-form" class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            
            <!-- Sidebar Filters -->
            <aside id="filter-sidebar" class="fixed lg:sticky top-0 lg:top-28 left-0 w-[85%] max-w-[320px] lg:w-1/4 bg-white z-[200] lg:z-10 transform -translate-x-full lg:translate-x-0 transition-all duration-500 ease-in-out border-r lg:border border-slate-200 lg:rounded-3xl shadow-2xl lg:shadow-sm">
                <div class="p-6 flex flex-col h-full">
                    <!-- Close button -->
                    <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-xl font-black text-slate-900">Filters</h2>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Refine Products</p>
                        </div>
                        <button type="button" id="close-filter-btn" class="lg:hidden text-slate-400 hover:text-red-500 p-2 bg-slate-50 rounded-full transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="space-y-8 flex-1 overflow-y-auto no-scrollbar pb-24 lg:pb-0">
                        <!-- Category Filter -->
                        <div>
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-blue-600 mb-5">Categories</h3>
                            <div class="space-y-3.5">
                                <?php foreach($all_categories as $cat): ?>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="cat" value="<?= $cat['slug'] ?>" <?= $category_filter == $cat['slug'] ? 'checked' : '' ?> onchange="this.form.submit()" class="w-5 h-5 border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 transition-colors"><?= htmlspecialchars($cat['name']) ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div class="border-t border-slate-100 pt-8">
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-blue-600 mb-6">Price Range</h3>
                            <div class="relative w-full h-1.5 bg-slate-100 rounded-full mb-8 flex items-center">
                                <div id="slider-track" class="absolute h-full bg-blue-600 rounded-full"></div>
                                <input type="range" name="min_price" id="price-min" min="0" max="200000" value="<?= $min_price ?>" step="1000" class="absolute w-full h-1.5 custom-range" style="z-index: 5;">
                                <input type="range" name="max_price" id="price-max" min="0" max="200000" value="<?= $max_price ?>" step="1000" class="absolute w-full h-1.5 custom-range" style="z-index: 4;">
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="w-1/2">
                                    <span class="text-[8px] font-black uppercase text-slate-400 block mb-1">Min (₹)</span>
                                    <input type="number" id="input-min" value="<?= $min_price ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold">
                                </div>
                                <div class="w-1/2">
                                    <span class="text-[8px] font-black uppercase text-slate-400 block mb-1">Max (₹)</span>
                                    <input type="number" id="input-max" value="<?= $max_price ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold">
                                </div>
                            </div>
                            <button type="submit" class="w-full mt-5 bg-blue-600 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all hover:bg-slate-900 shadow-lg shadow-blue-100">Apply Price</button>
                        </div>

                        <!-- Brands Filter -->
                        <div class="border-t border-slate-100 pt-8">
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-blue-600 mb-5">Brands</h3>
                            <div class="space-y-3.5 max-h-60 overflow-y-auto pr-2 no-scrollbar">
                                <?php foreach($all_brands as $brand): ?>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="checkbox" name="brand[]" value="<?= $brand['slug'] ?>" <?= in_array($brand['slug'], $brand_filters) ? 'checked' : '' ?> onchange="this.form.submit()" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1"><?= htmlspecialchars($brand['name']) ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Bottom Buttons -->
                    <div class="lg:hidden absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-slate-100 flex gap-3 z-20">
                        <a href="<?= SITE_LINK ?>/shop" class="flex-1 text-center bg-slate-100 text-slate-900 font-black text-[10px] uppercase tracking-widest py-4 rounded-2xl">Reset</a>
                        <button type="submit" class="flex-1 bg-slate-900 text-white font-black text-[10px] uppercase tracking-widest py-4 rounded-2xl">Apply Filters</button>
                    </div>
                </div>
            </aside>

            <!-- Products Area -->
            <div class="flex-1">
                <!-- Top Bar -->
                <div class="bg-white p-3 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                    <div class="flex items-center justify-between w-full sm:w-auto px-1">
                        <div>
                            <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                <?= $category_name ? htmlspecialchars($category_name) : 'All Products' ?>
                            </h1>
                            <p class="text-[10px] sm:text-xs text-slate-500 font-bold mt-0.5"><span class="text-blue-600"><?= count($products) ?></span> items</p>
                        </div>
                        
                        <!-- NEW: Mobile Filter Button integrated in Top Bar -->
                        <button type="button" id="mobile-filter-btn" class="lg:hidden flex items-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-wider shadow-md active:scale-95 transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            Filter
                        </button>
                    </div>
                    
                    <div class="flex items-center w-full sm:w-auto px-1 sm:px-0">
                        <div class="relative w-full">
                             <select name="sort" onchange="this.form.submit()" class="w-full sm:w-60 bg-slate-50 border border-slate-200 text-slate-900 text-xs sm:text-sm font-black rounded-xl px-4 py-3 focus:outline-none focus:border-blue-600 cursor-pointer appearance-none">
                                <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                                <option value="popularity" <?= $sort == 'popularity' ? 'selected' : '' ?>>Most Popular</option>
                                <option value="price-low" <?= $sort == 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price-high" <?= $sort == 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                            </select>
                            <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6">
                    <?php if (empty($products)): ?>
                        <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-100 px-4">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-black text-slate-900 mb-1">No Matches Found</h3>
                            <p class="text-xs text-slate-500 font-medium">Try different filters or reset to browse all products.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($products as $p): ?>
                        <div class="bg-white rounded-[1.5rem] sm:rounded-[2rem] border border-slate-200 overflow-hidden group hover:shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all duration-500 flex flex-col relative">
                            <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="relative aspect-square sm:aspect-[4/5] bg-slate-50/50 p-3 sm:p-6 flex items-center justify-center overflow-hidden border-b border-slate-100">
                                <?php if($p['badge_text']): ?>
                                    <span class="absolute top-2 left-2 sm:top-4 sm:left-4 <?= $p['badge_color'] ?> text-white text-[7px] sm:text-[9px] font-black px-2 py-1 rounded sm:rounded-md uppercase tracking-widest z-10 shadow-sm"><?= $p['badge_text'] ?></span>
                                <?php endif; ?>
                                <img src="uploads/products/<?= $p['thumb'] ?? 'https://via.placeholder.com/400x500' ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </a>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1.5 mb-2">
                                    <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black px-1.5 py-0.5 rounded flex items-center gap-1">★ <?= $p['rating'] ?></span>
                                    <span class="text-slate-400 text-[9px] font-bold">(<?= $p['reviews_count'] ?>)</span>
                                </div>
                                <h3 class="text-xs sm:text-[15px] font-black text-slate-900 leading-tight mb-1.5 line-clamp-2">
                                    <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="hover:text-blue-600 transition-colors"><?= htmlspecialchars($p['name']) ?></a>
                                </h3>
                                <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <p class="text-sm sm:text-lg font-black text-slate-900">₹<?= number_format($p['sale_price'] ?? $p['regular_price']) ?></p>
                                        <?php if($p['sale_price']): ?>
                                            <p class="text-[9px] text-slate-400 line-through font-bold">₹<?= number_format($p['regular_price']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center hover:bg-blue-600 transition-all active:scale-90">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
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

        // Sidebar Toggle with Overlay and Lock
        const mobileBtn = document.getElementById('mobile-filter-btn');
        const closeBtn = document.getElementById('close-filter-btn');
        const sidebar = document.getElementById('filter-sidebar');
        const overlay = document.getElementById('filter-overlay');

        function toggleSidebar(show) {
            if (show) {
                // FIXED: Scroll to top pehle ho taaki UI cut na ho mobile address bar ki wajah se
                window.scrollTo({ top: 0, behavior: 'auto' }); 
                
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden'; 
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('active');
                document.body.style.overflow = ''; 
            }
        }

        if(mobileBtn) mobileBtn.addEventListener('click', () => toggleSidebar(true));
        if(closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
        if(overlay) overlay.addEventListener('click', () => toggleSidebar(false));

        // Sync inputs back to slider
        inputMin.addEventListener('change', () => {
            priceMin.value = inputMin.value;
            updateSlider.call(priceMin);
        });
        inputMax.addEventListener('change', () => {
            priceMax.value = inputMax.value;
            updateSlider.call(priceMax);
        });
    });
</script>

<?php include '../includes/footer.php'; ?>