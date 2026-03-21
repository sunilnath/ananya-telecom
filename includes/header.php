<?php
// includes/header.php

// Config aur Database files include karte hain
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

// Database se settings load karte hain
$settings = getSiteSettings($pdo);

// Fallback values agar database se data na aaye
$site_title = isset($settings['site_title']) ? $settings['site_title'] : 'Ananya Telecom';
$meta_desc = isset($settings['meta_description']) ? $settings['meta_description'] : 'Best Mobile Store';
$theme_color = isset($settings['theme_color']) ? $settings['theme_color'] : '#2563eb';
$contact_phone = isset($settings['contact_phone']) ? $settings['contact_phone'] : '+91 77799 99458';
$address = isset($settings['address']) ? $settings['address'] : 'Station Rd, Khusrupur, Bihar';

// Format phone number for WhatsApp link (remove spaces and plus sign)
$wa_number = preg_replace('/[^0-9]/', '', $contact_phone);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- Dynamic Title aur Meta Tags -->
    <title><?= htmlspecialchars($site_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_desc) ?>">
    <meta name="theme-color" content="<?= htmlspecialchars($theme_color) ?>">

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
            border: 2px solid <?= htmlspecialchars($theme_color) ?>; /* Dynamic Color */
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
            border: 2px solid <?= htmlspecialchars($theme_color) ?>; /* Dynamic Color */
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
            transition: transform 0.1s;
        }
        .custom-range::-moz-range-thumb:active {
            transform: scale(1.15);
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

    <!-- WhatsApp Floating Button (Dynamic) -->
    <a href="https://wa.me/<?= htmlspecialchars($wa_number) ?>" target="_blank" class="fixed bottom-6 right-6 sm:bottom-8 sm:right-8 z-[150] bg-emerald-500 text-white p-3.5 sm:p-4 rounded-full shadow-2xl shadow-emerald-500/40 hover:scale-110 active:scale-95 transition-all group">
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

    <!-- Top Info Bar (Dynamic) -->
    <div class="hidden sm:flex bg-slate-900 text-white text-[10px] md:text-[11px] py-2.5 px-6 md:px-10 justify-between items-center relative z-[60] font-bold tracking-widest uppercase border-b border-white/5">
        <div class="flex items-center gap-4 md:gap-8">
            <span class="flex items-center gap-2 text-blue-400">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 005.453 5.454l.774-1.549a1 1 0 011.06-.539l4.436.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                <?= htmlspecialchars($contact_phone) ?>
            </span>
            <span class="hidden md:flex items-center gap-2 opacity-70">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                <?= htmlspecialchars($address) ?>
            </span>
        </div>
        <div class="flex items-center gap-4 md:gap-6">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span>Open Today</span>
            </div>
            <span class="opacity-20 hidden lg:inline">|</span>
            <a href="<?= SITE_LINK ?>/contact" class="hover:text-blue-400 transition-colors hidden lg:inline">Help Center</a>
        </div>
    </div>