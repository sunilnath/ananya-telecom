<?php
// includes/nav.php

// 1. Fetch Main Nav Links
try {
    $stmtNav = $pdo->query("SELECT * FROM nav_links ORDER BY sort_order ASC");
    $nav_links = $stmtNav->fetchAll();
} catch (PDOException $e) {
    $nav_links = [];
}

// 2. Fetch Mega Menu Links
try {
    $stmtMegaLinks = $pdo->query("SELECT * FROM mega_menu_links ORDER BY sort_order ASC");
    $mega_menu_links = $stmtMegaLinks->fetchAll();
} catch (PDOException $e) {
    $mega_menu_links = [];
}

// 3. Fetch Mega Menu Featured Products
try {
    $stmtMegaProds = $pdo->query("SELECT * FROM mega_menu_products ORDER BY sort_order ASC");
    $mega_menu_products = $stmtMegaProds->fetchAll();
} catch (PDOException $e) {
    $mega_menu_products = [];
}
?>

<style>
    /* Bulletproof Mega Menu Centering */
    #main-nav .nav-container {
        position: relative !important;
    }

    #main-nav .mega-menu-trigger {
        position: static !important; /* Force static to allow centering relative to nav-container */
    }

    #main-nav .mega-menu {
        position: absolute !important;
        left: 50% !important;
        top: 100% !important;
        transform: translateX(-50%) translateY(15px) !important;
        width: 95vw !important; /* Safety margin for smaller desktop screens */
        max-width: 1250px !important; 
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 999 !important;
    }

    #main-nav .mega-menu-trigger:hover .mega-menu {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0) !important;
    }

    /* Prevent any overlap issues from sibling links */
    .hidden.lg\:flex {
        position: static !important;
    }
</style>

