<?php
// index.php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';

$page_assets = [
    'css' => ['home_t.css'], 
    'js'  => []  
];

// ==========================================
// 🚀 DYNAMIC SEO & ADVANCED JSON-LD SETUP
// ==========================================
$seo = [
    'title'       => 'Ananya Telecom | Premium Mobile & Accessories Store',
    'description' => 'Khusrupur\'s best mobile shop. Buy premium smartphones, covers, wireless earbuds, and accessories at the best prices.',
    'keywords'    => 'mobile store, buy smartphone, iphone khusrupur, samsung covers, ananya telecom, mobile repair',
    'image'       => SITE_LINK . '/assets/images/home-og-banner.jpg', // Make sure this image exists
    'url'         => SITE_LINK . '/',
    'type'        => 'website',
    'canonical'   => SITE_LINK . '/',
    'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    'author'      => 'Ananya Telecom'
];

// High-Quality Website: Multiple Schemas (Array of Schemas)
$json_ld = [
    // 1. Local Business / MobilePhoneStore Schema
    [
        "@context" => "https://schema.org",
        "@type" => "MobilePhoneStore",
        "name" => "Ananya Telecom",
        "image" => SITE_LINK . "/assets/images/store-front.jpg",
        "@id" => SITE_LINK,
        "url" => SITE_LINK,
        "telephone" => "+917779999458",
        "address" => [
            "@type" => "PostalAddress",
            "streetAddress" => "Station Rd",
            "addressLocality" => "Khusrupur",
            "addressRegion" => "Bihar",
            "postalCode" => "803202",
            "addressCountry" => "IN"
        ],
        "geo" => [
            "@type" => "GeoCoordinates",
            "latitude" => 25.4849237,
            "longitude" => 85.3868378
        ],
        "priceRange" => "₹₹"
    ],
    // 2. WebSite Schema (For Sitelinks Search Box in Google)
    [
        "@context" => "https://schema.org",
        "@type" => "WebSite",
        "name" => "Ananya Telecom",
        "url" => SITE_LINK,
        "potentialAction" => [
            "@type" => "SearchAction",
            "target" => SITE_LINK . "/search?q={search_term_string}",
            "query-input" => "required name=search_term_string"
        ]
    ],
    // 3. Organization Schema (Knowledge Graph & Social Links)
    [
        "@context" => "https://schema.org",
        "@type" => "Organization",
        "name" => "Ananya Telecom",
        "url" => SITE_LINK,
        "logo" => SITE_LINK . "/assets/images/logo.png",
        "contactPoint" => [
            "@type" => "ContactPoint",
            "telephone" => "+91-7779999458",
            "contactType" => "customer service",
            "areaServed" => "IN",
            "availableLanguage" => ["en", "hi"]
        ],
        "sameAs" => [
            "https://www.facebook.com/ananyatelecom",
            "https://www.instagram.com/ananyatelecom"
        ]
    ],
    // 4. Breadcrumb Schema (Home Level)
    [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => SITE_LINK . "/"
            ]
        ]
    ]
];
// ==========================================

// Ab header include karenge to usko ye arrays upar mil jayenge
include 'includes/header.php';
include 'includes/nav.php';

/**
 * 1. Fetch General Home Settings (Hero text, testimonials, etc.)
 */
try {
    $stmtHome = $pdo->query("SELECT * FROM home_settings WHERE id = 1");
    $home_data = $stmtHome->fetch() ?: [];
} catch (PDOException $e) { $home_data = []; }

/**
 * 2. Fetch Brands for the Marquee
 */
try {
    $stmtBrands = $pdo->query("SELECT name, hover_color FROM brands WHERE status = 'active' ORDER BY sort_order ASC");
    $brands = $stmtBrands->fetchAll() ?: [];
} catch (PDOException $e) { $brands = []; }

/**
 * 3. Fetch Featured Products
 */
try {
    $sqlProducts = "
        SELECT 
            p.*, 
            c.name as category_name, 
            pi.image_url as thumb_image
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
        WHERE p.is_featured = 1 AND p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 8
    ";
    $stmtProds = $pdo->query($sqlProducts);
    $featured_products = $stmtProds->fetchAll() ?: [];
} catch (PDOException $e) { $featured_products = []; }

/**
 * 4. Fetch Why Choose Us Features
 */
