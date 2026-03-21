<?php
// pages/single-product.php
include '../includes/header.php';
include '../includes/nav.php';

// Get product slug from URL
$product_slug = isset($_GET['product']) ? $_GET['product'] : 'unknown-product';
// Format name roughly
$product_name = ucwords(str_replace('-', ' ', $product_slug));
?>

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
                            <span class="text-slate-900 truncate max-w-[120px] sm:max-w-none"><?= htmlspecialchars($product_name) ?></span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Product Layout -->
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16">
                
                <!-- Product Gallery (Left) -->
                <div class="w-full lg:w-1/2 flex flex-col gap-4">
                    <!-- Main Image -->
                    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 aspect-square flex items-center justify-center relative overflow-hidden group">
                        <span class="absolute top-4 sm:top-6 left-4 sm:left-6 bg-red-500 text-white text-[10px] font-black px-3 py-1 rounded-lg uppercase tracking-widest z-10">Sale</span>
                        <img id="main-product-image" src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=800" alt="<?= htmlspecialchars($product_name) ?>" class="w-full h-full object-contain mix-blend-multiply transform transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <!-- Thumbnails -->
                    <div class="grid grid-cols-4 gap-3 sm:gap-4">
                        <button class="thumbnail-btn active relative aspect-square bg-white rounded-xl sm:rounded-2xl border-2 border-blue-600 p-2 sm:p-4 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=200" class="w-full h-full object-contain mix-blend-multiply" alt="Thumbnail 1">
                        </button>
                        <button class="thumbnail-btn relative aspect-square bg-white rounded-xl sm:rounded-2xl border-2 border-transparent hover:border-slate-300 transition-colors p-2 sm:p-4 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=200" class="w-full h-full object-contain mix-blend-multiply" alt="Thumbnail 2">
                        </button>
                        <button class="thumbnail-btn relative aspect-square bg-white rounded-xl sm:rounded-2xl border-2 border-transparent hover:border-slate-300 transition-colors p-2 sm:p-4 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=200" class="w-full h-full object-contain mix-blend-multiply" alt="Thumbnail 3">
                        </button>
                        <button class="thumbnail-btn relative aspect-square bg-white rounded-xl sm:rounded-2xl border-2 border-transparent hover:border-slate-300 transition-colors p-2 sm:p-4 overflow-hidden flex items-center justify-center bg-slate-100 group">
                            <span class="text-xs font-black text-slate-500 group-hover:text-blue-600 transition-colors">+2</span>
                        </button>
                    </div>
                </div>

                <!-- Product Info (Right) -->
                <div class="w-full lg:w-1/2 flex flex-col">
                    <div class="mb-6 border-b border-slate-200 pb-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-emerald-500 text-white text-[10px] sm:text-xs font-bold px-2 py-0.5 rounded flex items-center gap-1">4.8 <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                            <span class="text-slate-400 text-xs font-bold underline cursor-pointer hover:text-blue-600">See all 1,245 reviews</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tighter text-slate-900 leading-tight mb-4">
                            <?= htmlspecialchars($product_name) ?>
                        </h1>
                        <p class="text-slate-500 font-medium leading-relaxed sm:text-lg">Experience cutting-edge technology with unmatched performance. The latest flagship designed to elevate your everyday mobile experience.</p>
                    </div>

                    <div class="mb-8">
                        <div class="flex items-end gap-3 sm:gap-4 mb-2">
                            <span class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tighter">₹99,900</span>
                            <span class="text-lg sm:text-xl text-slate-400 line-through font-bold mb-1">₹1,09,900</span>
                            <span class="text-sm sm:text-base text-emerald-600 font-black mb-1.5 bg-emerald-50 px-2 py-1 rounded-lg">9% Off</span>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Inclusive of all taxes</p>
                    </div>

                    <!-- Variants Section -->
                    <div class="space-y-6 mb-10">
                        <!-- Colors -->
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Color: <span class="text-slate-900 ml-1">Titanium Blue</span></h4>
                            <div class="flex gap-3">
                                <button class="w-10 h-10 rounded-full bg-[#2a3b4c] border-2 border-transparent ring-2 ring-offset-2 ring-blue-600 transition-all"></button>
                                <button class="w-10 h-10 rounded-full bg-[#e3e4e5] border-2 border-slate-200 hover:ring-2 hover:ring-offset-2 hover:ring-slate-300 transition-all"></button>
                                <button class="w-10 h-10 rounded-full bg-[#1e1e1e] border-2 border-slate-200 hover:ring-2 hover:ring-offset-2 hover:ring-slate-300 transition-all"></button>
                            </div>
                        </div>

                        <!-- Storage -->
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Storage Capacity</h4>
                            <div class="grid grid-cols-3 gap-3">
                                <button class="border-2 border-blue-600 bg-blue-50 text-blue-700 py-3 rounded-xl font-black text-sm transition-all">256 GB</button>
                                <button class="border-2 border-slate-200 bg-white text-slate-600 hover:border-slate-300 py-3 rounded-xl font-black text-sm transition-all">512 GB</button>
                                <button class="border-2 border-slate-200 bg-white text-slate-600 hover:border-slate-300 py-3 rounded-xl font-black text-sm transition-all">1 TB</button>
                            </div>
                        </div>
                    </div>

                    <!-- Offers -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-10 shadow-sm">
                        <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Available Offers
                        </h4>
                        <ul class="space-y-3 text-sm font-medium text-slate-600">
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span><strong class="text-slate-900">Bank Offer:</strong> Get ₹5,000 instant discount on HDFC Credit Cards.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span><strong class="text-slate-900">No Cost EMI:</strong> Available starting from ₹8,325/month.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Desktop Actions -->
                    <div class="hidden lg:flex gap-4 mt-auto">
                        <button class="flex-1 bg-white text-slate-900 border-2 border-slate-900 py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-widest hover:bg-slate-50 transition-colors flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            Add to Cart
                        </button>
                        <button class="flex-1 bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-widest shadow-xl hover:bg-blue-700 hover:-translate-y-1 transition-all flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Buy Now
                        </button>
                    </div>

                </div>
            </div>
            
            <!-- Description / Specifications Tabs -->
            <div class="mt-16 lg:mt-24 bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="flex border-b border-slate-200 overflow-x-auto no-scrollbar">
                    <button class="px-8 py-5 font-black text-xs sm:text-sm uppercase tracking-widest text-blue-600 border-b-4 border-blue-600 whitespace-nowrap">Specifications</button>
                    <button class="px-8 py-5 font-black text-xs sm:text-sm uppercase tracking-widest text-slate-400 hover:text-slate-900 whitespace-nowrap transition-colors">Description</button>
                    <button class="px-8 py-5 font-black text-xs sm:text-sm uppercase tracking-widest text-slate-400 hover:text-slate-900 whitespace-nowrap transition-colors">Reviews (1,245)</button>
                </div>
                <div class="p-6 sm:p-10">
                    <div class="grid sm:grid-cols-2 gap-y-6 gap-x-12">
                        <div class="flex flex-col border-b border-slate-100 pb-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Processor</span>
                            <span class="text-sm font-bold text-slate-900">Latest Flagship Bionic Chip (4nm)</span>
                        </div>
                        <div class="flex flex-col border-b border-slate-100 pb-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Display</span>
                            <span class="text-sm font-bold text-slate-900">6.7" Super Retina XDR OLED, 120Hz</span>
                        </div>
                        <div class="flex flex-col border-b border-slate-100 pb-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Rear Camera</span>
                            <span class="text-sm font-bold text-slate-900">48MP Main + 12MP Ultrawide + 12MP Telephoto</span>
                        </div>
                        <div class="flex flex-col border-b border-slate-100 pb-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Battery & Charging</span>
                            <span class="text-sm font-bold text-slate-900">4422 mAh, Fast Charging 50% in 30 mins</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Mobile Fixed Action Bottom Bar -->
    <div class="lg:hidden fixed bottom-0 left-0 w-full bg-white/90 backdrop-blur-xl border-t border-slate-200 p-4 z-[150] flex gap-3 shadow-[0_-10px_20px_rgba(0,0,0,0.05)] pb-safe sm:pb-4">
        <button class="flex-1 bg-white text-slate-900 border-2 border-slate-900 py-3.5 rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-widest active:scale-95 transition-transform flex justify-center items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            Cart
        </button>
        <button class="flex-1 bg-blue-600 text-white py-3.5 rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-widest shadow-xl active:scale-95 transition-transform flex justify-center items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            Buy Now
        </button>
    </div>

    <!-- Thumbnail Switcher Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mainImg = document.getElementById('main-product-image');
            const thumbnails = document.querySelectorAll('.thumbnail-btn img');

            thumbnails.forEach(thumb => {
                thumb.parentElement.addEventListener('click', (e) => {
                    // Ignore the "+2" placeholder button
                    if(thumb.parentElement.classList.contains('group')) return;

                    // Update Main Image
                    mainImg.src = thumb.src;

                    // Update Active Styles
                    document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                        btn.classList.remove('border-blue-600', 'active');
                        btn.classList.add('border-transparent');
                    });
                    
                    thumb.parentElement.classList.remove('border-transparent');
                    thumb.parentElement.classList.add('border-blue-600', 'active');
                });
            });
        });
    </script>

<?php include '../includes/footer.php'; ?>