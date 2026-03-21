<?php
// pages/single-product.php
include '../includes/header.php';
include '../includes/nav.php';

// 1. Get product slug from URL
$product_slug = isset($_GET['product']) ? $_GET['product'] : null;

if (!$product_slug) {
    echo "<script>window.location.href='".SITE_LINK."/shop';</script>";
    exit;
}

// 2. Fetch Core Product Data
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
                <h1 class='text-4xl font-black mb-4'>Product Not Found</h1> 
                <p class='text-slate-500 mb-8'>The product you are looking for does not exist or has been moved.</p>
                <a href='".SITE_LINK."/shop' class='bg-blue-600 text-white px-8 py-4 rounded-2xl font-black uppercase text-xs tracking-widest'>Back to Shop</a>
              </div>";
        include '../includes/footer.php';
        exit;
    }

    $product_id = $product['id'];
    $base_price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];

    // 3. Fetch Gallery Images
    $stmtImg = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
    $stmtImg->execute([$product_id]);
    $images = $stmtImg->fetchAll();

    // 4. Fetch Variants
    $stmtVar = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
    $stmtVar->execute([$product_id]);
    $variants = $stmtVar->fetchAll();
    
    $colors = array_filter($variants, function($v) { return $v['variant_type'] == 'color'; });
    $storage = array_filter($variants, function($v) { return in_array($v['variant_type'], ['storage', 'size', 'ram']); });

    // 5. Fetch Specifications
    $stmtSpec = $pdo->prepare("SELECT * FROM product_specifications WHERE product_id = ? ORDER BY sort_order ASC");
    $stmtSpec->execute([$product_id]);
    $specs = $stmtSpec->fetchAll();

} catch (PDOException $e) {
    die("Error fetching product: " . $e->getMessage());
}

