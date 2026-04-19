<?php
// pages/single-product.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// HELPER FUNCTION: Smart Image Resolver
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $fallback = 'https://via.placeholder.com/800x800?text=No+Image') {
        if (empty($path)) return $fallback;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        
        if (strpos($path, '/') !== false) {
            return rtrim(SITE_LINK, '/') . '/uploads/' . ltrim($path, '/');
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

try {
    // 1. Fetch ALL Product Data Columns from DB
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
        $seo = ['title' => 'Product Not Found | Ananya Telecom', 'robots' => 'noindex'];
        include '../includes/header.php';
        include '../includes/nav.php';
        echo "<div class='min-h-[80vh] flex flex-col items-center justify-center p-10 text-center w-full bg-[#fbfbfd]'> 
                <div class='text-6xl mb-6'>🛍️</div>
                <h1 class='text-3xl font-semibold mb-4 text-[#1d1d1f] tracking-tight'>Product Not Found</h1> 
                <p class='text-[#86868b] mb-8 font-medium text-base'>Yeh product shayad hata diya gaya hai ya out of stock hai.</p>
                <a href='".SITE_LINK."/shop' class='bg-[#0071e3] text-white px-8 py-3 rounded-full font-semibold text-sm shadow-md hover:bg-[#0077ED] transition-colors'>Back to Shop</a>
              </div>";
        include '../includes/footer.php';
        exit;
    }

    $product_id = $product['id'];
    $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];

    // 🚀 SEO Calculation logic
    $discount = 0;
    if ($product['sale_price'] > 0 && $product['regular_price'] > 0) {
        $discount = round((($product['regular_price'] - $product['sale_price']) / $product['regular_price']) * 100);
    }

    // EMI calculation fallback for UI
    $emi_start = round($base_price / 6); 

    // Parse JSON data columns
    $highlights = json_decode($product['highlights'] ?? '[]', true) ?: [];
    
    // Auto-fill highlights if empty to cover space and build trust
    if(empty($highlights)) {
        $highlights = [
            "100% Original & Authentic product",
            "Comes with valid brand warranty",
            "GST invoice available for claim",
            "Securely packed for safe delivery"
        ];
    }

    $features_cards = json_decode($product['features'] ?? '[]', true) ?: [];
    $story_blocks = json_decode($product['long_description'] ?? '[]', true) ?: [];

    // Fetch Images
    $stmtImg = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
    $stmtImg->execute([$product_id]);
    $images = $stmtImg->fetchAll();
    
    $js_images = [];
    foreach($images as $img) { 
        $js_images[] = resolveImageUrl($img['image_url']); 
    }
    $primary_image = !empty($js_images) ? $js_images[0] : 'https://via.placeholder.com/800';

    // Fetch Variants
    $stmtVar = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
    $stmtVar->execute([$product_id]);
    $variants = $stmtVar->fetchAll() ?: [];
    $colors = array_filter($variants, fn($v) => $v['variant_type'] == 'color');
    $storage = array_filter($variants, fn($v) => $v['variant_type'] == 'storage');

    // Fetch Specs
    $stmtSpec = $pdo->prepare("SELECT * FROM product_specifications WHERE product_id = ? ORDER BY sort_order ASC");
    $stmtSpec->execute([$product_id]);
    $grouped_specs = [];
    foreach($stmtSpec->fetchAll() as $sp) {
        $grp = $sp['group_name'] ?: 'General Specifications';
        $grouped_specs[$grp][] = $sp;
    }

    // Fetch Related Products
    $stmtRelated = $pdo->prepare("
        SELECT p.*, c.name as category_name, 
        (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC LIMIT 1) as thumb
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
        ORDER BY RAND() LIMIT 4
    ");
    $stmtRelated->execute([$product['category_id'], $product_id]);
    $related_products = $stmtRelated->fetchAll();

    // ==========================================
    // 🚀 ADVANCED SEO & E-COMMERCE JSON-LD (BOOSTED)
    // ==========================================
    $current_url = SITE_LINK . '/product/' . $product['slug'];
    $clean_desc = trim(strip_tags($product['short_description']));
    $p_name_safe = htmlspecialchars($product['name']);
    $b_name_safe = htmlspecialchars($product['brand_name'] ?? 'Ananya Telecom');

    $seo = [
        'title'          => "Buy " . $p_name_safe . " | Best Price at Ananya Telecom",
        'description'    => "Get the " . $p_name_safe . " for just ₹" . number_format($base_price) . ". " . $clean_desc . " 100% Original products at Ananya Telecom.",
        'keywords'       => strtolower("{$p_name_safe}, buy {$p_name_safe}, {$p_name_safe} price, {$p_name_safe} specifications, {$b_name_safe} mobile, khusrupur, ananya telecom"),
        'image'          => $primary_image,
        'url'            => $current_url,
        'type'           => 'product',
        'canonical'      => $current_url,
        'robots'         => 'index, follow, max-image-preview:large',
        'author'         => 'Ananya Telecom',
        'price_amount'   => $base_price,
        'price_currency' => 'INR',
        'availability'   => ($product['status'] === 'active') ? 'instock' : 'oos'
    ];

    $json_ld = [
        [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                ["@type" => "ListItem", "position" => 1, "name" => "Home", "item" => SITE_LINK . "/"],
                ["@type" => "ListItem", "position" => 2, "name" => "Shop", "item" => SITE_LINK . "/shop"],
                ["@type" => "ListItem", "position" => 3, "name" => $product['category_name'] ?? 'Category', "item" => SITE_LINK . "/shop?cat=" . ($product['category_slug'] ?? '')],
                ["@type" => "ListItem", "position" => 4, "name" => $p_name_safe, "item" => $current_url]
            ]
        ],
        [
            "@context" => "https://schema.org/",
            "@type" => "Product",
            "name" => $p_name_safe,
            "image" => $js_images,
            "description" => $clean_desc,
            "sku" => "PRD-" . $product_id,
            "mpn" => $product['slug'],
            "brand" => [
                "@type" => "Brand",
                "name" => $b_name_safe
            ],
            "offers" => [
                "@type" => "Offer",
                "url" => $current_url,
                "priceCurrency" => "INR",
                "price" => $base_price,
                "priceValidUntil" => date('Y-m-d', strtotime('+1 year')),
                "itemCondition" => "https://schema.org/NewCondition",
                "availability" => ($product['status'] === 'active') ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
                "hasMerchantReturnPolicy" => [
                    "@type" => "MerchantReturnPolicy",
                    "applicableCountry" => "IN",
                    "returnPolicyCategory" => "https://schema.org/MerchantReturnFiniteReturnPeriod",
                    "merchantReturnDays" => 7,
                    "returnMethod" => "https://schema.org/ReturnByMail",
                    "returnFees" => "https://schema.org/FreeReturn"
                ],
                "shippingDetails" => [
                    "@type" => "OfferShippingDetails",
                    "shippingRate" => [
                        "@type" => "MonetaryAmount",
                        "value" => 0,
                        "currency" => "INR"
                    ],
                    "shippingDestination" => [
                        "@type" => "DefinedRegion",
                        "addressCountry" => "IN"
                    ]
                ],
                "seller" => [
                    "@type" => "Organization",
                    "name" => "Ananya Telecom"
                ]
            ]
        ]
    ];

    if (isset($product['rating']) && $product['rating'] > 0) {
        $json_ld[1]["aggregateRating"] = [
            "@type" => "AggregateRating",
            "ratingValue" => $product['rating'],
            "reviewCount" => max(1, $product['reviews_count']),
            "bestRating" => 5,
            "worstRating" => 1
        ];
    }
    // ==========================================

} catch (PDOException $e) { die("Database Error."); }

