<?php
// pages/single-product.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

include '../includes/header.php';
include '../includes/nav.php';

$product_slug = isset($_GET['product']) ? $_GET['product'] : null;

if (!$product_slug) {
    echo "<script>window.location.href='".SITE_LINK."/shop';</script>";
    exit;
}

$is_logged_in = isset($_SESSION['user_id']);

try {
    $stmt = $pdo->prepare("
        SELECT p.*, b.name as brand_name, c.name as category_name, c.slug as category_slug
        FROM products p
        JOIN brands b ON p.brand_id = b.id
        JOIN categories c ON p.category_id = c.id
        WHERE p.slug = ? AND p.status = 'active'
    ");
    $stmt->execute([$product_slug]);
    $product = $stmt->fetch();

    if (!$product) {
        echo "<div class='min-h-screen flex flex-col items-center justify-center p-10 text-center'> 
                <h1 class='text-4xl font-black mb-4 text-slate-900 tracking-tighter'>Product Not Found</h1> 
                <p class='text-slate-500 mb-8 font-medium'>Yeh product shayad hata diya gaya hai.</p>
                <a href='".SITE_LINK."/shop' class='bg-blue-600 text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-xl shadow-blue-600/20 hover:bg-slate-900 transition-all'>Back to Shop</a>
              </div>";
        include '../includes/footer.php';
        exit;
    }

    $product_id = $product['id'];
    $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];

    $stmtImg = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
    $stmtImg->execute([$product_id]);
    $images = $stmtImg->fetchAll();

    $stmtVar = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
    $stmtVar->execute([$product_id]);
    $variants = $stmtVar->fetchAll() ?: [];
    
    $colors = array_filter($variants, function($v) { return $v['variant_type'] == 'color'; });
    $storage = array_filter($variants, function($v) { return in_array($v['variant_type'], ['storage', 'size', 'ram']); });

    $stmtSpec = $pdo->prepare("SELECT * FROM product_specifications WHERE product_id = ? ORDER BY sort_order ASC");
    $stmtSpec->execute([$product_id]);
    $specs = $stmtSpec->fetchAll();

    $stmtRelated = $pdo->prepare("SELECT p.*, pi.image_url as thumb FROM products p LEFT JOIN product_images pi ON p.id=pi.product_id AND pi.is_primary=1 WHERE p.category_id=? AND p.id!=? LIMIT 4");
    $stmtRelated->execute([$product['category_id'], $product_id]);
    $related = $stmtRelated->fetchAll();

} catch (PDOException $e) {
    die("Database Error.");
}

$discount = 0;
if ($product['sale_price'] > 0) {
    $discount = round((($product['regular_price'] - $product['sale_price']) / $product['regular_price']) * 100);
}

