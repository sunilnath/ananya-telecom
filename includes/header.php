<?php
// includes/header.php

// Config aur Database files include karte hain
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

// Database se settings load karte hain
$settings = getSiteSettings($pdo);

// Fallback values from DB
$fallback_title = $settings['site_title'] ?? 'Ananya Telecom';
$fallback_desc = $settings['meta_description'] ?? 'Best Mobile Store in Khusrupur, Bihar. Buy smartphones and accessories.';
$theme_color = $settings['theme_color'] ?? '#2563eb';
$contact_phone = $settings['contact_phone'] ?? '+91 77799 99458';
$address = $settings['address'] ?? 'Station Rd, Khusrupur, Bihar';

// --- ADVANCED DYNAMIC SEO LOGIC ---
$raw_title = $seo['title'] ?? $fallback_title;
$raw_desc = $seo['description'] ?? $fallback_desc;

// 🔥 STRICT SEO FIX: Optimize Description Length for WhatsApp & Facebook (Max 145 chars is safest)
$clean_desc = trim(strip_tags(str_replace('&nbsp;', ' ', $raw_desc)));
$page_desc = mb_strlen($clean_desc) > 145 ? mb_substr($clean_desc, 0, 142) . '...' : $clean_desc;

$page_title = trim(strip_tags($raw_title));
$page_keywords = $seo['keywords'] ?? 'mobile shop, ananya telecom, smartphones, khusrupur';

// 🔥 DYNAMIC LIVE OG IMAGE GENERATOR LOGIC
// Agar page type 'product' hai, toh fixed 1200x630 ki image live generate hogi
// 🔥 DYNAMIC LIVE OG IMAGE GENERATOR LOGIC (UPDATED)
if (($seo['type'] ?? '') === 'product' && !empty($product['slug'])) {
    // Ab hum sirf slug bhejenge, baaki sab og-image.php khud database se fetch karega!
    $page_image = SITE_LINK . "/og-image.php?slug=" . urlencode($product['slug']);
} else {
    $page_image = $seo['image'] ?? (SITE_LINK . '/assets/images/default-share.jpg');
}

$page_url = $seo['url'] ?? (SITE_LINK . $_SERVER['REQUEST_URI']);
$page_canonical = $seo['canonical'] ?? $page_url; // Canonical tags duplicate content se bachate hain
$page_robots = $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'; // Default full index
$page_author = $seo['author'] ?? 'Ananya Telecom';
$page_type = $seo['type'] ?? 'website'; // Can be 'article', 'product', 'profile', etc.
$page_locale = $seo['locale'] ?? 'en_IN'; // Local SEO Target
$twitter_site = $seo['twitter_site'] ?? '@AnanyaTelecom'; 
$published_time = $seo['published_time'] ?? '';
$modified_time = $seo['modified_time'] ?? '';

// 🔥 IMAGE WARNING FIX: If it's a product, use small summary card instead of large banner
$twitter_card = ($page_type === 'product') ? 'summary' : 'summary_large_image';

// Format phone number for WhatsApp
$wa_number = preg_replace('/[^0-9]/', '', $contact_phone);

