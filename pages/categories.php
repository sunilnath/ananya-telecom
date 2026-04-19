<?php
/**
 * ANANYA TELECOM - Categories Page
 * File: pages/Categories.php
 * Sabhi Categories Grid aur Single Category View ko handle karta hai.
 * Fully responsive, mobile-first design aur synced card styles ke sath.
 */

session_start();

// Core configuration aur database connection include karein
require_once '../includes/config.php';
require_once '../includes/db.php';

// HELPER FUNCTION: Images aur Categories ke liye full URLs vs Local filenames handle karne ke liye
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $folder = 'products', $fallback = 'https://via.placeholder.com/800') {
        if (empty($path)) return $fallback;
        // Check karein ki URL pehle se full (http:// ya https://) toh nahi hai
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        // Warna folder type ke hisaab se local path lagayein
        return rtrim(SITE_LINK, '/') . '/uploads/' . $folder . '/' . ltrim($path, '/');
    }
}

/**
 * --- DATA INITIALIZATION ---
 */
$category_slug = isset($_GET['cat']) ? $_GET['cat'] : null;

// Filtering aur Sorting parameters
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 250000;

$category_data = null;
$category_products = [];
$all_categories = [];
$related_brands = [];

/**
 * --- LOGIC BLOCK: SINGLE CATEGORY VIEW ---
 */