<!-- Main Navigation -->
<nav id="main-nav" class="sticky top-0 z-[100] sm:py-2 px-3 sm:px-4">
    <div class="max-w-7xl mx-auto">
        <!-- nav-container is the reference anchor -->
        <div class="nav-container glass-nav w-full rounded-2xl sm:rounded-3xl border border-white/40 shadow-2xl px-4 sm:px-6 h-16 sm:h-20 md:h-24 flex justify-between items-center">
            
            <!-- Logo -->
            <a href="<?= SITE_LINK ?>/" class="flex items-center gap-2 sm:gap-4 group shrink-0">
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
                
                <?php foreach($nav_links as $link): ?>
                    
                    <?php if($link['has_mega_menu'] == 1): ?>
                        <!-- Mega Menu Trigger with specific class -->
                        <div class="mega-menu-trigger h-full flex items-center">
                            <a href="<?= SITE_LINK ?><?= htmlspecialchars($link['url']) ?>" class="hover:text-blue-600 transition-colors py-4 flex items-center gap-1.5 cursor-pointer">
                                <?= htmlspecialchars($link['title']) ?>
                                <svg class="w-3 h-3 xl:w-3.5 xl:h-3.5 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                            </a>
                            
                            <!-- Desktop Mega Menu Panel -->
                            <div class="mega-menu bg-white rounded-[2.5rem] xl:rounded-[3rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.15)] border border-slate-100 p-8 xl:p-12 grid grid-cols-4 gap-8 xl:gap-12">
                                <div class="col-span-1 space-y-6 xl:space-y-8 border-r border-slate-50 pr-8 xl:pr-10">
                                    <div>
                                        <h4 class="text-blue-600 text-[9px] xl:text-[10px] tracking-[0.4em] font-black mb-4 xl:mb-6 uppercase text-wrap">Top Phones</h4>
                                        <ul class="space-y-4 xl:space-y-5 text-[13px] xl:text-[14px] text-slate-900 font-bold">
                                            <?php foreach($mega_menu_links as $m_link): ?>
                                            <li class="hover:text-blue-600 transition-all cursor-pointer flex items-center justify-between group/link">
                                                <a href="<?= SITE_LINK ?><?= htmlspecialchars($m_link['url']) ?>" class="flex-1"><?= htmlspecialchars($m_link['title']) ?></a> 
                                                <?php if(!empty($m_link['badge_text'])): ?>
                                                    <span class="bg-blue-50 text-blue-600 text-[9px] px-2 py-1 rounded-full group-hover/link:bg-blue-600 group-hover/link:text-white transition-colors"><?= htmlspecialchars($m_link['badge_text']) ?></span>
                                                <?php endif; ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="bg-slate-50 p-4 xl:p-6 rounded-2xl xl:rounded-3xl border border-slate-100">
                                        <p class="text-[9px] xl:text-[10px] font-black text-slate-400 mb-2 uppercase tracking-widest">Easy EMI</p>
                                        <p class="text-[11px] xl:text-xs font-bold text-slate-700 leading-relaxed">Buy on 0% EMI with Bajaj & HDFC Cards.</p>
                                    </div>
                                </div>
                                
                                <div class="col-span-3 grid grid-cols-3 gap-6 xl:gap-8">
                                    <?php foreach($mega_menu_products as $m_prod): ?>
                                    <a href="<?= SITE_LINK ?><?= htmlspecialchars($m_prod['product_url']) ?>" class="group/item cursor-pointer block">
                                        <div class="aspect-[4/5] bg-slate-50 rounded-2xl xl:rounded-[2rem] mb-4 xl:mb-5 overflow-hidden shadow-inner border border-slate-100 p-2">
                                            <img src="<?= htmlspecialchars($m_prod['image_url']) ?>" alt="Product" class="w-full h-full object-cover rounded-xl xl:rounded-[1.8rem] group-hover/item:scale-110 transition-transform duration-700">
                                        </div>
                                        <p class="text-[10px] xl:text-[11px] font-black uppercase tracking-widest mb-1 truncate text-slate-900"><?= htmlspecialchars($m_prod['title']) ?></p>
                                        <p class="text-[13px] xl:text-[14px] font-black text-blue-600"><?= htmlspecialchars($m_prod['subtitle']) ?></p>
                                    </a>
                                    <?php endforeach; ?>

                                    <a href="<?= SITE_LINK ?>/shop" class="flex flex-col items-center justify-center p-6 xl:p-8 border-4 border-dashed border-slate-50 rounded-2xl xl:rounded-[2.5rem] bg-slate-50/50 hover:border-blue-100 transition-colors">
                                        <div class="w-12 h-12 xl:w-16 xl:h-16 bg-white text-blue-600 rounded-2xl xl:rounded-3xl shadow-xl flex items-center justify-center mb-4 xl:mb-6">
                                            <svg class="w-6 h-6 xl:w-8 xl:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                        </div>
                                        <p class="text-[10px] xl:text-xs font-black text-slate-400 uppercase tracking-[0.3em] text-center leading-relaxed">See All Phones</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= SITE_LINK ?><?= htmlspecialchars($link['url']) ?>" class="hover:text-blue-600 transition-colors relative group py-4">
                            <?= htmlspecialchars($link['title']) ?>
                            <span class="absolute bottom-2 left-0 w-0 h-1 bg-blue-600 transition-all duration-500 group-hover:w-full rounded-full"></span>
                        </a>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 sm:gap-4 md:gap-6 shrink-0">
                <button id="search-open-btn" class="p-2.5 sm:p-3 bg-slate-100/50 text-slate-600 hover:text-blue-600 hover:bg-white transition-all rounded-xl sm:rounded-2xl active:scale-90" aria-label="Open Search">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
                <button class="hidden md:flex bg-slate-900 text-white px-6 xl:px-10 py-3.5 xl:py-4 rounded-xl xl:rounded-2xl font-black text-[10px] xl:text-[11px] uppercase tracking-[0.2em] hover:bg-blue-600 shadow-2xl shadow-slate-900/20 transition-all active:scale-95 btn-shine">
                    My Account
                </button>
                <button id="menu-toggle" class="lg:hidden w-11 h-11 sm:w-14 sm:h-14 flex flex-col items-center justify-center gap-1 sm:gap-1.5 focus:outline-none z-[120] bg-slate-100 rounded-xl sm:rounded-2xl transition-all">
                    <span class="menu-line line-1 w-5 sm:w-7 h-[2.5px] sm:h-[3px] bg-slate-900 rounded-full"></span>
                    <span class="menu-line line-2 w-5 sm:w-7 h-[2.5px] sm:h-[3px] bg-slate-900 rounded-full"></span>
                    <span class="menu-line line-3 w-5 sm:w-7 h-[2.5px] sm:h-[3px] bg-slate-900 rounded-full"></span>
                </button>
            </div>
        </div>
    </div>
</nav>