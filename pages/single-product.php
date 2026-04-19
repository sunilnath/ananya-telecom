<?php
// pages/single-product.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// HELPER FUNCTION: To handle full URLs vs Local filenames safely
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $fallback = 'https://via.placeholder.com/800') {
        if (empty($path)) return $fallback;
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        return rtrim(SITE_LINK, '/') . '/uploads/products/' . ltrim($path, '/');
    }
}

$product_slug = isset($_GET['product']) ? $_GET['product'] : null;

if (!$product_slug) {
    header("Location: " . SITE_LINK . "/shop");
    exit;
}

$is_logged_in = isset($_SESSION['user_id']);

// ==========================================
// 1. FETCH PRODUCT DATA *BEFORE* HEADER 
// ==========================================
try {
    $stmt = $pdo->prepare("
        SELECT p.*, b.name as brand_name, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.slug = ? AND p.status = 'active'
    ");
    $stmt->execute([$product_slug]);
    $product = $stmt->fetch();

    if (!$product) {
        // 404 Handle
        $seo = ['title' => 'Product Not Found | Ananya Telecom', 'robots' => 'noindex'];
        include '../includes/header.php';
        include '../includes/nav.php';
        echo "<div class='min-h-[80vh] flex flex-col items-center justify-center p-10 text-center w-full min-w-0'> 
                <div class='text-6xl mb-6'>🛒</div>
                <h1 class='text-4xl font-black mb-4 text-slate-900 tracking-tighter break-words w-full'>Product Not Found</h1> 
                <p class='text-slate-500 mb-8 font-medium break-words w-full'>Yeh product shayad hata diya gaya hai ya out of stock hai.</p>
                <a href='".SITE_LINK."/shop' class='bg-blue-600 text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-xl shadow-blue-600/20 hover:bg-slate-900 transition-all text-center'>Back to Shop</a>
              </div>";
        include '../includes/footer.php';
        exit;
    }

    $product_id = $product['id'];
    $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];

    // Fetch Images
    $stmtImg = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
    $stmtImg->execute([$product_id]);
    $images = $stmtImg->fetchAll();

    // Fetch Variants
    $stmtVar = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
    $stmtVar->execute([$product_id]);
    $variants = $stmtVar->fetchAll() ?: [];
    
    $colors = array_filter($variants, function($v) { return $v['variant_type'] == 'color'; });
    $storage = array_filter($variants, function($v) { return in_array($v['variant_type'], ['storage', 'size', 'ram']); });

    // Fetch Specs
    $stmtSpec = $pdo->prepare("SELECT * FROM product_specifications WHERE product_id = ? ORDER BY sort_order ASC");
    $stmtSpec->execute([$product_id]);
    $specs = $stmtSpec->fetchAll();

    // Fetch Related
    $stmtRelated = $pdo->prepare("SELECT p.*, pi.image_url as thumb FROM products p LEFT JOIN product_images pi ON p.id=pi.product_id AND pi.is_primary=1 WHERE p.category_id=? AND p.id!=? LIMIT 4");
    $stmtRelated->execute([$product['category_id'], $product_id]);
    $related = $stmtRelated->fetchAll();

} catch (PDOException $e) {
    die("Database Error.");
}

$discount = 0;
if ($product['sale_price'] > 0 && $product['regular_price'] > 0) {
    $discount = round((($product['regular_price'] - $product['sale_price']) / $product['regular_price']) * 100);
}

$js_images = [];
foreach($images as $img) { 
    $js_images[] = resolveImageUrl($img['image_url']); 
}
$primary_image = !empty($js_images) ? $js_images[0] : 'https://via.placeholder.com/800';

// ==========================================
// 🚀 DYNAMIC SEO & E-COMMERCE JSON-LD SETUP
// ==========================================
$current_url = SITE_LINK . '/product/' . $product['slug'];
$clean_desc = trim(strip_tags($product['short_description']));
$p_name_safe = htmlspecialchars(strtolower($product['name']));
$b_name_safe = htmlspecialchars(strtolower($product['brand_name'] ?? ''));

$seo = [
    'title'       => "Buy " . htmlspecialchars($product['name']) . " | Best Price at Ananya Telecom",
    'description' => "Get the " . htmlspecialchars($product['name']) . " for just ₹" . number_format($base_price) . ". " . $clean_desc . " Buy original products at Ananya Telecom, Khusrupur.",
    // 🔥 ENHANCED KEYWORDS: Catching high-intent search queries
    'keywords'    => "{$p_name_safe}, buy {$p_name_safe}, {$p_name_safe} price, {$p_name_safe} specifications, {$b_name_safe} mobile, mobile shop khusrupur, ananya telecom",
    'image'       => $primary_image,
    'url'         => $current_url,
    'type'        => 'product',
    'canonical'   => $current_url,
    'robots'      => 'index, follow, max-image-preview:large',
    'author'      => 'Ananya Telecom',
    // 🔥 OG PRODUCT META TAGS FOR WHATSAPP/FB PREVIEW
    'price_amount'   => $base_price,
    'price_currency' => 'INR',
    'availability'   => ($product['status'] === 'active') ? 'instock' : 'oos'
];

