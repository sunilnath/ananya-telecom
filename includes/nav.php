<?php
// includes/nav.php
?>
    <!-- Main Navigation -->
    <nav id="main-nav" class="sticky top-0 z-[100] sm:py-2 px-3 sm:px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Added "relative" here so the mega menu centers based on the full nav bar -->
            <div class="nav-container glass-nav rounded-2xl sm:rounded-3xl border border-white/40 shadow-2xl px-4 sm:px-6 h-16 sm:h-20 md:h-24 flex justify-between items-center relative">
                <!-- Logo -->
                <a href="<?= SITE_LINK ?>/" class="flex items-center gap-2 sm:gap-4 group">
                    <div class="bg-blue-600 p-2 sm:p-3 rounded-xl sm:rounded-2xl group-hover:rotate-12 transition-all duration-500 shadow-xl shadow-blue-500/30">
                        <svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h1 class="font-black text-lg sm:text-2xl md:text-3xl tracking-tighter leading-none text-slate-900">ANANYA<span class="text-blue-600 italic">.</span></h1>
                        <p class="text-[8px] sm:text-[11px] font-black tracking-[0.3em] sm:tracking-[0.4em] text-slate-400 uppercase mt-0.5 sm:mt-1">TELECOM</p>
                    </div>
                </a>

                <!-- Desktop Links -->
                <div class="hidden lg:flex items-center gap-8 xl:gap-12 font-black text-[10px] xl:text-[11px] uppercase tracking-[0.2em] xl:tracking-[0.25em] text-slate-500">
                    <a href="<?= SITE_LINK ?>/" class="hover:text-blue-600 transition-colors relative group py-4">
                        Home
                        <span class="absolute bottom-2 left-0 w-0 h-1 bg-blue-600 transition-all duration-500 group-hover:w-full rounded-full"></span>
                    </a>
                    
                    <!-- Removed "relative" from this group container to allow mega menu to center to the parent nav-container -->
                    <div class="group h-full flex items-center static">
                        <a href="<?= SITE_LINK ?>/shop" class="hover:text-blue-600 transition-colors py-4 flex items-center gap-1.5 cursor-pointer">
                            Mobile Phones
                            <svg class="w-3 h-3 xl:w-3.5 xl:h-3.5 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </a>
                        <!-- Desktop Mega Menu Panel -->
                        <!-- Transparent bridge added using before: pseudo-elements -->
                        <div class="mega-menu absolute top-[100%] before:absolute before:content-[''] before:-top-10 before:left-0 before:w-full before:h-10 before:bg-transparent bg-white rounded-[2.5rem] xl:rounded-[3rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.15)] border border-slate-100 p-8 xl:p-12 grid grid-cols-4 gap-8 xl:gap-12 z-[100]">
                            <div class="col-span-1 space-y-6 xl:space-y-8 border-r border-slate-50 pr-8 xl:pr-10">
                                <div>
                                    <h4 class="text-blue-600 text-[9px] xl:text-[10px] tracking-[0.4em] font-black mb-4 xl:mb-6 uppercase text-wrap">Top Phones</h4>
                                    <ul class="space-y-4 xl:space-y-5 text-[13px] xl:text-[14px] text-slate-900 font-bold">
                                        <li class="hover:text-blue-600 transition-all cursor-pointer flex items-center justify-between group/link"><a href="<?= SITE_LINK ?>/shop?brand=apple">iPhone 15 Series</a> <span class="bg-blue-50 text-blue-600 text-[9px] px-2 py-1 rounded-full group-hover/link:bg-blue-600 group-hover/link:text-white transition-colors">NEW</span></li>
                                        <li class="hover:text-blue-600 transition-all cursor-pointer"><a href="<?= SITE_LINK ?>/shop?brand=samsung">Samsung Galaxy S24</a></li>
                                        <li class="hover:text-blue-600 transition-all cursor-pointer"><a href="<?= SITE_LINK ?>/shop?brand=vivo">Vivo V Series</a></li>
                                        <li class="hover:text-blue-600 transition-all cursor-pointer"><a href="<?= SITE_LINK ?>/shop?brand=oneplus">OnePlus Phones</a></li>
                                    </ul>
                                </div>
                                <div class="bg-slate-50 p-4 xl:p-6 rounded-2xl xl:rounded-3xl border border-slate-100">
                                    <p class="text-[9px] xl:text-[10px] font-black text-slate-400 mb-2 uppercase tracking-widest">Easy EMI</p>
                                    <p class="text-[11px] xl:text-xs font-bold text-slate-700 leading-relaxed">Buy on 0% EMI with Bajaj & HDFC Cards.</p>
                                </div>
                            </div>
                            <div class="col-span-3 grid grid-cols-3 gap-6 xl:gap-8">
                                <a href="<?= SITE_LINK ?>/shop" class="group/item cursor-pointer block">
                                    <div class="aspect-[4/5] bg-slate-50 rounded-2xl xl:rounded-[2rem] mb-4 xl:mb-5 overflow-hidden shadow-inner border border-slate-100 p-2">
                                        <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=400" alt="iPhone Preview" class="w-full h-full object-cover rounded-xl xl:rounded-[1.8rem] group-hover/item:scale-110 transition-transform duration-700">
                                    </div>
                                    <p class="text-[10px] xl:text-[11px] font-black uppercase tracking-widest mb-1 truncate text-slate-900">Apple iPhone 15 Pro</p>
                                    <p class="text-[13px] xl:text-[14px] font-black text-blue-600">Best Price Guaranteed</p>
                                </a>
                                <a href="<?= SITE_LINK ?>/shop" class="group/item cursor-pointer block">
                                    <div class="aspect-[4/5] bg-slate-50 rounded-2xl xl:rounded-[2rem] mb-4 xl:mb-5 overflow-hidden shadow-inner border border-slate-100 p-2">
                                        <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=400" alt="Nothing Phone Preview" class="w-full h-full object-cover rounded-xl xl:rounded-[1.8rem] group-hover/item:scale-110 transition-transform duration-700">
                                    </div>
                                    <p class="text-[10px] xl:text-[11px] font-black uppercase tracking-widest mb-1 truncate text-slate-900">Nothing Phone (2)</p>
                                    <p class="text-[13px] xl:text-[14px] font-black text-blue-600">Great Deals Today</p>
                                </a>
                                <a href="<?= SITE_LINK ?>/shop" class="flex flex-col items-center justify-center p-6 xl:p-8 border-4 border-dashed border-slate-50 rounded-2xl xl:rounded-[2.5rem] bg-slate-50/50 hover:border-blue-100 transition-colors">
                                    <div class="w-12 h-12 xl:w-16 xl:h-16 bg-white text-blue-600 rounded-2xl xl:rounded-3xl shadow-xl flex items-center justify-center mb-4 xl:mb-6">
                                        <svg class="w-6 h-6 xl:w-8 xl:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </div>
                                    <p class="text-[10px] xl:text-xs font-black text-slate-400 uppercase tracking-[0.3em] text-center leading-relaxed">See All Phones</p>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="<?= SITE_LINK ?>/brands" class="hover:text-blue-600 transition-colors relative group py-4">Brands</a>
                    <a href="<?= SITE_LINK ?>/gallery" class="hover:text-blue-600 transition-colors relative group py-4">Gallery</a>
                    <a href="<?= SITE_LINK ?>/about" class="hover:text-blue-600 transition-colors relative group py-4">About</a>
                    <a href="<?= SITE_LINK ?>/contact" class="hover:text-blue-600 transition-colors relative group py-4">Contact</a>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2 sm:gap-4 md:gap-6">
                    <button id="search-open-btn" class="p-2.5 sm:p-3 bg-slate-100/50 text-slate-600 hover:text-blue-600 hover:bg-white transition-all rounded-xl sm:rounded-2xl active:scale-90" aria-label="Open Search">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    <button class="hidden md:flex bg-slate-900 text-white px-6 xl:px-10 py-3.5 xl:py-4 rounded-xl xl:rounded-2xl font-black text-[10px] xl:text-[11px] uppercase tracking-[0.2em] hover:bg-blue-600 shadow-2xl shadow-slate-900/20 transition-all active:scale-95 btn-shine">
                        My Account
                    </button>
                    <!-- Mobile Menu Toggle Button -->
                    <button id="menu-toggle" class="lg:hidden w-11 h-11 sm:w-14 sm:h-14 flex flex-col items-center justify-center gap-1 sm:gap-1.5 focus:outline-none z-[120] bg-slate-100 rounded-xl sm:rounded-2xl transition-all" aria-label="Toggle Menu">
                        <span class="menu-line line-1 w-5 sm:w-7 h-[2.5px] sm:h-[3px] bg-slate-900 rounded-full"></span>
                        <span class="menu-line line-2 w-5 sm:w-7 h-[2.5px] sm:h-[3px] bg-slate-900 rounded-full"></span>
                        <span class="menu-line line-3 w-5 sm:w-7 h-[2.5px] sm:h-[3px] bg-slate-900 rounded-full"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobile-menu" class="fixed inset-0 z-[110] bg-white lg:hidden flex flex-col p-6 sm:p-10 pt-24 sm:pt-32 overflow-y-auto">
            <div class="flex flex-col gap-2 sm:gap-4">
                <a href="<?= SITE_LINK ?>/" class="mobile-link py-4 sm:py-6 border-b border-slate-50 flex items-center justify-between group active:translate-x-2 transition-transform">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">Home</span>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-slate-50 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </a>
                
                <div class="py-6 sm:py-10 border-b border-slate-50">
                    <button id="mobile-trending-trigger" class="flex items-center justify-between w-full text-left outline-none group">
                        <span class="text-3xl sm:text-5xl font-black text-blue-600 tracking-tighter">Mobile Phones</span>
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-600 chevron-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div id="mobile-trending-content" class="mobile-accordion-content">
                        <div class="grid grid-cols-2 gap-3 sm:gap-5 pt-6 sm:pt-10">
                            <a href="<?= SITE_LINK ?>/shop" class="bg-slate-50 p-4 sm:p-6 rounded-2xl sm:rounded-[2rem] flex flex-col items-center text-center group active:scale-95 transition-all border border-slate-100">
                                <div class="w-16 h-16 sm:w-24 sm:h-24 bg-white rounded-xl sm:rounded-2xl mb-3 sm:mb-4 flex items-center justify-center overflow-hidden shadow-xl border border-slate-100 p-2">
                                    <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=200" alt="iPhone" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <p class="text-[9px] sm:text-[11px] font-black uppercase tracking-tight text-slate-900">Apple iPhone</p>
                            </a>
                            <a href="<?= SITE_LINK ?>/shop" class="bg-slate-50 p-4 sm:p-6 rounded-2xl sm:rounded-[2rem] flex flex-col items-center text-center group active:scale-95 transition-all border border-slate-100">
                                <div class="w-16 h-16 sm:w-24 sm:h-24 bg-white rounded-xl sm:rounded-2xl mb-3 sm:mb-4 flex items-center justify-center overflow-hidden shadow-xl border border-slate-100 p-2">
                                    <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=200" alt="Nothing Phone" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <p class="text-[9px] sm:text-[11px] font-black uppercase tracking-tight text-slate-900">Android Phones</p>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="<?= SITE_LINK ?>/brands" class="mobile-link py-6 sm:py-8 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">Brands</span>
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="<?= SITE_LINK ?>/gallery" class="mobile-link py-6 sm:py-8 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">Gallery</span>
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="<?= SITE_LINK ?>/about" class="mobile-link py-6 sm:py-8 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">About Us</span>
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="<?= SITE_LINK ?>/contact" class="mobile-link py-6 sm:py-8 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">Contact</span>
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="mt-auto mb-10">
                <div class="bg-blue-600 rounded-2xl sm:rounded-[2.5rem] p-6 sm:p-8 flex items-center justify-between text-white shadow-3xl shadow-blue-500/40 relative overflow-hidden">
                    <div class="flex items-center gap-4 sm:gap-6 relative z-10">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-xl sm:rounded-3xl flex items-center justify-center backdrop-blur-xl border border-white/30">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <div>
                            <p class="text-[8px] sm:text-[10px] font-black uppercase tracking-widest opacity-80 leading-none mb-1">Customer Account</p>
                            <p class="text-base sm:text-xl font-black">Login / Register</p>
                        </div>
                    </div>
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </div>
    </nav>