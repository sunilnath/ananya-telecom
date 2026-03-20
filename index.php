<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Ananya Telecom | Premium Mobile Store Khusrupur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            scroll-padding-top: 5rem;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            -webkit-tap-highlight-color: transparent;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Premium Glassmorphism */
        .glass-nav { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
        }
        
        .hero-gradient { 
            background: radial-gradient(circle at top right, #1e293b, #020617); 
        }

        /* Improved Card Hover */
        .card-hover { 
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1); 
        }
        @media (min-width: 1024px) {
            .card-hover:hover { 
                transform: translateY(-12px) scale(1.02); 
                box-shadow: 0 30px 60px -12px rgba(0,0,0,0.15); 
            }
        }

        /* Mobile Menu - Side Drawer Style */
        #mobile-menu {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s linear;
            transform: translateX(100%);
            opacity: 0;
            visibility: hidden;
        }
        #mobile-menu.active {
            transform: translateX(0);
            opacity: 1;
            visibility: visible;
        }

        /* Desktop Mega Menu Center Logic */
        .mega-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px) translateX(-50%);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            left: 50%; /* Centering relative to parent */
        }
        .group:hover .mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) translateX(-50%);
        }

        /* Search Modal Interaction */
        #search-modal {
            transition: opacity 0.3s ease, visibility 0.3s;
            opacity: 0;
            visibility: hidden;
        }
        #search-modal.active {
            opacity: 1;
            visibility: visible;
        }
        #search-container {
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform: scale(0.95);
        }
        #search-modal.active #search-container {
            transform: scale(1);
        }

        /* Mobile Accordion Logic */
        .mobile-accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .mobile-accordion-content.open {
            max-height: 500px; /* Adjust as needed */
        }
        .chevron-icon {
            transition: transform 0.3s ease;
        }
        .chevron-icon.rotate {
            transform: rotate(180deg);
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(-3deg); }
            50% { transform: translateY(-20px) rotate(-1deg); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Sticky Nav Transitions */
        nav { transition: all 0.4s ease; }
        nav.scrolled .nav-container {
            border-radius: 9999px;
            margin-top: 0.5rem;
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        /* Hamburger Refinement */
        .menu-line { transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.3s; }
        .btn-active .line-1 { transform: translateY(6.5px) rotate(45deg); }
        .btn-active .line-2 { opacity: 0; transform: scaleX(0); }
        .btn-active .line-3 { transform: translateY(-6.5px) rotate(-45deg); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 selection:bg-blue-600 selection:text-white overflow-x-hidden">

    <!-- Search Modal -->
    <div id="search-modal" class="fixed inset-0 z-[200] flex items-start sm:items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md">
        <button id="search-close-overlay" class="absolute inset-0 cursor-default" aria-label="Close search"></button>
        <div id="search-container" class="relative w-full max-w-2xl bg-white rounded-[2rem] sm:rounded-[3rem] shadow-2xl p-6 md:p-10 mt-12 sm:mt-0">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl font-black text-slate-900 tracking-tight uppercase">Search Stock</h2>
                <button id="search-close-btn" class="p-3 bg-slate-100 rounded-full hover:bg-slate-200 transition active:scale-90">
                    <svg class="w-6 h-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="relative group">
                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="search-input" placeholder="Search iPhone, Samsung..." class="w-full bg-slate-100 border-2 border-transparent focus:border-blue-600 focus:bg-white px-16 py-5 rounded-2xl text-lg sm:text-xl font-bold outline-none transition-all placeholder:text-slate-400">
            </div>
            <div class="mt-8 space-y-4">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] px-2">Popular Searches</p>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold text-slate-600 hover:bg-blue-600 hover:text-white transition">iPhone 15 Pro</button>
                    <button class="px-4 py-2 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold text-slate-600 hover:bg-blue-600 hover:text-white transition">S24 Ultra</button>
                    <button class="px-4 py-2 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold text-slate-600 hover:bg-blue-600 hover:text-white transition">Nothing Phone</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Info Bar -->
    <div class="hidden sm:flex bg-blue-700 text-white text-[11px] py-2 px-6 justify-between items-center relative z-[60] font-medium tracking-wide">
        <div class="flex items-center gap-6">
            <span class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 005.453 5.454l.774-1.549a1 1 0 011.06-.539l4.436.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                +91 77799 99458
            </span>
            <span class="hidden lg:flex items-center gap-2">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                Station Rd, Khusrupur, Bihar
            </span>
        </div>
        <div class="flex items-center gap-4">
            <a href="#" class="hover:text-blue-200 transition">Admin Portal</a>
            <span class="opacity-30">|</span>
            <span class="bg-white/10 px-2 py-0.5 rounded">Sat: Open 24h</span>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav id="main-nav" class="sticky top-0 z-[100] sm:py-4 px-4 transition-all duration-300">
        <div class="max-w-7xl mx-auto">
            <div class="nav-container glass-nav rounded-2xl sm:rounded-[2.5rem] border border-white/40 shadow-xl px-4 sm:px-8 h-16 sm:h-20 flex justify-between items-center">
                <!-- Logo -->
                <a href="#home" class="flex items-center gap-3 group">
                    <div class="bg-blue-600 p-2 rounded-xl group-hover:rotate-12 transition-transform duration-500 shadow-lg shadow-blue-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h1 class="font-black text-lg sm:text-2xl tracking-tighter leading-none text-slate-900">ANANYA<span class="text-blue-600 italic">.</span></h1>
                        <p class="text-[8px] sm:text-[10px] font-black tracking-[0.3em] text-slate-400 uppercase">TELECOM</p>
                    </div>
                </a>

                <!-- Desktop Links -->
                <div class="hidden lg:flex items-center gap-10 font-extrabold text-[11px] uppercase tracking-[0.2em] text-slate-500">
                    <a href="#home" class="hover:text-blue-600 transition-colors relative group py-2">
                        Home
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    
                    <div class="relative group h-full flex items-center">
                        <a href="#shop" class="hover:text-blue-600 transition-colors py-2 flex items-center gap-1 cursor-pointer">
                            Trending
                            <svg class="w-3 h-3 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </a>
                        <!-- Desktop Mega Menu Panel (Centered) -->
                        <div class="mega-menu absolute top-[110%] w-[850px] bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 p-10 grid grid-cols-4 gap-10 z-[100]">
                            <div class="col-span-1 space-y-6 border-r border-slate-50 pr-8">
                                <h4 class="text-blue-600 text-[10px] tracking-[0.3em] font-black">LATEST STOCK</h4>
                                <ul class="space-y-4 text-[13px] text-slate-900 font-bold">
                                    <li class="hover:text-blue-600 transition cursor-pointer flex items-center justify-between">iPhone 15 Pro <span class="bg-red-50 text-red-500 text-[9px] px-2 py-0.5 rounded-full font-black">NEW</span></li>
                                    <li class="hover:text-blue-600 transition cursor-pointer">S24 Ultra</li>
                                    <li class="hover:text-blue-600 transition cursor-pointer">Nothing (2)</li>
                                    <li class="hover:text-blue-600 transition cursor-pointer">Pixel 8 Pro</li>
                                </ul>
                                <button class="pt-4 text-[11px] text-blue-600 border-b-2 border-blue-100 hover:border-blue-600 transition-all font-black uppercase tracking-widest">Full Catalog</button>
                            </div>
                            <div class="col-span-3 grid grid-cols-3 gap-6">
                                <div class="group/item cursor-pointer">
                                    <div class="aspect-square bg-slate-50 rounded-3xl mb-4 overflow-hidden shadow-inner">
                                        <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=250" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                    </div>
                                    <p class="text-[11px] font-black uppercase tracking-tight">iPhone 15 Pro</p>
                                    <p class="text-[13px] font-bold text-blue-600">₹1,14,900</p>
                                </div>
                                <div class="group/item cursor-pointer">
                                    <div class="aspect-square bg-slate-50 rounded-3xl mb-4 overflow-hidden shadow-inner">
                                        <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=250" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                    </div>
                                    <p class="text-[11px] font-black uppercase tracking-tight">Nothing Phone (2)</p>
                                    <p class="text-[13px] font-bold text-blue-600">₹39,999</p>
                                </div>
                                <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-100 rounded-3xl bg-slate-50/50">
                                    <div class="w-12 h-12 bg-white text-blue-600 rounded-2xl shadow-sm flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Galaxy Z Fold 6<br>Coming Soon</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="#brands" class="hover:text-blue-600 transition-colors relative group py-2">Brands</a>
                    <a href="#contact" class="hover:text-blue-600 transition-colors relative group py-2">Visit Store</a>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2 sm:gap-6">
                    <button id="search-open-btn" class="p-2 text-slate-600 hover:text-blue-600 transition-transform active:scale-90" aria-label="Open Search">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    <button class="hidden sm:flex bg-slate-900 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 shadow-xl transition-all active:scale-95">
                        Account
                    </button>
                    <!-- Mobile Menu Toggle Button (Visible & Fixed Z-index) -->
                    <button id="menu-toggle" class="lg:hidden w-12 h-12 flex flex-col items-center justify-center gap-1.5 focus:outline-none z-[120] bg-slate-100 rounded-xl transition-colors duration-300" aria-label="Toggle Menu">
                        <span class="menu-line line-1 w-6 h-[2.5px] bg-slate-900 rounded-full"></span>
                        <span class="menu-line line-2 w-6 h-[2.5px] bg-slate-900 rounded-full"></span>
                        <span class="menu-line line-3 w-6 h-[2.5px] bg-slate-900 rounded-full"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- RE-DESIGNED Mobile Menu Overlay (Ultra Modern & Scrollable) -->
        <div id="mobile-menu" class="fixed inset-0 z-[110] bg-white lg:hidden flex flex-col p-8 pt-24 overflow-y-auto">
            <!-- Navigation Links -->
            <div class="flex flex-col gap-2">
                <a href="#home" class="mobile-link py-6 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-4xl font-black text-slate-900 tracking-tighter">Home</span>
                    <svg class="w-8 h-8 text-slate-200 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                
                <!-- Collapsible Trending Section -->
                <div class="py-8 border-b border-slate-50">
                    <button id="mobile-trending-trigger" class="flex items-center justify-between w-full text-left outline-none group">
                        <span class="text-4xl font-black text-blue-600 tracking-tighter">Trending</span>
                        <svg class="w-8 h-8 text-blue-600 chevron-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div id="mobile-trending-content" class="mobile-accordion-content">
                        <div class="grid grid-cols-2 gap-4 pt-8">
                            <a href="#shop" class="bg-slate-50 p-4 rounded-3xl flex flex-col items-center text-center group active:scale-95 transition-transform">
                                <div class="w-20 h-20 bg-white rounded-2xl mb-3 flex items-center justify-center overflow-hidden shadow-sm">
                                    <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=150" class="w-full h-full object-cover">
                                </div>
                                <p class="text-[10px] font-black uppercase tracking-tighter text-slate-900 leading-tight">iPhone 15 Pro</p>
                            </a>
                            <a href="#shop" class="bg-slate-50 p-4 rounded-3xl flex flex-col items-center text-center group active:scale-95 transition-transform">
                                <div class="w-20 h-20 bg-white rounded-2xl mb-3 flex items-center justify-center overflow-hidden shadow-sm">
                                    <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=150" class="w-full h-full object-cover">
                                </div>
                                <p class="text-[10px] font-black uppercase tracking-tighter text-slate-900 leading-tight">Nothing (2)</p>
                            </a>
                            <a href="#shop" class="bg-slate-50 p-4 rounded-3xl flex flex-col items-center text-center group active:scale-95 transition-transform">
                                <div class="w-20 h-20 bg-white rounded-2xl mb-3 flex items-center justify-center overflow-hidden shadow-sm">
                                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=150" class="w-full h-full object-cover">
                                </div>
                                <p class="text-[10px] font-black uppercase tracking-tighter text-slate-900 leading-tight">Vivo V20 SE</p>
                            </a>
                            <div class="bg-blue-50 p-4 rounded-3xl flex flex-col items-center justify-center text-center">
                                <p class="text-[10px] font-black uppercase text-blue-600">View All</p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="#brands" class="mobile-link py-6 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-4xl font-black text-slate-900 tracking-tighter">Brands</span>
                    <svg class="w-8 h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="#contact" class="mobile-link py-6 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-4xl font-black text-slate-900 tracking-tighter">Locate Store</span>
                    <svg class="w-8 h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>

                <!-- Extra Links to demonstrate scrollability if needed -->
                <a href="#" class="mobile-link py-6 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-4xl font-black text-slate-900 tracking-tighter">Repair Desk</span>
                    <svg class="w-8 h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="#" class="mobile-link py-6 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-4xl font-black text-slate-900 tracking-tighter">Accessories</span>
                    <svg class="w-8 h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="mt-12 mb-8">
                <div class="bg-blue-600 rounded-[2rem] p-6 flex items-center justify-between text-white shadow-2xl shadow-blue-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-md">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black uppercase tracking-widest opacity-80">Welcome</p>
                            <p class="text-lg font-black">Sign In to Store</p>
                        </div>
                    </div>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient relative pt-10 pb-20 md:py-32 lg:py-48 overflow-hidden text-white">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -right-[5%] w-[600px] h-[600px] bg-blue-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[10%] -left-[5%] w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-8">
                <div class="w-full lg:w-3/5 text-center lg:text-left space-y-8 sm:space-y-10">
                    <div class="inline-flex items-center gap-3 bg-blue-500/10 border border-blue-400/20 px-5 py-2.5 rounded-full text-blue-300 text-[11px] sm:text-xs font-black uppercase tracking-[0.2em]">
                        <span class="w-2.5 h-2.5 bg-blue-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(96,165,250,0.8)]"></span>
                        Khusrupur's #1 Premium Choice
                    </div>
                    <h1 class="text-5xl sm:text-7xl lg:text-8xl xl:text-9xl font-black tracking-tighter leading-[0.9] sm:leading-[0.85]">
                        Mobile <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-300 to-blue-500">Excellence.</span>
                    </h1>
                    <p class="text-lg sm:text-xl text-slate-400 max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        Own the future today. Authorized flagship store offering <span class="text-white font-black underline decoration-blue-500 decoration-2 underline-offset-4">Genuine Brand Warranties</span> and easy 0% Interest Finance.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-5">
                        <a href="#shop" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white px-12 py-5 rounded-[1.5rem] font-black text-sm uppercase tracking-widest shadow-2xl shadow-blue-600/40 transition-all hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-4">
                            Explore Catalog
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#contact" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 backdrop-blur-xl text-white border border-white/10 px-12 py-5 rounded-[1.5rem] font-black text-sm uppercase tracking-widest transition-all text-center active:scale-95">
                            Visit Store
                        </a>
                    </div>
                    <div class="flex items-center justify-center lg:justify-start gap-12 pt-8">
                        <div>
                            <p class="text-3xl sm:text-4xl font-black tracking-tighter">4.9<span class="text-blue-500">/5</span></p>
                            <p class="text-[10px] text-slate-500 uppercase font-black tracking-[0.3em] mt-1">Global Rating</p>
                        </div>
                        <div class="w-px h-12 bg-white/10"></div>
                        <div>
                            <p class="text-3xl sm:text-4xl font-black tracking-tighter">100<span class="text-blue-500">%</span></p>
                            <p class="text-[10px] text-slate-500 uppercase font-black tracking-[0.3em] mt-1">Official Tech</p>
                        </div>
                    </div>
                </div>
                
                <!-- Product Visual -->
                <div class="w-full lg:w-2/5 flex justify-center lg:justify-end relative">
                    <div class="relative w-full max-w-[320px] sm:max-w-[420px] lg:max-w-none">
                        <div class="animate-float relative z-10">
                            <img src="https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800" alt="iPhone Preview" class="rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.5)] border-[12px] border-slate-800/80 w-full transform -rotate-3 lg:-rotate-6 backdrop-blur-xl">
                        </div>
                        <div class="absolute -bottom-8 -left-8 z-20">
                            <div class="bg-white p-6 rounded-[2rem] shadow-2xl text-slate-900 border border-slate-100 transform rotate-12 hover:rotate-0 transition-transform cursor-default">
                                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Weekly Special</p>
                                <p class="text-2xl font-black italic tracking-tighter leading-none">0% EMI<br><span class="text-slate-400 text-sm not-italic font-bold">Starts at ₹2,999/mo</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands Carousel -->
    <section id="brands" class="py-16 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <p class="text-center text-[11px] font-black text-slate-400 uppercase tracking-[0.5em] mb-12">Authorized Sales & Service Partner</p>
            <div class="flex lg:justify-between items-center gap-12 sm:gap-20 overflow-x-auto no-scrollbar pb-6 lg:pb-0 px-4 select-none">
                <span class="text-3xl sm:text-4xl font-black text-slate-200 hover:text-slate-900 transition-colors shrink-0 cursor-pointer">APPLE</span>
                <span class="text-3xl sm:text-4xl font-black text-slate-200 hover:text-blue-600 transition-colors shrink-0 cursor-pointer">SAMSUNG</span>
                <span class="text-3xl sm:text-4xl font-black text-slate-200 hover:text-orange-500 transition-colors shrink-0 cursor-pointer">REALME</span>
                <span class="text-3xl sm:text-4xl font-black text-slate-200 hover:text-red-600 transition-colors shrink-0 cursor-pointer">XIAOMI</span>
                <span class="text-3xl sm:text-4xl font-black text-slate-200 hover:text-blue-500 transition-colors shrink-0 cursor-pointer">VIVO</span>
                <span class="text-3xl sm:text-4xl font-black text-slate-200 hover:text-green-600 transition-colors shrink-0 cursor-pointer">OPPO</span>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="shop" class="py-24 sm:py-32 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row justify-between items-end gap-6 mb-20 text-center sm:text-left">
                <div class="space-y-4">
                    <h2 class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tighter leading-none">Curated <br><span class="text-blue-600">Inventory.</span></h2>
                    <p class="text-slate-500 font-bold tracking-tight">Verified fresh stock as of today in Khusrupur.</p>
                </div>
                <a href="#" class="group flex items-center gap-3 text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 bg-white px-8 py-4 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 hover:bg-blue-600 hover:text-white transition-all active:scale-95">
                    View Full Catalog
                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-12">
                <!-- Product Card 1 -->
                <div class="bg-white p-6 rounded-[3rem] border border-slate-100 card-hover group cursor-pointer">
                    <div class="relative aspect-[4/5] rounded-[2.2rem] overflow-hidden bg-slate-100 mb-8 shadow-inner">
                        <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=600" alt="iPhone 15 Pro Max" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000 ease-out">
                        <div class="absolute top-5 left-5">
                            <span class="bg-slate-900 text-white text-[9px] font-black px-4 py-2 rounded-xl uppercase tracking-[0.2em] shadow-2xl backdrop-blur-md">Hot Release</span>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <p class="text-[10px] text-blue-600 font-black uppercase tracking-[0.3em] mb-2">Flagship Series</p>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">iPhone 15 Pro Max</h3>
                        <div class="flex items-center justify-between mt-6">
                            <div>
                                <p class="text-3xl font-black text-slate-900 tracking-tighter">₹55,000</p>
                                <p class="text-xs text-slate-400 font-bold line-through tracking-tighter">₹62,000</p>
                            </div>
                            <button class="bg-slate-900 text-white p-4 rounded-2xl hover:bg-blue-600 transition-colors shadow-2xl active:scale-90" aria-label="Add to cart">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="bg-white p-6 rounded-[3rem] border border-slate-100 card-hover group cursor-pointer">
                    <div class="relative aspect-[4/5] rounded-[2.2rem] overflow-hidden bg-slate-100 mb-8 shadow-inner">
                        <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=600" alt="Nothing Phone" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000 ease-out">
                    </div>
                    <div class="px-2 pb-2">
                        <p class="text-[10px] text-blue-600 font-black uppercase tracking-[0.3em] mb-2">Modern Tech</p>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Nothing Phone (2)</h3>
                        <div class="flex items-center justify-between mt-6">
                            <p class="text-3xl font-black text-slate-900 tracking-tighter">₹35,000</p>
                            <button class="bg-slate-900 text-white p-4 rounded-2xl hover:bg-blue-600 transition-colors shadow-2xl active:scale-90" aria-label="Add to cart">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="bg-white p-6 rounded-[3rem] border border-slate-100 card-hover group cursor-pointer">
                    <div class="relative aspect-[4/5] rounded-[2.2rem] overflow-hidden bg-slate-100 mb-8 shadow-inner">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=600" alt="Vivo Phone" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000 ease-out">
                    </div>
                    <div class="px-2 pb-2">
                        <p class="text-[10px] text-blue-600 font-black uppercase tracking-[0.3em] mb-2">Sleek Design</p>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Vivo V20 SE</h3>
                        <div class="flex items-center justify-between mt-6">
                            <p class="text-3xl font-black text-slate-900 tracking-tighter">₹10,000</p>
                            <button class="bg-slate-900 text-white p-4 rounded-2xl hover:bg-blue-600 transition-colors shadow-2xl active:scale-90" aria-label="Add to cart">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="py-24 sm:py-40 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="space-y-12 text-center lg:text-left">
                    <h2 class="text-5xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-[0.9]">Why the city <br><span class="text-blue-600">trusts us.</span></h2>
                    <p class="text-xl text-slate-500 font-medium leading-relaxed max-w-lg mx-auto lg:mx-0">Elite service standards that bring metro-city convenience right to Khusrupur.</p>
                    <div class="grid sm:grid-cols-2 gap-10 text-left">
                        <div class="space-y-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center font-black text-lg">01</div>
                            <h4 class="font-black text-slate-900 uppercase text-[10px] tracking-[0.3em]">Pure Authenticity</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">Every device comes with an official brand seal and a scan-ready warranty certificate.</p>
                        </div>
                        <div class="space-y-4">
                            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-black text-lg">02</div>
                            <h4 class="font-black text-slate-900 uppercase text-[10px] tracking-[0.3em]">Smart Setup</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">Complementary data migration, iCloud setup, and premium glass protection with every buy.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-950 rounded-[4rem] p-10 md:p-16 text-white relative overflow-hidden group">
                    <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-600/20 rounded-full blur-[100px] group-hover:bg-blue-600/30 transition-colors"></div>
                    <svg class="w-16 h-16 text-blue-500 mb-8 opacity-20" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 13.1216 16 12.017 16H9.01705C7.91248 16 7.01705 16.8954 7.01705 18V21M12.017 10C13.6739 10 15.0171 8.65685 15.0171 7C15.0171 5.34315 13.6739 4 12.017 4C10.3602 4 9.01705 5.34315 9.01705 7C9.01705 8.65685 10.3602 10 12.017 10ZM17.0171 21V18C17.0171 15.2386 14.7785 13 12.0171 13C9.25563 13 7.01705 15.2386 7.01705 18V21M21 12H19M21 8H20M21 16H20"/></svg>
                    <p class="text-2xl md:text-3xl font-bold leading-tight relative z-10 italic tracking-tight">"Ananya Telecom is the only place in Khusrupur where I find the latest flagship iPhones on day one. Best finance deals too."</p>
                    <div class="mt-12 flex items-center gap-5 relative z-10">
                        <div class="w-14 h-14 bg-gradient-to-tr from-blue-600 to-indigo-500 rounded-full flex items-center justify-center font-black shadow-xl">AK</div>
                        <div>
                            <p class="font-black text-lg">Amit Kumar</p>
                            <p class="text-[10px] text-slate-500 uppercase font-black tracking-[0.2em]">Verified Flagship Buyer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visit Store & Contact -->
    <section id="contact" class="py-24 sm:py-40 bg-slate-950 text-white relative">
        <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-30">
            <div class="absolute bottom-0 right-0 w-[800px] h-[800px] bg-blue-900/20 rounded-full blur-[150px]"></div>
        </div>
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row gap-20">
                <div class="lg:w-1/2 space-y-16">
                    <div>
                        <h2 class="text-5xl sm:text-7xl font-black mb-8 tracking-tighter leading-[0.9]">Experience it <br><span class="text-blue-500">In-Store.</span></h2>
                        <p class="text-slate-400 text-xl font-medium leading-relaxed">Station Road's flagship destination. Touch, feel, and compare before you commit.</p>
                    </div>
                    <div class="space-y-10">
                        <div class="flex gap-8 group">
                            <div class="w-16 h-16 shrink-0 bg-white/5 rounded-3xl flex items-center justify-center border border-white/10 group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500 shadow-2xl">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-2">Our Location</p>
                                <p class="text-xl sm:text-2xl font-black leading-tight">Station Rd, near Police Station, Khusrupur, Bihar 803202</p>
                            </div>
                        </div>
                        <div class="flex gap-8 group">
                            <div class="w-16 h-16 shrink-0 bg-white/5 rounded-3xl flex items-center justify-center border border-white/10 group-hover:bg-emerald-600 group-hover:border-emerald-600 transition-all duration-500 shadow-2xl">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-400 mb-2">Instant Support</p>
                                <p class="text-2xl sm:text-3xl font-black">+91 77799 99458</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-[4rem] p-10 sm:p-16 text-slate-900 relative shadow-[0_50px_100px_-20px_rgba(0,0,0,0.4)]">
                        <h3 class="text-4xl font-black mb-10 tracking-tighter">Instant Inquiry</h3>
                        <form class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Full Name</label>
                                <input type="text" placeholder="Your Name" class="w-full bg-slate-50 border-2 border-slate-100 px-8 py-5 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 outline-none transition-all font-bold">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">WhatsApp Number</label>
                                <input type="tel" placeholder="+91 00000 00000" class="w-full bg-slate-50 border-2 border-slate-100 px-8 py-5 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 outline-none transition-all font-bold">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Message</label>
                                <textarea rows="3" placeholder="I am looking for iPhone 15 Pro..." class="w-full bg-slate-50 border-2 border-slate-100 px-8 py-5 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 outline-none transition-all font-bold resize-none"></textarea>
                            </div>
                            <button class="w-full bg-slate-950 text-white py-6 rounded-[1.5rem] font-black text-sm uppercase tracking-[0.3em] shadow-2xl hover:bg-blue-600 transition-all hover:-translate-y-1 active:scale-[0.98]">
                                Send Inquiry
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-white pt-32 pb-16">
        <div class="max-w-7xl mx-auto px-6 text-center sm:text-left">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-20 pb-24 border-b border-white/5">
                <div class="space-y-8">
                    <h1 class="font-black text-3xl tracking-tighter leading-none uppercase">ANANYA<span class="text-blue-500 italic">.</span></h1>
                    <p class="text-slate-500 text-sm leading-relaxed font-medium">Khusrupur's premium destination for high-end mobile technology. Authorized retailer since 2012.</p>
                </div>
                <div class="space-y-10">
                    <h4 class="font-black uppercase tracking-[0.3em] text-[10px] text-slate-600">Explore</h4>
                    <ul class="space-y-5 font-black text-[11px] uppercase tracking-widest text-slate-400">
                        <li><a href="#home" class="hover:text-blue-500 transition">Home</a></li>
                        <li><a href="#shop" class="hover:text-blue-500 transition">Latest Stock</a></li>
                        <li><a href="#contact" class="hover:text-blue-500 transition">Find Store</a></li>
                    </ul>
                </div>
                <div class="space-y-10">
                    <h4 class="font-black uppercase tracking-[0.3em] text-[10px] text-slate-600">Company</h4>
                    <ul class="space-y-5 font-black text-[11px] uppercase tracking-widest text-slate-400">
                        <li>Finance Partners</li>
                        <li>Privacy Policy</li>
                        <li>Terms of Sale</li>
                    </ul>
                </div>
                <div class="space-y-10">
                    <h4 class="font-black uppercase tracking-[0.3em] text-[10px] text-slate-600">Social Presence</h4>
                    <div class="flex justify-center sm:justify-start gap-4">
                        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center font-black text-xs hover:bg-blue-600 transition-colors cursor-pointer border border-white/5 shadow-2xl">FB</div>
                        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center font-black text-xs hover:bg-blue-600 transition-colors cursor-pointer border border-white/5 shadow-2xl">IG</div>
                        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center font-black text-xs hover:bg-blue-600 transition-colors cursor-pointer border border-white/5 shadow-2xl">WA</div>
                    </div>
                </div>
            </div>
            <div class="pt-16 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-[10px] font-black uppercase tracking-[0.5em] text-slate-700">© 2026 Ananya Telecom. Est 2012.</p>
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-700">Premium Mobile Retailer Khusrupur, Bihar</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        const menuBtn = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-link');
        const nav = document.getElementById('main-nav');
        
        // Search Elements
        const searchOpenBtn = document.getElementById('search-open-btn');
        const searchModal = document.getElementById('search-modal');
        const searchCloseBtn = document.getElementById('search-close-btn');
        const searchCloseOverlay = document.getElementById('search-close-overlay');
        const searchInput = document.getElementById('search-input');

        // Mobile Accordion Elements
        const mobileTrendingTrigger = document.getElementById('mobile-trending-trigger');
        const mobileTrendingContent = document.getElementById('mobile-trending-content');
        const chevronIcon = document.querySelector('.chevron-icon');

        // Toggle Mobile Menu
        function toggleMenu() {
            const isOpen = mobileMenu.classList.contains('active');
            mobileMenu.classList.toggle('active');
            menuBtn.classList.toggle('btn-active');
            
            if (!isOpen) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
                // Reset accordion on close
                mobileTrendingContent.classList.remove('open');
                chevronIcon.classList.remove('rotate');
            }
        }

        // Mobile Trending Accordion Toggle
        mobileTrendingTrigger.addEventListener('click', () => {
            mobileTrendingContent.classList.toggle('open');
            chevronIcon.classList.toggle('rotate');
        });

        // Search Modal Functions
        function openSearch() {
            searchModal.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(() => searchInput.focus(), 400);
        }

        function closeSearch() {
            searchModal.classList.remove('active');
            if (!mobileMenu.classList.contains('active')) {
                document.body.style.overflow = '';
            }
        }

        searchOpenBtn.addEventListener('click', openSearch);
        searchCloseBtn.addEventListener('click', closeSearch);
        searchCloseOverlay.addEventListener('click', closeSearch);

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeSearch();
                if(mobileMenu.classList.contains('active')) toggleMenu();
            }
        });

        menuBtn.addEventListener('click', toggleMenu);
        mobileLinks.forEach(link => link.addEventListener('click', toggleMenu));

        // Optimized Sticky Nav Logic
        window.addEventListener('scroll', () => {
            const currentScroll = window.scrollY;
            if (currentScroll > 80) {
                nav.classList.add('scrolled');
                nav.classList.add('glass-nav');
            } else {
                nav.classList.remove('scrolled');
                nav.classList.remove('glass-nav');
            }
        }, { passive: true });

        // Lazy Load Animations
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100');
                    entry.target.classList.remove('translate-y-10');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('transition-all', 'duration-1000', 'translate-y-10', 'opacity-0');
            observer.observe(section);
        });
    </script>
</body>
</html>