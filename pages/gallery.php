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
                <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-white transition-colors">Home</a></li>
                <li class="flex items-center text-blue-50">
                    <svg class="w-3 h-3 text-slate-600 mx-1 sm:mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-blue-500">Gallery</span>
                </li>
            </ol>
        </nav>

        <h1 class="text-4xl sm:text-6xl md:text-7xl xl:text-8xl font-black mb-6 tracking-tighter leading-[0.9]">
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
        <div class="flex flex-wrap items-center justify-center gap-3 mb-12 sm:mb-16">
            <button class="filter-btn active px-7 py-3.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all bg-slate-900 text-white shadow-xl shadow-slate-900/10" data-filter="all">All</button>
            
            <?php foreach($categories as $cat): ?>
                <button class="filter-btn px-7 py-3.5 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all bg-white text-slate-500 border border-slate-200 hover:border-blue-500 hover:text-blue-600 shadow-sm" data-filter="<?= htmlspecialchars($cat) ?>">
                    <?= htmlspecialchars(ucfirst($cat)) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div id="gallery-grid" class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 sm:gap-6 space-y-4 sm:space-y-6">
    <?php if (empty($gallery_items)): ?>
        <div class="col-span-full text-center py-20 text-slate-400 font-bold">No gallery items found.</div>
    <?php else: foreach($gallery_items as $item): ?>
        <div class="gallery-item group relative overflow-hidden rounded-[2rem] cursor-pointer break-inside-avoid shadow-sm border border-slate-200/50 bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-blue-500/10" 
             data-category="<?= htmlspecialchars($item['category']) ?>"
             onclick="openGalleryModal('uploads/gallery/<?= htmlspecialchars($item['image_url']) ?>', '<?= htmlspecialchars($item['title']) ?>', '<?= htmlspecialchars(ucfirst($item['category'])) ?>')">
            
            <div class="relative overflow-hidden w-full bg-slate-100">
                <?php if (!empty($item['image_url'])): ?>
                    <img src="uploads/gallery/<?= htmlspecialchars($item['image_url']) ?>" 
                         alt="<?= htmlspecialchars($item['title']) ?>" 
                         class="w-full h-auto object-contain transform group-hover:scale-110 transition-transform duration-1000 ease-out">
                <?php else: ?>
                    <div class="w-full aspect-square bg-slate-200 flex items-center justify-center">
                        <span class="text-slate-400 text-sm">No Image</span>
                    </div>
                <?php endif; ?>

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-8">
                    <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <p class="text-blue-400 text-[10px] font-black uppercase tracking-[0.3em] mb-2"><?= htmlspecialchars(ucfirst($item['category'])) ?></p>
                        <h3 class="text-white text-xl font-bold tracking-tight"><?= htmlspecialchars($item['title']) ?></h3>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>
    </div>
</section>

<!-- ✨ PREMIUM LIGHTBOX MODAL ✨ -->
<div id="galleryModal" class="fixed inset-0 z-[10000] invisible opacity-0 transition-all duration-500 flex items-center justify-center p-4 sm:p-10">
    <!-- Blur Overlay -->
    <div class="absolute inset-0 bg-slate-950/95 backdrop-blur-3xl modal-overlay cursor-zoom-out" onclick="closeGalleryModal()"></div>
    
    <!-- UI: Close Button (Large touch target) -->
    <button onclick="closeGalleryModal()" class="fixed top-6 right-6 sm:top-10 sm:right-10 z-[10010] w-12 h-12 sm:w-16 sm:h-16 bg-white/10 hover:bg-red-500 backdrop-blur-xl border border-white/20 rounded-full flex items-center justify-center text-white transition-all active:scale-90 group">
        <svg class="w-6 h-6 sm:w-8 sm:h-8 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
    
    <!-- Image & Details Container -->
    <div id="modalContent" class="relative w-full max-w-6xl transform scale-90 translate-y-10 opacity-0 transition-all duration-500 z-[10005] flex flex-col items-center">
        
        <div class="relative group w-full flex justify-center">
            <div class="relative bg-slate-900/50 rounded-[2.5rem] p-2 sm:p-4 border border-white/10 shadow-2xl overflow-hidden">
                <img id="modalImg" src="" alt="Preview" class="max-h-[65vh] sm:max-h-[75vh] w-auto max-w-full rounded-[1.8rem] object-contain shadow-2xl">
            </div>
        </div>
        
        <div class="mt-8 text-center max-w-2xl px-6">
            <span id="modalCategory" class="inline-block px-4 py-1.5 rounded-full bg-blue-600 text-white text-[9px] sm:text-[10px] font-black uppercase tracking-[0.3em] mb-4"></span>
            <h3 id="modalCaption" class="text-white text-2xl sm:text-4xl font-black tracking-tighter leading-tight"></h3>
        </div>
    </div>
</div>

<style>
    /* Modal Animation States */
    #galleryModal.visible { visibility: visible; opacity: 1; }
    #galleryModal.visible #modalContent { transform: scale(1) translateY(0); opacity: 1; }
    
    /* Smooth filter transitions */
    .gallery-item { transition: opacity 0.4s ease, transform 0.4s ease, box-shadow 0.4s ease; }
    
    /* Body Lock */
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

    // --- Filter Logic ---
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // UI Toggle
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-slate-900', 'text-white', 'shadow-xl', 'active');
                b.classList.add('bg-white', 'text-slate-500', 'border-slate-200');
            });
            this.classList.add('bg-slate-900', 'text-white', 'shadow-xl', 'active');
            this.classList.remove('bg-white', 'text-slate-500', 'border-slate-200');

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
        if (e.key === 'Escape') closeGalleryModal();
    });
</script>

<?php include '../includes/footer.php'; ?>