include '../includes/header.php';
include '../includes/nav.php';
?>

<style>
    /* PREMIUM APPLE-STYLE CSS */
    :root {
        --apple-bg: #f5f5f7;
        --apple-text: #1d1d1f;
        --apple-muted: #86868b;
        --apple-blue: #0071e3;
        --apple-border: #e5e5ea; 
    }
    
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }

    /* Custom Variants Styling Fixed */
    .variant-active { 
        border-color: var(--apple-blue) !important; 
        background-color: rgba(0, 113, 227, 0.03) !important; 
    }
    .color-active { 
        /* Premium fixed border issue by using multiple box-shadows */
        box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px var(--apple-blue) !important;
        transform: scale(1.05);
    }
    
    /* Typography Overrides */
    .block-heading { font-size: clamp(1.5rem, 3vw, 2.5rem); font-weight: 600; letter-spacing: -0.01em; color: var(--apple-text); line-height: 1.1; margin-top: 3rem; margin-bottom: 1.5rem; }
    .block-paragraph { font-size: clamp(1rem, 1.2vw, 1.1rem); line-height: 1.6; color: var(--apple-muted); margin-bottom: 1.5rem; font-weight: 400; }
    
    /* Buttons */
    .btn-action { 
        height: 54px; 
        border-radius: 999px; /* Fully rounded pill */
        font-weight: 600; 
        font-size: 15px; 
        transition: all 0.2s ease; 
        letter-spacing: 0.01em;
    }
    .btn-action:active { transform: scale(0.98); }

    /* Lightbox */
    #lightbox-modal.active { opacity: 1; visibility: visible; pointer-events: auto; }
    #lightbox-modal.active img { transform: scale(1); }
    
    /* Hover Effects */
    .product-card-hover { transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    .product-card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.06); }

    /* iOS Style Toast */
    #custom-toast {
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        transform: translate(-50%, -150%);
        opacity: 0;
    }
    #custom-toast.show {
        transform: translate(-50%, 20px);
        opacity: 1;
    }
</style>

<!-- 🍞 iOS-STYLE TOP TOAST NOTIFICATION -->
<div id="custom-toast" class="fixed top-0 left-1/2 -translate-x-1/2 z-[10005] w-auto min-w-[300px] max-w-sm bg-[rgba(255,255,255,0.85)] text-[#1d1d1f] rounded-[2rem] px-5 py-3 shadow-[0_8px_32px_rgba(0,0,0,0.12)] flex items-center gap-4 backdrop-blur-xl border border-white/50">
    <div id="toast-icon-wrapper" class="w-8 h-8 rounded-full flex items-center justify-center shrink-0">
        <!-- Icon injected by JS -->
    </div>
    <div class="flex-1 min-w-0 pt-0.5">
        <p id="toast-title" class="text-[15px] font-semibold truncate leading-tight"></p>
        <p id="toast-desc" class="text-[13px] text-[#86868b] font-medium truncate"></p>
    </div>
