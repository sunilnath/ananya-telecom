<?php
// index.php
include 'includes/header.php';
include 'includes/nav.php';

/**
 * 1. Fetch General Home Settings (Hero text, testimonials, etc.)
 * These come from the 'home_settings' table created earlier.
 */
try {
    $stmtHome = $pdo->query("SELECT * FROM home_settings WHERE id = 1");
    $home_data = $stmtHome->fetch();
} catch (PDOException $e) {
    $home_data = [];
}

/**
 * 2. Fetch Brands for the Marquee
 */
try {
    $stmtBrands = $pdo->query("SELECT name, hover_color FROM brands WHERE status = 'active' ORDER BY sort_order ASC");
    $brands = $stmtBrands->fetchAll();
} catch (PDOException $e) {
    $brands = [];
}

/**
 * 3. Fetch Featured Products (Advanced Join)
 * We pull products where is_featured = 1, their primary image, and category name.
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
    $featured_products = $stmtProds->fetchAll();
} catch (PDOException $e) {
    $featured_products = [];
}

/**
 * 4. Fetch Why Choose Us Features
 */
try {
    $stmtFeatures = $pdo->query("SELECT * FROM home_features ORDER BY sort_order ASC");
    $features = $stmtFeatures->fetchAll();
} catch (PDOException $e) {
    $features = [];
}
?>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient relative pt-10 sm:pt-12 pb-20 sm:pb-24 md:py-36 lg:py-48 xl:py-56 overflow-hidden text-white">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[15%] -right-[5%] w-[400px] md:w-[800px] h-[400px] md:h-[800px] bg-blue-600/30 rounded-full blur-[100px] md:blur-[140px] animate-pulse"></div>
            <div class="absolute -bottom-[15%] -left-[5%] w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-indigo-600/20 rounded-full blur-[100px] md:blur-[140px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 sm:gap-20">
                <div class="w-full lg:w-3/5 text-center lg:text-left space-y-8 sm:space-y-12 order-2 lg:order-1">
                    <div class="inline-flex items-center gap-2 sm:gap-4 bg-white/5 border border-white/10 px-4 sm:px-6 py-2 sm:py-3 rounded-full text-blue-300 text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] sm:tracking-[0.3em] backdrop-blur-md">
                        <span class="flex h-2.5 w-2.5 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
                        </span>
                        <?= htmlspecialchars($home_data['hero_badge'] ?? 'Welcome to Ananya Telecom') ?>
                    </div>
                    <h1 class="text-4xl sm:text-6xl md:text-8xl xl:text-9xl font-black tracking-tighter leading-[0.9] sm:leading-[0.85] lg:leading-[0.8]">
                        <?= htmlspecialchars($home_data['hero_title_1'] ?? 'Latest') ?> <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-300 to-emerald-400"><?= htmlspecialchars($home_data['hero_title_highlight'] ?? 'Mobiles.') ?></span>
                    </h1>
                    <p class="text-base sm:text-xl md:text-2xl text-slate-400 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        <?= htmlspecialchars($home_data['hero_desc'] ?? 'Elevate your digital life with Khusrupur\'s most trusted mobile shop.') ?>
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 sm:gap-6">
                        <a href="<?= SITE_LINK ?>/shop" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white px-8 sm:px-14 py-4 sm:py-6 rounded-2xl sm:rounded-[2rem] font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] shadow-3xl shadow-blue-600/40 transition-all hover:-translate-y-2 active:scale-95 flex items-center justify-center gap-3 group btn-shine">
                            Shop Inventory
                            <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="<?= SITE_LINK ?>/contact" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 backdrop-blur-2xl text-white border border-white/10 px-8 sm:px-14 py-4 sm:py-6 rounded-2xl sm:rounded-[2rem] font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] transition-all text-center active:scale-95">
                            Our Location
                        </a>
                    </div>
                </div>
                
                <!-- Product Visual -->
                <div class="w-full lg:w-2/5 flex justify-center lg:justify-end relative order-1 lg:order-2">
                    <div class="relative w-full max-w-[280px] sm:max-w-[400px] xl:max-w-[450px]">
                        <div class="animate-float relative z-10 p-2 sm:p-4">
                            <div class="rounded-[2.5rem] sm:rounded-[3.5rem] overflow-hidden border-[8px] sm:border-[14px] border-slate-900/90 shadow-[0_40px_80px_-20px_rgba(0,0,0,0.6)]">
                                <img src="<?= htmlspecialchars($home_data['hero_image'] ?? 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800') ?>" alt="Hero" class="w-full">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands Carousel (Dynamic) -->
    <section id="brands" class="py-12 sm:py-20 bg-white border-b border-slate-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 mb-8 text-center">
            <p class="text-[10px] sm:text-[11px] font-black text-slate-400 uppercase tracking-[0.5em]">Global Tech Partners</p>
        </div>
        <div class="marquee-wrapper relative">
            <div class="marquee-container space-x-12 sm:space-x-24 items-center">
                <?php foreach(array_merge($brands, $brands) as $brand): ?>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:<?= htmlspecialchars($brand['hover_color']) ?> transition-all cursor-pointer"><?= htmlspecialchars($brand['name']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Dynamic Products Section -->
    <section id="shop" class="py-20 sm:py-40 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-end gap-10 mb-16 sm:mb-24 text-center md:text-left">
                <div class="space-y-4 sm:space-y-6 max-w-2xl">
                    <h2 class="text-4xl sm:text-6xl md:text-7xl font-black text-slate-900 tracking-tighter leading-none">Fresh <br><span class="text-blue-600">Stock.</span></h2>
                    <p class="text-slate-500 font-bold text-base sm:text-lg leading-relaxed">Verified authorized inventory available in Khusrupur showroom today.</p>
                </div>
                <a href="<?= SITE_LINK ?>/shop" class="w-full sm:w-auto group flex items-center justify-center gap-4 text-[10px] sm:text-[11px] font-black uppercase tracking-[0.3em] text-blue-600 bg-white px-8 sm:px-10 py-4 sm:py-5 rounded-2xl sm:rounded-[1.5rem] shadow-2xl border border-slate-100 hover:bg-blue-600 hover:text-white transition-all active:scale-95 btn-shine">
                    Full Catalog
                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-8">
                <?php foreach($featured_products as $product): ?>
                <!-- Dynamic Product Card -->
                <div class="bg-white p-4 sm:p-6 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 card-hover group cursor-pointer relative overflow-hidden flex flex-col">
                    <div class="relative aspect-[4/5] rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden bg-slate-100 mb-4 sm:mb-6 shadow-inner">
                        <img src="<?= htmlspecialchars($product['thumb_image'] ?? 'https://via.placeholder.com/400x500') ?>" alt="Product" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000">
                        <?php if(!empty($product['badge_text'])): ?>
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4">
                            <span class="<?= htmlspecialchars($product['badge_color']) ?> text-white text-[8px] sm:text-[9px] font-black px-3 py-1.5 rounded-xl uppercase tracking-widest shadow-xl"><?= htmlspecialchars($product['badge_text']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="px-1 flex-1 flex flex-col">
                        <div class="mb-2">
                            <p class="text-[9px] text-blue-600 font-black uppercase tracking-widest mb-1"><?= htmlspecialchars($product['category_name']) ?></p>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight leading-tight truncate"><?= htmlspecialchars($product['name']) ?></h3>
                        </div>
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-50">
                            <div>
                                <p class="text-xl sm:text-2xl font-black text-slate-900 tracking-tighter">
                                    ₹<?= number_format($product['sale_price'] ? $product['sale_price'] : $product['regular_price']) ?>
                                </p>
                                <?php if($product['sale_price']): ?>
                                <p class="text-[10px] text-slate-400 line-through font-bold">₹<?= number_format($product['regular_price']) ?></p>
                                <?php endif; ?>
                            </div>
                            <a href="<?= SITE_LINK ?>/product/<?= $product['slug'] ?>" class="bg-slate-900 text-white p-3 sm:p-4 rounded-xl hover:bg-blue-600 transition-all active:scale-90 group-hover:rotate-6">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section (Dynamic) -->
    <section class="py-20 sm:py-32 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            <div class="grid lg:grid-cols-2 gap-16 sm:gap-24 items-center">
                <div class="space-y-10 sm:space-y-16 text-center lg:text-left">
                    <h2 class="text-4xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-[0.9]">The Ananya <br><span class="text-blue-600">Standard.</span></h2>
                    <div class="grid sm:grid-cols-2 gap-8 text-left">
                        <?php foreach($features as $feature): ?>
                        <div class="space-y-4 group">
                            <div class="w-14 h-14 bg-<?= $feature['color_theme'] ?>-50 text-<?= $feature['color_theme'] ?>-600 rounded-2xl flex items-center justify-center font-black text-xl group-hover:bg-<?= $feature['color_theme'] ?>-600 group-hover:text-white transition-all"><?= $feature['number_text'] ?></div>
                            <h4 class="font-black text-slate-900 uppercase text-[12px] tracking-widest"><?= htmlspecialchars($feature['title']) ?></h4>
                            <p class="text-sm text-slate-500 leading-relaxed"><?= htmlspecialchars($feature['description']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- Testimonial Card -->
                <div class="bg-slate-950 rounded-[3rem] p-10 sm:p-16 text-white relative overflow-hidden group">
                    <div class="absolute -top-20 -right-20 w-80 h-80 bg-blue-600/10 rounded-full blur-[120px]"></div>
                    <p class="text-xl sm:text-2xl font-bold italic relative z-10"><?= htmlspecialchars($home_data['testimonial_quote'] ?? '') ?></p>
                    <div class="mt-12 flex items-center gap-4 relative z-10">
                        <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center font-black text-xl"><?= htmlspecialchars($home_data['testimonial_initials'] ?? 'AK') ?></div>
                        <div>
                            <p class="font-black text-lg"><?= htmlspecialchars($home_data['testimonial_name'] ?? 'Guest') ?></p>
                            <p class="text-[10px] text-blue-500 uppercase font-black tracking-widest"><?= htmlspecialchars($home_data['testimonial_role'] ?? 'Customer') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>