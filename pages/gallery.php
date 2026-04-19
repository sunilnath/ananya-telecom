<?php
// pages/gallery.php
session_start();
require_once '../includes/config.php';
require_once '../includes/db.php';

/**
 * 1. Fetch Gallery Hero Settings
 */
try {
    $stmtSets = $pdo->query("SELECT * FROM gallery_settings WHERE id = 1");
    $g_settings = $stmtSets->fetch() ?: [];
} catch (PDOException $e) { $g_settings = []; }

/**
 * 2. Fetch All Gallery Items
 */
try {
    $stmtItems = $pdo->query("SELECT * FROM gallery_items ORDER BY sort_order ASC, created_at DESC");
    $gallery_items = $stmtItems->fetchAll() ?: [];
    
    // Extract unique categories for the filter bar
    $categories = array_unique(array_column($gallery_items, 'category'));
} catch (PDOException $e) { 
    $gallery_items = []; 
    $categories = [];
}

// ==========================================
// 🚀 DYNAMIC SEO & IMAGE GALLERY JSON-LD SETUP
// ==========================================
// Select a fallback OG image from the gallery itself (if available)
$og_image = SITE_LINK . '/assets/images/gallery-og-banner.jpg';
if (!empty($gallery_items) && !empty($gallery_items[0]['image_url'])) {
    $og_image = SITE_LINK . '/uploads/gallery/' . $gallery_items[0]['image_url'];
}

$seo = [
    'title'       => 'Store Gallery & Customer Moments | Ananya Telecom Khusrupur',
    'description' => 'Take a look inside Ananya Telecom, Khusrupur\'s premium mobile showroom. Browse our gallery for store events, latest smartphone unboxings, and happy customers.',
    'keywords'    => 'ananya telecom gallery, mobile store photos, smartphone showroom khusrupur, mobile shop images, tech hub photos, buy mobile khusrupur',
    'image'       => $og_image,
    'url'         => SITE_LINK . '/gallery',
    'type'        => 'website',
    'canonical'   => SITE_LINK . '/gallery',
    'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1', // ✅ SEO BEAST MODE: INDEX ENABLED
    'author'      => 'Ananya Telecom'
];

$json_ld = [
    // 1. Collection Page Schema
    [
        "@context" => "https://schema.org",
        "@type" => "CollectionPage",
        "name" => "Ananya Telecom Store Gallery",
        "description" => "Explore the premium showroom moments, customer interactions, and latest smartphone collections at Ananya Telecom, Khusrupur.",
        "url" => SITE_LINK . "/gallery"
    ],
    // 2. Breadcrumb Schema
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
                "name" => "Gallery",
                "item" => SITE_LINK . "/gallery"
            ]
        ]
    ]
];

// 3. ImageGallery & ImageObject Schema (HIGH QUALITY IMAGE SEO)
if (!empty($gallery_items)) {
    $imageElements = [];
    // Limit to top 30 images to keep payload optimal for Google
    $limit_items = array_slice($gallery_items, 0, 30);
    foreach($limit_items as $item) {
        if(!empty($item['image_url'])) {
            // Dynamic SEO Description logic identical to Image Alt Tag
            $itemAlt = !empty($item['alt']) ? trim($item['alt']) : ucfirst($item['category']) . ' - ' . $item['title'] . ' at Ananya Telecom Khusrupur';
            
            $imageElements[] = [
                "@type" => "ImageObject",
                "url" => SITE_LINK . "/uploads/gallery/" . $item['image_url'],
                "contentUrl" => SITE_LINK . "/uploads/gallery/" . $item['image_url'],
                "name" => $item['title'] . " - Ananya Telecom Khusrupur",
                "caption" => $item['title'],
                "description" => $itemAlt,
                "keywords" => $item['category'] . ", ananya telecom, khusrupur, mobile shop"
            ];
        }
    }
    
    if(!empty($imageElements)) {
        $json_ld[] = [
            "@context" => "https://schema.org",
            "@type" => "ImageGallery",
            "name" => "Ananya Telecom Premium Showroom Moments",
            "description" => "Visual showcase of our products, customers, and events.",
            "url" => SITE_LINK . "/gallery",
            "associatedMedia" => $imageElements
        ];
    }
}
// ==========================================