</div>

<main class="bg-white pt-24 sm:pt-28 pb-20 min-h-screen w-full overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb (Minimalist) -->
        <nav class="flex items-center gap-2 text-[13px] font-medium text-[#86868b] mb-8 overflow-x-auto no-scrollbar whitespace-nowrap py-1">
            <a href="<?= SITE_LINK ?>/" class="hover:text-[#1d1d1f] transition-colors">Home</a>
            <span class="opacity-50">›</span>
            <a href="<?= SITE_LINK ?>/shop" class="hover:text-[#1d1d1f] transition-colors">Shop</a>
            <span class="opacity-50">›</span>
            <span class="text-[#1d1d1f]"><?= htmlspecialchars($product['name']) ?></span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start mb-24">
            
            <!-- 🖼️ Gallery Pane & Highlights (Left Column) -->
            <div class="w-full lg:w-[48%] lg:sticky lg:top-24 flex flex-col gap-5">
                <!-- Gallery Box -->
                <div class="border border-[#e5e5ea] bg-white rounded-[2rem] p-2 shadow-sm relative">
                    <div onclick="openLightbox()" class="bg-[#fbfbfd] rounded-[1.5rem] p-8 sm:p-12 aspect-square flex items-center justify-center relative group cursor-zoom-in transition-all overflow-hidden border border-[#e5e5ea]/50">
                        <img id="main-image" src="<?= $primary_image ?>" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 ease-out group-hover:scale-105" alt="<?= htmlspecialchars($product['name']) ?>">
                        
                        <?php if(!empty($product['badge_text'])): ?>
                            <span class="absolute top-6 left-6 <?= $product['badge_color'] ?: 'bg-gradient-to-r from-[#ff3b30] to-[#ff6961]' ?> text-white text-[11px] font-semibold px-4 py-1.5 rounded-full z-10 shadow-sm tracking-wide">
                                <?= htmlspecialchars($product['badge_text']) ?>
                            </span>
                        <?php endif; ?>

                        <div class="absolute bottom-6 right-6 bg-white/80 backdrop-blur-md p-3 rounded-full opacity-0 group-hover:opacity-100 transition-all border border-[#e5e5ea] shadow-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#1d1d1f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                        </div>
                    </div>
                    
                    <!-- Scrollable Thumbnails -->
                    <div class="flex justify-start sm:justify-center gap-3 mt-3 overflow-x-auto no-scrollbar snap-x pb-2 px-2">
                        <?php foreach($images as $idx => $img): $url = resolveImageUrl($img['image_url']); ?>
                            <button onclick="updateMainImg('<?= $url ?>', this, <?= $idx ?>)" class="thumb-btn flex-shrink-0 w-16 h-16 sm:w-20 sm:h-20 bg-[#fbfbfd] rounded-[1rem] border-2 p-2 transition-all <?= $idx==0?'border-[#0071e3]':'border-[#e5e5ea] hover:border-[#d2d2d7]' ?>">
                                <img src="<?= $url ?>" class="w-full h-full object-contain mix-blend-multiply" alt="Thumbnail <?= $idx+1 ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 🚀 SPACE FILLER 1: Offers Banner (Under Image) -->
                <div class="border border-[#e5e5ea] bg-gradient-to-br from-[#fbfbfd] to-white rounded-[1.5rem] p-5 shadow-sm relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-[#0071e3]/5 rounded-bl-[4rem] -mr-4 -mt-4 transition-transform duration-500 group-hover:scale-110"></div>
                    <div class="relative z-10 flex gap-4 items-center">
                        <div class="w-12 h-12 bg-white border border-[#e5e5ea] rounded-full flex items-center justify-center shrink-0 shadow-sm text-xl">🎁</div>
                        <div>
                            <h4 class="text-[14px] font-semibold text-[#1d1d1f]">Special Offers</h4>
                            <p class="text-[12px] text-[#86868b] mt-0.5 leading-relaxed">Save extra with Bank Offers & No Cost EMI. <a href="#" class="text-[#0071e3] font-medium hover:underline">T&C Apply</a></p>
                        </div>
                    </div>
                </div>

                <!-- 🚀 SPACE FILLER 2: Key Highlights (Under Image) -->
                <?php if(!empty($highlights)): ?>
                <div class="border border-[#e5e5ea] bg-[#fbfbfd] rounded-[1.5rem] p-5 sm:p-6 shadow-sm">
                    <h4 class="text-[14px] font-semibold text-[#1d1d1f] mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#0071e3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Product Highlights
                    </h4>
                    <ul class="space-y-3">
                        <?php foreach($highlights as $hl): ?>
                            <li class="flex items-start gap-2.5 text-[13px] text-[#86868b] font-medium leading-relaxed">
                                <span class="text-[#0071e3] mt-[3px] flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                </span>
                                <?= htmlspecialchars($hl) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <!-- 📄 Purchase Pane (Right Column) -->
            <div class="w-full lg:w-[52%] flex flex-col pt-2 lg:pl-6">
                
                <!-- Title & Reviews Area -->
                <div class="space-y-3 mb-6 pb-6 border-b border-[#e5e5ea]">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <?php if(isset($product['brand_name'])): ?>
                            <span class="text-[#f56900] font-semibold text-[13px] tracking-wide uppercase flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zm0 7.5l-10-5v10l10 5 10-5v-10l-10 5z"/></svg>
                                <?= htmlspecialchars($product['brand_name']) ?>
                            </span>
                        <?php endif; ?>
                        
                        <!-- Review Stars for Space & Trust -->
                        <div class="flex items-center gap-1.5 cursor-pointer hover:opacity-80 transition-opacity">
                            <div class="flex text-[#f5a623] text-[15px]">★★★★★</div>
                            <span class="text-[#0071e3] text-[13px] font-medium hover:underline">4.8 (<?= rand(120, 980) ?> Reviews)</span>
                        </div>
                    </div>

                    <h1 class="text-3xl sm:text-[40px] font-semibold tracking-tight text-[#1d1d1f] leading-[1.15]"><?= htmlspecialchars($product['name']) ?></h1>
                    <p class="text-[#86868b] font-medium text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($product['short_description']) ?></p>
                </div>

                <!-- Price Section Box with Offers -->
                <div class="border border-[#e5e5ea] bg-[#fbfbfd] rounded-[1.5rem] p-5 sm:p-6 mb-6 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-[#ff3b30]/10 text-[#ff3b30] text-[11px] font-bold px-3 py-1 rounded-bl-xl tracking-wide uppercase">Selling Fast</div>
                    
                    <div class="flex items-end gap-3 flex-wrap pt-2">
                        <span id="display-price" class="text-3xl sm:text-4xl font-bold text-[#1d1d1f] tracking-tight" data-base="<?= $base_price ?>">₹<?= number_format($base_price) ?></span>
                        <?php if($product['sale_price'] > 0): ?>
                            <span class="text-lg text-[#86868b] line-through font-medium mb-1">₹<?= number_format($product['regular_price']) ?></span>
                            <span class="text-[13px] font-semibold text-[#00a82d] bg-[#00a82d]/10 px-2.5 py-1 rounded-md mb-1.5 shrink-0">Save <?= $discount ?>%</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- EMI Info for Space filling -->
                    <div class="mt-4 pt-4 border-t border-[#e5e5ea] flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#0071e3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-[#1d1d1f] text-[13px] font-medium">EMI starts at <span class="text-[#0071e3] font-bold">₹<?= number_format($emi_start) ?>/mo.</span> <a href="#" class="text-[#86868b] font-normal underline hover:text-[#1d1d1f]">View Plans</a></p>
                    </div>
                </div>

                <!-- Variants -->
                <div class="space-y-6 mb-8">
                    <?php if(!empty($colors)): ?>
                    <div class="border border-[#e5e5ea] bg-white rounded-[1.5rem] p-5 sm:p-6 shadow-sm">
                        <div class="flex justify-between items-end mb-4">
                            <h4 class="text-[15px] font-semibold text-[#1d1d1f]">Finish. <span id="color-name" class="text-[#86868b] font-normal ml-1">Pick your favorite.</span></h4>
                        </div>
                        <div class="flex flex-wrap gap-4 max-h-[150px] overflow-y-auto no-scrollbar p-2 -ml-2">
                            <?php foreach($colors as $c): ?>
                                <button onclick="pickVariant('color', '<?= $c['variant_name'] ?>', 0, this)" class="color-dot flex-shrink-0 w-11 h-11 rounded-full border border-black/10 shadow-[inset_0_2px_4px_rgba(0,0,0,0.1)] transition-all hover:scale-105 active:scale-95" style="background-color: <?= $c['variant_value'] ?>;" title="<?= $c['variant_name'] ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($storage)): ?>
                    <div class="border border-[#e5e5ea] bg-white rounded-[1.5rem] p-5 sm:p-6 shadow-sm">
                        <h4 class="text-[15px] font-semibold text-[#1d1d1f] mb-4">Storage. <span class="text-[#86868b] font-normal ml-1">How much space do you need?</span></h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-[250px] overflow-y-auto no-scrollbar pr-1">
                            <?php foreach($storage as $st): ?>
                                <button onclick="pickVariant('storage', '<?= $st['variant_name'] ?>', <?= $st['price_adjustment'] ?>, this)" class="storage-btn bg-[#fbfbfd] border border-[#e5e5ea] p-4 rounded-[1rem] transition-all hover:border-[#86868b] flex flex-col items-center justify-center gap-1 relative overflow-hidden">
                                    <span class="text-[#1d1d1f] font-semibold text-base sm:text-lg relative z-10"><?= htmlspecialchars($st['variant_name']) ?></span>
                                    <?php if($st['price_adjustment'] > 0): ?>
                                        <span class="text-[12px] text-[#86868b] font-medium relative z-10">+₹<?= number_format($st['price_adjustment']) ?></span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Action Buttons Box -->
                <div class="border border-[#e5e5ea] bg-white rounded-[1.5rem] p-5 sm:p-6 shadow-sm mb-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#00a82d] animate-pulse"></div>
                        <span class="text-[13px] font-semibold text-[#00a82d]">In Stock - Ready to dispatch</span>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button onclick="addToBag()" class="w-full sm:w-1/2 btn-action bg-[#fbfbfd] border border-[#e5e5ea] text-[#1d1d1f] hover:bg-[#e8e8ed] flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            Add to Bag
                        </button>
                        <button onclick="instantBuy()" class="w-full sm:w-1/2 btn-action bg-[#0071e3] text-white hover:bg-[#0077ED] shadow-[0_4px_14px_rgba(0,113,227,0.3)] flex items-center justify-center gap-2">
                            Buy Now
                        </button>
                    </div>
                </div>
                
                <!-- Trust Signals (4-Grid) -->
                <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6">
                    <div class="flex items-center gap-3 bg-[#fbfbfd] border border-[#e5e5ea] p-3.5 sm:p-4 rounded-[1rem] hover:bg-white transition-colors cursor-default">
                        <svg class="w-6 h-6 text-[#1d1d1f] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        <div class="flex flex-col">
                            <span class="text-[12px] sm:text-[13px] font-semibold text-[#1d1d1f]">Free Delivery</span>
                            <span class="text-[11px] sm:text-[12px] text-[#86868b]">Fast & secure</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-[#fbfbfd] border border-[#e5e5ea] p-3.5 sm:p-4 rounded-[1rem] hover:bg-white transition-colors cursor-default">
                        <svg class="w-6 h-6 text-[#1d1d1f] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.956 11.956 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <div class="flex flex-col">
                            <span class="text-[12px] sm:text-[13px] font-semibold text-[#1d1d1f]">Secure Pay</span>
                            <span class="text-[11px] sm:text-[12px] text-[#86868b]">100% Protected</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-[#fbfbfd] border border-[#e5e5ea] p-3.5 sm:p-4 rounded-[1rem] hover:bg-white transition-colors cursor-default">
                        <svg class="w-6 h-6 text-[#1d1d1f] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0zM15 10a2 2 0 11-4 0 2 2 0 014 0zM17 14a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <div class="flex flex-col">
                            <span class="text-[12px] sm:text-[13px] font-semibold text-[#1d1d1f]">1 Yr Warranty</span>
                            <span class="text-[11px] sm:text-[12px] text-[#86868b]">Brand Certified</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-[#fbfbfd] border border-[#e5e5ea] p-3.5 sm:p-4 rounded-[1rem] hover:bg-white transition-colors cursor-default">
                        <svg class="w-6 h-6 text-[#1d1d1f] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        <div class="flex flex-col">
                            <span class="text-[12px] sm:text-[13px] font-semibold text-[#1d1d1f]">7 Days Return</span>
                            <span class="text-[11px] sm:text-[12px] text-[#86868b]">Easy policies</span>
                        </div>
                    </div>
                </div>

                <!-- 🚀 SPACE FILLER 3: Delivery Pincode Checker -->
                <!--<div class="border border-[#e5e5ea] bg-[#fbfbfd] rounded-[1.5rem] p-5 sm:p-6 shadow-sm mb-4">-->
                <!--    <h4 class="text-[14px] font-semibold text-[#1d1d1f] mb-3 flex items-center gap-2">-->
                <!--        <svg class="w-4 h-4 text-[#86868b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>-->
                <!--        Check Delivery Options-->
                <!--    </h4>-->
                <!--    <div class="flex items-center gap-2">-->
                <!--        <input type="text" placeholder="Enter Pincode (e.g. 803202)" class="flex-1 bg-white border border-[#e5e5ea] rounded-xl px-4 py-3 text-[13px] text-[#1d1d1f] focus:outline-none focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3] transition-all" maxlength="6">-->
                <!--        <button onclick="showToast('Delivery Available', 'Expected delivery within 2-4 business days.', 'success')" class="bg-white hover:bg-[#f5f5f7] text-[#1d1d1f] px-5 py-3 rounded-xl text-[13px] font-semibold transition-colors border border-[#e5e5ea] shadow-sm">Check</button>-->
                <!--    </div>-->
                <!--    <p class="text-[11px] text-[#86868b] mt-2.5">Please enter your PIN code to check delivery time & Pay on Delivery availability.</p>-->
                <!--</div>-->

                <!-- 🚀 SPACE FILLER 4: Expert Help Banner -->
                <!--<div onclick="showToast('Connecting...', 'Starting chat with product expert.', 'success')" class="flex items-center justify-between border border-[#e5e5ea] bg-white rounded-[1.5rem] p-4 shadow-sm hover:border-[#0071e3]/30 hover:shadow-md transition-all cursor-pointer group">-->
                <!--    <div class="flex items-center gap-3">-->
                <!--        <div class="w-10 h-10 bg-[#e8f2fc] text-[#0071e3] rounded-full flex items-center justify-center transition-transform group-hover:scale-110">-->
                <!--            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>-->
                <!--        </div>-->
                <!--        <div>-->
                <!--            <h5 class="text-[13px] font-semibold text-[#1d1d1f]">Need Expert Help?</h5>-->
                <!--            <p class="text-[11px] text-[#86868b] mt-0.5">Chat with our product specialist</p>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--    <svg class="w-5 h-5 text-[#86868b] group-hover:text-[#0071e3] group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>-->
                <!--</div>-->

            </div>
        </div>

        <!-- 🚀 Content Tabs Container -->
        <section class="mt-12 lg:mt-20">
            <div class="border border-[#e5e5ea] bg-white rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-10 lg:p-14 shadow-sm">
                
                <div class="flex justify-center mb-10 border-b border-[#e5e5ea] pb-6">
                    <div class="bg-[#fbfbfd] border border-[#e5e5ea] p-1.5 rounded-full flex gap-1" role="tablist">
                        <button onclick="switchProductTab('overview')" id="tab-btn-overview" class="px-8 py-2.5 bg-white text-[#1d1d1f] rounded-full font-semibold text-[14px] transition-all shadow-sm border border-[#e5e5ea]">Overview</button>
                        <button onclick="switchProductTab('specs')" id="tab-btn-specs" class="px-8 py-2.5 bg-transparent text-[#86868b] hover:text-[#1d1d1f] rounded-full font-semibold text-[14px] transition-all border border-transparent">Tech Specs</button>
                    </div>
                </div>

                <div class="max-w-[1000px] mx-auto min-h-[300px]">
                    <!-- Tab: Overview -->
                    <div id="pane-overview" class="tab-pane space-y-20">
                        <!-- Feature Cards -->
                        <?php if(!empty($features_cards)): ?>
                        <div class="space-y-16 sm:space-y-24">
                            <?php foreach($features_cards as $idx => $f): ?>
                                <div class="flex flex-col lg:items-center gap-8 sm:gap-12 lg:gap-16 <?= ($idx % 2 !== 0) ? 'lg:flex-row-reverse' : 'lg:flex-row' ?>">
                                    <div class="w-full lg:w-1/2 space-y-4 text-left">
                                        <h3 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#1d1d1f] tracking-tight leading-[1.1]"><?= htmlspecialchars($f['title']) ?></h3>
                                        <p class="text-[#86868b] text-base sm:text-lg leading-relaxed font-medium"><?= htmlspecialchars($f['description']) ?></p>
                                    </div>
                                    <div class="w-full lg:w-1/2 aspect-square lg:aspect-[4/3] border border-[#e5e5ea] bg-[#fbfbfd] rounded-[2rem] overflow-hidden flex items-center justify-center p-8 transition-all duration-700 group hover:shadow-md">
                                        <img src="<?= resolveImageUrl($f['image']) ?>" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 hover:scale-105" loading="lazy" alt="<?= htmlspecialchars($f['title']) ?>">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Story Blocks -->
                        <?php if(!empty($story_blocks)): ?>
                        <div class="max-w-3xl mx-auto pt-16 border-t border-[#e5e5ea]">
                            <?php foreach($story_blocks as $block): ?>
                                <?php if($block['type'] === 'heading'): ?>
                                    <h2 class="block-heading text-center"><?= htmlspecialchars($block['content']) ?></h2>
                                <?php elseif($block['type'] === 'paragraph'): ?>
                                    <p class="block-paragraph text-center text-lg"><?= nl2br(htmlspecialchars($block['content'])) ?></p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Legacy Support -->
                        <?php if(empty($features_cards) && empty($story_blocks) && !empty($product['long_description'])): ?>
                            <div class="prose prose-slate max-w-none prose-headings:font-semibold prose-p:text-base prose-p:text-[#86868b] bg-[#fbfbfd] border border-[#e5e5ea] rounded-[2rem] p-8">
                                <?= $product['long_description'] ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Tab: Specifications -->
                    <div id="pane-specs" class="tab-pane hidden animate-in fade-in duration-500">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                            <?php if(!empty($grouped_specs)): foreach($grouped_specs as $group => $items): ?>
                                <div class="border border-[#e5e5ea] bg-[#fbfbfd] rounded-[1.5rem] p-6 sm:p-8 hover:shadow-sm transition-shadow">
                                    <h3 class="text-[18px] sm:text-[20px] font-semibold text-[#1d1d1f] mb-5 pb-4 border-b border-[#e5e5ea]"><?= htmlspecialchars($group) ?></h3>
                                    <div class="space-y-4">
                                        <?php foreach($items as $s): ?>
                                            <div class="flex justify-between items-start gap-4">
                                                <p class="text-[14px] text-[#86868b] w-1/2 leading-tight"><?= htmlspecialchars($s['spec_key']) ?></p>
                                                <p class="text-[14px] text-[#1d1d1f] font-medium w-1/2 text-right leading-tight"><?= htmlspecialchars($s['spec_value']) ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                                <div class="col-span-1 md:col-span-2 text-center py-20 text-[#86868b] font-medium border border-[#e5e5ea] rounded-[1.5rem]">Detailed specifications coming soon.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 🚀 RELATED PRODUCTS -->
        <?php if(!empty($related_products)): ?>
        <section class="mt-20 sm:mt-24">
            <div class="flex items-end justify-between mb-8 px-2">
                <h2 class="text-2xl sm:text-[32px] font-semibold text-[#1d1d1f] tracking-tight">You may also like.</h2>
            </div>
            
            <div class="flex overflow-x-auto lg:grid lg:grid-cols-4 gap-4 sm:gap-6 pb-6 px-2 no-scrollbar snap-x">
                <?php foreach($related_products as $rp): ?>
                    <a href="<?= SITE_LINK ?>/product/<?= htmlspecialchars($rp['slug']) ?>" class="group product-card-hover border border-[#e5e5ea] bg-white rounded-3xl p-5 flex flex-col min-w-[240px] w-[75vw] sm:w-[45vw] lg:w-auto h-full text-center snap-start shadow-sm">
                        <div class="aspect-square bg-[#fbfbfd] border border-[#e5e5ea]/50 rounded-2xl overflow-hidden mb-6 flex items-center justify-center p-4">
                            <img src="<?= resolveImageUrl($rp['thumb']) ?>" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-700" loading="lazy" alt="<?= htmlspecialchars($rp['name']) ?>">
                        </div>
                        <div class="space-y-1 mt-auto">
                             <p class="text-[11px] font-semibold text-[#f56900] uppercase tracking-wide"><?= htmlspecialchars($rp['category_name']) ?></p>
                             <h4 class="text-[15px] font-semibold text-[#1d1d1f] leading-tight line-clamp-1"><?= htmlspecialchars($rp['name']) ?></h4>
                             <p class="font-medium text-[#86868b] text-[15px] pt-1">₹<?= number_format($rp['sale_price'] > 0 ? $rp['sale_price'] : $rp['regular_price']) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>

<!-- 🖼️ MODAL: Advanced Responsive Lightbox with Enhanced Features -->
<div id="lightbox-modal" class="fixed inset-0 z-[10000] bg-[rgba(29,29,31,0.95)] backdrop-blur-2xl invisible opacity-0 transition-all duration-500 flex flex-col items-center justify-center pointer-events-none" onclick="closeLightbox(event)">
    
    <!-- Top Action Bar -->
    <div class="absolute top-0 w-full p-4 sm:p-6 flex justify-between items-center z-[10001] bg-gradient-to-b from-black/50 to-transparent">
        <div id="lb-counter" class="text-white/90 bg-white/10 px-4 py-1.5 rounded-full font-medium text-sm tracking-widest backdrop-blur-md border border-white/10">1 / 1</div>
        <div class="flex items-center gap-3">
            <button onclick="shareImage(event)" class="text-white hover:text-[#0071e3] bg-white/10 p-3 rounded-full backdrop-blur-md transition-all active:scale-90 border border-white/10" title="Share Image">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
            </button>
            <button onclick="closeLightbox(event)" class="text-white hover:text-[#ff3b30] bg-white/10 p-3 rounded-full backdrop-blur-md transition-all active:scale-90 border border-white/10" title="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

    <!-- Navigation Arrows -->
    <button onclick="lbPrev(event)" class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 text-white bg-white/10 p-4 rounded-full backdrop-blur-md hover:bg-white/20 transition-all active:scale-90 z-[10001] border border-white/10 hidden sm:flex">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <button onclick="lbNext(event)" class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 text-white bg-white/10 p-4 rounded-full backdrop-blur-md hover:bg-white/20 transition-all active:scale-90 z-[10001] border border-white/10 hidden sm:flex">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
    </button>

    <!-- Main Image Display -->
    <div class="w-full h-full flex items-center justify-center p-4 sm:p-20 relative">
        <img id="lightbox-img" src="" class="max-w-full max-h-[80vh] object-contain drop-shadow-2xl transition-all duration-500 scale-95" onclick="event.stopPropagation()">
    </div>
    
    <!-- Mobile Swipe Hint -->
    <div class="absolute bottom-10 sm:hidden text-white/50 text-xs font-medium tracking-widest uppercase flex items-center gap-2">
        <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
        Swipe to navigate
    </div>
</div>

<script>
    let activeColor = null;
    let activeStorage = null;
    const itemBasePrice = <?= floatval($base_price) ?>;

    // Gallery & Lightbox Logic
    const galleryImages = <?= json_encode($js_images) ?>;
    let currentImgIndex = 0;

    function updateMainImg(url, btn, index) {
        currentImgIndex = index;
        const main = document.getElementById('main-image');
        main.style.opacity = '0';
        main.style.transform = 'scale(0.98)';
        setTimeout(() => {
            main.src = url;
            main.style.opacity = '1';
            main.style.transform = 'scale(1)';
        }, 300);
        
        document.querySelectorAll('.thumb-btn').forEach(b => {
            b.classList.remove('border-[#0071e3]');
            b.classList.add('border-[#e5e5ea]');
        });
        if(btn) {
            btn.classList.remove('border-[#e5e5ea]');
            btn.classList.add('border-[#0071e3]');
        }
    }

    function pickVariant(type, name, adjustment, el) {
        if(type === 'color') {
            activeColor = name;
            const label = document.getElementById('color-name');
            if(label) label.innerText = name;
            document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('color-active'));
            el.classList.add('color-active');
        } else {
            activeStorage = name;
            document.querySelectorAll('.storage-btn').forEach(b => b.classList.remove('variant-active'));
            el.classList.add('variant-active');
            const newPrice = itemBasePrice + adjustment;
            document.getElementById('display-price').innerText = '₹' + newPrice.toLocaleString('en-IN');
        }
    }

    function switchProductTab(target) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
        document.getElementById('pane-' + target).classList.remove('hidden');
        
        const btnO = document.getElementById('tab-btn-overview');
        const btnS = document.getElementById('tab-btn-specs');
        
        const activeClass = "px-8 py-2.5 bg-white text-[#1d1d1f] rounded-full font-semibold text-[14px] transition-all shadow-sm border border-[#e5e5ea]";
        const inactiveClass = "px-8 py-2.5 bg-transparent text-[#86868b] hover:text-[#1d1d1f] rounded-full font-semibold text-[14px] transition-all border border-transparent";

        if(target === 'overview') {
            btnO.className = activeClass;
            btnS.className = inactiveClass;
        } else {
            btnS.className = activeClass;
            btnO.className = inactiveClass;
        }
    }

    // Advanced Lightbox Functions
    function openLightbox() {
        if(galleryImages.length === 0) return;
        updateLightboxView();
        const lb = document.getElementById('lightbox-modal');
        lb.classList.add('active');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            document.getElementById('lightbox-img').classList.remove('scale-95');
            document.getElementById('lightbox-img').classList.add('scale-100');
        }, 50);
    }

    function closeLightbox(e) {
        if(e && e.target.id === 'lightbox-img') return; // Don't close if clicking image
        const lb = document.getElementById('lightbox-modal');
        const lbImg = document.getElementById('lightbox-img');
        lbImg.classList.remove('scale-100');
        lbImg.classList.add('scale-95');
        lb.classList.remove('active');
        document.body.style.overflow = '';
    }

    function updateLightboxView() {
        const lbImg = document.getElementById('lightbox-img');
        lbImg.src = galleryImages[currentImgIndex];
        document.getElementById('lb-counter').innerText = (currentImgIndex + 1) + " / " + galleryImages.length;
    }

    function lbNext(e) {
        if(e) e.stopPropagation();
        currentImgIndex = (currentImgIndex + 1) % galleryImages.length;
        updateLightboxView();
    }

    function lbPrev(e) {
        if(e) e.stopPropagation();
        currentImgIndex = (currentImgIndex - 1 + galleryImages.length) % galleryImages.length;
        updateLightboxView();
    }

    function shareImage(e) {
        e.stopPropagation();
        if (navigator.share) {
            navigator.share({
                title: '<?= htmlspecialchars($product['name']) ?>',
                url: window.location.href
            }).catch(console.error);
        } else {
            showToast("Copied", "Link copied to clipboard!");
            navigator.clipboard.writeText(window.location.href);
        }
    }

    // Keyboard & Swipe Support
    document.addEventListener('keydown', (e) => {
        const lb = document.getElementById('lightbox-modal');
        if(lb.classList.contains('active')) {
            if(e.key === 'Escape') closeLightbox();
            if(e.key === 'ArrowRight') lbNext();
            if(e.key === 'ArrowLeft') lbPrev();
        }
    });

    let touchstartX = 0;
    let touchendX = 0;
    document.getElementById('lightbox-modal').addEventListener('touchstart', e => {
        touchstartX = e.changedTouches[0].screenX;
    });
    document.getElementById('lightbox-modal').addEventListener('touchend', e => {
        touchendX = e.changedTouches[0].screenX;
        if(touchendX < touchstartX - 50) lbNext();
        if(touchendX > touchstartX + 50) lbPrev();
    });

    // Toast & Cart Logic
    let toastTimer;
    function showToast(title, desc, type = 'success') {
        const toast = document.getElementById('custom-toast');
        const iconWrapper = document.getElementById('toast-icon-wrapper');
        const titleEl = document.getElementById('toast-title');
        const descEl = document.getElementById('toast-desc');

        titleEl.innerText = title;
        descEl.innerText = desc;

        if (type === 'success') {
            iconWrapper.className = "w-8 h-8 rounded-full flex items-center justify-center shrink-0 bg-[#00a82d] text-white";
            iconWrapper.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>';
        } else {
            iconWrapper.className = "w-8 h-8 rounded-full flex items-center justify-center shrink-0 bg-[#ff3b30] text-white";
            iconWrapper.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
        }

        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(hideToast, 4000);
    }

    function hideToast() {
        document.getElementById('custom-toast').classList.remove('show');
    }

    function handleOrder(action) {
        if(<?= !empty($colors) ? 'true' : 'false' ?> && !activeColor) { 
            showToast("Selection Required", "Please pick a finish color.", "error");
            return; 
        }
        if(<?= !empty($storage) ? 'true' : 'false' ?> && !activeStorage) { 
            showToast("Selection Required", "Please select storage capacity.", "error");
            return; 
        }
        
        const variantStr = (activeColor || '') + (activeColor && activeStorage ? ' - ' : '') + (activeStorage || '');
        const fd = new FormData();
        fd.append('action', action === 'bag' ? 'add' : 'direct_checkout');
        fd.append('id', <?= $product_id ?>);
        fd.append('variant', variantStr);
        fd.append('quantity', 1);

        fetch('<?= SITE_LINK ?>/cart', { method: 'POST', body: fd, headers: {'X-Requested-With': 'XMLHttpRequest'} })
        .then(r => r.json()).then(data => {
            if(data.status === 'success') {
                if(action === 'bag') { 
                    showToast("Added to Bag", "Item successfully added.");
                } else { 
                    window.location.href = "<?= SITE_LINK ?>/checkout"; 
                }
            } else {
                showToast("Error", "Could not update bag. Try again.", "error");
            }
        }).catch(() => {
            showToast("System Error", "Connection lost. Refresh page.", "error");
        });
    }

    function addToBag() { handleOrder('bag'); }
    function instantBuy() { handleOrder('buy'); }
</script>

<?php include '../includes/footer.php'; ?>