if ($category_slug) {
    try {
        $stmtCat = $pdo->prepare("SELECT * FROM categories WHERE slug = ? AND status = 'active' LIMIT 1");
        $stmtCat->execute([$category_slug]);
        $category_data = $stmtCat->fetch();

        if ($category_data) {
            $cat_id = $category_data['id'];

            $productQuery = "
                SELECT 
                    p.*, 
                    pi.image_url as thumb
                FROM products p
                LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
                WHERE p.category_id = :cat_id 
                AND p.status = 'active'
                AND (CASE WHEN p.sale_price > 0 THEN p.sale_price ELSE p.regular_price END) BETWEEN :min AND :max
            ";

            switch ($sort) {
                case 'price-low': $productQuery .= " ORDER BY (CASE WHEN p.sale_price > 0 THEN p.sale_price ELSE p.regular_price END) ASC"; break;
                case 'price-high': $productQuery .= " ORDER BY (CASE WHEN p.sale_price > 0 THEN p.sale_price ELSE p.regular_price END) DESC"; break;
                case 'popularity': $productQuery .= " ORDER BY p.reviews_count DESC"; break;
                default: $productQuery .= " ORDER BY p.created_at DESC"; break;
            }

            $stmtProds = $pdo->prepare($productQuery);
            $stmtProds->execute([
                'cat_id' => $cat_id,
                'min' => $min_price,
                'max' => $max_price
            ]);
            $category_products = $stmtProds->fetchAll();

            $stmtBrands = $pdo->prepare("
                SELECT b.* FROM brands b
                JOIN brand_category_relation bcr ON b.id = bcr.brand_id
                WHERE bcr.category_id = ? AND b.status = 'active'
                ORDER BY b.sort_order ASC
            ");
            $stmtBrands->execute([$cat_id]);
            $related_brands = $stmtBrands->fetchAll();
        }
    } catch (PDOException $e) {
        $category_data = null;
    }
} 
/**
 * --- LOGIC BLOCK: ALL CATEGORIES VIEW ---
 */
else {
    try {
        $stmtAll = $pdo->query("SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order ASC");
        $all_categories = $stmtAll->fetchAll();
    } catch (PDOException $e) {
        $all_categories = [];
    }
}

// ==========================================
// 🚀 DYNAMIC SEO & ADVANCED JSON-LD SETUP
// ==========================================
$seo = [];
$json_ld = [];

if ($category_slug && $category_data) {
    // ----------------------------------------
    // SINGLE CATEGORY SEO & SCHEMA
    // ----------------------------------------
    $cat_name = $category_data['name'];
    $cat_url = SITE_LINK . '/category/' . $category_data['slug'];
    $cat_image = resolveImageUrl($category_data['image_url'], 'categories', SITE_LINK . '/assets/images/default-share.jpg');

    $seo = [
        'title'       => $cat_name . ' - Buy Premium ' . $cat_name . ' | Ananya Telecom',
        'description' => 'Explore our official collection of ' . $cat_name . '. Get the best deals, 100% genuine products, and official warranty in Khusrupur.',
        'keywords'    => strtolower($cat_name) . ', buy ' . strtolower($cat_name) . ', ananya telecom, khusrupur mobile store, best price ' . strtolower($cat_name),
        'image'       => $cat_image,
        'url'         => $cat_url,
        'type'        => 'website',
        'canonical'   => $cat_url,
        'robots'      => 'index, follow, max-image-preview:large',
        'author'      => 'Ananya Telecom'
    ];

    $json_ld = [
        // 1. Collection Page Schema
        [
            "@context" => "https://schema.org",
            "@type" => "CollectionPage",
            "name" => $cat_name . " Collection",
            "description" => "Explore our official collection of " . $cat_name . ".",
            "url" => $cat_url,
            "image" => $cat_image
        ],
        // 2. Dynamic Breadcrumb Schema
        [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Home",
                    "item" => SITE_LINK . "/"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "Categories",
                    "item" => SITE_LINK . "/categories"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => $cat_name,
                    "item" => $cat_url
                ]
            ]
        ]
    ];

    // 3. ItemList Schema for Products (High Quality SEO boost)
    if (!empty($category_products)) {
        $itemListElements = [];
        $pos = 1;
        foreach ($category_products as $p) {
            $itemListElements[] = [
                "@type" => "ListItem",
                "position" => $pos++,
                "url" => SITE_LINK . "/product/" . $p['slug']
            ];
        }
        $json_ld[] = [
            "@context" => "https://schema.org",
            "@type" => "ItemList",
            "itemListElement" => $itemListElements
        ];
    }

} else {
    // ----------------------------------------
    // ALL CATEGORIES (MAIN PAGE) SEO & SCHEMA
    // ----------------------------------------
    $cat_url = SITE_LINK . '/categories';
    $seo = [
        'title'       => 'All Categories - Mobile Phones & Accessories | Ananya Telecom',
        'description' => 'Browse our premium departments. Find the latest smartphones, wireless earbuds, smartwatches, covers, and accessories at Ananya Telecom Khusrupur.',
        'keywords'    => 'mobile accessories, smartphones, buy earphones, tech hub khusrupur, ananya telecom categories, premium mobile shop',
        'image'       => SITE_LINK . '/assets/images/categories-og-banner.jpg', // Ensure this fallback image exists
        'url'         => $cat_url,
        'type'        => 'website',
        'canonical'   => $cat_url,
        'robots'      => 'index, follow, max-image-preview:large',
        'author'      => 'Ananya Telecom'
    ];

    $json_ld = [
        [
            "@context" => "https://schema.org",
            "@type" => "CollectionPage",
            "name" => "All Departments & Categories",
            "description" => "Browse our premium departments and find the latest tech.",
            "url" => $cat_url
        ],
        [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Home",
                    "item" => SITE_LINK . "/"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "Categories",
                    "item" => $cat_url
                ]
            ]
        ]
    ];
}
// ==========================================

include '../includes/header.php';
include '../includes/nav.php';
?>

