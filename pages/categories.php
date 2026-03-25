<?php
/**
 * ANANYA TELECOM - Categories Page
 * File: pages/Categories.php
 * * Handles All Categories Grid and Single Category View.
 * Fully responsive, mobile-first design with synced card styles.
 */

// Include core configuration and database connection
include '../includes/header.php';
include '../includes/nav.php';

/**
 * --- DATA INITIALIZATION ---
 */
$category_slug = isset($_GET['cat']) ? $_GET['cat'] : null;

// Filtering & Sorting parameters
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
?>

<!-- Internal Custom Styles for Responsiveness & Fixes -->
<style>
    /* Mega Menu Centering Fix - Ensures the nav container is always the anchor */
    .nav-container {
        position: relative !important;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    
    .cat-hero-gradient {
        background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%);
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

    .cat-img-mask {
        clip-path: polygon(0 0, 100% 0, 100% 90%, 90% 100%, 0 100%);
    }
</style>

<div class="bg-slate-50 min-h-screen pt-20 sm:pt-28 md:pt-32 pb-16 overflow-x-hidden">
    
    <?php if ($category_slug && $category_data): ?>
    
    <!-- ======================================================== -->
    <!-- VIEW 1: SINGLE CATEGORY SHOWROOM (MOBILE FIRST)          -->
    <!-- ======================================================== -->
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">
        
        <!-- Responsive Breadcrumb -->
        <nav class="flex mb-6 sm:mb-8 items-center gap-2 overflow-x-auto no-scrollbar whitespace-nowrap py-2" aria-label="Breadcrumb">
            <a href="<?= SITE_LINK ?>/" class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors">Home</a>
            <svg class="w-2.5 h-2.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
            <a href="<?= SITE_LINK ?>/Categories" class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600 transition-colors">Categories</a>
            <svg class="w-2.5 h-2.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-900"><?= htmlspecialchars($category_data['name']) ?></span>
        </nav>

        <!-- Category Banner (Mobile Responsive) -->
        <div class="cat-hero-gradient rounded-[1.5rem] sm:rounded-[2.5rem] md:rounded-[3.5rem] p-6 sm:p-12 md:p-16 lg:p-20 mb-8 md:mb-12 relative overflow-hidden text-white shadow-xl">
            <div class="absolute inset-0 pointer-events-none opacity-40">
                <div class="absolute -top-24 -right-24 w-64 h-64 sm:w-[400px] sm:h-[400px] bg-blue-600/30 rounded-full blur-[80px] sm:blur-[120px]"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 sm:w-[300px] sm:h-[300px] bg-indigo-600/20 rounded-full blur-[60px] sm:blur-[100px]"></div>
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8 md:gap-12">
                <div class="max-w-3xl text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-3 py-1.5 rounded-full text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest backdrop-blur-md mb-4 sm:mb-6">
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                        Official Store Stock
                    </div>
                    <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-black tracking-tighter mb-4 sm:mb-6 leading-[0.95] sm:leading-[0.85]">
                        <?= htmlspecialchars($category_data['name']) ?>.
                    </h1>
                    <p class="text-slate-400 font-medium text-sm sm:text-lg md:text-xl lg:text-2xl leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Explore our authorized collection of <?= htmlspecialchars(strtolower($category_data['name'])) ?>. 100% genuine products with official warranty.
                    </p>
                </div>
            </div>
        </div>

        <!-- Authorized Brands Marquee (Mobile Responsive) -->
        <?php if(!empty($related_brands)): ?>
        <div class="mb-10 md:mb-16">
            <p class="text-center text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 mb-6">Store Brand Partners</p>
            <div class="flex flex-wrap justify-center items-center gap-6 sm:gap-12 md:gap-16 opacity-30">
                <?php foreach($related_brands as $brand): ?>
                    <span class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-black text-slate-900 tracking-tighter"><?= htmlspecialchars($brand['name']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Sort & Result Counter -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 pb-6 border-b border-slate-200">
            <div class="text-center sm:text-left">
                <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Catalog Results</h2>
                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mt-1 uppercase tracking-widest"><?= count($category_products) ?> units available</p>
            </div>
            
            <form action="" method="GET" class="w-full sm:w-auto">
                <input type="hidden" name="cat" value="<?= htmlspecialchars($category_slug) ?>">
                <div class="relative">
                    <select name="sort" onchange="this.form.submit()" class="w-full sm:w-56 appearance-none bg-white border border-slate-200 text-slate-900 text-xs font-black uppercase tracking-widest rounded-xl px-4 py-3 pr-10 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 cursor-pointer shadow-sm">
                        <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                        <option value="popularity" <?= $sort == 'popularity' ? 'selected' : '' ?>>Most Popular</option>
                        <option value="price-low" <?= $sort == 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price-high" <?= $sort == 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                    <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </form>
        </div>

        <!-- Product Grid (Responsive & Synced with Shop Cards) -->
        <?php if (empty($category_products)): ?>
            <div class="py-20 text-center bg-white rounded-[2rem] border border-slate-200 shadow-sm px-6">
                <p class="text-slate-400 font-black uppercase tracking-widest text-xs">No active inventory in this department currently.</p>
                <a href="<?= SITE_LINK ?>/shop" class="mt-6 inline-block bg-blue-600 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest">Browse Full Shop</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6 md:gap-8">
                <?php foreach($category_products as $p): ?>
                
                <!-- CLEAN & STYLISH PRODUCT CARD -->
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group product-card-hover flex flex-col relative">
                    <!-- Image Area -->
                    <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-8 flex items-center justify-center overflow-hidden">
                        <?php if(!empty($p['badge_text'])): ?>
                            <span class="absolute top-2 left-2 sm:top-3 sm:left-3 <?= htmlspecialchars($p['badge_color'] ?? 'bg-slate-900') ?> text-white text-[7px] sm:text-[9px] font-black px-2 py-1 rounded-md sm:rounded-lg uppercase tracking-widest z-10 shadow-lg"><?= htmlspecialchars($p['badge_text']) ?></span>
                        <?php endif; ?>
                        
                        <img src="../uploads/products/<?= !empty($p['thumb']) ? htmlspecialchars($p['thumb']) : 'https://via.placeholder.com/600x800' ?>" 
                             alt="<?= htmlspecialchars($p['name']) ?>" 
                             class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-1000 ease-out">
                    </div>

                    <!-- Details Area -->
                    <div class="p-4 sm:p-5 flex flex-col flex-1">
                        <div class="flex items-center gap-1 mb-1 sm:mb-2">
                            <span class="bg-emerald-500 text-white text-[8px] sm:text-[9px] font-black px-1.5 py-0.5 rounded flex items-center gap-1"><?= number_format($p['rating'], 1) ?> ★</span>
                            <span class="text-slate-400 text-[8px] sm:text-[10px] font-bold">(<?= number_format($p['reviews_count']) ?>)</span>
                        </div>

                        <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">
                            <?= htmlspecialchars($p['name']) ?>
                        </h3>
                        <p class="text-[10px] text-slate-500 font-bold mb-4 uppercase tracking-wider truncate">
                            <?= htmlspecialchars($p['short_description']) ?>
                        </p>

                        <!-- Price & Action -->
                        <div class="mt-auto">
                            <div class="flex items-center gap-2 mb-3">
                                <p class="text-base sm:text-xl font-black text-slate-900 tracking-tighter">
                                    ₹<?= number_format($p['sale_price'] > 0 ? $p['sale_price'] : $p['regular_price']) ?>
                                </p>
                                <?php if($p['sale_price'] > 0): ?>
                                    <p class="text-[8px] sm:text-xs text-slate-400 line-through font-bold">₹<?= number_format($p['regular_price']) ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[9px] sm:text-[10px] uppercase tracking-widest transition-all">View Details</a>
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
        <div class="max-w-7xl mx-auto px-6 text-center py-32">
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 mb-4 tracking-tighter">Department Not Found</h1>
            <p class="text-slate-500 mb-8 text-sm sm:text-base">Hum ye collection nahi dhoond paaye. Kripya hamare catalog ko dobara check karein.</p>
            <a href="<?= SITE_LINK ?>/Categories" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-black uppercase text-xs tracking-widest inline-block shadow-lg">Back to All Departments</a>
        </div>

    <?php else: ?>

    <!-- ======================================================== -->
    <!-- VIEW 2: ALL DEPARTMENTS GRID (MOBILE FIRST)              -->
    <!-- ======================================================== -->
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <nav class="flex mb-6 md:mb-10" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2 text-[9px] sm:text-[10px] font-black uppercase tracking-widest">
                <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a></li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-slate-300 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-slate-900">Departments</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="mb-10 sm:mb-16 md:mb-24 text-center lg:text-left">
            <h1 class="text-4xl sm:text-6xl md:text-7xl lg:text-9xl font-black text-slate-900 tracking-tighter leading-[0.85] mb-4 sm:mb-8">
                Explore <br class="hidden sm:block"><span class="text-blue-600">Inventory.</span>
            </h1>
            <p class="text-slate-500 font-bold text-sm sm:text-lg md:text-2xl leading-relaxed max-w-3xl mx-auto lg:mx-0">
                Browse through our specialized departments to find exactly what you need. From flagships to authentic accessories.
            </p>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8 md:gap-10">
            <?php foreach($all_categories as $cat): ?>
            <a href="<?= SITE_LINK ?>/Category/<?= htmlspecialchars($cat['slug']) ?>" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[3rem] aspect-[1/1] sm:aspect-[4/3] block bg-slate-900 shadow-xl transition-all hover:-translate-y-2">
                <img src="uploads/categories/<?= $cat['image_url'] ?? 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800' ?>" 
                     alt="<?= htmlspecialchars($cat['name']) ?>" 
                     class="w-full h-full object-cover opacity-60 group-hover:opacity-85 group-hover:scale-110 transition-all duration-1000 ease-out cat-img-mask">
                
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                
                <div class="absolute bottom-6 left-6 right-6 sm:bottom-10 sm:left-10 sm:right-10 text-white z-10">
                    <div class="mb-4 sm:mb-6">
                        <?php if(!empty($cat['icon_svg'])): ?>
                            <div class="w-10 h-10 sm:w-14 sm:h-14 bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl flex items-center justify-center mb-3 sm:mb-6 border border-white/20 group-hover:bg-blue-600 transition-all">
                                <?= $cat['icon_svg'] ?>
                            </div>
                        <?php endif; ?>
                        <h3 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tighter mb-1 sm:mb-2 group-hover:-translate-y-1 transition-transform"><?= htmlspecialchars($cat['name']) ?></h3>
                        <p class="text-white/60 text-[8px] sm:text-[10px] font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all">Official Collection</p>
                    </div>
                    
                    <div class="flex items-center gap-2 text-blue-400 font-black text-[8px] sm:text-[10px] uppercase tracking-widest group-hover:text-white transition-colors">
                        <span>Open Department</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-3 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('translate-y-8', 'opacity-0');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05 });

        document.querySelectorAll('.group, .product-card-hover').forEach(el => {
            el.classList.add('transition-all', 'duration-700', 'translate-y-8', 'opacity-0');
            observer.observe(el);
        });
    });
</script>

<?php include '../includes/footer.php'; ?>