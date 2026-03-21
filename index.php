<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Ananya Telecom | Best Mobile Store in Khusrupur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            scroll-padding-top: 5rem;
        }
        body { 
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; 
            -webkit-tap-highlight-color: transparent;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Premium Glassmorphism */
        .glass-nav { 
            background: rgba(255, 255, 255, 0.75); 
            backdrop-filter: blur(20px) saturate(180%); 
            -webkit-backdrop-filter: blur(20px) saturate(180%); 
        }
        
        .hero-gradient { 
            background: radial-gradient(circle at 70% 30%, #1e293b 0%, #0f172a 50%, #020617 100%); 
        }

        /* Improved Card Hover */
        .card-hover { 
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); 
        }
        @media (min-width: 1024px) {
            .card-hover:hover { 
                transform: translateY(-16px) scale(1.01); 
                box-shadow: 0 40px 80px -15px rgba(0,0,0,0.2); 
            }
        }

        /* Mobile Menu - Side Drawer Style */
        #mobile-menu {
            transition: transform 0.5s cubic-bezier(0.32, 0.72, 0, 1), opacity 0.4s ease;
            transform: translateX(100%);
            opacity: 0;
            visibility: hidden;
        }
        #mobile-menu.active {
            transform: translateX(0);
            opacity: 1;
            visibility: visible;
        }

        /* Desktop Mega Menu Logic - Responsive Width */
        .mega-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) translateX(-50%);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            left: 50%;
            width: calc(100vw - 40px);
            max-width: 1100px;
            pointer-events: none;
        }
        .group:hover .mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) translateX(-50%);
            pointer-events: auto;
        }

        /* Search Modal Interaction */
        #search-modal {
            transition: opacity 0.4s ease, visibility 0.4s;
            opacity: 0;
            visibility: hidden;
        }
        #search-modal.active {
            opacity: 1;
            visibility: visible;
        }
        #search-container {
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform: scale(0.9);
        }
        #search-modal.active #search-container {
            transform: scale(1);
        }

        /* Brand Marquee Animation */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-container {
            display: flex;
            width: max-content;
            animation: marquee 30s linear infinite;
        }
        .marquee-container:hover { animation-play-state: paused; }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(-3deg); }
            50% { transform: translateY(-25px) rotate(1deg); }
        }
        .animate-float { animation: float 8s ease-in-out infinite; }
        
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Navigation Scrolled State */
        nav { transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
        nav.scrolled .nav-container {
            border-radius: 2rem;
            margin-top: 0.5rem;
            padding: 0 1rem;
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.5);
        }
        @media (min-width: 640px) {
            nav.scrolled .nav-container {
                margin-top: 0.75rem;
                padding: 0 1.5rem;
            }
        }

        /* Button Shine Effect */
        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        .btn-shine::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: 0.6s;
        }
        .btn-shine:hover::after {
            left: 100%;
        }

        /* Mobile Accordion */
        .mobile-accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mobile-accordion-content.open {
            max-height: 800px;
        }
        .chevron-icon { transition: transform 0.4s ease; }
        .chevron-icon.rotate { transform: rotate(180deg); }

        /* Hamburger Refinement */
        .menu-line { transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s; }
        .btn-active .line-1 { transform: translateY(6px) rotate(45deg); }
        .btn-active .line-2 { opacity: 0; transform: scaleX(0); }
        .btn-active .line-3 { transform: translateY(-6px) rotate(-45deg); }

        /* Smooth scroll margin for anchors */
        section { scroll-margin-top: 6rem; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 selection:bg-blue-600 selection:text-white overflow-x-hidden">

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/917779999458" target="_blank" class="fixed bottom-6 right-6 sm:bottom-8 sm:right-8 z-[150] bg-emerald-500 text-white p-3.5 sm:p-4 rounded-full shadow-2xl shadow-emerald-500/40 hover:scale-110 active:scale-95 transition-all group">
        <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
        <span class="absolute right-full mr-4 bg-white text-slate-900 px-4 py-2 rounded-xl font-bold text-sm whitespace-nowrap opacity-0 group-hover:opacity-100 transition-all shadow-xl pointer-events-none translate-x-4 group-hover:translate-x-0 hidden sm:block">Message Us</span>
    </a>

    <!-- Search Modal -->
    <div id="search-modal" class="fixed inset-0 z-[200] flex items-start sm:items-center justify-center p-4 bg-slate-950/90 backdrop-blur-xl">
        <button id="search-close-overlay" class="absolute inset-0 cursor-default"></button>
        <div id="search-container" class="relative w-full max-w-2xl bg-white rounded-[2rem] sm:rounded-[2.5rem] shadow-2xl p-6 sm:p-12 mt-12 sm:mt-0 overflow-hidden">
            <div class="absolute top-0 right-0 p-8 sm:p-12 opacity-5 pointer-events-none">
                <svg class="w-32 h-32 sm:w-64 sm:h-64 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
            </div>
            <div class="flex items-center justify-between mb-8 sm:mb-10">
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tighter uppercase leading-none">Find Your Phone</h2>
                    <p class="text-slate-400 text-[10px] font-bold tracking-widest mt-2 uppercase">Search our store</p>
                </div>
                <button id="search-close-btn" class="p-3 sm:p-4 bg-slate-100 rounded-2xl hover:bg-slate-200 transition active:scale-90">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="relative group">
                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="search-input" placeholder="Search iPhone, Samsung..." class="w-full bg-slate-50 border-2 border-slate-100 focus:border-blue-600 focus:bg-white px-14 sm:px-16 py-5 sm:py-6 rounded-2xl sm:rounded-3xl text-base sm:text-xl font-bold outline-none transition-all placeholder:text-slate-400 shadow-inner">
            </div>
            <div class="mt-8 sm:mt-10 space-y-6">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] px-2">Popular Phones</p>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <button class="px-4 py-2 sm:px-6 sm:py-3 bg-slate-50 border border-slate-100 rounded-xl sm:rounded-2xl text-[10px] sm:text-xs font-black text-slate-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">iPhone 15 Pro</button>
                    <button class="px-4 py-2 sm:px-6 sm:py-3 bg-slate-50 border border-slate-100 rounded-xl sm:rounded-2xl text-[10px] sm:text-xs font-black text-slate-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">Galaxy S24</button>
                    <button class="px-4 py-2 sm:px-6 sm:py-3 bg-slate-50 border border-slate-100 rounded-xl sm:rounded-2xl text-[10px] sm:text-xs font-black text-slate-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">Vivo V30</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Info Bar -->
    <div class="hidden sm:flex bg-slate-900 text-white text-[10px] md:text-[11px] py-2.5 px-6 md:px-10 justify-between items-center relative z-[60] font-bold tracking-widest uppercase border-b border-white/5">
        <div class="flex items-center gap-4 md:gap-8">
            <span class="flex items-center gap-2 text-blue-400">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 005.453 5.454l.774-1.549a1 1 0 011.06-.539l4.436.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                +91 77799 99458
            </span>
            <span class="hidden md:flex items-center gap-2 opacity-70">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                Station Rd, Khusrupur, Bihar
            </span>
        </div>
        <div class="flex items-center gap-4 md:gap-6">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span>Open Today</span>
            </div>
            <span class="opacity-20 hidden lg:inline">|</span>
            <a href="#contact" class="hover:text-blue-400 transition-colors hidden lg:inline">Help Center</a>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav id="main-nav" class="sticky top-0 z-[100] sm:py-2 px-3 sm:px-4">
        <div class="max-w-7xl mx-auto">
            <div class="nav-container glass-nav rounded-2xl sm:rounded-3xl border border-white/40 shadow-2xl px-4 sm:px-6 h-16 sm:h-20 md:h-24 flex justify-between items-center">
                <!-- Logo -->
                <a href="#home" class="flex items-center gap-2 sm:gap-4 group">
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
                    <a href="#home" class="hover:text-blue-600 transition-colors relative group py-4">
                        Home
                        <span class="absolute bottom-2 left-0 w-0 h-1 bg-blue-600 transition-all duration-500 group-hover:w-full rounded-full"></span>
                    </a>
                    
                    <div class="relative group h-full flex items-center">
                        <a href="#shop" class="hover:text-blue-600 transition-colors py-4 flex items-center gap-1.5 cursor-pointer">
                            Mobile Phones
                            <svg class="w-3 h-3 xl:w-3.5 xl:h-3.5 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </a>
                        <!-- Desktop Mega Menu Panel -->
                        <div class="mega-menu absolute top-[100%] bg-white rounded-[2.5rem] xl:rounded-[3rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.15)] border border-slate-100 p-8 xl:p-12 grid grid-cols-4 gap-8 xl:gap-12 z-[100]">
                            <div class="col-span-1 space-y-6 xl:space-y-8 border-r border-slate-50 pr-8 xl:pr-10">
                                <div>
                                    <h4 class="text-blue-600 text-[9px] xl:text-[10px] tracking-[0.4em] font-black mb-4 xl:mb-6 uppercase text-wrap">Top Phones</h4>
                                    <ul class="space-y-4 xl:space-y-5 text-[13px] xl:text-[14px] text-slate-900 font-bold">
                                        <li class="hover:text-blue-600 transition-all cursor-pointer flex items-center justify-between group/link">iPhone 15 Series <span class="bg-blue-50 text-blue-600 text-[9px] px-2 py-1 rounded-full group-hover/link:bg-blue-600 group-hover/link:text-white transition-colors">NEW</span></li>
                                        <li class="hover:text-blue-600 transition-all cursor-pointer">Samsung Galaxy S24</li>
                                        <li class="hover:text-blue-600 transition-all cursor-pointer">Vivo V Series</li>
                                        <li class="hover:text-blue-600 transition-all cursor-pointer">OnePlus Phones</li>
                                    </ul>
                                </div>
                                <div class="bg-slate-50 p-4 xl:p-6 rounded-2xl xl:rounded-3xl border border-slate-100">
                                    <p class="text-[9px] xl:text-[10px] font-black text-slate-400 mb-2 uppercase tracking-widest">Easy EMI</p>
                                    <p class="text-[11px] xl:text-xs font-bold text-slate-700 leading-relaxed">Buy on 0% EMI with Bajaj & HDFC Cards.</p>
                                </div>
                            </div>
                            <div class="col-span-3 grid grid-cols-3 gap-6 xl:gap-8">
                                <div class="group/item cursor-pointer">
                                    <div class="aspect-[4/5] bg-slate-50 rounded-2xl xl:rounded-[2rem] mb-4 xl:mb-5 overflow-hidden shadow-inner border border-slate-100 p-2">
                                        <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=400" alt="iPhone Preview" class="w-full h-full object-cover rounded-xl xl:rounded-[1.8rem] group-hover/item:scale-110 transition-transform duration-700">
                                    </div>
                                    <p class="text-[10px] xl:text-[11px] font-black uppercase tracking-widest mb-1 truncate">Apple iPhone 15 Pro</p>
                                    <p class="text-[13px] xl:text-[14px] font-black text-blue-600">Best Price Guaranteed</p>
                                </div>
                                <div class="group/item cursor-pointer">
                                    <div class="aspect-[4/5] bg-slate-50 rounded-2xl xl:rounded-[2rem] mb-4 xl:mb-5 overflow-hidden shadow-inner border border-slate-100 p-2">
                                        <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=400" alt="Nothing Phone Preview" class="w-full h-full object-cover rounded-xl xl:rounded-[1.8rem] group-hover/item:scale-110 transition-transform duration-700">
                                    </div>
                                    <p class="text-[10px] xl:text-[11px] font-black uppercase tracking-widest mb-1 truncate">Nothing Phone (2)</p>
                                    <p class="text-[13px] xl:text-[14px] font-black text-blue-600">Great Deals Today</p>
                                </div>
                                <div class="flex flex-col items-center justify-center p-6 xl:p-8 border-4 border-dashed border-slate-50 rounded-2xl xl:rounded-[2.5rem] bg-slate-50/50 hover:border-blue-100 transition-colors">
                                    <div class="w-12 h-12 xl:w-16 xl:h-16 bg-white text-blue-600 rounded-2xl xl:rounded-3xl shadow-xl flex items-center justify-center mb-4 xl:mb-6">
                                        <svg class="w-6 h-6 xl:w-8 xl:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </div>
                                    <p class="text-[10px] xl:text-xs font-black text-slate-400 uppercase tracking-[0.3em] text-center leading-relaxed">See All Phones</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="#brands" class="hover:text-blue-600 transition-colors relative group py-4">Brands</a>
                    <a href="#contact" class="hover:text-blue-600 transition-colors relative group py-4">Our Store</a>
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
                <a href="#home" class="mobile-link py-4 sm:py-6 border-b border-slate-50 flex items-center justify-between group active:translate-x-2 transition-transform">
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
                            <a href="#shop" class="bg-slate-50 p-4 sm:p-6 rounded-2xl sm:rounded-[2rem] flex flex-col items-center text-center group active:scale-95 transition-all border border-slate-100">
                                <div class="w-16 h-16 sm:w-24 sm:h-24 bg-white rounded-xl sm:rounded-2xl mb-3 sm:mb-4 flex items-center justify-center overflow-hidden shadow-xl border border-slate-100 p-2">
                                    <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=200" alt="iPhone" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <p class="text-[9px] sm:text-[11px] font-black uppercase tracking-tight text-slate-900">Apple iPhone</p>
                            </a>
                            <a href="#shop" class="bg-slate-50 p-4 sm:p-6 rounded-2xl sm:rounded-[2rem] flex flex-col items-center text-center group active:scale-95 transition-all border border-slate-100">
                                <div class="w-16 h-16 sm:w-24 sm:h-24 bg-white rounded-xl sm:rounded-2xl mb-3 sm:mb-4 flex items-center justify-center overflow-hidden shadow-xl border border-slate-100 p-2">
                                    <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=200" alt="Nothing Phone" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <p class="text-[9px] sm:text-[11px] font-black uppercase tracking-tight text-slate-900">Android Phones</p>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="#brands" class="mobile-link py-6 sm:py-8 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">Brands</span>
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="#contact" class="mobile-link py-6 sm:py-8 border-b border-slate-50 flex items-center justify-between group">
                    <span class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter">Our Store</span>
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

    <!-- Hero Section -->
    <section id="home" class="hero-gradient relative pt-10 sm:pt-12 pb-20 sm:pb-24 md:py-36 lg:py-48 xl:py-56 overflow-hidden text-white">
        <!-- Floating Mesh Gradients -->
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
                        Welcome to Ananya Telecom Khusrupur
                    </div>
                    <h1 class="text-4xl sm:text-6xl md:text-8xl xl:text-9xl font-black tracking-tighter leading-[0.9] sm:leading-[0.85] lg:leading-[0.8]">
                        Latest <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-300 to-emerald-400">Mobile Phones.</span>
                    </h1>
                    <p class="text-base sm:text-xl md:text-2xl text-slate-400 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        Get the best smartphones at <span class="text-white font-black border-b-2 sm:border-b-4 border-blue-600 pb-0.5 sm:pb-1">Ananya Telecom</span>, Khusrupur's most trusted mobile shop. Find your dream phone today at great prices.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 sm:gap-6">
                        <a href="#shop" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white px-8 sm:px-14 py-4 sm:py-6 rounded-2xl sm:rounded-[2rem] font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] sm:tracking-[0.25em] shadow-3xl shadow-blue-600/40 transition-all hover:-translate-y-2 active:scale-95 flex items-center justify-center gap-3 sm:gap-4 group btn-shine">
                            View Phones
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#contact" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 backdrop-blur-2xl text-white border border-white/10 px-8 sm:px-14 py-4 sm:py-6 rounded-2xl sm:rounded-[2rem] font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] sm:tracking-[0.25em] transition-all text-center active:scale-95 border-b-2 sm:border-b-4 border-white/20">
                            Our Location
                        </a>
                    </div>
                    <div class="flex items-center justify-center lg:justify-start gap-8 sm:gap-16 pt-8 sm:pt-12">
                        <div class="group cursor-default">
                            <p class="text-3xl sm:text-5xl font-black tracking-tighter group-hover:text-blue-400 transition-colors">4.9<span class="text-blue-600">★</span></p>
                            <p class="text-[9px] sm:text-[10px] text-slate-500 uppercase font-black tracking-[0.3em] sm:tracking-[0.4em] mt-2 sm:mt-3">Google Reviews</p>
                        </div>
                        <div class="w-px h-12 sm:h-16 bg-white/10"></div>
                        <div class="group cursor-default">
                            <p class="text-3xl sm:text-5xl font-black tracking-tighter group-hover:text-emerald-400 transition-colors">12<span class="text-emerald-500">+</span></p>
                            <p class="text-[9px] sm:text-[10px] text-slate-500 uppercase font-black tracking-[0.3em] sm:tracking-[0.4em] mt-2 sm:mt-3">Years of Service</p>
                        </div>
                    </div>
                </div>
                
                <!-- Product Visual -->
                <div class="w-full lg:w-2/5 flex justify-center lg:justify-end relative order-1 lg:order-2">
                    <div class="relative w-full max-w-[280px] sm:max-w-[400px] xl:max-w-[450px]">
                        <div class="animate-float relative z-10 p-2 sm:p-4">
                            <div class="rounded-[2.5rem] sm:rounded-[3.5rem] overflow-hidden border-[8px] sm:border-[14px] border-slate-900/90 shadow-[0_40px_80px_-20px_rgba(0,0,0,0.6)]">
                                <img src="https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800" alt="New Mobile Phone" class="w-full transform backdrop-blur-3xl grayscale-[0.2] hover:grayscale-0 transition-all duration-700">
                            </div>
                        </div>
                        <div class="absolute -bottom-6 -left-6 sm:-bottom-10 sm:-left-10 z-20">
                            <div class="bg-white p-5 sm:p-8 rounded-[1.8rem] sm:rounded-[2.5rem] shadow-4xl text-slate-900 border border-slate-100 transform rotate-6 hover:rotate-0 transition-all duration-500 cursor-default scale-75 sm:scale-100">
                                <div class="flex items-center gap-2 sm:gap-3 mb-1 sm:mb-2">
                                    <div class="w-2.5 h-2.5 bg-red-500 rounded-full"></div>
                                    <p class="text-[9px] sm:text-[11px] font-black text-red-600 uppercase tracking-widest">Special Offer</p>
                                </div>
                                <p class="text-xl sm:text-3xl font-black italic tracking-tighter leading-none mb-1 sm:mb-2">0% Interest<br><span class="text-blue-600 not-italic">EMI Available</span></p>
                                <p class="text-slate-400 text-[10px] font-bold tracking-tight">On all major phones</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands Carousel -->
    <section id="brands" class="py-12 sm:py-20 bg-white border-b border-slate-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 mb-8 sm:mb-16 text-center">
            <p class="text-[10px] sm:text-[11px] font-black text-slate-400 uppercase tracking-[0.4em] sm:tracking-[0.5em]">We Sell Top Brands</p>
        </div>
        <div class="marquee-wrapper relative">
            <div class="marquee-container space-x-12 sm:space-x-24 items-center">
                <!-- Set 1 -->
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-slate-900 transition-all cursor-pointer">APPLE</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-blue-600 transition-all cursor-pointer">SAMSUNG</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-orange-500 transition-all cursor-pointer">REALME</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-red-600 transition-all cursor-pointer">XIAOMI</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-blue-500 transition-all cursor-pointer">VIVO</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-green-600 transition-all cursor-pointer">OPPO</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-slate-900 transition-all cursor-pointer">ONEPLUS</span>
                <!-- Set 2 -->
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-slate-900 transition-all cursor-pointer">APPLE</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-blue-600 transition-all cursor-pointer">SAMSUNG</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-orange-500 transition-all cursor-pointer">REALME</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-red-600 transition-all cursor-pointer">XIAOMI</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-blue-500 transition-all cursor-pointer">VIVO</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-green-600 transition-all cursor-pointer">OPPO</span>
                <span class="text-3xl sm:text-6xl font-black text-slate-200 hover:text-slate-900 transition-all cursor-pointer">ONEPLUS</span>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="shop" class="py-20 sm:py-40 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-end gap-10 mb-16 sm:mb-24 text-center md:text-left">
                <div class="space-y-4 sm:space-y-6 max-w-2xl">
                    <h2 class="text-4xl sm:text-6xl md:text-7xl font-black text-slate-900 tracking-tighter leading-none">Latest <br><span class="text-blue-600">Phones.</span></h2>
                    <p class="text-slate-500 font-bold text-base sm:text-lg leading-relaxed">100% original mobile phones ready to buy at Ananya Telecom today.</p>
                </div>
                <a href="#contact" class="w-full sm:w-auto group flex items-center justify-center gap-4 text-[10px] sm:text-[11px] font-black uppercase tracking-[0.2em] sm:tracking-[0.3em] text-blue-600 bg-white px-8 sm:px-10 py-4 sm:py-5 rounded-2xl sm:rounded-[1.5rem] shadow-2xl shadow-slate-200/60 border border-slate-100 hover:bg-blue-600 hover:text-white transition-all active:scale-95 btn-shine">
                    See All Phones
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-10 xl:gap-16">
                <!-- Product Card 1 -->
                <div class="bg-white p-6 sm:p-8 rounded-[2.5rem] sm:rounded-[3.5rem] border border-slate-100 card-hover group cursor-pointer relative overflow-hidden">
                    <div class="relative aspect-[4/5] rounded-[2rem] sm:rounded-[2.8rem] overflow-hidden bg-slate-100 mb-6 sm:mb-10 shadow-inner border border-slate-50">
                        <img src="https://images.unsplash.com/photo-1696446701796-da61225697cc?auto=format&fit=crop&q=80&w=600" alt="iPhone 15 Pro Max" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000 ease-out">
                        <div class="absolute top-4 left-4 sm:top-6 sm:left-6">
                            <span class="bg-slate-900 text-white text-[9px] sm:text-[10px] font-black px-4 py-2 sm:px-6 sm:py-2.5 rounded-xl sm:rounded-2xl uppercase tracking-widest shadow-2xl backdrop-blur-md">New Model</span>
                        </div>
                    </div>
                    <div class="px-2">
                        <div class="flex justify-between items-start mb-2 sm:mb-3">
                            <div>
                                <p class="text-[10px] sm:text-[11px] text-blue-600 font-black uppercase tracking-[0.3em] sm:tracking-[0.4em] mb-1 sm:mb-2">Top Rated</p>
                                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter truncate max-w-[150px] sm:max-w-none">iPhone 15 Pro Max</h3>
                            </div>
                            <span class="bg-emerald-50 text-emerald-600 text-[8px] sm:text-[10px] font-black px-2 py-1 sm:px-3 sm:py-1 rounded-full uppercase tracking-widest">In Stock</span>
                        </div>
                        <div class="flex items-center justify-between mt-6 sm:mt-8">
                            <div>
                                <p class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">Best Price</p>
                            </div>
                            <button class="bg-slate-900 text-white p-4 sm:p-5 rounded-[1.2rem] sm:rounded-[1.5rem] hover:bg-blue-600 transition-all shadow-3xl active:scale-90 group-hover:rotate-6">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="bg-white p-6 sm:p-8 rounded-[2.5rem] sm:rounded-[3.5rem] border border-slate-100 card-hover group cursor-pointer relative overflow-hidden">
                    <div class="relative aspect-[4/5] rounded-[2rem] sm:rounded-[2.8rem] overflow-hidden bg-slate-100 mb-6 sm:mb-10 shadow-inner border border-slate-50">
                        <img src="https://images.unsplash.com/photo-1678911820864-e2c567c655d7?auto=format&fit=crop&q=80&w=600" alt="Nothing Phone" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000 ease-out">
                        <div class="absolute top-4 left-4 sm:top-6 sm:left-6">
                            <span class="bg-blue-600 text-white text-[9px] sm:text-[10px] font-black px-4 py-2 sm:px-6 sm:py-2.5 rounded-xl sm:rounded-2xl uppercase tracking-widest shadow-2xl">New Design</span>
                        </div>
                    </div>
                    <div class="px-2">
                        <div class="flex justify-between items-start mb-2 sm:mb-3">
                            <div>
                                <p class="text-[10px] sm:text-[11px] text-blue-600 font-black uppercase tracking-[0.3em] sm:tracking-[0.4em] mb-1 sm:mb-2">Stylish</p>
                                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter">Nothing Phone (2)</h3>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-6 sm:mt-8">
                            <p class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">Best Price</p>
                            <button class="bg-slate-900 text-white p-4 sm:p-5 rounded-[1.2rem] sm:rounded-[1.5rem] hover:bg-blue-600 transition-all shadow-3xl active:scale-90 group-hover:-rotate-6">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="bg-white p-6 sm:p-8 rounded-[2.5rem] sm:rounded-[3.5rem] border border-slate-100 card-hover group cursor-pointer relative overflow-hidden">
                    <div class="relative aspect-[4/5] rounded-[2rem] sm:rounded-[2.8rem] overflow-hidden bg-slate-100 mb-6 sm:mb-10 shadow-inner border border-slate-50">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=600" alt="Vivo Phone" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000 ease-out">
                    </div>
                    <div class="px-2">
                        <div class="flex justify-between items-start mb-2 sm:mb-3">
                            <div>
                                <p class="text-[10px] sm:text-[11px] text-blue-600 font-black uppercase tracking-[0.3em] sm:tracking-[0.4em] mb-1 sm:mb-2">Great Camera</p>
                                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter">Vivo V30 Pro</h3>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-6 sm:mt-8">
                            <p class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">Best Price</p>
                            <button class="bg-slate-900 text-white p-4 sm:p-5 rounded-[1.2rem] sm:rounded-[1.5rem] hover:bg-blue-600 transition-all shadow-3xl active:scale-90 group-hover:rotate-6">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-20 sm:py-32 xl:py-48 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            <div class="grid lg:grid-cols-2 gap-16 sm:gap-24 items-center">
                <div class="space-y-10 sm:space-y-16 text-center lg:text-left">
                    <h2 class="text-4xl sm:text-7xl xl:text-8xl font-black text-slate-900 tracking-tighter leading-[0.9] sm:leading-[0.85]">Why Choose <br><span class="text-blue-600">Ananya.</span></h2>
                    <p class="text-lg sm:text-2xl text-slate-500 font-medium leading-relaxed max-w-xl mx-auto lg:mx-0">We give you the best service, original products, and great prices right here in Khusrupur.</p>
                    <div class="grid sm:grid-cols-2 gap-8 sm:gap-12 text-left">
                        <div class="space-y-4 sm:space-y-6 group">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-blue-50 text-blue-600 rounded-2xl sm:rounded-[1.5rem] flex items-center justify-center font-black text-xl sm:text-2xl group-hover:bg-blue-600 group-hover:text-white transition-all">01</div>
                            <h4 class="font-black text-slate-900 uppercase text-[10px] sm:text-[12px] tracking-[0.3em] sm:tracking-[0.4em]">Official Warranty</h4>
                            <p class="text-sm sm:text-base text-slate-500 leading-relaxed font-medium">All our phones are 100% original, sealed, and come with full company warranty.</p>
                        </div>
                        <div class="space-y-4 sm:space-y-6 group">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-indigo-50 text-indigo-600 rounded-2xl sm:rounded-[1.5rem] flex items-center justify-center font-black text-xl sm:text-2xl group-hover:bg-indigo-600 group-hover:text-white transition-all">02</div>
                            <h4 class="font-black text-slate-900 uppercase text-[10px] sm:text-[12px] tracking-[0.3em] sm:tracking-[0.4em]">Free Setup Help</h4>
                            <p class="text-sm sm:text-base text-slate-500 leading-relaxed font-medium">We help you copy your old data to your new phone and set it up for free.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-950 rounded-[3rem] sm:rounded-[4.5rem] p-10 sm:p-20 text-white relative overflow-hidden group border border-white/5">
                    <div class="absolute -top-20 -right-20 w-80 h-80 bg-blue-600/10 rounded-full blur-[120px] group-hover:bg-blue-600/20 transition-all duration-1000"></div>
                    <svg class="w-12 h-12 sm:w-20 sm:h-20 text-blue-500 mb-8 sm:mb-12 opacity-30" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 13.1216 16 12.017 16H9.01705C7.91248 16 7.01705 16.8954 7.01705 18V21M12.017 10C13.6739 10 15.0171 8.65685 15.0171 7C15.0171 5.34315 13.6739 4 12.017 4C10.3602 4 9.01705 5.34315 9.01705 7C9.01705 8.65685 10.3602 10 12.017 10ZM17.0171 21V18C17.0171 15.2386 14.7785 13 12.0171 13C9.25563 13 7.01705 15.2386 7.01705 18V21M21 12H19M21 8H20M21 16H20"/></svg>
                    <p class="text-xl sm:text-3xl xl:text-4xl font-bold leading-tight relative z-10 italic tracking-tighter">"Ananya Telecom is the best! I bought my new iPhone here very easily. The EMI process was very simple and fast."</p>
                    <div class="mt-12 sm:mt-16 flex items-center gap-4 sm:gap-6 relative z-10">
                        <div class="w-14 h-14 sm:w-20 sm:h-20 bg-gradient-to-tr from-blue-600 to-indigo-500 rounded-2xl sm:rounded-3xl flex items-center justify-center font-black text-xl sm:text-2xl shadow-3xl group-hover:rotate-12 transition-transform">AK</div>
                        <div>
                            <p class="font-black text-lg sm:text-2xl tracking-tighter">Amit Kumar</p>
                            <p class="text-[9px] sm:text-[11px] text-blue-500 uppercase font-black tracking-[0.3em] mt-1">Happy Customer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visit Store & Contact -->
    <section id="contact" class="py-20 sm:py-32 xl:py-48 bg-slate-950 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-40">
            <div class="absolute bottom-0 right-0 w-[600px] md:w-[1000px] h-[600px] md:h-[1000px] bg-blue-900/20 rounded-full blur-[120px] md:blur-[160px]"></div>
            <div class="absolute top-0 left-0 w-[400px] md:w-[800px] h-[400px] md:h-[800px] bg-indigo-900/10 rounded-full blur-[120px] md:blur-[160px]"></div>
        </div>
        <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row gap-16 sm:gap-24">
                <div class="lg:w-1/2 space-y-12 sm:space-y-20">
                    <div>
                        <h2 class="text-4xl sm:text-7xl xl:text-8xl font-black mb-6 sm:mb-10 tracking-tighter leading-[0.9] sm:leading-[0.85]">Visit Ananya <br><span class="text-blue-500">Telecom.</span></h2>
                        <p class="text-lg sm:text-2xl text-slate-400 font-medium leading-relaxed">Come see and test the latest phones at our store on Station Road.</p>
                    </div>
                    <div class="space-y-8 sm:space-y-12">
                        <div class="flex gap-6 sm:gap-10 group cursor-default">
                            <div class="w-14 h-14 sm:w-20 sm:h-20 shrink-0 bg-white/5 rounded-2xl sm:rounded-[2rem] flex items-center justify-center border border-white/10 group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-700 shadow-4xl group-hover:-rotate-12">
                                <svg class="w-6 h-6 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] sm:text-[12px] font-black uppercase tracking-[0.3em] sm:tracking-[0.4em] text-blue-400 mb-2 sm:mb-3">Main Store</p>
                                <p class="text-lg sm:text-2xl xl:text-3xl font-black leading-tight tracking-tighter text-slate-100">Station Rd, Near Police Station,<br>Khusrupur, Bihar 803202</p>
                            </div>
                        </div>
                        <div class="flex gap-6 sm:gap-10 group cursor-default">
                            <div class="w-14 h-14 sm:w-20 sm:h-20 shrink-0 bg-white/5 rounded-2xl sm:rounded-[2rem] flex items-center justify-center border border-white/10 group-hover:bg-emerald-600 group-hover:border-emerald-600 transition-all duration-700 shadow-4xl group-hover:rotate-12">
                                <svg class="w-6 h-6 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] sm:text-[12px] font-black uppercase tracking-[0.3em] sm:tracking-[0.4em] text-emerald-400 mb-2 sm:mb-3">Call Us Now</p>
                                <p class="text-2xl sm:text-5xl font-black tracking-tighter text-slate-100">+91 77799 99458</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-[2.5rem] sm:rounded-[4.5rem] p-8 sm:p-20 text-slate-900 relative shadow-4xl border border-slate-100">
                        <div class="flex items-center gap-3 sm:gap-4 mb-8 sm:mb-12">
                            <div class="w-3 h-3 bg-blue-600 rounded-full animate-pulse"></div>
                            <h3 class="text-2xl sm:text-4xl font-black tracking-tighter uppercase">Request a Call</h3>
                        </div>
                        <form class="space-y-6 sm:space-y-8">
                            <div class="space-y-2 sm:space-y-3">
                                <label class="text-[9px] sm:text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">Full Name</label>
                                <input type="text" placeholder="e.g. Rahul Sharma" class="w-full bg-slate-50 border-2 border-slate-100 px-6 sm:px-10 py-4 sm:py-6 rounded-2xl sm:rounded-3xl focus:ring-8 focus:ring-blue-50 focus:border-blue-600 outline-none transition-all font-bold text-base sm:text-lg shadow-inner">
                            </div>
                            <div class="space-y-2 sm:space-y-3">
                                <label class="text-[9px] sm:text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">WhatsApp Number</label>
                                <input type="tel" placeholder="+91 00000 00000" class="w-full bg-slate-50 border-2 border-slate-100 px-6 sm:px-10 py-4 sm:py-6 rounded-2xl sm:rounded-3xl focus:ring-8 focus:ring-blue-50 focus:border-blue-600 outline-none transition-all font-bold text-base sm:text-lg shadow-inner">
                            </div>
                            <div class="space-y-2 sm:space-y-3">
                                <label class="text-[9px] sm:text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">What do you need?</label>
                                <textarea rows="3" placeholder="Which phone do you want to buy?" class="w-full bg-slate-50 border-2 border-slate-100 px-6 sm:px-10 py-4 sm:py-6 rounded-2xl sm:rounded-3xl focus:ring-8 focus:ring-blue-50 focus:border-blue-600 outline-none transition-all font-bold text-base sm:text-lg resize-none shadow-inner"></textarea>
                            </div>
                            <button class="w-full bg-slate-950 text-white py-5 sm:py-8 rounded-[1.5rem] sm:rounded-[2rem] font-black text-[10px] sm:text-xs uppercase tracking-[0.3em] sm:tracking-[0.4em] shadow-4xl hover:bg-blue-600 transition-all hover:-translate-y-2 active:scale-[0.98] btn-shine">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-white pt-24 sm:pt-36 pb-12 sm:pb-20 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 text-center md:text-left">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 md:gap-20 lg:gap-24 pb-20 sm:pb-28 border-b border-white/5">
                <div class="space-y-8 sm:space-y-10">
                    <h1 class="font-black text-3xl sm:text-4xl tracking-tighter leading-none uppercase">ANANYA<span class="text-blue-500 italic">.</span></h1>
                    <p class="text-slate-500 text-base sm:text-lg leading-relaxed font-medium">The best mobile shop in Bihar. Serving happy customers since 2012.</p>
                    <div class="flex justify-center md:justify-start gap-4">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white/5 rounded-2xl flex items-center justify-center font-black text-xs hover:bg-blue-600 transition-all cursor-pointer border border-white/5 hover:-translate-y-2">FB</div>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white/5 rounded-2xl flex items-center justify-center font-black text-xs hover:bg-pink-600 transition-all cursor-pointer border border-white/5 hover:-translate-y-2">IG</div>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white/5 rounded-2xl flex items-center justify-center font-black text-xs hover:bg-emerald-600 transition-all cursor-pointer border border-white/5 hover:-translate-y-2">WA</div>
                    </div>
                </div>
                <div class="space-y-8 sm:space-y-12">
                    <h4 class="font-black uppercase tracking-[0.5em] text-[10px] sm:text-[11px] text-slate-600 border-l-4 border-blue-600 pl-4">Quick Links</h4>
                    <ul class="space-y-4 sm:space-y-6 font-black text-[11px] sm:text-[12px] uppercase tracking-[0.2em] text-slate-400">
                        <li><a href="#home" class="hover:text-blue-500 transition-colors">Home</a></li>
                        <li><a href="#shop" class="hover:text-blue-500 transition-colors">Mobile Phones</a></li>
                        <li><a href="#contact" class="hover:text-blue-500 transition-colors">Our Store</a></li>
                        <li><a href="#" class="hover:text-blue-500 transition-colors">Staff Login</a></li>
                    </ul>
                </div>
                <div class="space-y-8 sm:space-y-12">
                    <h4 class="font-black uppercase tracking-[0.5em] text-[10px] sm:text-[11px] text-slate-600 border-l-4 border-slate-800 pl-4">Our Policies</h4>
                    <ul class="space-y-4 sm:space-y-6 font-black text-[11px] sm:text-[12px] uppercase tracking-[0.2em] text-slate-400">
                        <li>EMI Rules</li>
                        <li>Privacy Policy</li>
                        <li>Return Policy</li>
                        <li>Repair Shop</li>
                    </ul>
                </div>
                <div class="space-y-8 sm:space-y-12">
                    <h4 class="font-black uppercase tracking-[0.5em] text-[10px] sm:text-[11px] text-slate-600 border-l-4 border-slate-800 pl-4">Get Updates</h4>
                    <p class="text-slate-500 text-xs font-bold leading-relaxed">Sign up to know about new phones and special offers.</p>
                    <div class="relative group max-w-sm mx-auto md:mx-0">
                        <input type="email" placeholder="Your Email" class="w-full bg-white/5 border border-white/10 px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:border-blue-600 transition-all">
                        <button class="absolute right-2 top-2 bg-blue-600 text-white p-2.5 rounded-xl hover:scale-105 transition-transform active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="pt-16 flex flex-col md:flex-row justify-between items-center gap-6 md:gap-8 opacity-60">
                <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.4em] sm:tracking-[0.6em] text-slate-500">© 2026 Ananya Telecom.</p>
                <div class="flex items-center gap-4 sm:gap-6">
                    <div class="w-8 h-5 sm:w-10 sm:h-6 bg-white/5 rounded border border-white/10"></div>
                    <div class="w-8 h-5 sm:w-10 sm:h-6 bg-white/5 rounded border border-white/10"></div>
                    <div class="w-8 h-5 sm:w-10 sm:h-6 bg-white/5 rounded border border-white/10"></div>
                </div>
                <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] sm:tracking-[0.3em] text-slate-500 italic">Khusrupur's Best Mobile Shop</p>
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
            setTimeout(() => searchInput.focus(), 500);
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
            if (window.scrollY > 40) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }, { passive: true });

        // Intersection Observer for Animations
        const observerOptions = { 
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('translate-y-12', 'opacity-0');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('transition-all', 'duration-1000', 'ease-out', 'translate-y-12', 'opacity-0');
            observer.observe(section);
        });
    </script>
</body>
</html>