include '../includes/header.php';
include '../includes/nav.php';
?>

<!-- Gallery Hero Section -->
<section class="pt-32 pb-16 sm:pt-44 sm:pb-24 bg-slate-950 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-40 pointer-events-none">
        <div class="absolute top-0 right-0 w-[400px] md:w-[600px] h-[400px] md:h-[600px] bg-blue-600/20 rounded-full blur-[100px] md:blur-[140px]"></div>
        <div class="absolute bottom-0 left-0 w-[300px] md:w-[500px] h-[300px] md:h-[500px] bg-emerald-600/10 rounded-full blur-[100px] md:blur-[140px]"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10 w-full text-center">
        <!-- Breadcrumbs -->
        <nav class="flex justify-center mb-6 sm:mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2 text-[9px] sm:text-[11px] font-black uppercase tracking-[0.3em]">
                <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-white transition-colors" aria-label="Go to Home">Home</a></li>
                <li class="flex items-center text-blue-50">
                    <svg class="w-3 h-3 text-slate-600 mx-1 sm:mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-blue-500" aria-current="page">Gallery</span>
                </li>
            </ol>
        </nav>

        <h1 class="text-4xl sm:text-6xl md:text-7xl xl:text-8xl font-black mb-6 tracking-tighter leading-[0.9]">
            <!-- 🚀 SEO BEAST MODE: Hidden Keywords for Google Bots, Clean Design for Users -->
            <span class="sr-only">Ananya Telecom Khusrupur Store Gallery - </span>
            <?= htmlspecialchars($g_settings['hero_title'] ?? 'Our') ?> <span class="text-blue-500"><?= htmlspecialchars($g_settings['hero_highlight'] ?? 'Moments.') ?></span>
        </h1>
        <p class="text-base sm:text-xl text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
            <?= htmlspecialchars($g_settings['hero_desc'] ?? 'Explore our showroom and premium devices.') ?>
        </p>
    </div>
</section>

