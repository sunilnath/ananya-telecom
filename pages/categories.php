<?php
// pages/Categories.php
include '../includes/header.php';
include '../includes/nav.php';

// Check if a specific category is requested in the URL
$category_slug = isset($_GET['cat']) ? $_GET['cat'] : null;

// Format the slug into a readable name (e.g., "smart-watches" -> "Smart Watches")
$category_name = $category_slug ? ucwords(str_replace('-', ' ', $category_slug)) : null;
?>

    <!-- Main Container -->
    <div class="bg-slate-50 pt-24 sm:pt-32 pb-12 sm:pb-24 min-h-screen">
        
        <?php if ($category_slug): ?>
        
        <!-- ========================================== -->
        <!-- VIEW 1: SINGLE CATEGORY (e.g., /Category/smartphones) -->
        <!-- ========================================== -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-6 sm:mb-10" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] sm:text-xs font-black uppercase tracking-widest">
                    <li>
                        <a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <a href="<?= SITE_LINK ?>/Categories" class="text-slate-400 hover:text-blue-600 transition-colors">Categories</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-slate-900"><?= htmlspecialchars($category_name) ?></span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Category Header -->
            <div class="bg-slate-950 rounded-[2rem] sm:rounded-[3rem] p-8 sm:p-16 mb-8 sm:mb-12 relative overflow-hidden text-white shadow-2xl">
                <div class="absolute inset-0 opacity-30 pointer-events-none">
                    <div class="absolute top-0 right-0 w-[300px] h-[300px] bg-blue-600/40 rounded-full blur-[80px]"></div>
                </div>
                <div class="relative z-10">
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tighter mb-4"><?= htmlspecialchars($category_name) ?></h1>
                    <p class="text-slate-400 font-medium max-w-xl text-sm sm:text-base">Explore our premium collection of <?= htmlspecialchars(strtolower($category_name)) ?>. Authentic products with official warranty.</p>
                </div>
            </div>

            <!-- Products Grid (Specific to Category) -->
            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6">
                <!-- Product Card 1 -->
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                    <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                        <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-slate-900 text-white text-[8px] sm:text-[10px] font-black px-2 sm:px-3 py-1 rounded-lg uppercase tracking-widest z-10">Popular</span>
                        <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </button>
                        <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=400" alt="Product Image" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-4 sm:p-5 flex flex-col flex-1">
                        <div class="flex items-center gap-1 mb-1 sm:mb-2">
                            <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.8 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                            <span class="text-slate-400 text-[10px] font-bold">(1,245)</span>
                        </div>
                        <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Premium <?= htmlspecialchars($category_name) ?> Product</h3>
                        <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Best in class</p>
                        <div class="mt-auto">
                            <div class="flex items-center gap-2 mb-3">
                                <p class="text-lg sm:text-xl font-black text-slate-900">₹99,900</p>
                            </div>
                            <a href="<?= SITE_LINK ?>/product/premium-<?= htmlspecialchars(strtolower($category_slug)) ?>" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">View Details</a>
                        </div>
                    </div>
                </div>
                <!-- Additional dummy cards can be populated here dynamically -->
            </div>
            
        </div>

        <?php else: ?>

        <!-- ========================================== -->
        <!-- VIEW 2: ALL CATEGORIES (/Categories) -->
        <!-- ========================================== -->
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-6 sm:mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] sm:text-xs font-black uppercase tracking-widest">
                    <li>
                        <a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-blue-600 transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-slate-900">All Categories</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-10 sm:mb-16">
                <h1 class="text-3xl sm:text-5xl lg:text-7xl font-black text-slate-900 tracking-tighter leading-[0.9]">
                    Shop by <br class="sm:hidden"><span class="text-blue-600">Category.</span>
                </h1>
                <p class="text-slate-500 font-bold mt-4 max-w-xl text-sm sm:text-base">Browse through our wide selection of mobile phones, authentic accessories, and smart wearables.</p>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                
                <!-- Smartphones -->
                <a href="<?= SITE_LINK ?>/Category/smartphones" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800" alt="Smartphones" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-1 sm:mb-2 tracking-tight group-hover:-translate-y-1 transition-transform">Smartphones</h3>
                        <div class="flex items-center gap-2 text-blue-400 font-bold text-[10px] sm:text-xs uppercase tracking-widest group-hover:text-blue-300 transition-colors">
                            <span>Explore Models</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Audio & Earbuds -->
                <a href="<?= SITE_LINK ?>/Category/audio" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&q=80&w=800" alt="Audio" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-1 sm:mb-2 tracking-tight group-hover:-translate-y-1 transition-transform">Audio & TWS</h3>
                        <div class="flex items-center gap-2 text-emerald-400 font-bold text-[10px] sm:text-xs uppercase tracking-widest group-hover:text-emerald-300 transition-colors">
                            <span>Shop Earbuds</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Smartwatches -->
                <a href="<?= SITE_LINK ?>/Category/smartwatches" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&q=80&w=800" alt="Smartwatches" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-1 sm:mb-2 tracking-tight group-hover:-translate-y-1 transition-transform">Smartwatches</h3>
                        <div class="flex items-center gap-2 text-purple-400 font-bold text-[10px] sm:text-xs uppercase tracking-widest group-hover:text-purple-300 transition-colors">
                            <span>View Watches</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Chargers & Adapters -->
                <a href="<?= SITE_LINK ?>/Category/chargers" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&q=80&w=800" alt="Chargers" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-1 sm:mb-2 tracking-tight group-hover:-translate-y-1 transition-transform">Chargers</h3>
                        <div class="flex items-center gap-2 text-yellow-400 font-bold text-[10px] sm:text-xs uppercase tracking-widest group-hover:text-yellow-300 transition-colors">
                            <span>Power Adapters</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Cases & Covers -->
                <a href="<?= SITE_LINK ?>/Category/cases" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1603313011101-320f26a4f6f6?auto=format&fit=crop&q=80&w=800" alt="Cases" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-1 sm:mb-2 tracking-tight group-hover:-translate-y-1 transition-transform">Cases & Covers</h3>
                        <div class="flex items-center gap-2 text-red-400 font-bold text-[10px] sm:text-xs uppercase tracking-widest group-hover:text-red-300 transition-colors">
                            <span>Protect Device</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Tablets -->
                <a href="<?= SITE_LINK ?>/Category/tablets" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] aspect-square sm:aspect-[4/3] block bg-slate-900 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&q=80&w=800" alt="Tablets" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-1 sm:mb-2 tracking-tight group-hover:-translate-y-1 transition-transform">Tablets & iPads</h3>
                        <div class="flex items-center gap-2 text-cyan-400 font-bold text-[10px] sm:text-xs uppercase tracking-widest group-hover:text-cyan-300 transition-colors">
                            <span>Bigger Screens</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

            </div>
        </div>

        <?php endif; ?>
    </div>

<?php include '../includes/footer.php'; ?>