// User login check
$is_user_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- ⚡ PERFORMANCE: DNS Prefetch & Preconnect for Core Web Vitals (LCP) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">

    <!-- Primary Meta Tags -->
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="title" content="<?= htmlspecialchars($page_title) ?>">
    <meta name="description" content="<?= htmlspecialchars($page_desc) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($page_keywords) ?>">
    <meta name="author" content="<?= htmlspecialchars($page_author) ?>">
    <meta name="publisher" content="<?= htmlspecialchars($fallback_title) ?>">
    <meta name="robots" content="<?= htmlspecialchars($page_robots) ?>">
    <meta name="googlebot" content="<?= htmlspecialchars($page_robots) ?>">
    <meta name="theme-color" content="<?= htmlspecialchars($theme_color) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="<?= htmlspecialchars($fallback_title) ?>">
    <meta name="format-detection" content="telephone=no">

    <!-- Canonical URL (Google Loves This) -->
    <link rel="canonical" href="<?= htmlspecialchars($page_canonical) ?>">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="<?= htmlspecialchars($page_type) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($fallback_title) ?>">
    <meta property="og:locale" content="<?= htmlspecialchars($page_locale) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($page_url) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_desc) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($page_image) ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($page_image) ?>">
    <meta property="og:image:alt" content="<?= htmlspecialchars($page_title) ?>">
    
    <!-- 🔥 Force Large Banner Preview on Social Media (Perfect for our new 1200x630 image) -->
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    
    <?php if(!empty($published_time)): ?>
    <meta property="article:published_time" content="<?= htmlspecialchars($published_time) ?>">
    <?php endif; ?>
    <?php if(!empty($modified_time)): ?>
    <meta property="article:modified_time" content="<?= htmlspecialchars($modified_time) ?>">
    <?php endif; ?>

    <!-- E-Commerce Product OG Tags (WhatsApp/FB Catalog) -->
    <?php if(isset($seo['price_amount'])): ?>
    <meta property="product:price:amount" content="<?= htmlspecialchars($seo['price_amount']) ?>">
    <meta property="product:price:currency" content="<?= htmlspecialchars($seo['price_currency'] ?? 'INR') ?>">
    <?php endif; ?>
    <?php if(isset($seo['availability'])): ?>
    <meta property="product:availability" content="<?= htmlspecialchars($seo['availability']) ?>">
    <?php endif; ?>

    <!-- Twitter -->
    <meta name="twitter:card" content="<?= htmlspecialchars($twitter_card) ?>">
    <meta name="twitter:domain" content="<?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? '') ?>">
    <meta name="twitter:site" content="<?= htmlspecialchars($twitter_site) ?>">
    <meta name="twitter:url" content="<?= htmlspecialchars($page_url) ?>">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_desc) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($page_image) ?>">

    <!-- 🌐 GLOBAL WEBSITE SCHEMA: Enables Sitelinks Search Box in Google -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "<?= htmlspecialchars($fallback_title) ?>",
      "url": "<?= SITE_LINK ?>/",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?= SITE_LINK ?>/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    <!-- Dynamic JSON-LD Structured Data (For specific pages like Products, LocalBusiness) -->
    <?php if (isset($json_ld) && !empty($json_ld)): ?>
    <script type="application/ld+json">
        <?= json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
    <?php endif; ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <?php if (isset($page_assets['css']) && is_array($page_assets['css'])): ?>
    <?php foreach ($page_assets['css'] as $css_file): ?>
        <link rel="stylesheet" href="<?= SITE_LINK ?>/assets/css/<?= htmlspecialchars($css_file) ?>?v=<?= time() ?>">
    <?php endforeach; ?>
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    
    <style>
        :root { scroll-padding-top: 5rem; }
        body { 
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; 
            -webkit-tap-highlight-color: transparent;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        /* 🚀 FLOATING ICONS FIX (NO FLICKER) 🚀 */
        #whatsapp-floating, #cart-floating {
            position: fixed !important;
            right: 1.5rem;
            z-index: 998; /* Just below modal */
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #whatsapp-floating { bottom: 1.5rem; }
        #cart-floating { bottom: 6.5rem; }

        @media (min-width: 640px) {
            #whatsapp-floating { bottom: 2rem; right: 2rem; }
            #cart-floating { bottom: 7.5rem; right: 2rem; }
        }

        @keyframes floating-udta {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(2deg); }
        }
        .animate-udta { animation: floating-udta 5s ease-in-out infinite; }

        /* 🔍 SEARCH MODAL PREMIUM UI 🔍 */
        #search-modal {
            position: fixed !important;
            inset: 0 !important;
            z-index: 9999 !important; /* Highest Layer */
            display: flex;
            align-items: flex-start;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(15px);
            padding: 1rem;
        }
        #search-modal.active { opacity: 1; visibility: visible; }
        
        #search-container {
            transform: translateY(30px) scale(0.95);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            width: 100%;
            max-width: 1000px;
        }
        #search-modal.active #search-container { transform: translateY(0) scale(1); }

        .glass-nav { 
            background: rgba(255, 255, 255, 0.75); 
            backdrop-filter: blur(20px) saturate(180%); 
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 selection:bg-blue-600 selection:text-white overflow-x-hidden">
    
    <!-- 🔍 Global AJAX Search Modal (With Accessibility Tags) -->
    <div id="search-modal" role="dialog" aria-modal="true" aria-labelledby="search-heading" onclick="if(event.target.id==='search-modal') closeHeaderSearch()">
        <div id="search-container" class="relative bg-white rounded-[2.5rem] shadow-2xl p-6 sm:p-12 mt-12 sm:mt-20 mx-auto max-h-[85vh] overflow-y-auto custom-scrollbar flex flex-col">
            
            <div class="flex items-center justify-between mb-8 sm:mb-10 shrink-0">
                <div>
                    <h2 id="search-heading" class="text-xl sm:text-3xl font-black text-slate-900 tracking-tighter uppercase leading-none">Find Magic</h2>
                    <p class="text-slate-400 text-[10px] sm:text-xs font-bold tracking-widest mt-2 uppercase">Search our premium inventory</p>
                </div>
                <button onclick="closeHeaderSearch()" aria-label="Close search modal" class="p-3 sm:p-4 bg-slate-100 rounded-2xl hover:bg-red-50 hover:text-red-500 transition-all active:scale-90 text-slate-900 focus:outline-none focus:ring-4 focus:ring-red-500/30">
                    <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="relative shrink-0 mb-8">
                <form action="<?= SITE_LINK ?>/search" method="GET" class="relative group" role="search">
                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="search" id="header-search-input" aria-label="Search for products" name="q" placeholder="iPhone 16, Samsung Buds, Covers..." class="w-full bg-slate-50 border-2 border-slate-100 focus:border-blue-600 focus:bg-white px-16 py-6 rounded-3xl text-base sm:text-xl font-black text-slate-900 focus:outline-none transition-all shadow-inner" autocomplete="off">
                </form>
            </div>
            
            <div id="default-search-suggestions" class="space-y-6">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">Quick Suggestions</p>
                <div class="flex flex-wrap gap-2">
                    <a href="<?= SITE_LINK ?>/search?q=iPhone" class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-[10px] font-black text-slate-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">iPhone Series</a>
                    <a href="<?= SITE_LINK ?>/search?q=Buds" class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-[10px] font-black text-slate-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">Wireless Earbuds</a>
                </div>
            </div>

            <div id="header-search-results" class="mt-8 hidden pb-4" aria-live="polite"></div>
        </div>
    </div>

    <!-- Top Info Bar -->
    <div class="hidden sm:flex bg-slate-900 text-white text-[10px] py-2.5 px-10 justify-between items-center relative z-[60] font-bold tracking-widest uppercase border-b border-white/5">
        <div class="flex items-center gap-8">
            <span class="flex items-center gap-2 text-blue-400">
                <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 005.453 5.454l.774-1.549a1 1 0 011.06-.539l4.436.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                <?= htmlspecialchars($contact_phone) ?>
            </span>
            <span class="opacity-40"><?= htmlspecialchars($address) ?></span>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse" aria-hidden="true"></span>
                <span>Open Today</span>
            </div>
            <a href="<?= SITE_LINK ?>/contact" class="hover:text-blue-400 transition-colors focus:outline-none focus:underline">Help Center</a>
        </div>
    </div>

    <script>
        // Independent Modal Logic for Search
        function openHeaderSearch() {
            const modal = document.getElementById('search-modal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                const input = document.getElementById('header-search-input');
                if(input) input.focus();
            }, 400);
        }

        function closeHeaderSearch() {
            const modal = document.getElementById('search-modal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Global listener for the open button
            const openBtn = document.getElementById('search-open-btn');
            if(openBtn) {
                openBtn.onclick = (e) => {
                    e.preventDefault();
                    openHeaderSearch();
                };
            }

            // AJAX Live Search Logic
            const input = document.getElementById('header-search-input');
            const results = document.getElementById('header-search-results');
            const suggestions = document.getElementById('default-search-suggestions');
            let debounce;

            if(input) {
                input.addEventListener('input', (e) => {
                    clearTimeout(debounce);
                    const q = e.target.value.trim();
                    
                    if(q === '') {
                        if(suggestions) suggestions.classList.remove('hidden');
                        if(results) results.classList.add('hidden');
                        return;
                    }

                    if(suggestions) suggestions.classList.add('hidden');
                    if(results) {
                        results.classList.remove('hidden');
                        results.innerHTML = '<div class="flex justify-center py-10"><div class="w-10 h-10 border-4 border-slate-100 border-t-blue-600 rounded-full animate-spin"></div></div>';
                    }

                    debounce = setTimeout(() => {
                        fetch(`<?= SITE_LINK ?>/search?ajax=1&q=${encodeURIComponent(q)}`)
                            .then(r => r.text())
                            .then(html => {
                                if(results) {
                                    results.innerHTML = html || '<p class="text-center py-10 font-bold text-slate-400">No matching products found.</p>';
                                }
                            });
                    }, 400);
                });
            }

            // ESC Key listener
            document.addEventListener('keydown', e => { 
                if(e.key === 'Escape') closeHeaderSearch(); 
            });
        });
    </script>