<!-- Gallery Content Section -->
<section class="py-12 sm:py-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Filter Bar -->
        <div class="flex flex-wrap items-center justify-center gap-3 mb-12 sm:mb-16" role="tablist" aria-label="Gallery Filters">
            <button class="filter-btn active px-7 py-3.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all bg-slate-900 text-white shadow-xl shadow-slate-900/10 focus:outline-none focus:ring-4 focus:ring-blue-500/30" data-filter="all" role="tab" aria-selected="true">All</button>
            
            <?php foreach($categories as $cat): ?>
                <button class="filter-btn px-7 py-3.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all bg-white text-slate-500 border border-slate-200 hover:border-blue-500 hover:text-blue-600 shadow-sm focus:outline-none focus:ring-4 focus:ring-blue-500/30" data-filter="<?= htmlspecialchars($cat) ?>" role="tab" aria-selected="false">
                    <?= htmlspecialchars(ucfirst($cat)) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div id="gallery-grid" class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 sm:gap-6 space-y-4 sm:space-y-6">
    <?php if (empty($gallery_items)): ?>
        <div class="col-span-full text-center py-20 text-slate-400 font-bold">No gallery items found.</div>
    <?php else: foreach($gallery_items as $item): 
        // 🚀 DATABASE ALT TEXT OR FALLBACK INJECTION
        $itemAlt = !empty($item['alt']) ? trim($item['alt']) : ucfirst($item['category']) . ' - ' . $item['title'] . ' at Ananya Telecom Khusrupur';
    ?>
        
        <!-- SEMANTIC HTML: <figure> tags are used for self-contained content like images, heavily boosting Image SEO -->
        <figure class="gallery-item group relative overflow-hidden rounded-[2rem] cursor-pointer break-inside-avoid shadow-sm border border-slate-200/50 bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-blue-500/10 focus:outline-none focus:ring-4 focus:ring-blue-500/50" 
             data-category="<?= htmlspecialchars($item['category']) ?>"
             onclick="openGalleryModal('uploads/gallery/<?= htmlspecialchars($item['image_url']) ?>', '<?= htmlspecialchars($item['title']) ?>', '<?= htmlspecialchars(ucfirst($item['category'])) ?>')"
             tabindex="0"
             aria-label="View larger image of <?= htmlspecialchars($item['title']) ?>"
             itemscope itemtype="https://schema.org/ImageObject">
            
            <div class="relative overflow-hidden w-full bg-slate-100">
                <?php if (!empty($item['image_url'])): ?>
                    <!-- LAZY LOADING & KEYWORD RICH ALT/TITLE TAGS FOR GOOGLE IMAGE SEARCH -->
                    <img src="uploads/gallery/<?= htmlspecialchars($item['image_url']) ?>" 
                         alt="<?= htmlspecialchars($itemAlt) ?>" 
                         title="<?= htmlspecialchars($item['title']) ?>"
                         loading="lazy" 
                         decoding="async"
                         itemprop="contentUrl"
                         class="w-full h-auto object-contain transform group-hover:scale-110 transition-transform duration-1000 ease-out">
                    <meta itemprop="name" content="<?= htmlspecialchars($item['title']) ?>">
                    <meta itemprop="description" content="<?= htmlspecialchars($itemAlt) ?>">
                <?php else: ?>
                    <div class="w-full aspect-square bg-slate-200 flex items-center justify-center">
                        <span class="text-slate-400 text-sm">No Image</span>
                    </div>
                <?php endif; ?>

                <!-- SEMANTIC HTML: <figcaption> connects the text to the image directly for search engines -->
                <figcaption class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-8">
                    <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <p class="text-blue-400 text-[10px] font-black uppercase tracking-[0.3em] mb-2" itemprop="keywords"><?= htmlspecialchars(ucfirst($item['category'])) ?></p>
                        <h3 class="text-white text-xl font-bold tracking-tight" itemprop="caption"><?= htmlspecialchars($item['title']) ?></h3>
                    </div>
                </figcaption>
            </div>
        </figure>
    <?php endforeach; endif; ?>
</div>
    </div>
</section>