try {
    $stmtFeatures = $pdo->query("SELECT * FROM home_features ORDER BY sort_order ASC");
    $features = $stmtFeatures->fetchAll() ?: [];
} catch (PDOException $e) { $features = []; }

// Database values from site_settings (already in $settings via header.php)
$display_address = $settings['address'] ?? 'Station Rd, Near Police Station, Khusrupur, Bihar 803202';
$display_phone = $settings['contact_phone'] ?? '+91 77799 99458';
?>

<style>
    /* Premium Page Transitions */
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }

    /* Custom Floating Background */
    @keyframes float-blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }
    .blob { animation: float-blob 15s infinite ease-in-out; }
    
    /* Product Card Hover */
    .product-card { transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
    @media (min-width: 1024px) {
        .product-card:hover { transform: translateY(-12px); box-shadow: 0 40px 80px -15px rgba(0,0,0,0.1); }
    }
    
    /* Brand Marquee Speed Fix */
    .marquee-container { animation: marquee 40s linear infinite; }
    @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

    /* Hero Text Gradient */
    .text-gradient { background: linear-gradient(to right, #60a5fa, #818cf8, #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

    /* Map Section Shadow Overlay */
    .map-overlay { background: linear-gradient(to right, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0) 100%); }

    /* Callback Loader Styles */
    .loader-spin {
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .fade-out { opacity: 0; transform: translateY(-20px); transition: all 0.5s ease; }
    .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>

<!-- 🔥 HERO SECTION 🔥 -->
<section id="home" class="relative min-h-[90vh] flex items-center pt-20 pb-20 overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="blob absolute top-[-10%] right-[-5%] w-[400px] md:w-[800px] h-[400px] md:h-[800px] bg-blue-600/20 rounded-full blur-[100px] md:blur-[160px]"></div>
        <div class="blob absolute bottom-[-10%] left-[-5%] w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-indigo-600/10 rounded-full blur-[100px] md:blur-[160px]" style="animation-delay: -5s;"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10 w-full">
        <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
            <div class="w-full lg:w-3/5 text-center lg:text-left space-y-8 sm:space-y-10 reveal active">
                <div class="inline-flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-2 rounded-full text-blue-400 text-[10px] sm:text-xs font-black uppercase tracking-[0.3em] backdrop-blur-xl shadow-2xl">
                    <span class="w-2 h-2 bg-blue-500 rounded-full animate-ping"></span>
                    <?= htmlspecialchars($home_data['hero_badge'] ?? 'Official Tech Store') ?>
                </div>
                <h1 class="text-5xl sm:text-7xl xl:text-9xl font-black tracking-tighter leading-[0.85] sm:leading-[0.8]">
                    <?= htmlspecialchars($home_data['hero_title_1'] ?? 'Premium') ?> <br>
                    <span class="text-gradient"><?= htmlspecialchars($home_data['hero_title_highlight'] ?? 'Ecosystem.') ?></span>
                </h1>
                <p class="text-lg sm:text-2xl text-slate-400 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                    <?= htmlspecialchars($home_data['hero_desc'] ?? 'Elevate your lifestyle with our curated collection of high-end smartphones and accessories.') ?>
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-5">
                    <a href="<?= SITE_LINK ?>/shop" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl shadow-blue-600/40 transition-all hover:-translate-y-1 active:scale-95 btn-shine text-center">Explore Store</a>
                    <a href="<?= SITE_LINK ?>/contact" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 backdrop-blur-2xl text-white border border-white/10 px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all text-center">Locate Us</a>
                </div>
            </div>
            <div class="w-full lg:w-2/5 flex justify-center reveal active" style="transition-delay: 200ms;">
                <div class="relative w-full max-w-[320px] sm:max-w-[450px]">
                    <div class="animate-float relative z-10">
                        <div class="rounded-[3rem] sm:rounded-[4rem] overflow-hidden border-[10px] border-white/5 shadow-2xl backdrop-blur-3xl p-1">
   
   <img src="<?= !empty($home_data['hero_image']) ? (strpos($home_data['hero_image'], 'http') === 0 ? htmlspecialchars($home_data['hero_image']) : SITE_LINK . '/uploads/home/' . htmlspecialchars($home_data['hero_image'])) : 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800' ?>" 
     alt="Hero" 
     class="w-full rounded-[2.5rem] sm:rounded-[3.5rem] object-contain aspect-[4/5] bg-slate-900/40">
         
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🛸 BRANDS MARQUEE 🛸 -->
<section class="py-16 sm:py-24 bg-white border-b border-slate-100 overflow-hidden reveal">
    <div class="max-w-7xl mx-auto px-6 mb-12 text-center">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.6em]">Authorized Retailer</p>
    </div>
    <div class="relative flex overflow-x-hidden">
        <div class="marquee-container flex items-center space-x-16 sm:space-x-32 whitespace-nowrap">
            <?php 
            $marquee_brands = array_merge($brands, $brands, $brands);
            foreach($marquee_brands as $brand): ?>
                <span class="text-4xl sm:text-7xl font-black text-slate-100 hover:<?= htmlspecialchars($brand['hover_color'] ?? 'text-blue-600') ?> transition-all cursor-default select-none uppercase tracking-tighter"><?= htmlspecialchars($brand['name']) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 🛍️ FEATURED PRODUCTS 🛍️ -->
<section id="shop" class="py-24 sm:py-40 bg-slate-50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 sm:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8 mb-16 sm:mb-24 reveal">
            <div class="space-y-4 max-w-xl text-center md:text-left">
                <h2 class="text-5xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-none">New <br><span class="text-blue-600 italic">Arrivals.</span></h2>
                <p class="text-slate-500 font-bold text-lg">Handpicked technology, verified for performance and style.</p>
            </div>
            <a href="<?= SITE_LINK ?>/shop" class="group flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.4em] text-blue-600 bg-white px-8 py-5 rounded-2xl shadow-xl hover:bg-blue-600 hover:text-white transition-all">
                Full Inventory
                <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <!-- FIXED RESPONSIVE GRID: 1 column strictly on mobile -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-10">
            <?php foreach($featured_products as $idx => $product): ?>
                <div class="product-card bg-white p-5 sm:p-7 rounded-[2.5rem] border border-slate-100 flex flex-col reveal" style="transition-delay: <?= $idx * 100 ?>ms;">
                    <a href="<?= SITE_LINK ?>/product/<?= $product['slug'] ?>" class="block">
                        <div class="relative aspect-square rounded-[2rem] overflow-hidden bg-slate-50 mb-6 flex items-center justify-center p-6">
                            <img src="<?= !empty($product['thumb_image']) ? (strpos($product['thumb_image'], 'http') === 0 ? htmlspecialchars($product['thumb_image']) : SITE_LINK . '/uploads/products/' . htmlspecialchars($product['thumb_image'])) : 'https://via.placeholder.com/400x500' ?>" 
     alt="Product" 
     class="object-contain w-full h-full group-hover:scale-110 transition-all duration-1000 mix-blend-multiply">
                            <?php if(!empty($product['badge_text'])): ?>
                                <span class="absolute top-4 left-4 <?= htmlspecialchars($product['badge_color']) ?> text-white text-[8px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest"><?= htmlspecialchars($product['badge_text']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="px-1 mb-6">
                            <p class="text-[9px] text-blue-600 font-black uppercase tracking-widest mb-2"><?= htmlspecialchars($product['category_name']) ?></p>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight leading-tight line-clamp-1 mb-2"><?= htmlspecialchars($product['name']) ?></h3>
                            <div class="flex items-center gap-2">
                                <span class="text-lg sm:text-xl font-black text-slate-900">₹<?= number_format($product['sale_price'] ?: $product['regular_price']) ?></span>
                                <?php if($product['sale_price']): ?>
                                    <span class="text-xs text-slate-300 line-through font-bold">₹<?= number_format($product['regular_price']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                    <a href="<?= SITE_LINK ?>/product/<?= $product['slug'] ?>" class="mt-auto w-full bg-slate-950 text-white py-4 rounded-2xl flex items-center justify-center gap-2 font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all active:scale-95">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ⭐ FEATURES SECTION ⭐ -->
<section class="py-24 sm:py-40 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/2 h-full bg-slate-50 rounded-l-[5rem] -z-0 hidden lg:block"></div>
    <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div class="space-y-12 reveal">
                <h2 class="text-5xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-[0.9]">Why trust <br><span class="text-blue-600">Ananya?</span></h2>
                <div class="grid sm:grid-cols-2 gap-x-10 gap-y-12">
                    <?php foreach($features as $feature): 
                        $colors = ['blue' => 'bg-blue-50 text-blue-600', 'emerald' => 'bg-emerald-50 text-emerald-600', 'indigo' => 'bg-indigo-50 text-indigo-600', 'pink' => 'bg-pink-50 text-pink-600', 'amber' => 'bg-amber-50 text-amber-600', 'purple' => 'bg-purple-50 text-purple-600'];
                        $c = $colors[$feature['color_theme']] ?? $colors['blue'];
                    ?>
                    <div class="space-y-4 group">
                        <div class="w-16 h-16 <?= $c ?> rounded-2xl flex items-center justify-center font-black text-2xl group-hover:scale-110 transition-transform duration-500"><?= $feature['number_text'] ?></div>
                        <h4 class="font-black text-slate-900 uppercase text-xs tracking-widest"><?= htmlspecialchars($feature['title']) ?></h4>
                        <p class="text-slate-500 font-medium leading-relaxed text-sm"><?= htmlspecialchars($feature['description']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="reveal" style="transition-delay: 300ms;">
                <div class="bg-slate-950 rounded-[3.5rem] p-10 sm:p-20 text-white relative shadow-2xl overflow-hidden group">
                    <div class="absolute -top-20 -right-20 w-80 h-80 bg-blue-600/20 rounded-full blur-[120px] group-hover:scale-110 transition-transform duration-1000"></div>
                    <svg class="w-16 h-16 text-blue-600 opacity-20 mb-10" fill="currentColor" viewBox="0 0 32 32"><path d="M10 8v8h6l-3 6h7l3-6v-8h-13zM22 8v8h6l-3 6h7l3-6v-8h-13z"></path></svg>
                    <p class="text-xl sm:text-3xl font-bold italic leading-snug relative z-10"><?= htmlspecialchars($home_data['testimonial_quote'] ?? 'The best shop in Khusrupur!') ?></p>
                    <div class="mt-16 flex items-center gap-5 relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center font-black text-2xl shadow-xl"><?= htmlspecialchars($home_data['testimonial_initials'] ?? 'AK') ?></div>
                        <div>
                            <p class="font-black text-xl leading-none mb-2"><?= htmlspecialchars($home_data['testimonial_name'] ?? 'Guest') ?></p>
                            <p class="text-[10px] text-blue-400 uppercase font-black tracking-widest"><?= htmlspecialchars($home_data['testimonial_role'] ?? 'Happy Customer') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🤙 QUICK CALLBACK SECTION 🤙 -->
<section class="py-16 sm:py-32 bg-slate-50 relative overflow-hidden reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
        <div class="bg-white rounded-[2.5rem] sm:rounded-[3.5rem] shadow-3xl overflow-hidden flex flex-col lg:flex-row border border-slate-100">
            <!-- Info Side -->
            <div class="lg:w-1/2 p-8 sm:p-16 xl:p-20 bg-slate-950 text-white flex flex-col justify-center space-y-8 relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-[100px]"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl sm:text-6xl font-black tracking-tighter leading-none mb-6">Need <br><span class="text-blue-500 italic">Assistance?</span></h2>
                    <p class="text-slate-400 text-base sm:text-lg font-medium leading-relaxed mb-8">Not sure which model fits your budget? Request a call back and we will help you choose the best device.</p>
                    <div class="flex items-center gap-5 p-4 sm:p-5 bg-white/5 border border-white/10 rounded-2xl w-fit">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-blue-400 mb-0.5">Call Us Directly</p>
                            <p class="text-lg sm:text-xl font-black leading-none"><?= htmlspecialchars($display_phone) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Form Side -->
            <div class="lg:w-1/2 p-8 sm:p-16 xl:p-20 relative" id="contact-card">
                 <!-- Success View -->
                 <div id="success-view" class="hidden flex flex-col items-center text-center py-10 fade-in-up">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight mb-4 text-slate-900">Request Sent!</h2>
                    <p class="text-slate-500 font-bold mb-8">Bhai, hum aapko jaldi call karenge. (Approx 15-30 mins)</p>
                    <button onclick="location.reload()" class="bg-slate-100 px-6 py-3 rounded-xl text-xs font-black uppercase tracking-widest text-slate-900 hover:bg-slate-200 transition-colors">New Request</button>
                </div>

                <!-- Form View -->
                <div id="form-view">
                    <form id="index-callback-form" class="space-y-5 sm:space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Full Name</label>
                            <input type="text" name="full_name" required placeholder="Ex: Rahul Kumar" class="w-full bg-slate-50 border-2 border-slate-100 px-5 py-4 rounded-xl sm:rounded-2xl focus:border-blue-600 outline-none transition-all font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+91" class="w-full bg-slate-50 border-2 border-slate-100 px-5 py-4 rounded-xl sm:rounded-2xl focus:border-blue-600 outline-none transition-all font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">How can we help?</label>
                            <textarea name="message" rows="2" placeholder="Tell us what you're looking for..." class="w-full bg-slate-50 border-2 border-slate-100 px-5 py-4 rounded-xl sm:rounded-2xl focus:border-blue-600 outline-none transition-all font-bold resize-none"></textarea>
                        </div>
                        <button type="submit" id="submit-btn" class="w-full bg-blue-600 text-white py-5 sm:py-6 rounded-xl sm:rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:bg-slate-900 transition-all shadow-xl active:scale-95 flex items-center justify-center gap-3">
                            <span>Get Call Back</span>
                        </button>
                        <p id="error-msg" class="text-center text-red-500 text-xs font-bold hidden"></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 📍 DYNAMIC MAP SECTION: Visit Us 📍 -->
<section class="py-24 sm:py-32 bg-slate-900 relative overflow-hidden reveal">
    <!-- Background Elements -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-blue-600/5 blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10">
        <div class="bg-slate-800/50 rounded-[3rem] border border-white/5 overflow-hidden flex flex-col lg:flex-row shadow-3xl">
            <!-- Details Column -->
            <div class="lg:w-1/3 p-8 sm:p-12 xl:p-16 flex flex-col justify-center bg-slate-900/50 backdrop-blur-xl relative z-20">
                <div class="mb-10">
                    <div class="inline-flex items-center gap-2 text-blue-400 text-[10px] font-black uppercase tracking-[0.4em] mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Find Us
                    </div>
                    <h2 class="text-4xl sm:text-5xl font-black text-white tracking-tighter leading-tight mb-6">Experience <br>it <span class="text-blue-500">Live.</span></h2>
                    <p class="text-slate-400 font-bold leading-relaxed mb-8 italic"><?= htmlspecialchars($display_address) ?></p>
                </div>

                <div class="space-y-6">
                    <a href="https://www.google.com/maps/dir/?api=1&destination=Ananya+telecom+Khusrupur" target="_blank" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-xl shadow-blue-600/20 active:scale-95 group">
                        Get Directions
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                    <div class="flex items-center gap-4 px-2">
                        <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-emerald-400 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <p class="text-sm font-black text-slate-200"><?= htmlspecialchars($display_phone) ?></p>
                    </div>
                </div>
            </div>

            <!-- Map Column -->
            <div class="lg:w-2/3 h-[400px] lg:h-auto min-h-[450px] relative">
                <iframe 
                    class="absolute inset-0 w-full h-full grayscale-[0.2] contrast-[1.1] opacity-90"
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14397.643031086054!2d85.3868378!3d25.4849237!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f29b07f2a3e205%3A0x317a1ca8fe704bc!2sAnanya%20telecom!5e0!3m2!1sen!2sin!4v1711123456789!5m2!1sen!2sin" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <!-- Subtle Gradient Over Map Edge -->
                <div class="absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-slate-900 to-transparent hidden lg:block"></div>
            </div>
        </div>
    </div>
</section>

<!-- Scroll Reveal & Callback logic -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- REVEAL ANIMATION ---
        const observerOptions = { 
            threshold: 0.05, // Lowered threshold for better mobile detection
            rootMargin: '0px 0px -50px 0px' 
        };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // --- CALLBACK FORM HANDLER ---
        const form = document.getElementById('index-callback-form');
        if(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('submit-btn');
                const errorMsg = document.getElementById('error-msg');
                const formView = document.getElementById('form-view');
                const successView = document.getElementById('success-view');

                btn.disabled = true;
                btn.innerHTML = '<div class="loader-spin"></div> <span>Sending...</span>';
                errorMsg.classList.add('hidden');

                const formData = new FormData(this);

                fetch('<?= SITE_LINK ?>/contact', { 
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'success') {
                        formView.classList.add('fade-out');
                        setTimeout(() => {
                            formView.classList.add('hidden');
                            successView.classList.remove('hidden');
                        }, 500);
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = '<span>Get Call Back</span>';
                        errorMsg.innerText = data.message;
                        errorMsg.classList.remove('hidden');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<span>Get Call Back</span>';
                    errorMsg.innerText = "Error. Please try again.";
                    errorMsg.classList.remove('hidden');
                });
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>