$json_ld = [
    // 1. Breadcrumb Schema
    [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            ["@type" => "ListItem", "position" => 1, "name" => "Home", "item" => SITE_LINK . "/"],
            ["@type" => "ListItem", "position" => 2, "name" => "Shop", "item" => SITE_LINK . "/shop"],
            ["@type" => "ListItem", "position" => 3, "name" => $product['category_name'] ?? 'Category', "item" => SITE_LINK . "/shop?cat=" . ($product['category_slug'] ?? '')],
            ["@type" => "ListItem", "position" => 4, "name" => $product['name'], "item" => $current_url]
        ]
    ],
    // 2. Product Schema (Google Rich Results - Shopping Tab ready)
    [
        "@context" => "https://schema.org/",
        "@type" => "Product",
        "name" => $product['name'],
        "image" => $js_images,
        "description" => $clean_desc,
        "sku" => "PRD-" . $product_id,
        "brand" => [
            "@type" => "Brand",
            "name" => $product['brand_name'] ?? 'Ananya Telecom'
        ],
        "offers" => [
            "@type" => "Offer",
            "url" => $current_url,
            "priceCurrency" => "INR",
            "price" => $base_price,
            "priceValidUntil" => date('Y-m-d', strtotime('+1 year')),
            "itemCondition" => "https://schema.org/NewCondition",
            "availability" => ($product['status'] === 'active') ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
            "seller" => [
                "@type" => "Organization",
                "name" => "Ananya Telecom"
            ]
        ]
    ]
];

// Add AggregateRating if reviews exist
if (isset($product['rating']) && $product['rating'] > 0 && isset($product['reviews_count']) && $product['reviews_count'] > 0) {
    $json_ld[1]["aggregateRating"] = [
        "@type" => "AggregateRating",
        "ratingValue" => $product['rating'],
        "reviewCount" => $product['reviews_count']
    ];
}
// ==========================================

// NOW INCLUDE HEADER SAFELY
include '../includes/header.php';
include '../includes/nav.php';
?>