<!-- ✨ PREMIUM LIGHTBOX MODAL (SCROLLABLE & RESPONSIVE) ✨ -->
<div id="galleryModal" class="fixed inset-0 z-[10000] invisible opacity-0 transition-all duration-500" aria-modal="true" role="dialog">
    <!-- Blur Overlay (Fixed Background) -->
    <div class="absolute inset-0 bg-slate-950/95 backdrop-blur-3xl modal-overlay transition-opacity duration-500" aria-label="Modal Background"></div>
    
    <!-- UI: Close Button (Fixed positioning so it's always visible) -->
    <button onclick="closeGalleryModal()" class="fixed top-6 right-6 sm:top-10 sm:right-10 z-[10010] w-12 h-12 sm:w-16 sm:h-16 bg-white/10 hover:bg-red-500 backdrop-blur-xl border border-white/20 rounded-full flex items-center justify-center text-white transition-all active:scale-90 group focus:outline-none focus:ring-4 focus:ring-red-500/50" aria-label="Close image preview">
        <svg class="w-6 h-6 sm:w-8 sm:h-8 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
    
    <!-- Scrollable Container for Modal Content -->
    <div class="absolute inset-0 z-[10005] overflow-y-auto overflow-x-hidden modal-scroll cursor-zoom-out" onclick="closeGalleryModal()">
        <div class="min-h-full flex items-center justify-center p-4 py-24 sm:p-10">
            
            <!-- Image & Details Content (Clicks inside here won't close modal) -->
            <div id="modalContent" onclick="event.stopPropagation()" class="cursor-auto relative w-full max-w-6xl transform scale-90 translate-y-10 opacity-0 transition-all duration-500 flex flex-col items-center">
                
                <div class="relative group w-full flex justify-center">
                    <div class="relative bg-slate-900/50 rounded-[2.5rem] p-2 sm:p-4 border border-white/10 shadow-2xl overflow-hidden w-full sm:w-auto">
                        <!-- Image is responsive and fits optimally -->
                        <img id="modalImg" src="" alt="Preview enlarged image" class="w-full sm:w-auto h-auto max-h-[80vh] sm:max-h-[85vh] rounded-[1.8rem] object-contain shadow-2xl mx-auto">
                    </div>
                </div>
                
                <div class="mt-8 text-center max-w-2xl px-6 w-full">
                    <span id="modalCategory" class="inline-block px-4 py-1.5 rounded-full bg-blue-600 text-white text-[9px] sm:text-[10px] font-black uppercase tracking-[0.3em] mb-4 shadow-lg shadow-blue-600/30"></span>
                    <h3 id="modalCaption" class="text-white text-2xl sm:text-4xl font-black tracking-tighter leading-tight drop-shadow-md"></h3>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Modal Animation States */
    #galleryModal.visible { visibility: visible; opacity: 1; }
    #galleryModal.visible #modalContent { transform: scale(1) translateY(0); opacity: 1; }
    
    /* Smooth filter transitions */
    .gallery-item { transition: opacity 0.4s ease, transform 0.4s ease, box-shadow 0.4s ease; }
    
    /* Premium Scrollbar for Modal Area */
    .modal-scroll::-webkit-scrollbar { width: 6px; }
    .modal-scroll::-webkit-scrollbar-track { background: transparent; }
    .modal-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
    .modal-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.4); }

    /* Body Lock to prevent background scrolling */
    body.modal-open { overflow: hidden !important; }

    /* Custom breakpoint fix */
    @media (max-width: 640px) {
        #gallery-grid { columns: 1; }
    }
</style>

<script>
    const modal = document.getElementById('galleryModal');
    const modalImg = document.getElementById('modalImg');
    const modalCaption = document.getElementById('modalCaption');
    const modalCategory = document.getElementById('modalCategory');
    const content = document.getElementById('modalContent');

    function openGalleryModal(imgSrc, title, category) {
        // Set data
        modalImg.src = imgSrc;
        modalCaption.textContent = title;
        modalCategory.textContent = category;
        
        // Enhanced Accessibility setup
        modalImg.alt = title + " - " + category + " at Ananya Telecom";

        // Show modal
        modal.classList.add('visible');
        document.body.classList.add('modal-open');
    }

    function closeGalleryModal() {
        modal.classList.remove('visible');
        document.body.classList.remove('modal-open');
        // Clean up source after animation ends to avoid flicker next time
        setTimeout(() => { modalImg.src = ''; }, 500);
    }

    // --- Accessibility Keypress support on items ---
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });

    // --- Filter Logic ---
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // UI Toggle & Accessibility state update
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-slate-900', 'text-white', 'shadow-xl', 'active');
                b.classList.add('bg-white', 'text-slate-500', 'border-slate-200');
                b.setAttribute('aria-selected', 'false');
            });
            this.classList.add('bg-slate-900', 'text-white', 'shadow-xl', 'active');
            this.classList.remove('bg-white', 'text-slate-500', 'border-slate-200');
            this.setAttribute('aria-selected', 'true');

            const filter = this.getAttribute('data-filter');
            const items = document.querySelectorAll('.gallery-item');

            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.95)';
                    setTimeout(() => { item.style.display = 'none'; }, 400);
                }
            });
        });
    });

    // Keyboard support (Escape key)
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('visible')) {
            closeGalleryModal();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>