$discount = 0;
if ($product['sale_price'] > 0 && $product['regular_price'] > 0) {
    $discount = round((($product['regular_price'] - $product['sale_price']) / $product['regular_price']) * 100);
}
?>

    <style>
        /* Premium Rich Text Styling for Editor Content */
        .rich-text-content h1, .rich-text-content h2, .rich-text-content h3 {
            color: #0f172a;
            font-weight: 900;
            margin-bottom: 1.25rem;
            margin-top: 2.5rem;
            letter-spacing: -0.04em;
            line-height: 1.2;
        }
        .rich-text-content h2 { font-size: 2rem; border-left: 6px solid #2563eb; padding-left: 1rem; }
        .rich-text-content h3 { font-size: 1.5rem; color: #334155; }
        .rich-text-content p {
            margin-bottom: 1.5rem;
            color: #475569;
            line-height: 1.8;
            font-size: 1.125rem;
        }
        .rich-text-content ul {
            list-style-type: none;
            margin-bottom: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }
        .rich-text-content ul li {
            position: relative;
            padding: 1rem 1rem 1rem 3rem;
            background: #f8fafc;
            border-radius: 1rem;
            color: #1e293b;
            font-weight: 700;
            border: 1px solid #f1f5f9;
        }
        .rich-text-content ul li::before {
            content: "✓";
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #059669;
            font-weight: 900;
            background: #ecfdf5;
            width: 1.5rem;
            height: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.75rem;
        }
        .rich-text-content table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 2rem;
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .rich-text-content table td, .rich-text-content table th {
            padding: 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .rich-text-content table th {
            background: #f8fafc;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            font-size: 0.75rem;
        }
        .rich-text-content table tr:last-child td { border-bottom: 0; }
    </style>

    <div class="bg-slate-50 pt-24 sm:pt-32 pb-32 sm:pb-24 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-6 sm:mb-10" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] sm:text-xs font-black uppercase tracking-widest">
                    <li><a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a></li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <a href="<?= SITE_LINK ?>/shop" class="text-slate-400 hover:text-blue-600 transition-colors">Shop</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-slate-900 truncate max-w-[120px] sm:max-w-none"><?= htmlspecialchars($product['name']) ?></span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16">
                
                <!-- Product Gallery -->
                <div class="w-full lg:w-1/2 flex flex-col gap-4">
                    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 aspect-square flex items-center justify-center relative overflow-hidden group">
                        <?php if($product['badge_text']): ?>
                            <span class="absolute top-4 sm:top-6 left-4 sm:left-6 <?= $product['badge_color'] ?> text-white text-[10px] font-black px-3 py-1 rounded-lg uppercase tracking-widest z-10"><?= htmlspecialchars($product['badge_text']) ?></span>
                        <?php endif; ?>
                        
                        <img id="main-product-image" 
                             src="<?= !empty($images) ? htmlspecialchars($images[0]['image_url']) : 'https://via.placeholder.com/800' ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="w-full h-full object-contain mix-blend-multiply transform transition-transform duration-500 group-hover:scale-105">
                    </div>
                    
                    <?php if(count($images) > 1): ?>
                    <div class="grid grid-cols-4 gap-3 sm:gap-4">
                        <?php foreach($images as $index => $img): ?>
                        <button class="thumbnail-btn <?= $index === 0 ? 'active border-blue-600' : 'border-transparent' ?> relative aspect-square bg-white rounded-xl sm:rounded-2xl border-2 p-2 sm:p-4 overflow-hidden transition-all hover:border-blue-300">
                            <img src="<?= htmlspecialchars($img['image_url']) ?>" class="w-full h-full object-contain mix-blend-multiply" alt="Thumbnail">
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Product Info -->
                <div class="w-full lg:w-1/2 flex flex-col">
                    <div class="mb-6 border-b border-slate-200 pb-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-emerald-500 text-white text-[10px] sm:text-xs font-bold px-2 py-0.5 rounded flex items-center gap-1"><?= $product['rating'] ?> ★</span>
                            <span class="text-slate-400 text-xs font-bold uppercase tracking-widest"><?= htmlspecialchars($product['brand_name']) ?></span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tighter text-slate-900 leading-tight mb-4">
                            <?= htmlspecialchars($product['name']) ?>
                        </h1>
                        <div class="text-slate-500 font-medium leading-relaxed sm:text-lg">
                            <?= htmlspecialchars($product['short_description']) ?>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div class="flex items-end gap-3 sm:gap-4 mb-2">
                            <span id="display-price" class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tighter" data-base="<?= $base_price ?>">
                                ₹<?= number_format($base_price) ?>
                            </span>
                            <?php if($product['sale_price'] > 0): ?>
                                <span class="text-lg sm:text-xl text-slate-400 line-through font-bold mb-1">₹<?= number_format($product['regular_price']) ?></span>
                                <span class="text-sm sm:text-base text-emerald-600 font-black mb-1.5 bg-emerald-50 px-2 py-1 rounded-lg"><?= $discount ?>% Off</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Official Store Warranty Included</p>
                    </div>

                    <!-- Variants -->
                    <div class="space-y-8 mb-10">
                        <?php if(!empty($colors)): ?>
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Select Color</h4>
                            <div class="flex gap-3">
                                <?php foreach($colors as $index => $color): ?>
                                <button title="<?= htmlspecialchars($color['variant_name']) ?>" 
                                        class="color-variant-btn w-10 h-10 rounded-full border-2 <?= $index === 0 ? 'border-blue-600 ring-2 ring-offset-2 ring-blue-600' : 'border-slate-200' ?> transition-all relative group"
                                        style="background-color: <?= htmlspecialchars($color['variant_value']) ?>;">
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($storage)): ?>
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Configuration</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <?php foreach($storage as $index => $st): ?>
                                <button data-adjust="<?= (int)$st['price_adjustment'] ?>" 
                                        class="storage-variant-btn border-2 <?= $index === 0 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-600' ?> hover:border-blue-300 px-4 py-3 rounded-xl font-black text-sm transition-all flex flex-col items-center">
                                    <span><?= htmlspecialchars($st['variant_name']) ?></span>
                                    <?php if($st['price_adjustment'] > 0): ?>
                                        <span class="text-[9px] text-emerald-600 mt-0.5">+₹<?= number_format($st['price_adjustment']) ?></span>
                                    <?php endif; ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Store Benefits -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-10 shadow-sm">
                        <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Ananya Store Benefits
                        </h4>
                        <ul class="space-y-3 text-sm font-medium text-slate-600">
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span><strong class="text-slate-900">Expert Setup:</strong> Free data transfer from your old phone.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span><strong class="text-slate-900">EMI Available:</strong> Bajaj Finserv & HDFC cards accepted.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="hidden lg:flex gap-4 mt-auto">
                        <button class="flex-1 bg-white text-slate-900 border-2 border-slate-900 py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-widest hover:bg-slate-50 transition-colors flex justify-center items-center gap-2">
                            Add to Cart
                        </button>
                        <a href="https://wa.me/<?= htmlspecialchars(preg_replace('/[^0-9]/', '', $settings['contact_phone'])) ?>?text=I'm interested in buying <?= urlencode($product['name']) ?>" target="_blank" class="flex-1 bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-widest shadow-xl hover:bg-blue-700 hover:-translate-y-1 transition-all flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Buy on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Dynamic Tabs Section -->
            <div class="mt-16 lg:mt-24 bg-white rounded-[2.5rem] sm:rounded-[3.5rem] border border-slate-200 overflow-hidden shadow-sm">
                <div class="flex border-b border-slate-200 overflow-x-auto no-scrollbar" id="product-tabs">
                    <button data-target="desc-content" class="tab-btn px-10 py-6 font-black text-xs sm:text-sm uppercase tracking-widest text-blue-600 border-b-4 border-blue-600 whitespace-nowrap">Detailed Overview</button>
                    <button data-target="specs-content" class="tab-btn px-10 py-6 font-black text-xs sm:text-sm uppercase tracking-widest text-slate-400 hover:text-slate-900 whitespace-nowrap transition-colors">Specifications</button>
                </div>
                
                <div class="p-8 sm:p-16">
                    <!-- Description Pane (Stylish Rich Text) -->
                    <div id="desc-content" class="tab-pane block">
                        <div class="rich-text-content max-w-5xl mx-auto">
                            <?php 
                            if(!empty($product['long_description'])) {
                                echo $product['long_description']; 
                            } else {
                                echo "<p class='italic text-slate-400'>A detailed overview is being prepared for this model. Contact our store for live demos.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Specifications Pane -->
                    <div id="specs-content" class="tab-pane hidden">
                        <div class="grid sm:grid-cols-2 gap-y-8 gap-x-12 lg:gap-x-20">
                            <?php if(!empty($specs)): ?>
                                <?php foreach($specs as $spec): ?>
                                <div class="flex flex-col border-b border-slate-50 pb-5">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2"><?= htmlspecialchars($spec['spec_key']) ?></span>
                                    <span class="text-lg font-black text-slate-900 leading-tight"><?= htmlspecialchars($spec['spec_value']) ?></span>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-slate-400 font-bold col-span-full text-center py-10 italic text-xl">Standard tech specifications apply.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Actions -->
    <div class="lg:hidden fixed bottom-0 left-0 w-full bg-white/90 backdrop-blur-xl border-t border-slate-200 p-4 z-[150] flex gap-3 shadow-[0_-10px_20px_rgba(0,0,0,0.05)] pb-safe sm:pb-4">
        <button class="flex-1 bg-white text-slate-900 border-2 border-slate-900 py-3.5 rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-widest active:scale-95 transition-transform flex justify-center items-center gap-1.5">
            Cart
        </button>
        <a href="https://wa.me/<?= htmlspecialchars(preg_replace('/[^0-9]/', '', $settings['contact_phone'])) ?>?text=I'm interested in <?= urlencode($product['name']) ?>" target="_blank" class="flex-1 bg-blue-600 text-white py-3.5 rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-widest shadow-xl active:scale-95 transition-transform flex justify-center items-center gap-1.5">
            Buy Now
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mainImg = document.getElementById('main-product-image');
            const thumbnails = document.querySelectorAll('.thumbnail-btn');
            const priceDisplay = document.getElementById('display-price');
            const basePrice = parseInt(priceDisplay.dataset.base);

            // Gallery
            thumbnails.forEach(btn => {
                btn.addEventListener('click', () => {
                    const img = btn.querySelector('img');
                    mainImg.src = img.src;
                    thumbnails.forEach(t => t.classList.remove('border-blue-600', 'active'));
                    btn.classList.add('border-blue-600', 'active');
                });
            });

            // Colors
            const colorBtns = document.querySelectorAll('.color-variant-btn');
            colorBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    colorBtns.forEach(b => b.classList.remove('border-blue-600', 'ring-2', 'ring-offset-2', 'ring-blue-600'));
                    btn.classList.add('border-blue-600', 'ring-2', 'ring-offset-2', 'ring-blue-600');
                });
            });

            // Storage & Price
            const storageBtns = document.querySelectorAll('.storage-variant-btn');
            storageBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    storageBtns.forEach(b => {
                        b.classList.remove('border-blue-600', 'bg-blue-50', 'text-blue-700');
                        b.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
                    });
                    btn.classList.add('border-blue-600', 'bg-blue-50', 'text-blue-700');
                    btn.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');

                    const adjustment = parseInt(btn.dataset.adjust) || 0;
                    const newPrice = basePrice + adjustment;
                    priceDisplay.innerText = '₹' + newPrice.toLocaleString('en-IN');
                });
            });

            // Tabs
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');

            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-target');
                    tabButtons.forEach(b => {
                        b.classList.remove('text-blue-600', 'border-blue-600');
                        b.classList.add('text-slate-400');
                        b.style.borderBottomWidth = '0';
                    });
                    btn.classList.add('text-blue-600', 'border-blue-600');
                    btn.classList.remove('text-slate-400');
                    btn.style.borderBottomWidth = '4px';
                    tabPanes.forEach(pane => pane.classList.add('hidden'));
                    document.getElementById(target).classList.remove('hidden');
                });
            });
        });
    </script>

<?php include '../includes/footer.php'; ?>