<style>
    /* Fixed Positioning Context Fix */
    body {
        transform: none !important;
        animation: pageFadeIn 0.5s ease-out forwards !important;
    }
    @keyframes pageFadeIn { from { opacity: 0; } to { opacity: 1; } }

    /* Modern Scrollbars */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    /* Image Zoom */
    .zoom-container { overflow: hidden; cursor: zoom-in; }
    .zoom-container img { transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1); }
    
    /* Variant Styles */
    .variant-btn-active { border-color: #2563eb !important; background-color: #eff6ff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1); }
    .color-dot-active { outline: 2px solid #2563eb; outline-offset: 3px; transform: scale(1.1); }

    /* Button Shine Animation */
    .btn-shine { position: relative; overflow: hidden; }
    .btn-shine::after {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
        transform: skewX(-20deg);
        animation: shine 3s infinite;
    }
    @keyframes shine { 0% { left: -100%; } 20% { left: 200%; } 100% { left: 200%; } }

    /* Toast Animation */
    @keyframes toastSlideUp {
        0% { transform: translate(-50%, 100%); opacity: 0; }
        100% { transform: translate(-50%, 0); opacity: 1; }
    }
    .toast-show {
        display: flex !important;
        animation: toastSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Safe Area Padding for Mobile Bottom Nav */
    .pb-safe { padding-bottom: max(1rem, env(safe-area-inset-bottom)); }

    /* GLOBAL TEXT OVERFLOW FIX */
    p, h1, h2, h3, h4, h5, h6, span, a, div, label, li, td, th {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        word-break: break-word !important;
    }

    /* Rich Text CSS */
    .rich-text-content { color: #334155; line-height: 1.8; font-size: 1.125rem; word-wrap: break-word; overflow-wrap: break-word; max-width: 100%; overflow-x: hidden; }
    .rich-text-content * { max-width: 100%; }
    .rich-text-content h1, .rich-text-content h2, .rich-text-content h3, 
    .rich-text-content h4, .rich-text-content h5, .rich-text-content h6 { 
        font-weight: 900; color: #0f172a; margin-top: 2.5rem; margin-bottom: 1rem; letter-spacing: -0.025em; line-height: 1.3; 
    }
    .rich-text-content h1 { font-size: 2.5rem; }
    .rich-text-content h2 { font-size: 2rem; }
    .rich-text-content h3 { font-size: 1.75rem; }
    .rich-text-content h4 { font-size: 1.5rem; }
    .rich-text-content h5 { font-size: 1.25rem; }
    .rich-text-content h6 { font-size: 1rem; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; }
    .rich-text-content p { margin-bottom: 1.5rem; }
    .rich-text-content strong, .rich-text-content b { color: #0f172a; font-weight: 800; }
    .rich-text-content em, .rich-text-content i { font-style: italic; color: #475569; }
    .rich-text-content a { color: #2563eb; text-decoration: none; font-weight: 600; border-bottom: 2px solid transparent; transition: all 0.2s ease; }
    .rich-text-content a:hover { color: #1d4ed8; border-bottom-color: #1d4ed8; }
    .rich-text-content ul { display: flex; flex-direction: column; gap: 0.75rem; margin: 1.5rem 0; padding: 0; list-style: none; }
    .rich-text-content > ul > li { background: #f8fafc; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid #e2e8f0; font-weight: 500; color: #1e293b; display: flex; align-items: flex-start; gap: 1rem; transition: all 0.3s ease; }
    .rich-text-content > ul > li:hover { background: #fff; border-color: #bfdbfe; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.05); }
    .rich-text-content > ul > li::before { content: "✓"; color: #2563eb; background: #eff6ff; width: 1.75rem; height: 1.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: bold; flex-shrink: 0; }
    .rich-text-content ol { margin: 1.5rem 0; padding-left: 1.25rem; counter-reset: item; display: flex; flex-direction: column; gap: 0.75rem; }
    .rich-text-content ol > li { position: relative; padding-left: 0.5rem; color: #1e293b; font-weight: 500; list-style-type: none; }
    .rich-text-content ol > li::before { content: counter(item) "."; counter-increment: item; position: absolute; left: -1.25rem; font-weight: 900; color: #2563eb; }
    .rich-text-content table { display: block; overflow-x: auto; width: 100%; border-collapse: collapse; text-align: left; margin: 2rem 0; border: 1px solid #e2e8f0; border-radius: 0.5rem; white-space: nowrap; }
    .rich-text-content th { background: #f8fafc; font-weight: 800; color: #0f172a; padding: 1rem 1.25rem; border-bottom: 2px solid #e2e8f0; }
    .rich-text-content td { padding: 1rem 1.25rem; border-bottom: 1px solid #e2e8f0; color: #475569; }
    .rich-text-content tbody tr:nth-child(even) td { background-color: #f8fafc; }
    .rich-text-content img, .rich-text-content video { max-width: 100%; height: auto; border-radius: 1rem; margin: 2rem auto; display: block; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
    .rich-text-content iframe { width: 100%; max-width: 100%; aspect-ratio: 16/9; border-radius: 1rem; border: none; margin: 2rem 0; background: #0f172a; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
    .rich-text-content hr { border: none; border-top: 2px dashed #cbd5e1; margin: 3rem 0; }

    /* Modal Fixes for Dynamic Viewports */
    #gallery-lightbox {
        height: 100dvh !important;
        width: 100vw !important;
    }
</style>

<main class="bg-slate-50 pt-24 sm:pt-32 pb-32 lg:pb-32 pb-40 min-h-screen overflow-x-hidden w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <!-- Premium Breadcrumb -->
        <nav class="flex items-center flex-wrap mb-8 sm:mb-12 text-[10px] sm:text-xs font-black uppercase tracking-widest text-slate-400 w-full min-w-0" aria-label="Breadcrumb">
            <a href="<?= SITE_LINK ?>/" class="hover:text-blue-600 transition-all shrink-0">Home</a> 
            <span class="mx-2 sm:mx-3 opacity-30 shrink-0">/</span> 
            <a href="<?= SITE_LINK ?>/shop" class="hover:text-blue-600 transition-all shrink-0">Shop</a>
            <span class="mx-2 sm:mx-3 opacity-30 shrink-0">/</span> 
            <a href="<?= SITE_LINK ?>/shop?cat=<?= $product['category_slug'] ?? '' ?>" class="hover:text-blue-600 transition-all shrink-0"><?= htmlspecialchars($product['category_name'] ?? 'Category') ?></a>
            <span class="mx-2 sm:mx-3 opacity-30 shrink-0">/</span> 
            <span class="text-slate-900 truncate flex-1 min-w-0" aria-current="page" title="<?= htmlspecialchars($product['name']) ?>"><?= htmlspecialchars($product['name']) ?></span>
        </nav>

        <article class="flex flex-col lg:flex-row gap-12 lg:gap-20 items-start w-full min-w-0">
            
            <!-- 🖼️ Left: Interactive Image Gallery -->
            <div class="w-full lg:w-7/12 flex flex-col gap-6 lg:sticky lg:top-28 z-10 min-w-0">
                <div id="main-image-container" class="zoom-container bg-white rounded-[2rem] sm:rounded-[3rem] border border-slate-200 p-8 sm:p-20 aspect-square flex items-center justify-center relative shadow-sm group w-full overflow-hidden">
                    
                    <?php if(!empty($product['badge_text'])): 
                        // Smart Fallback Colors if DB color is missing
                        $badge_bg = !empty($product['badge_color']) ? htmlspecialchars($product['badge_color']) : '';
                        if(empty($badge_bg)) {
                            $b_text = strtolower($product['badge_text']);
                            if(strpos($b_text, 'sale') !== false || strpos($b_text, 'off') !== false) $badge_bg = 'bg-gradient-to-r from-red-500 to-rose-600 shadow-red-500/30';
                            elseif(strpos($b_text, 'new') !== false) $badge_bg = 'bg-gradient-to-r from-blue-500 to-indigo-600 shadow-blue-500/30';
                            elseif(strpos($b_text, 'hot') !== false || strpos($b_text, 'trend') !== false) $badge_bg = 'bg-gradient-to-r from-orange-500 to-amber-500 shadow-orange-500/30';
                            elseif(strpos($b_text, 'best') !== false || strpos($b_text, 'top') !== false) $badge_bg = 'bg-gradient-to-r from-emerald-500 to-teal-500 shadow-emerald-500/30';
                            else $badge_bg = 'bg-gradient-to-r from-slate-800 to-slate-900 shadow-slate-900/30';
                        }
                    ?>
                        <span class="absolute top-4 left-4 sm:top-8 sm:left-8 <?= $badge_bg ?> text-white text-[10px] font-black px-4 py-2 rounded-xl uppercase tracking-widest z-10 shadow-xl border border-white/20 max-w-[80%] truncate break-words">
                            <?= htmlspecialchars($product['badge_text']) ?>
                        </span>
                    <?php endif; ?>
                    
                    <!-- 🔥 LCP FIX: fetchpriority="high" and loading="eager" on main ATF image -->
                    <img id="main-product-image" 
                         src="<?= htmlspecialchars($primary_image) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?> - Buy Online at Ananya Telecom"
                         title="<?= htmlspecialchars($product['name']) ?>"
                         fetchpriority="high"
                         loading="eager"
                         class="w-full h-full object-contain mix-blend-multiply drop-shadow-2xl transition-transform duration-500">
                    
                    <button onclick="openLightbox()" aria-label="Zoom Image" class="absolute bottom-4 right-4 sm:bottom-8 sm:right-8 bg-white/90 backdrop-blur-md w-10 h-10 sm:w-14 sm:h-14 rounded-full shadow-2xl flex items-center justify-center text-slate-500 hover:text-blue-600 transition-all scale-90 group-hover:scale-100 opacity-0 group-hover:opacity-100 lg:flex hidden">
                        <svg class="w-5 h-5 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                    </button>
                </div>

                <div class="flex gap-4 overflow-x-auto no-scrollbar snap-x pb-4 w-full">
                    <?php foreach($images as $idx => $img): 
                        $full_img_url = htmlspecialchars(resolveImageUrl($img['image_url']));
                    ?>
                        <button onclick="changeImg('<?= $full_img_url ?>', this)" 
                                aria-label="View product image thumbnail <?= $idx + 1 ?>"
                                class="thumb-btn flex-shrink-0 w-20 h-20 sm:w-28 sm:h-28 bg-white rounded-[1.5rem] sm:rounded-3xl border-2 snap-center transition-all p-2 sm:p-3 <?= $idx==0?'border-blue-600 ring-4 ring-blue-50':'border-slate-100' ?>">
                            <img src="<?= $full_img_url ?>" alt="<?= htmlspecialchars($product['name']) ?> thumbnail <?= $idx + 1 ?>" loading="lazy" decoding="async" class="w-full h-full object-contain mix-blend-multiply pointer-events-none">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 📄 Right: Detailed Info & Selection -->
            <div class="w-full lg:w-5/12 min-w-0">
                <div class="mb-10 w-full min-w-0">
                    <div class="flex items-center flex-wrap gap-3 mb-5 w-full">
                        <?php if($product['created_at'] > date('Y-m-d H:i:s', strtotime('-30 days'))): ?>
                            <span class="bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white text-[10px] font-black px-3 py-1.5 rounded-lg flex items-center gap-1 shadow-lg shadow-violet-500/30 border border-white/20 shrink-0">NEW ARRIVAL</span>
                        <?php endif; ?>
                        <span class="text-slate-400 font-black text-[10px] uppercase tracking-[0.2em] break-words flex-1 min-w-0"><?= htmlspecialchars($product['brand_name'] ?? '') ?></span>
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-black tracking-tighter text-slate-900 leading-[1.1] mb-6 w-full break-words"><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <?php if (isset($product['rating']) && $product['rating'] > 0): ?>
                    <div class="flex items-center gap-2 mb-6">
                        <span class="bg-amber-100 text-amber-600 text-xs font-black px-2 py-1 rounded-md flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg> <?= number_format($product['rating'], 1) ?></span>
                        <span class="text-xs text-slate-500 font-bold">(<?= number_format($product['reviews_count'] ?? 0) ?> Reviews)</span>
                    </div>
                    <?php endif; ?>

                    <p class="text-slate-500 font-bold text-lg lg:text-xl leading-relaxed w-full break-words"><?= htmlspecialchars($product['short_description']) ?></p>
                </div>

                <!-- Price Card -->
                <div class="bg-white rounded-[2.5rem] border border-slate-200 p-8 sm:p-10 mb-10 shadow-sm relative overflow-hidden group w-full min-w-0">
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-blue-600/5 rounded-full blur-3xl group-hover:bg-blue-600/10 transition-all"></div>
                    <div class="flex flex-col gap-2 relative z-10 w-full">
                        <span class="text-[10px] font-black text-blue-600 uppercase tracking-[0.3em] break-words w-full">Exclusive Offer Price</span>
                        <div class="flex items-baseline gap-4 flex-wrap w-full min-w-0">
                            <span id="display-price" class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tighter break-words max-w-full" data-base="<?= floatval($base_price) ?>">₹<?= number_format($base_price) ?></span>
                            <?php if($product['sale_price'] > 0): ?>
                                <span class="text-xl sm:text-2xl text-slate-300 line-through font-bold break-words max-w-full">₹<?= number_format($product['regular_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if($discount > 0): ?>
                            <div class="mt-4 flex flex-wrap items-center gap-3 w-full">
                                <span class="bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-[11px] font-black px-4 py-1.5 rounded-full shadow-lg shadow-emerald-500/30 border border-emerald-400/20 shrink-0">YOU SAVE <?= $discount ?>%</span>
                                <span class="text-xs font-bold text-slate-400 italic break-words flex-1 min-w-0">*Stock limited, buy now.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Variant Selection -->
                <div class="space-y-12 mb-12 w-full min-w-0">
                    <?php if(!empty($colors)): ?>
                    <div class="w-full min-w-0">
                        <div class="flex items-center justify-between mb-5 px-1 w-full flex-wrap gap-2">
                            <h4 class="text-[11px] font-black uppercase tracking-widest text-slate-400">Select Finish</h4>
                            <span id="selected-color-name" class="text-xs font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-lg border border-blue-100 break-words max-w-[60%] text-right">Pick a Color</span>
                        </div>
                        <div class="flex flex-wrap gap-5 w-full" role="radiogroup" aria-label="Color Selection">
                            <?php foreach($colors as $c): ?>
                                <button onclick="selectVariant('color', '<?= htmlspecialchars($c['variant_name'], ENT_QUOTES) ?>', 0, this)" 
                                        role="radio"
                                        aria-checked="false"
                                        class="color-btn w-12 h-12 rounded-full border-4 border-white shadow-xl cursor-pointer transition-all hover:scale-110 active:scale-95 shrink-0 focus:outline-none focus:ring-4 focus:ring-blue-500/50" 
                                        style="background-color: <?= htmlspecialchars($c['variant_value']) ?>;" 
                                        title="<?= htmlspecialchars($c['variant_name']) ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($storage)): ?>
                    <div class="w-full min-w-0">
                        <h4 class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-5 px-1 break-words">Configuration</h4>
                        <div class="grid grid-cols-2 gap-4 w-full min-w-0" role="radiogroup" aria-label="Storage Selection">
                            <?php foreach($storage as $st): ?>
                                <button onclick="selectVariant('storage', '<?= htmlspecialchars($st['variant_name'], ENT_QUOTES) ?>', <?= floatval($st['price_adjustment']) ?>, this)" 
                                        role="radio"
                                        aria-checked="false"
                                        class="storage-btn border-2 border-slate-200 bg-white p-5 sm:p-6 rounded-[1.5rem] sm:rounded-3xl font-black text-sm transition-all hover:border-blue-600 hover:shadow-lg flex flex-col items-center justify-center text-center w-full min-w-0 break-words focus:outline-none focus:ring-4 focus:ring-blue-500/50">
                                    <span class="text-slate-900 text-sm sm:text-lg break-words w-full"><?= htmlspecialchars($st['variant_name']) ?></span>
                                    <?php if($st['price_adjustment'] > 0): ?>
                                        <span class="text-[10px] text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-md mt-2 font-black inline-block break-words max-w-full">+₹<?= number_format($st['price_adjustment']) ?></span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Desktop Actions -->
                <div class="hidden lg:flex gap-4 w-full">
                    <button onclick="handleOrder('add')" class="flex-1 bg-white text-slate-900 border-2 border-slate-900 h-20 rounded-[1.5rem] sm:rounded-3xl font-black text-xs uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all flex justify-center items-center gap-3 active:scale-95 px-2 text-center focus:outline-none focus:ring-4 focus:ring-slate-900/30">
                        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        Add to Cart
                    </button>
                    <button onclick="handleOrder('buy')" class="flex-[1.5] bg-blue-600 text-white h-20 rounded-[1.5rem] sm:rounded-3xl font-black text-xs uppercase tracking-widest shadow-2xl shadow-blue-600/30 hover:bg-blue-700 transition-all flex justify-center items-center gap-3 active:scale-95 btn-shine px-2 text-center focus:outline-none focus:ring-4 focus:ring-blue-600/50">
                        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Instant Checkout
                    </button>
                </div>
            </div>
        </article>

        <!-- 🚀 MODERN TABS: FEATURES & SPECS 🚀 -->
        <section class="mt-20 lg:mt-32 w-full min-w-0">
            <div class="flex items-center justify-start sm:justify-center gap-2 sm:gap-4 mb-8 sm:mb-10 overflow-x-auto no-scrollbar w-full" id="product-tabs" role="tablist">
                <button data-target="desc-pane" role="tab" aria-selected="true" class="tab-btn py-4 sm:py-5 px-6 sm:px-12 rounded-[1rem] sm:rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-all bg-white shadow-sm border-2 border-blue-600 text-blue-600 whitespace-nowrap shrink-0">Description</button>
                <button data-target="specs-pane" role="tab" aria-selected="false" class="tab-btn py-4 sm:py-5 px-6 sm:px-12 rounded-[1rem] sm:rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-all bg-white shadow-sm border-2 border-transparent text-slate-400 hover:text-slate-900 whitespace-nowrap shrink-0">Specs</button>
            </div>

            <div class="bg-white rounded-[2rem] sm:rounded-[3.5rem] border border-slate-200 p-6 sm:p-14 lg:p-20 shadow-sm min-h-[400px] w-full min-w-0 overflow-hidden">
                <!-- Pane 1: Rich Description -->
                <div id="desc-pane" role="tabpanel" class="tab-pane rich-text-content max-w-4xl mx-auto w-full min-w-0">
                    <?php 
                    if(!empty($product['long_description'])) {
                        $description = nl2br(str_replace(['\r\n', '\r', '\n'], "\n", $product['long_description']));
                        echo $description;
                    } else {
                        echo "<div class='text-center py-20 text-slate-400 italic uppercase font-black break-words w-full'>Experience coming soon.</div>";
                    }
                    ?>
                </div>

                <!-- Pane 2: Stylish Specifications -->
                <div id="specs-pane" role="tabpanel" class="tab-pane hidden w-full min-w-0">
                    <div class="max-w-4xl mx-auto w-full min-w-0">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-1 w-full min-w-0">
                            <?php if(!empty($specs)): ?>
                                <?php foreach($specs as $spec): ?>
                                    <div class="flex items-center justify-between py-4 border-b border-slate-200/60 hover:bg-blue-50/50 transition-colors px-2 sm:px-4 rounded-xl group w-full min-w-0 gap-4">
                                        <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-blue-600 transition-colors break-words flex-1 min-w-0"><?= htmlspecialchars($spec['spec_key']) ?></span>
                                        <span class="text-sm sm:text-base font-black text-slate-900 text-right break-words flex-[1.5] min-w-0 leading-tight"><?= htmlspecialchars($spec['spec_value']) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-span-full py-20 text-center text-slate-400 italic break-words w-full">No specific specs found for this model.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Products -->
        <?php if(!empty($related)): ?>
        <section class="mt-24 lg:mt-32 w-full min-w-0">
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter mb-8 sm:mb-12 flex items-center gap-4 break-words">
                Recommended For You
                <span class="h-1 bg-blue-600 flex-1 rounded-full opacity-10 hidden sm:block min-w-0"></span>
            </h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-10 w-full min-w-0">
                <?php foreach($related as $r): ?>
                    <a href="<?= SITE_LINK ?>/product/<?= htmlspecialchars($r['slug']) ?>" class="group bg-white rounded-[1.5rem] sm:rounded-[2.5rem] p-4 sm:p-6 border border-slate-100 hover:shadow-2xl transition-all duration-700 flex flex-col h-full w-full min-w-0">
                        <div class="aspect-square bg-slate-50/50 rounded-[1rem] sm:rounded-[2rem] mb-6 sm:mb-8 p-4 sm:p-6 overflow-hidden relative w-full">
                            <img src="<?= htmlspecialchars(resolveImageUrl($r['thumb'], 'https://via.placeholder.com/400')) ?>" alt="<?= htmlspecialchars($r['name']) ?>" loading="lazy" decoding="async" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-all duration-700">
                        </div>
                        <h4 class="text-sm sm:text-lg font-black text-slate-900 mb-2 truncate group-hover:text-blue-600 transition-colors w-full break-words max-w-full block" title="<?= htmlspecialchars($r['name']) ?>"><?= htmlspecialchars($r['name']) ?></h4>
                        <p class="text-blue-600 font-black text-lg sm:text-xl mt-auto break-words w-full">₹<?= number_format($r['sale_price'] > 0 ? $r['sale_price'] : $r['regular_price']) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>

<!-- 📱 MOBILE STICKY BOTTOM BAR (Updated with ID & transition classes) -->
<div id="mobile-bottom-bar" class="lg:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-xl border-t border-slate-200 p-4 z-[80] flex gap-3 shadow-[0_-15px_40px_rgba(0,0,0,0.1)] pb-safe overflow-hidden transition-transform duration-300 ease-in-out">
    <button onclick="handleOrder('add')" class="flex-1 bg-white text-slate-900 border-2 border-slate-900 h-14 rounded-2xl font-black text-[11px] uppercase tracking-widest active:scale-95 transition-all text-center px-2">
        Bag
    </button>
    <button onclick="handleOrder('buy')" class="flex-[2] bg-blue-600 text-white h-14 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl active:scale-95 transition-all btn-shine text-center px-2">
        Buy Now
    </button>
</div>

<!-- Success Toast with View Cart Button -->
<!-- Positioned smartly so it doesn't overlap the mobile bottom bar -->
<div id="cart-toast" class="fixed bottom-[100px] lg:bottom-12 left-1/2 -translate-x-1/2 z-[250] bg-slate-950 text-white px-5 sm:px-6 py-4 rounded-[2rem] shadow-2xl flex items-center justify-between gap-4 sm:gap-6 hidden w-[90vw] max-w-[360px]" role="alert">
    <div class="flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
        <div class="toast-icon-box w-10 h-10 bg-emerald-500 rounded-2xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <div class="min-w-0 flex-1">
            <p id="toast-message-text" class="text-sm font-black tracking-tight leading-none mb-1 truncate break-words">Success!</p>
            <p class="text-[9px] sm:text-[10px] text-slate-400 font-bold uppercase tracking-widest truncate break-words">Added to your bag</p>
        </div>
    </div>
    <a href="<?= SITE_LINK ?>/cart" id="toast-view-cart-btn" class="bg-blue-600 hover:bg-blue-500 text-white px-4 sm:px-5 py-2.5 sm:py-3 rounded-2xl text-[9px] sm:text-[10px] font-black uppercase tracking-widest transition-all shrink-0 text-center">
        View Bag
    </a>
</div>

<!-- 🖼️ MODAL: Fixed Lightbox -->
<div id="gallery-lightbox" class="fixed inset-0 z-[9999] bg-slate-950/98 flex flex-col items-center justify-center opacity-0 invisible transition-all duration-300 backdrop-blur-2xl w-screen h-[100dvh]" aria-modal="true" role="dialog" onclick="if(event.target.tagName !== 'IMG') closeLightbox()">
    <button id="lightbox-close" onclick="closeLightbox()" aria-label="Close Image Preview" class="absolute top-4 right-4 sm:top-8 sm:right-8 w-10 h-10 sm:w-14 sm:h-14 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-all shadow-xl z-[10000] cursor-pointer shrink-0 focus:outline-none focus:ring-4 focus:ring-red-500/50">
        <svg class="w-5 h-5 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
    <div class="w-full h-full p-4 sm:p-20 flex items-center justify-center pointer-events-none">
        <img id="lightbox-img" src="" alt="Enlarged Product Image" class="max-w-full max-h-[85vh] object-contain transition-all duration-500 transform select-none drop-shadow-2xl rounded-[1rem] sm:rounded-3xl pointer-events-auto">
    </div>
</div>

<script>
    const jsImages = <?= json_encode($js_images ?: []) ?>;
    const basePrice = <?= floatval($base_price) ?>;
    const isLogged = <?= $is_logged_in ? 'true' : 'false' ?>;
    const hasColor = <?= !empty($colors) ? 'true' : 'false' ?>;
    const hasStorage = <?= !empty($storage) ? 'true' : 'false' ?>;
    const siteLink = "<?= SITE_LINK ?>";
    const productId = <?= intval($product_id) ?>;

    document.addEventListener('DOMContentLoaded', () => {
        // Tab System with Accessibility
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-target');
                tabBtns.forEach(b => {
                    b.classList.remove('border-blue-600', 'text-blue-600');
                    b.classList.add('border-transparent', 'text-slate-400');
                    b.setAttribute('aria-selected', 'false');
                });
                btn.classList.add('border-blue-600', 'text-blue-600');
                btn.classList.remove('border-transparent', 'text-slate-400');
                btn.setAttribute('aria-selected', 'true');

                tabPanes.forEach(pane => pane.classList.add('hidden'));
                document.getElementById(target).classList.remove('hidden');
            });
        });

        // Desktop Zoom
        const mainImgContainer = document.getElementById('main-image-container');
        const mainImg = document.getElementById('main-product-image');
        mainImgContainer.addEventListener('mousemove', (e) => {
            if(window.innerWidth > 1024) {
                const { left, top, width, height } = mainImgContainer.getBoundingClientRect();
                const x = ((e.clientX - left) / width) * 100;
                const y = ((e.clientY - top) / height) * 100;
                mainImg.style.transformOrigin = `${x}% ${y}%`;
                mainImg.style.transform = 'scale(1.8)';
            }
        });
        mainImgContainer.addEventListener('mouseleave', () => {
            mainImg.style.transformOrigin = 'center center';
            mainImg.style.transform = 'scale(1)';
        });

        // Intersection Observer to auto-hide mobile bottom bar when reaching footer
        const mobileBar = document.getElementById('mobile-bottom-bar');
        const footerTrigger = document.getElementById('footer-trigger');
        if (mobileBar && footerTrigger && window.IntersectionObserver) {
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    mobileBar.style.transform = 'translateY(100%)';
                } else {
                    mobileBar.style.transform = 'translateY(0)';
                }
            }, { rootMargin: '0px' });
            observer.observe(footerTrigger);
        }
    });

    let selectedColor = null;
    let selectedStorage = null;

    function changeImg(url, el) {
        document.getElementById('main-product-image').src = url;
        document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('border-blue-600', 'ring-4', 'ring-blue-50'));
        el.classList.add('border-blue-600', 'ring-4', 'ring-blue-50');
    }

    function selectVariant(type, name, adjustment, el) {
        if(type === 'color') {
            selectedColor = name;
            document.getElementById('selected-color-name').innerText = name;
            document.querySelectorAll('.color-btn').forEach(b => {
                b.classList.remove('color-dot-active');
                b.setAttribute('aria-checked', 'false');
            });
            el.classList.add('color-dot-active');
            el.setAttribute('aria-checked', 'true');
        } else {
            selectedStorage = name;
            document.querySelectorAll('.storage-btn').forEach(b => {
                b.classList.remove('variant-btn-active');
                b.setAttribute('aria-checked', 'false');
            });
            el.classList.add('variant-btn-active');
            el.setAttribute('aria-checked', 'true');
            // Update Price Dynamically
            document.getElementById('display-price').innerText = '₹' + (basePrice + adjustment).toLocaleString('en-IN');
        }
    }

    function handleOrder(action) {
        if(!isLogged) { window.location.href = siteLink + "/auth"; return; }
        if((hasColor && !selectedColor) || (hasStorage && !selectedStorage)) {
            showToast("Option Select Karein!", "error");
            return;
        }
        const variantStr = (selectedColor || '') + (selectedColor && selectedStorage ? ' - ' : '') + (selectedStorage || '');
        if(action === 'add') {
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('id', productId);
            formData.append('variant', variantStr);
            formData.append('quantity', 1);
            fetch(siteLink + '/cart', { method: 'POST', body: formData, headers: {'X-Requested-With': 'XMLHttpRequest'} })
            .then(r => r.json()).then(d => { if(d.status === 'success') showToast("Added to Bag!", "success"); });
        } else {
            // SECURE FIX: Send direct checkout data to backend via AJAX instead of URL parameters
            const formData = new FormData();
            formData.append('action', 'direct_checkout');
            formData.append('id', productId);
            formData.append('variant', variantStr);
            formData.append('quantity', 1);
            
            fetch(siteLink + '/cart', { method: 'POST', body: formData, headers: {'X-Requested-With': 'XMLHttpRequest'} })
            .then(r => r.json())
            .then(d => { 
                if(d.status === 'success') {
                    window.location.href = siteLink + "/checkout";
                } else {
                    showToast("Error processing checkout", "error");
                }
            })
            .catch(e => {
                console.error("Checkout Error:", e);
                showToast("System error. Please try again.", "error");
            });
        }
    }

    let toastTimeout;
    function showToast(msg, type) {
        const toast = document.getElementById('cart-toast');
        const iconBox = toast.querySelector('.toast-icon-box');
        document.getElementById('toast-message-text').innerText = msg;
        if(type === 'error') iconBox.classList.replace('bg-emerald-500', 'bg-red-500');
        else iconBox.classList.replace('bg-red-500', 'bg-emerald-500');
        
        toast.classList.remove('hidden');
        toast.classList.add('toast-show');
        
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => { 
            toast.classList.remove('toast-show');
            setTimeout(() => { toast.classList.add('hidden'); }, 400); // Wait for transition to finish
        }, 4000);
    }

    // Modal logic
    const lightbox = document.getElementById('gallery-lightbox');
    function openLightbox() { 
        document.getElementById('lightbox-img').src = document.getElementById('main-product-image').src;
        lightbox.classList.remove('invisible', 'opacity-0');
        document.body.style.overflow = 'hidden'; 
    }
    function closeLightbox() { 
        lightbox.classList.add('invisible', 'opacity-0');
        document.body.style.overflow = ''; 
    }
    
    // Add touch support to open lightbox on mobile when tapping the image
    document.getElementById('main-image-container').addEventListener('click', () => {
        if(window.innerWidth <= 1024) openLightbox();
    });
    document.getElementById('main-image-container').addEventListener('dblclick', () => {
        if(window.innerWidth > 1024) openLightbox();
    });
    
    // Escape key closes Lightbox
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !lightbox.classList.contains('invisible')) {
            closeLightbox();
        }
    });
</script>

<!-- Wrapper element to detect footer visibility accurately without bug -->
<div id="footer-trigger" class="w-full">
    <?php include '../includes/footer.php'; ?>
</div>