<!-- Internal Custom Styles Responsiveness aur Fixes ke liye -->
<style>
    /* Mega Menu Centering Fix */
    .nav-container { position: relative !important; }

    /* Premium Glassmorphism */
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    
    .cat-hero-gradient {
        background: radial-gradient(circle at top right, #1e293b 0%, #020617 100%);
    }

    .product-card-hover {
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @media (min-width: 1024px) {
        .product-card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.12);
        }
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    /* Category Image Mask Premium Edge Look ke liye */
    .cat-img-mask {
        clip-path: polygon(0 0, 100% 0, 100% 90%, 90% 100%, 0 100%);
    }
</style>

<div class="bg-slate-50 min-h-screen pt-24 sm:pt-32 pb-24 overflow-x-hidden w-full">
    
    <?php if ($category_slug && $category_data): ?>
    
    <!-- ======================================================== -->
    <!-- VIEW 1: SINGLE CATEGORY SHOWROOM (CLEAN URLs)            -->
    <!-- ======================================================== -->
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <!-- Responsive Breadcrumb -->
        <nav class="flex mb-6 sm:mb-10 items-center gap-2 overflow-x-auto no-scrollbar whitespace-nowrap py-2 w-full" aria-label="Breadcrumb">
            <a href="<?= SITE_LINK ?>/" class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors shrink-0">Home</a>
            <svg class="w-2.5 h-2.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
            <a href="<?= SITE_LINK ?>/categories" class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors shrink-0">Categories</a>
            <svg class="w-2.5 h-2.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-900 truncate"><?= htmlspecialchars($category_data['name']) ?></span>
        </nav>

        <!-- Category Hero Banner (Mobile Responsive) -->
        <div class="cat-hero-gradient rounded-[2rem] sm:rounded-[3rem] lg:rounded-[4rem] p-8 sm:p-12 lg:p-20 mb-10 sm:mb-16 relative overflow-hidden text-white shadow-2xl w-full">
            <!-- Animated Background Blobs -->
            <div class="absolute inset-0 pointer-events-none opacity-40">
                <div class="absolute -top-24 -right-24 w-64 h-64 sm:w-[500px] sm:h-[500px] bg-blue-600/30 rounded-full blur-[80px] sm:blur-[120px] animate-pulse"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 sm:w-[400px] sm:h-[400px] bg-indigo-600/20 rounded-full blur-[60px] sm:blur-[100px]"></div>
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8 md:gap-12">
                <div class="max-w-4xl text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-4 py-2 rounded-full text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest backdrop-blur-md mb-6 sm:mb-8">
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-ping"></span>
                        Official Store Stock
                    </div>
                    <h1 class="text-4xl sm:text-6xl lg:text-8xl xl:text-[7rem] font-black tracking-tighter mb-4 sm:mb-8 leading-[1.1] sm:leading-[0.95] break-words">
                        <?= htmlspecialchars($category_data['name']) ?>.
                    </h1>
                    <p class="text-slate-400 font-medium text-sm sm:text-lg lg:text-2xl leading-relaxed max-w-2xl mx-auto lg:mx-0 break-words">
                        Explore our authorized collection of <?= htmlspecialchars(strtolower($category_data['name'])) ?>. 100% genuine products with official warranty.
                    </p>
                </div>
                
                <!-- Category Floating Icon/Image agar uplabdh ho -->
                <?php if(!empty($category_data['image_url'])): ?>
                <div class="hidden lg:block shrink-0 w-64 h-64 drop-shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                    <img src="<?= htmlspecialchars(resolveImageUrl($category_data['image_url'], 'categories', 'https://via.placeholder.com/400')) ?>" class="w-full h-full object-contain filter drop-shadow-2xl hover:scale-105 transition-transform duration-700">
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Authorized Brands Marquee -->
        <?php if(!empty($related_brands)): ?>
        <div class="mb-12 sm:mb-20">
            <p class="text-center text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 mb-6 sm:mb-8">Authorized Brand Partners</p>
            <div class="flex flex-wrap justify-center items-center gap-6 sm:gap-12 lg:gap-20 opacity-40">
                <?php foreach($related_brands as $brand): ?>
                    <span class="text-xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tighter grayscale hover:grayscale-0 hover:opacity-100 hover:text-blue-600 transition-all duration-300 cursor-pointer">
                        <?= htmlspecialchars($brand['name']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Sort & Result Counter (Clean URL Action) -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 sm:mb-12 pb-6 border-b border-slate-200">
            <div class="text-center sm:text-left">
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Catalog Results</h2>
                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mt-1 uppercase tracking-widest"><?= count($category_products) ?> units available</p>
            </div>
            
            <!-- Secure Clean URL Form -->
            <form action="<?= SITE_LINK ?>/category/<?= htmlspecialchars($category_slug) ?>" method="GET" class="w-full sm:w-auto shrink-0">
                <div class="relative group">
                    <select name="sort" onchange="this.form.submit()" class="w-full sm:w-64 appearance-none bg-white border-2 border-slate-100 text-slate-900 text-[10px] sm:text-xs font-black uppercase tracking-widest rounded-[1rem] px-5 py-3.5 pr-12 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 cursor-pointer transition-all shadow-sm group-hover:shadow-md">
                        <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                        <option value="popularity" <?= $sort == 'popularity' ? 'selected' : '' ?>>Most Popular</option>
                        <option value="price-low" <?= $sort == 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price-high" <?= $sort == 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </form>
        </div>

        <!-- Product Grid (Responsive & Synced with Premium Shop Cards) -->
        <?php if (empty($category_products)): ?>
            <div class="py-24 sm:py-32 text-center bg-white rounded-[2.5rem] border border-slate-200 shadow-sm px-6 w-full">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <p class="text-slate-900 font-black text-xl sm:text-2xl mb-2">Inventory Empty</p>
                <p class="text-slate-400 font-medium text-xs sm:text-sm mb-8">No active products found in this category based on your filters.</p>
                <a href="<?= SITE_LINK ?>/shop" class="inline-block bg-blue-600 text-white px-8 py-4 rounded-xl text-[10px] sm:text-xs font-black uppercase tracking-widest shadow-xl shadow-blue-600/20 hover:bg-slate-900 transition-all active:scale-95">Browse Full Catalog</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 w-full">
                <?php foreach($category_products as $p): ?>
                
                <!-- CLEAN & PREMIUM PRODUCT CARD -->
                <div class="bg-white rounded-[1.5rem] sm:rounded-[2rem] border border-slate-200 overflow-hidden group product-card-hover flex flex-col relative animate-on-scroll shadow-sm w-full">
                    
                    <!-- Image Area -->
                    <div class="relative aspect-[4/5] bg-slate-50/50 p-4 sm:p-8 flex items-center justify-center overflow-hidden">
                        <?php if(!empty($p['badge_text'])): ?>
                            <span class="absolute top-3 left-3 sm:top-4 sm:left-4 <?= htmlspecialchars($p['badge_color'] ?? 'bg-slate-900') ?> text-white text-[8px] sm:text-[9px] font-black px-2.5 py-1.5 rounded-lg uppercase tracking-widest z-10 shadow-lg"><?= htmlspecialchars($p['badge_text']) ?></span>
                        <?php endif; ?>
                        
                        <!-- Using Universal resolveImageUrl -->
                        <img src="<?= htmlspecialchars(resolveImageUrl($p['thumb'], 'products', 'https://via.placeholder.com/600x800')) ?>" 
                             alt="<?= htmlspecialchars($p['name']) ?>" 
                             class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700 ease-out">
                    </div>

                    <!-- Details Area -->
                    <div class="p-4 sm:p-6 flex flex-col flex-1">
                        <div class="flex items-center gap-1.5 mb-2 sm:mb-3">
                            <span class="bg-emerald-50 text-emerald-600 border border-emerald-100 text-[9px] sm:text-[10px] font-black px-1.5 py-0.5 rounded flex items-center gap-1">
                                <?= number_format($p['rating'] ?? 0, 1) ?> ★
                            </span>
                            <span class="text-slate-400 text-[9px] sm:text-[10px] font-bold">(<?= number_format($p['reviews_count'] ?? 0) ?>)</span>
                        </div>

                        <h3 class="text-sm sm:text-lg font-black text-slate-900 leading-tight mb-1 sm:mb-1.5 truncate group-hover:text-blue-600 transition-colors">
                            <?= htmlspecialchars($p['name']) ?>
                        </h3>
                        <p class="text-[9px] sm:text-[11px] text-slate-500 font-bold mb-4 sm:mb-6 uppercase tracking-wider truncate">
                            <?= htmlspecialchars($p['short_description'] ?? 'Premium Device') ?>
                        </p>

                        <!-- Price & Action -->
                        <div class="mt-auto">
                            <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                                <p class="text-lg sm:text-2xl font-black text-slate-900 tracking-tighter">
                                    ₹<?= number_format($p['sale_price'] > 0 ? $p['sale_price'] : $p['regular_price']) ?>
                                </p>
                                <?php if($p['sale_price'] > 0): ?>
                                    <p class="text-[9px] sm:text-[11px] text-slate-400 line-through font-bold">₹<?= number_format($p['regular_price']) ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <a href="<?= SITE_LINK ?>/product/<?= htmlspecialchars($p['slug']) ?>" class="block text-center w-full bg-slate-900 text-white hover:bg-blue-600 py-3 sm:py-3.5 rounded-xl font-black text-[9px] sm:text-[10px] uppercase tracking-widest transition-colors shadow-lg shadow-slate-900/10">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
    </div>

    <?php elseif ($category_slug && !$category_data): ?>
        <!-- ======================================================== -->
        <!-- CATEGORY NOT FOUND                                       -->
        <!-- ======================================================== -->
        <div class="max-w-7xl mx-auto px-6 text-center py-32 w-full">
            <div class="w-24 h-24 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 mb-4 tracking-tighter">Department Not Found</h1>
            <p class="text-slate-500 mb-8 text-sm sm:text-base font-medium max-w-md mx-auto">Hum ye collection nahi dhoond paaye. Kripya hamare catalog ko dobara check karein.</p>
            <a href="<?= SITE_LINK ?>/categories" class="bg-slate-900 text-white px-8 py-4 rounded-xl font-black uppercase text-xs tracking-widest inline-block shadow-lg hover:bg-blue-600 transition-colors">Back to All Departments</a>
        </div>

    <?php else: ?>

    <!-- ======================================================== -->
    <!-- VIEW 2: ALL DEPARTMENTS GRID (CLEAN URLs)                -->
    <!-- ======================================================== -->
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <nav class="flex mb-8 sm:mb-12 w-full" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2 text-[9px] sm:text-[10px] font-black uppercase tracking-widest">
                <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a></li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-slate-300 mx-1 sm:mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-slate-900">Categories</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- SLeek & Modern Header UI -->
        <div class="mb-12 sm:mb-16 text-center lg:text-left w-full flex flex-col items-center lg:items-start">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 border border-blue-100 mb-4 sm:mb-6 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Discover</span>
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tighter leading-tight mb-4 sm:mb-6">
                Shop by <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">Category.</span>
            </h1>
            <p class="text-slate-500 font-medium text-sm sm:text-base leading-relaxed max-w-2xl mx-auto lg:mx-0">
                Aapki zaroorat ke hisaab se behtareen products dhoondhein. Flagship phones se lekar original accessories tak sab yahan uplabdh hai.
            </p>
        </div>

        <!-- Categories Grid (Using Category Resolve Image Helper) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 lg:gap-10 w-full">
            <?php foreach($all_categories as $cat): ?>
            
            <!-- CLEAN URL IMPLEMENTATION: /category/slug -->
            <a href="<?= SITE_LINK ?>/category/<?= htmlspecialchars($cat['slug']) ?>" class="group animate-on-scroll relative overflow-hidden rounded-[2rem] sm:rounded-[3rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 w-full">
                
                <!-- Category Image Universal Resolver -->
                <img src="<?= htmlspecialchars(resolveImageUrl($cat['image_url'], 'categories', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800')) ?>" 
                     alt="<?= htmlspecialchars($cat['name']) ?>" 
                     class="w-full h-full object-cover opacity-60 group-hover:opacity-80 group-hover:scale-110 transition-transform duration-1000 ease-out cat-img-mask">
                
                <!-- Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                
                <!-- Content Area -->
                <div class="absolute bottom-6 left-6 right-6 sm:bottom-10 sm:left-10 sm:right-10 text-white z-10">
                    <div class="mb-4 sm:mb-6">
                        <?php if(!empty($cat['icon_svg'])): ?>
                            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/10 backdrop-blur-2xl rounded-2xl flex items-center justify-center mb-4 sm:mb-6 border border-white/20 group-hover:bg-blue-600 transition-colors duration-500">
                                <?= $cat['icon_svg'] ?>
                            </div>
                        <?php endif; ?>
                        <h3 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tighter mb-1 sm:mb-2 group-hover:-translate-y-1 transition-transform duration-500"><?= htmlspecialchars($cat['name']) ?></h3>
                        <p class="text-white/60 text-[9px] sm:text-[10px] font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity duration-500">Official Collection</p>
                    </div>
                    
                    <div class="flex items-center gap-2 text-blue-400 font-black text-[9px] sm:text-[10px] uppercase tracking-widest group-hover:text-white transition-colors duration-300">
                        <span>Open Department</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-3 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php endif; ?>
</div>

<script>
    // Smooth Fade-Up Animation Logic
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('translate-y-12', 'opacity-0');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        // Dono Product Cards aur Category Cards par apply karein
        document.querySelectorAll('.animate-on-scroll, .product-card-hover').forEach(el => {
            el.classList.add('transition-all', 'duration-1000', 'ease-out', 'translate-y-12', 'opacity-0');
            observer.observe(el);
        });
    });
</script>

<?php include '../includes/footer.php'; ?>