$js_images = [];
foreach($images as $img) { $js_images[] = $img['image_url']; }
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
    
    /* Image Zoom */
    .zoom-container { overflow: hidden; cursor: zoom-in; }
    .zoom-container img { transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1); }
    
    /* Variant Styles */
    .variant-btn-active { border-color: #2563eb !important; background-color: #eff6ff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1); }
    .color-dot-active { outline: 2px solid #2563eb; outline-offset: 3px; transform: scale(1.1); }

    /* Rich Text Modern Styles */
    .rich-text-content h2 { font-size: 2.5rem; font-weight: 900; color: #0f172a; margin-bottom: 1.5rem; tracking: -0.05em; line-height: 1.1; }
    .rich-text-content p { font-size: 1.125rem; color: #64748b; line-height: 1.8; margin-bottom: 1.5rem; }
    .rich-text-content ul { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin: 2rem 0; }
    .rich-text-content li { background: #fff; padding: 1.25rem; border-radius: 1.25rem; border: 1px solid #f1f5f9; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 0.75rem; }
    .rich-text-content li::before { content: "✔"; color: #2563eb; font-size: 1.2rem; }
.rich-text-content {
    white-space: pre-line; /* Ya 'pre-wrap' use karein */
}   
    /* Modal Fixes */
    #gallery-lightbox {
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        height: 100vh !important;
        width: 100vw !important;
    }
</style>

<div class="bg-slate-50 pt-24 sm:pt-32 pb-32 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Premium Breadcrumb -->
        <nav class="flex mb-8 sm:mb-12 text-[10px] sm:text-xs font-black uppercase tracking-widest text-slate-400">
            <a href="<?= SITE_LINK ?>/" class="hover:text-blue-600 transition-all">Home</a> 
            <span class="mx-3 opacity-30">/</span> <a href="<?= SITE_LINK ?>/shop" class="hover:text-blue-600 transition-all">Phones</a>
            <span class="mx-3 opacity-30">/</span> <span class="text-slate-900"><?= htmlspecialchars($product['name']) ?></span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-12 lg:gap-20 items-start">
            
            <!-- 🖼️ Left: Interactive Image Gallery -->
            <div class="w-full lg:w-7/12 flex flex-col gap-6 lg:sticky lg:top-28">
                <div id="main-image-container" class="zoom-container bg-white rounded-[3rem] border border-slate-200 p-10 sm:p-20 aspect-square flex items-center justify-center relative shadow-sm group">
                    <?php if($product['badge_text']): ?>
                        <span class="absolute top-8 left-8 <?= $product['badge_color'] ?> text-white text-[10px] font-black px-4 py-2 rounded-xl uppercase tracking-widest z-10 shadow-xl shadow-blue-600/10"><?= htmlspecialchars($product['badge_text']) ?></span>
                    <?php endif; ?>
                    
                    <img id="main-product-image" src="<?= !empty($images) ? $images[0]['image_url'] : 'https://via.placeholder.com/800' ?>" class="w-full h-full object-contain mix-blend-multiply drop-shadow-2xl transition-transform duration-500">
                    
                    <button onclick="openLightbox()" class="absolute bottom-8 right-8 bg-white/90 backdrop-blur-md w-14 h-14 rounded-full shadow-2xl flex items-center justify-center text-slate-500 hover:text-blue-600 transition-all scale-90 group-hover:scale-100 opacity-0 group-hover:opacity-100 hidden sm:flex">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                    </button>
                </div>

                <!-- Thumbnails -->
                <div class="flex gap-4 overflow-x-auto no-scrollbar snap-x pb-4">
                    <?php foreach($images as $idx => $img): ?>
                        <button onclick="changeImg('<?= htmlspecialchars($img['image_url'], ENT_QUOTES) ?>', this)" 
                                class="thumb-btn flex-shrink-0 w-20 h-20 sm:w-28 sm:h-28 bg-white rounded-3xl border-2 snap-center transition-all p-3 <?= $idx==0?'border-blue-600 ring-4 ring-blue-50':'border-slate-100' ?>">
                            <img src="<?= htmlspecialchars($img['image_url']) ?>" class="w-full h-full object-contain mix-blend-multiply pointer-events-none">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 📄 Right: Detailed Info & Selection -->
            <div class="w-full lg:w-5/12">
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="bg-blue-600 text-white text-[10px] font-black px-3 py-1.5 rounded-lg flex items-center gap-1 shadow-lg shadow-blue-600/20">NEW ARRIVAL</span>
                        <span class="text-slate-400 font-black text-[10px] uppercase tracking-[0.2em]"><?= htmlspecialchars($product['brand_name']) ?></span>
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-black tracking-tighter text-slate-900 leading-[1] mb-6"><?= htmlspecialchars($product['name']) ?></h1>
                    <p class="text-slate-500 font-bold text-lg lg:text-xl leading-relaxed"><?= htmlspecialchars($product['short_description']) ?></p>
                </div>

                <!-- Price Card -->
                <div class="bg-white rounded-[2.5rem] border border-slate-200 p-8 sm:p-10 mb-10 shadow-sm relative overflow-hidden group">
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-blue-600/5 rounded-full blur-3xl group-hover:bg-blue-600/10 transition-all"></div>
                    <div class="flex flex-col gap-2">
                        <span class="text-[10px] font-black text-blue-600 uppercase tracking-[0.3em]">Exclusive Offer Price</span>
                        <div class="flex items-baseline gap-4">
                            <span id="display-price" class="text-5xl sm:text-6xl font-black text-slate-900 tracking-tighter" data-base="<?= floatval($base_price) ?>">₹<?= number_format($base_price) ?></span>
                            <?php if($product['sale_price'] > 0): ?>
                                <span class="text-2xl text-slate-300 line-through font-bold">₹<?= number_format($product['regular_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if($discount > 0): ?>
                            <div class="mt-4 flex items-center gap-3">
                                <span class="bg-emerald-500 text-white text-[11px] font-black px-4 py-1.5 rounded-full">YOU SAVE <?= $discount ?>%</span>
                                <span class="text-xs font-bold text-slate-400 italic">*Stock limited, buy now.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Variant Selection -->
                <div class="space-y-12 mb-12">
                    <?php if(!empty($colors)): ?>
                    <div>
                        <div class="flex items-center justify-between mb-5 px-1">
                            <h4 class="text-[11px] font-black uppercase tracking-widest text-slate-400">Select Finish</h4>
                            <span id="selected-color-name" class="text-xs font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-lg">Pick a Color</span>
                        </div>
                        <div class="flex flex-wrap gap-5">
                            <?php foreach($colors as $c): ?>
                                <button onclick="selectVariant('color', '<?= htmlspecialchars($c['variant_name'], ENT_QUOTES) ?>', 0, this)" 
                                        class="color-btn w-12 h-12 rounded-full border-4 border-white shadow-xl cursor-pointer transition-all hover:scale-110 active:scale-95" 
                                        style="background-color: <?= htmlspecialchars($c['variant_value']) ?>;" 
                                        title="<?= htmlspecialchars($c['variant_name']) ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($storage)): ?>
                    <div>
                        <h4 class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-5 px-1">Configuration</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <?php foreach($storage as $st): ?>
                                <button onclick="selectVariant('storage', '<?= htmlspecialchars($st['variant_name'], ENT_QUOTES) ?>', <?= floatval($st['price_adjustment']) ?>, this)" 
                                        class="storage-btn border-2 border-slate-200 bg-white p-6 rounded-3xl font-black text-sm transition-all hover:border-blue-600 hover:shadow-lg flex flex-col items-center">
                                    <span class="text-slate-900 text-lg"><?= htmlspecialchars($st['variant_name']) ?></span>
                                    <?php if($st['price_adjustment'] > 0): ?>
                                        <span class="text-[10px] text-emerald-600 mt-1">+₹<?= number_format($st['price_adjustment']) ?></span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Desktop Actions -->
                <div class="hidden lg:flex gap-4">
                    <button onclick="handleOrder('add')" class="flex-1 bg-white text-slate-900 border-2 border-slate-900 h-20 rounded-3xl font-black text-xs uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all flex justify-center items-center gap-3 active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        Add to Cart
                    </button>
                    <button onclick="handleOrder('buy')" class="flex-[1.5] bg-blue-600 text-white h-20 rounded-3xl font-black text-xs uppercase tracking-widest shadow-2xl shadow-blue-600/30 hover:bg-blue-700 transition-all flex justify-center items-center gap-3 active:scale-95 btn-shine">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Instant Checkout
                    </button>
                </div>
            </div>
        </div>

        <!-- 🚀 MODERN TABS: FEATURES & SPECS 🚀 -->
        <div class="mt-24 lg:mt-32">
            <div class="flex items-center justify-center gap-2 sm:gap-4 mb-10 overflow-x-auto no-scrollbar" id="product-tabs">
                <button data-target="desc-pane" class="tab-btn py-5 px-8 sm:px-12 rounded-2xl font-black text-xs uppercase tracking-widest transition-all bg-white shadow-sm border-2 border-blue-600 text-blue-600 whitespace-nowrap">Description </button>
                <button data-target="specs-pane" class="tab-btn py-5 px-8 sm:px-12 rounded-2xl font-black text-xs uppercase tracking-widest transition-all bg-white shadow-sm border-2 border-transparent text-slate-400 hover:text-slate-900 whitespace-nowrap">Specs</button>
            </div>

            <div class="bg-white rounded-[3.5rem] border border-slate-200 p-8 sm:p-20 shadow-sm min-h-[500px]">
                <!-- Pane 1: Rich Description -->
                <div class="rich-text-content max-w-4xl mx-auto">
    <?php 
    if(!empty($product['long_description'])) {
        // Literal \r\n ko <br> mein convert kar rahe hain
        $description = str_replace(['\r\n', '\r', '\n'], '<br>', $product['long_description']);
        echo $description;
    } else {
        echo "<div class='text-center py-20 text-slate-400 italic uppercase font-black'>Experience coming soon.</div>";
    }
    ?>
</div>

                <!-- Pane 2: Stylish Specifications -->
                <div id="specs-pane" class="tab-pane hidden">
                    <div class="max-w-5xl mx-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-2">
                            <?php if(!empty($specs)): ?>
                                <?php foreach($specs as $spec): ?>
                                    <div class="flex items-center justify-between py-8 border-b border-slate-50 hover:bg-slate-50/50 transition-colors px-6 rounded-2xl group">
                                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-blue-600 transition-colors"><?= htmlspecialchars($spec['spec_key']) ?></span>
                                        <span class="text-lg font-black text-slate-900 text-right"><?= htmlspecialchars($spec['spec_value']) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-span-full py-20 text-center text-slate-400 italic">No specific specs found for this model.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="mt-32">
            <h3 class="text-3xl font-black text-slate-900 tracking-tighter mb-12 flex items-center gap-4">
                Recommended For You
                <span class="h-1 bg-blue-600 flex-1 rounded-full opacity-10"></span>
            </h3>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-10">
                <?php foreach($related as $r): ?>
                    <a href="<?= SITE_LINK ?>/product/<?= htmlspecialchars($r['slug']) ?>" class="group bg-white rounded-[2.5rem] p-6 border border-slate-100 hover:shadow-2xl transition-all duration-700 flex flex-col h-full">
                        <div class="aspect-square bg-slate-50/50 rounded-[2rem] mb-8 p-6 overflow-hidden relative">
                            <img src="<?= htmlspecialchars($r['thumb'] ?: 'https://via.placeholder.com/400') ?>" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-all duration-700">
                        </div>
                        <h4 class="text-lg font-black text-slate-900 mb-2 truncate group-hover:text-blue-600 transition-colors"><?= htmlspecialchars($r['name']) ?></h4>
                        <p class="text-blue-600 font-black text-xl mt-auto">₹<?= number_format($r['sale_price'] > 0 ? $r['sale_price'] : $r['regular_price']) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- 📱 MOBILE STICKY BOTTOM BAR (Z-INDEX FIXED) 📱 -->
<div class="lg:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-xl border-t border-slate-200 p-4 z-[80] flex gap-3 shadow-[0_-15px_40px_rgba(0,0,0,0.1)] pb-safe sm:pb-6">
    <button onclick="handleOrder('add')" class="flex-1 bg-white text-slate-900 border-2 border-slate-900 h-14 rounded-2xl font-black text-[11px] uppercase tracking-widest active:scale-95 transition-all">
        Bag
    </button>
    <button onclick="handleOrder('buy')" class="flex-[2] bg-blue-600 text-white h-14 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl active:scale-95 transition-all btn-shine">
        Buy Now
    </button>
</div>

<!-- Success Toast with View Cart Button -->
<div id="cart-toast" class="fixed bottom-28 left-1/2 -translate-x-1/2 z-[250] bg-slate-950 text-white px-6 py-4 rounded-[2rem] shadow-2xl flex items-center gap-6 hidden min-w-[340px] max-w-[95vw]">
    <div class="flex items-center gap-4">
        <div class="toast-icon-box w-10 h-10 bg-emerald-500 rounded-2xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <div>
            <p id="toast-message-text" class="text-sm font-black tracking-tight leading-none mb-1">Success!</p>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Added to your bag</p>
        </div>
    </div>
    <a href="<?= SITE_LINK ?>/cart" id="toast-view-cart-btn" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shrink-0">
        View Bag
    </a>
</div>

<!-- 🖼️ MODAL: Fixed Lightbox (FIXED TOP POSITION) 🖼️ -->
<div id="gallery-lightbox" class="fixed inset-0 z-[1000] bg-slate-950/98 flex flex-col items-center justify-center opacity-0 invisible transition-all duration-300 backdrop-blur-2xl">
    <button id="lightbox-close" class="absolute top-8 right-8 w-14 h-14 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition-all border border-white/10 z-[1010]">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
    <div class="w-full h-full p-6 sm:p-20 flex items-center justify-center">
        <img id="lightbox-img" src="" class="max-w-full max-h-[90vh] object-contain transition-all duration-500 transform select-none shadow-2xl rounded-3xl">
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
        // Tab System
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-target');
                tabBtns.forEach(b => {
                    b.classList.remove('border-blue-600', 'text-blue-600');
                    b.classList.add('border-transparent', 'text-slate-400');
                });
                btn.classList.add('border-blue-600', 'text-blue-600');
                btn.classList.remove('border-transparent', 'text-slate-400');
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
            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('color-dot-active'));
            el.classList.add('color-dot-active');
        } else {
            selectedStorage = name;
            document.querySelectorAll('.storage-btn').forEach(b => b.classList.remove('variant-btn-active'));
            el.classList.add('variant-btn-active');
            // Update Price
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
            window.location.href = siteLink + "/checkout?id=" + productId + "&variant=" + encodeURIComponent(variantStr);
        }
    }

    function showToast(msg, type) {
        const toast = document.getElementById('cart-toast');
        const iconBox = toast.querySelector('.toast-icon-box');
        document.getElementById('toast-message-text').innerText = msg;
        if(type === 'error') iconBox.classList.replace('bg-emerald-500', 'bg-red-500');
        else iconBox.classList.replace('bg-red-500', 'bg-emerald-500');
        toast.classList.remove('hidden');
        toast.classList.add('toast-show');
        setTimeout(() => { toast.classList.add('hidden'); toast.classList.remove('toast-show'); }, 4000);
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
    document.getElementById('main-image-container').addEventListener('dblclick', openLightbox);
    document.getElementById('lightbox-close').addEventListener('click', closeLightbox);
</script>

<?php include '../includes/footer.php'; ?>