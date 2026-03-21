<?php
// pages/shop.php
include '../includes/header.php';
include '../includes/nav.php';
?>

    <style>
        /* Custom Dual Range Slider Styles */
        .custom-range {
            -webkit-appearance: none;
            appearance: none;
            background: transparent;
            pointer-events: none;
        }
        .custom-range:focus {
            outline: none;
        }
        .custom-range::-webkit-slider-thumb {
            pointer-events: auto;
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            background: white;
            border: 2px solid #2563eb; /* Tailwind blue-600 */
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
            transition: transform 0.1s;
        }
        .custom-range::-webkit-slider-thumb:active {
            transform: scale(1.15);
        }
        .custom-range::-moz-range-thumb {
            pointer-events: auto;
            width: 20px;
            height: 20px;
            background: white;
            border: 2px solid #2563eb;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
            transition: transform 0.1s;
        }
        .custom-range::-moz-range-thumb:active {
            transform: scale(1.15);
        }
    </style>

    <!-- Shop Page Container -->
    <div class="bg-slate-50 pt-24 sm:pt-32 pb-12 sm:pb-24 min-h-screen">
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
                            <span class="text-slate-900">Mobiles & Accessories</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                
                <!-- Mobile Filter Toggle Button -->
                <button id="mobile-filter-btn" class="lg:hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-8 py-3.5 rounded-full font-black text-xs uppercase tracking-widest shadow-2xl z-[150] flex items-center gap-2 active:scale-95 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Filters
                </button>

                <!-- Filter Overlay (Mobile) -->
                <div id="filter-overlay" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[200] hidden lg:hidden opacity-0 transition-opacity duration-300"></div>

                <!-- Sidebar Filters -->
                <aside id="filter-sidebar" class="fixed lg:sticky top-0 lg:top-28 left-0 h-full lg:h-[calc(100vh-8rem)] w-[280px] lg:w-1/4 max-w-xs bg-white z-[210] lg:z-10 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-y-auto border-r lg:border border-slate-200 lg:rounded-3xl shadow-2xl lg:shadow-sm">
                    <div class="p-5 sm:p-6 flex flex-col h-full">
                        
                        <!-- Sidebar Header -->
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                            <h2 class="text-lg font-black text-slate-900 tracking-tight">Filters</h2>
                            <button id="close-filter-btn" class="lg:hidden p-2 bg-slate-50 text-slate-500 rounded-full hover:bg-slate-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            <button class="hidden lg:block text-[10px] font-black uppercase text-blue-600 tracking-widest hover:text-blue-800">Clear All</button>
                        </div>

                        <div class="space-y-8 flex-1">
                            
                            <!-- Category Filter -->
                            <div>
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-4">Categories</h3>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer" checked>
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600">Smartphones</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600">Mobile Cases</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600">Chargers & Cables</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600">Earbuds & Audio</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600">Smartwatches</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Price Filter (Dual Slider) -->
                            <div class="border-t border-slate-100 pt-6">
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Price Range</h3>
                                
                                <!-- Custom Dual Slider UI -->
                                <div class="relative w-full h-1.5 bg-slate-200 rounded-full mb-8 flex items-center">
                                    <div id="slider-track" class="absolute h-full bg-blue-600 rounded-full" style="left: 0%; right: 0%;"></div>
                                    <input type="range" id="price-min" min="0" max="200000" value="0" step="500" class="absolute w-full h-1.5 custom-range" style="z-index: 4;">
                                    <input type="range" id="price-max" min="0" max="200000" value="200000" step="500" class="absolute w-full h-1.5 custom-range" style="z-index: 3;">
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <div class="w-1/2">
                                        <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Min (₹)</label>
                                        <input type="number" id="input-min" value="0" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm font-bold text-slate-900 focus:outline-none focus:border-blue-600">
                                    </div>
                                    <div class="text-slate-300 font-bold">-</div>
                                    <div class="w-1/2">
                                        <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Max (₹)</label>
                                        <input type="number" id="input-max" value="200000" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm font-bold text-slate-900 focus:outline-none focus:border-blue-600">
                                    </div>
                                </div>
                            </div>

                            <!-- Brands Filter -->
                            <div class="border-t border-slate-100 pt-6 pb-10 lg:pb-0">
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-4">Brands</h3>
                                <div class="space-y-3 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">Apple</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">Samsung</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">Vivo</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">OnePlus</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">Xiaomi</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">Nothing</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                                        <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 flex-1">Boat (Accessories)</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Apply Button -->
                        <div class="lg:hidden mt-auto pt-6 border-t border-slate-100">
                            <button id="apply-filters-btn" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Apply Filters</button>
                        </div>
                    </div>
                </aside>

                <!-- Products Area -->
                <div class="flex-1">
                    
                    <!-- Top Bar (Title & Sort) -->
                    <div class="bg-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6 lg:mb-8">
                        <div>
                            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">All Products</h1>
                            <p class="text-xs sm:text-sm text-slate-500 font-bold mt-1">Showing 1-8 of 124 products</p>
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <span class="text-xs font-black uppercase tracking-widest text-slate-400 hidden sm:block">Sort By</span>
                            <div class="relative w-full sm:w-48">
                                <select class="w-full appearance-none bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-xl px-4 py-3 pr-10 focus:outline-none focus:border-blue-600 cursor-pointer">
                                    <option value="popularity">Popularity</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                    <option value="newest">Newest First</option>
                                </select>
                                <svg class="w-5 h-5 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6">
                        
                        <!-- Product 1 (Phone) -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                            <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                                <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-slate-900 text-white text-[8px] sm:text-[10px] font-black px-2 sm:px-3 py-1 rounded-lg uppercase tracking-widest z-10">Bestseller</span>
                                <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                                <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=400" alt="iPhone 15 Pro" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-1 sm:mb-2">
                                    <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.8 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                                    <span class="text-slate-400 text-[10px] font-bold">(1,245)</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Apple iPhone 15 Pro</h3>
                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Titanium, 256GB</p>
                                <div class="mt-auto">
                                    <div class="flex items-center gap-2 mb-3">
                                        <p class="text-lg sm:text-xl font-black text-slate-900">₹1,44,900</p>
                                        <p class="text-[10px] sm:text-xs text-slate-400 line-through font-bold hidden sm:block">₹1,49,900</p>
                                        <p class="text-[10px] sm:text-xs text-emerald-600 font-black">3% Off</p>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/apple-iphone-15-pro" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">Details</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product 2 (Phone) -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                            <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                                <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-red-500 text-white text-[8px] sm:text-[10px] font-black px-2 sm:px-3 py-1 rounded-lg uppercase tracking-widest z-10">Hot</span>
                                <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                                <img src="https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=400" alt="Samsung S24 Ultra" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-1 sm:mb-2">
                                    <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.9 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                                    <span class="text-slate-400 text-[10px] font-bold">(892)</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Samsung Galaxy S24 Ultra</h3>
                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Titanium Gray, 512GB</p>
                                <div class="mt-auto">
                                    <div class="flex items-center gap-2 mb-3">
                                        <p class="text-lg sm:text-xl font-black text-slate-900">₹1,39,999</p>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/samsung-galaxy-s24-ultra" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">Details</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product 3 (Accessory) -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                            <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                                <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                                <img src="https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&q=80&w=400" alt="Apple AirPods Pro" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-1 sm:mb-2">
                                    <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.7 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                                    <span class="text-slate-400 text-[10px] font-bold">(5,120)</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Apple AirPods Pro (2nd Gen)</h3>
                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Wireless Earbuds</p>
                                <div class="mt-auto">
                                    <div class="flex items-center gap-2 mb-3">
                                        <p class="text-lg sm:text-xl font-black text-slate-900">₹24,900</p>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/apple-airpods-pro-2" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">Details</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product 4 (Phone) -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                            <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                                <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                                <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=400" alt="Nothing Phone 2" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-1 sm:mb-2">
                                    <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.5 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                                    <span class="text-slate-400 text-[10px] font-bold">(412)</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Nothing Phone (2)</h3>
                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Dark Grey, 256GB</p>
                                <div class="mt-auto">
                                    <div class="flex items-center gap-2 mb-3">
                                        <p class="text-lg sm:text-xl font-black text-slate-900">₹39,999</p>
                                        <p class="text-[10px] sm:text-xs text-slate-400 line-through font-bold hidden sm:block">₹44,999</p>
                                        <p class="text-[10px] sm:text-xs text-emerald-600 font-black">11% Off</p>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/nothing-phone-2" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">Details</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product 5 (Accessory) -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                            <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                                <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                                <img src="https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&q=80&w=400" alt="Fast Charger" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-1 sm:mb-2">
                                    <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.6 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                                    <span class="text-slate-400 text-[10px] font-bold">(8,302)</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Apple 20W USB-C Adapter</h3>
                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Fast Charging</p>
                                <div class="mt-auto">
                                    <div class="flex items-center gap-2 mb-3">
                                        <p class="text-lg sm:text-xl font-black text-slate-900">₹1,900</p>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/apple-20w-adapter" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">Details</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product 6 (Phone) -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden group hover:shadow-2xl hover:border-blue-200 transition-all duration-500 flex flex-col">
                            <div class="relative aspect-[4/5] bg-slate-100 p-4 sm:p-6 flex items-center justify-center overflow-hidden">
                                <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-blue-600 text-white text-[8px] sm:text-[10px] font-black px-2 sm:px-3 py-1 rounded-lg uppercase tracking-widest z-10">Value</span>
                                <button class="absolute top-3 right-3 sm:top-4 sm:right-4 w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full flex items-center justify-center text-slate-300 hover:text-red-500 hover:shadow-md transition-all z-10">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=400" alt="Vivo V30" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-1 sm:mb-2">
                                    <span class="bg-emerald-500 text-white text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center gap-1">4.3 <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></span>
                                    <span class="text-slate-400 text-[10px] font-bold">(340)</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight mb-1 truncate">Vivo V30 Pro</h3>
                                <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-3">Andaman Blue, 256GB</p>
                                <div class="mt-auto">
                                    <div class="flex items-center gap-2 mb-3">
                                        <p class="text-lg sm:text-xl font-black text-slate-900">₹41,999</p>
                                    </div>
                                    <a href="<?= SITE_LINK ?>/product/vivo-v30-pro" class="block text-center w-full bg-slate-50 hover:bg-blue-600 text-slate-900 hover:text-white border border-slate-200 hover:border-transparent py-2.5 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest transition-colors">Details</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-10 sm:mt-16 flex justify-center">
                        <nav class="inline-flex rounded-xl shadow-sm border border-slate-200 overflow-hidden" aria-label="Pagination">
                            <a href="#" class="px-4 py-2 sm:px-6 sm:py-3 bg-white text-slate-400 hover:text-slate-900 hover:bg-slate-50 font-black text-[10px] sm:text-xs uppercase tracking-widest flex items-center gap-2 border-r border-slate-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                                Prev
                            </a>
                            <a href="#" class="px-4 py-2 sm:px-6 sm:py-3 bg-blue-600 text-white font-black text-[10px] sm:text-xs border-r border-slate-200">1</a>
                            <a href="#" class="px-4 py-2 sm:px-6 sm:py-3 bg-white text-slate-600 hover:bg-slate-50 font-black text-[10px] sm:text-xs border-r border-slate-200 hidden sm:block">2</a>
                            <a href="#" class="px-4 py-2 sm:px-6 sm:py-3 bg-white text-slate-600 hover:bg-slate-50 font-black text-[10px] sm:text-xs border-r border-slate-200 hidden sm:block">3</a>
                            <span class="px-4 py-2 sm:px-6 sm:py-3 bg-white text-slate-400 font-black text-[10px] sm:text-xs border-r border-slate-200 hidden sm:block">...</span>
                            <a href="#" class="px-4 py-2 sm:px-6 sm:py-3 bg-white text-slate-900 hover:bg-slate-50 font-black text-[10px] sm:text-xs uppercase tracking-widest flex items-center gap-2">
                                Next
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Script for Dual Range Slider and Mobile Filters -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Filter Drawer Logic
            const mobileFilterBtn = document.getElementById('mobile-filter-btn');
            const filterOverlay = document.getElementById('filter-overlay');
            const filterSidebar = document.getElementById('filter-sidebar');
            const closeFilterBtn = document.getElementById('close-filter-btn');
            const applyFiltersBtn = document.getElementById('apply-filters-btn');

            function openFilters() {
                filterOverlay.classList.remove('hidden');
                setTimeout(() => filterOverlay.classList.remove('opacity-0'), 10);
                filterSidebar.classList.remove('-translate-x-full');
                document.body.style.overflow = 'hidden';
            }

            function closeFilters() {
                filterOverlay.classList.add('opacity-0');
                filterSidebar.classList.add('-translate-x-full');
                setTimeout(() => filterOverlay.classList.add('hidden'), 300);
                document.body.style.overflow = '';
            }

            mobileFilterBtn.addEventListener('click', openFilters);
            closeFilterBtn.addEventListener('click', closeFilters);
            filterOverlay.addEventListener('click', closeFilters);
            applyFiltersBtn.addEventListener('click', closeFilters);

            // Dual Range Slider Logic
            const priceMin = document.getElementById('price-min');
            const priceMax = document.getElementById('price-max');
            const inputMin = document.getElementById('input-min');
            const inputMax = document.getElementById('input-max');
            const sliderTrack = document.getElementById('slider-track');

            const gap = 5000; // Minimum gap between min and max

            function updateSlider() {
                let minVal = parseInt(priceMin.value);
                let maxVal = parseInt(priceMax.value);

                // Prevent thumbs from crossing
                if (maxVal - minVal < gap) {
                    if (this.id === "price-min") {
                        priceMin.value = maxVal - gap;
                        minVal = parseInt(priceMin.value);
                    } else {
                        priceMax.value = minVal + gap;
                        maxVal = parseInt(priceMax.value);
                    }
                }

                // Update z-index so the last moved thumb stays on top
                if (this.id === "price-max") {
                     priceMax.style.zIndex = 5;
                     priceMin.style.zIndex = 4;
                } else {
                     priceMin.style.zIndex = 5;
                     priceMax.style.zIndex = 4;
                }

                // Update number inputs
                inputMin.value = minVal;
                inputMax.value = maxVal;

                // Calculate percentages for visual track
                const minPercent = (minVal / priceMin.max) * 100;
                const maxPercent = (maxVal / priceMax.max) * 100;

                sliderTrack.style.left = minPercent + '%';
                sliderTrack.style.right = (100 - maxPercent) + '%';
            }

            function updateInputs() {
                let minVal = parseInt(inputMin.value) || 0;
                let maxVal = parseInt(inputMax.value) || 0;

                if (minVal < parseInt(priceMin.min)) minVal = parseInt(priceMin.min);
                if (maxVal > parseInt(priceMax.max)) maxVal = parseInt(priceMax.max);
                
                if (maxVal - minVal < gap) {
                    if (this.id === "input-min") {
                        minVal = maxVal - gap;
                    } else {
                        maxVal = minVal + gap;
                    }
                }

                priceMin.value = minVal;
                priceMax.value = maxVal;
                inputMin.value = minVal;
                inputMax.value = maxVal;

                // Manually trigger the visual update
                updateSlider.call(priceMin); 
            }

            // Event Listeners for Range Inputs
            priceMin.addEventListener('input', updateSlider);
            priceMax.addEventListener('input', updateSlider);

            // Event Listeners for Number Inputs (update on change)
            inputMin.addEventListener('change', updateInputs);
            inputMax.addEventListener('change', updateInputs);

            // Initial Setup
            updateSlider.call(priceMin);

            // Add custom scrollbar styling dynamically for the brands filter
            const style = document.createElement('style');
            style.innerHTML = `
                .custom-scrollbar::-webkit-scrollbar {
                    width: 4px;
                }
                .custom-scrollbar::-webkit-scrollbar-track {
                    background: #f1f5f9; 
                    border-radius: 10px;
                }
                .custom-scrollbar::-webkit-scrollbar-thumb {
                    background: #cbd5e1; 
                    border-radius: 10px;
                }
                .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                    background: #94a3b8; 
                }
            `;
            document.head.appendChild(style);
        });
    </script>

<?php include '../includes/footer.php'; ?>