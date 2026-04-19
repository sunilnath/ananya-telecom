<?php
// includes/new-nav.php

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

$is_logged_in = isset($_SESSION['user_id']);
?>

<style>
    /* 💎 PREMIUM NAVIGATION UI & COLORS 💎 */
    .glass-nav { 
        background: rgba(255, 255, 255, 0.7) !important; 
        backdrop-filter: blur(25px) saturate(180%) !important; 
        -webkit-backdrop-filter: blur(25px) saturate(180%) !important;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    #main-nav .nav-container {
        position: relative !important;
        height: 70px !important; 
    }

    #main-nav.scrolled .nav-container {
        height: 60px !important;
        background: rgba(255, 255, 255, 0.9) !important;
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.1);
    }

    @media (min-width: 640px) {
        #main-nav .nav-container { height: 85px !important; }
        #main-nav.scrolled .nav-container { height: 70px !important; }
    }

    /* Mega Menu Desktop Fix */
    #main-nav .mega-menu {
        position: absolute !important;
        left: 50% !important;
        top: 100% !important; 
        margin-top: 15px !important;
        transform: translateX(-50%) translateY(15px) !important;
        width: 95vw !important;
        max-width: 1200px !important; 
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        z-index: 999 !important;
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(20px);
        box-shadow: 0 40px 100px -20px rgba(0,0,0,0.15);
        border-radius: 2rem;
        border: 1px solid rgba(0,0,0,0.05);
    }

    /* 🔥 THE BRIDGE: This fills the gap for hover stability */
    #main-nav .mega-menu::before {
        content: "";
        position: absolute;
        top: -30px; /* Bridge height to cover margin-top and gap */
        left: 0;
        right: 0;
        height: 30px;
        background: transparent;
    }

    #main-nav .mega-menu-trigger:hover .mega-menu {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(-50%) translateY(0) !important;
    }

    /* MOBILE MENU STYLES */
    #mobile-menu {
        transition: all 0.6s cubic-bezier(0.32, 0.72, 0, 1);
        transform: translateX(100%); 
        opacity: 0;
        visibility: hidden;
        height: 100dvh !important; 
        width: 100vw !important;
        background: rgba(2, 6, 23, 0.98) !important; 
        backdrop-filter: blur(40px);
        overflow-y: auto !important; 
        display: flex !important;
        flex-direction: column !important;
        padding: 110px 1.5rem 3rem !important; 
        position: fixed !important;
        inset: 0 !important;
        z-index: 1000 !important; 
    }
    
    #mobile-menu.active {
        transform: translateX(0); 
        opacity: 1;
        visibility: visible;
    }

    .menu-line { transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); transform-origin: center; }
    #menu-toggle.btn-active .line-1 { transform: translateY(8px) rotate(45deg); background-color: #ef4444 !important; }
    #menu-toggle.btn-active .line-2 { opacity: 0; transform: scaleX(0); }
    #menu-toggle.btn-active .line-3 { transform: translateY(-8px) rotate(-45deg); background-color: #ef4444 !important; }

    .mobile-accordion-content {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
    }
    .mobile-accordion-content.open {
        max-height: 1200px; 
        opacity: 1;
    }
    .chevron-icon { transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    .chevron-icon.rotate { transform: rotate(180deg); }

    .mobile-anim-item {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    #mobile-menu.active .mobile-anim-item {
        opacity: 1;
        transform: translateY(0);
    }

    body.menu-active { overflow: hidden !important; }

    .page-fade-out {
        animation: pageFadeOut 0.3s forwards !important;
        pointer-events: none;
    }
    @keyframes pageFadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
</style>

<!-- Main Navigation -->
<nav id="main-nav" class="sticky top-0 z-[2000] pt-2 sm:pt-4 px-3 sm:px-6">
    <div class="max-w-[1400px] mx-auto">
        <div class="nav-container glass-nav w-full rounded-2xl sm:rounded-[2.5rem] shadow-[0_15px_40px_-10px_rgba(0,0,0,0.05)] px-4 sm:px-8 flex justify-between items-center relative z-[2001]">
            
            <!-- Logo -->
            <a href="<?= SITE_LINK ?>/" class="flex items-center gap-3 sm:gap-4 group shrink-0">
                <div class="bg-blue-600 p-2 sm:p-2.5 rounded-xl sm:rounded-2xl group-hover:rotate-12 transition-all duration-500 shadow-xl shadow-blue-500/20">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h1 class="font-black text-lg sm:text-2xl tracking-tighter leading-none text-slate-900 uppercase">ANANYA<span class="text-blue-600">.</span></h1>
                    <p class="text-[8px] sm:text-[9px] font-black tracking-[0.4em] text-slate-400 uppercase mt-0.5">Telecom</p>
                </div>
            </a>

            <!-- Desktop Links -->
            <div class="hidden lg:flex h-full items-center gap-8 xl:gap-10 font-black text-[10px] xl:text-[11px] uppercase tracking-[0.25em] text-slate-500">
                <?php foreach($nav_links as $link): 
                    $clean_url = str_replace('.php', '', $link['url']);
                ?>
                    <?php if($link['has_mega_menu'] == 1): ?>
                        <div class="mega-menu-trigger h-full flex items-center">
                            <a href="<?= SITE_LINK ?><?= $clean_url ?>" class="hover:text-blue-600 transition-colors h-full flex items-center cursor-pointer group/navitem">
                                <?= htmlspecialchars($link['title']) ?>
                                <svg class="w-3 h-3 ml-1.5 shrink-0 transition-transform duration-300 group-hover/navitem:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                            </a>
                            
                            <div class="mega-menu p-8 xl:p-10 grid grid-cols-4 gap-8">
                                <div class="col-span-1 space-y-6 border-r border-slate-100 pr-8">
                                    <div>
                                        <h4 class="text-blue-600 text-[9px] tracking-[0.4em] font-black mb-6 uppercase">Categories</h4>
                                        <ul class="space-y-4 text-[13px] text-slate-900 font-bold">
                                            <?php foreach($mega_menu_links as $m_link): 
                                                $clean_m_url = str_replace('.php', '', $m_link['url']);
                                            ?>
                                            <li class="hover:text-blue-600 transition-all flex items-center justify-between group/link">
                                                <a href="<?= SITE_LINK ?><?= $clean_m_url ?>" class="flex-1"><?= htmlspecialchars($m_link['title']) ?></a> 
                                                <?php if(!empty($m_link['badge_text'])): ?>
                                                    <span class="bg-blue-50 text-blue-600 text-[8px] px-2 py-1 rounded-full group-hover/link:bg-blue-600 group-hover/link:text-white transition-colors ml-3 shrink-0"><?= htmlspecialchars($m_link['badge_text']) ?></span>
                                                <?php endif; ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="col-span-3 grid grid-cols-3 gap-6">
                                    <?php foreach($mega_menu_products as $m_prod): 
                                        $clean_p_url = str_replace('.php', '', $m_prod['product_url']);
                                        
                                        $menu_img_src = '';
                                        if (!empty($m_prod['image_url'])) {
                                            if (strpos($m_prod['image_url'], 'http') === 0) {
                                                $menu_img_src = $m_prod['image_url'];
                                            } else {
                                                $menu_img_src = SITE_LINK . '/uploads/mega-menu/' . $m_prod['image_url'];
                                            }
                                        }
                                    ?>
                                    <a href="<?= SITE_LINK ?><?= $clean_p_url ?>" class="group/item block text-center">
                                        <div class="aspect-[4/5] bg-slate-50 rounded-[1.8rem] mb-4 overflow-hidden border border-slate-100 p-2 shadow-inner relative flex items-center justify-center">
                                            <?php if (!empty($menu_img_src)): ?>
                                                <img src="<?= htmlspecialchars($menu_img_src) ?>" 
                                                     class="w-full h-full object-contain rounded-[1.5rem] group-hover/item:scale-110 transition-transform duration-700" 
                                                     alt="Product">
                                            <?php else: ?>
                                                <div class="w-full h-full bg-slate-100 rounded-[1.5rem] flex items-center justify-center">
                                                    <span class="text-slate-400 text-xs font-medium">No Image</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-[10px] font-black uppercase tracking-widest mb-1 truncate text-slate-900"><?= htmlspecialchars($m_prod['title']) ?></p>
                                        <p class="text-[13px] font-black text-blue-600"><?= htmlspecialchars($m_prod['subtitle']) ?></p>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= SITE_LINK ?><?= $clean_url ?>" class="hover:text-blue-600 transition-colors relative group py-4 flex items-center h-full">
                            <?= htmlspecialchars($link['title']) ?>
                            <span class="absolute bottom-4 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-500 group-hover:w-full rounded-full"></span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3 sm:gap-5 shrink-0 relative z-[2100]">
                <button id="search-open-btn" class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center bg-slate-100/80 text-slate-600 hover:text-blue-600 hover:bg-white transition-all rounded-xl sm:rounded-2xl shadow-sm group">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
                
                <a href="<?= SITE_LINK ?>/<?= $is_logged_in ? 'dashboard' : 'auth' ?>" class="hidden md:flex bg-slate-900 text-white px-6 xl:px-8 py-3.5 rounded-xl xl:rounded-2xl font-black text-[10px] xl:text-[11px] uppercase tracking-widest hover:bg-blue-600 transition-all items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span><?= $is_logged_in ? 'Dashboard' : 'Sign In' ?></span>
                </a>

                <button id="menu-toggle" class="lg:hidden w-11 h-11 sm:w-12 sm:h-12 flex flex-col items-center justify-center gap-1.5 focus:outline-none bg-slate-900 text-white rounded-xl sm:rounded-2xl transition-all shadow-xl">
                    <span class="menu-line line-1 w-6 sm:w-7 h-[2px] bg-white rounded-full"></span>
                    <span class="menu-line line-2 w-6 sm:w-7 h-[2px] bg-white rounded-full"></span>
                    <span class="menu-line line-3 w-6 sm:w-7 h-[2px] bg-white rounded-full"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE DRAWER MENU -->
    <div id="mobile-menu" class="fixed inset-0 lg:hidden bg-slate-950/98 backdrop-blur-xl z-[999] flex flex-col p-6 overflow-y-auto transform transition-transform duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]">
        <div class="flex flex-col gap-4 shrink-0">
            <?php foreach($nav_links as $index => $link): 
                $clean_url = str_replace('.php', '', $link['url']);
            ?>
                <div class="mobile-anim-item" style="transition-delay: <?= ($index + 1) * 60 ?>ms;">
                    <?php if($link['has_mega_menu'] == 1): ?>
                        <div class="bg-white/5 rounded-3xl overflow-hidden border border-white/10 shadow-lg transition-all">
                            <button id="mobile-trending-trigger" class="flex items-center justify-between w-full p-6 text-left active:bg-white/10 group transition-all">
                                <span class="text-sm font-black uppercase tracking-widest text-slate-100 flex-1"><?= htmlspecialchars($link['title']) ?></span>
                                <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center transition-all">
                                    <svg class="chevron-icon w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </button>
                            
                            <div id="mobile-trending-content" class="mobile-accordion-content bg-black/40">
                                <div class="p-6 space-y-4">
                                    <?php foreach($mega_menu_links as $m_link): 
                                        $clean_m_url = str_replace('.php', '', $m_link['url']);
                                    ?>
                                        <a href="<?= SITE_LINK ?><?= $clean_m_url ?>" class="mobile-link flex items-center gap-4 text-[13px] font-bold text-slate-400 py-3 px-2 rounded-xl active:text-blue-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)]"></span>
                                            <span class="flex-1"><?= htmlspecialchars($m_link['title']) ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                    <div class="pt-2 border-t border-white/5 mt-2">
                                        <a href="<?= SITE_LINK ?>/shop" class="flex items-center justify-center gap-2 w-full py-4 bg-blue-600 text-white rounded-2xl text-[11px] font-black uppercase tracking-widest active:scale-95 transition-all">
                                            View More Products
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= SITE_LINK ?><?= $clean_url ?>" class="mobile-link flex items-center justify-between p-6 bg-white/5 rounded-3xl border border-white/10 shadow-lg active:bg-blue-600 transition-all group">
                            <span class="text-sm font-black uppercase tracking-widest text-slate-100 flex-1"><?= htmlspecialchars($link['title']) ?></span>
                            <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center">
                                <svg class="w-4 h-4 text-slate-400 group-active:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-auto pt-12 pb-6 space-y-4 mobile-anim-item" style="transition-delay: 500ms;">
            <div class="bg-gradient-to-br from-blue-600/20 to-transparent border border-blue-500/20 rounded-3xl p-6 flex items-center gap-5">
                <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center text-white shrink-0 rotate-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-1 leading-none">Support</p>
                    <p class="text-lg font-black text-white">+91 77799 99458</p>
                </div>
            </div>
            <a href="<?= SITE_LINK ?><?= $is_logged_in ? 'dashboard' : 'auth' ?>" class="flex items-center justify-center gap-3 w-full bg-white text-slate-950 h-16 rounded-3xl font-black text-[11px] uppercase tracking-[0.2em] shadow-2xl active:scale-[0.97] transition-all">
                <span><?= $is_logged_in ? 'Manage Dashboard' : 'Login / Register' ?></span>
            </a>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Sticky Nav class addition logic (Footer usually handles this, but adding local backup for safety)
        const nav = document.getElementById('main-nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }, { passive: true });

        // Basic mobile toggle logic that respects the footer's state handling
        const toggleBtn = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (toggleBtn && mobileMenu) {
            // Note: The footer.php logic handles toggleMenu(), so we only add 
            // scroll lock logic here if needed for independent operation.
        }

        // Page Transition Logic
        const pageLinks = document.querySelectorAll('a[href]');
        pageLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                const target = this.getAttribute('target');
                
                if (!href || target === '_blank' || href.startsWith('#') || 
                    href.startsWith('tel:') || href.startsWith('mailto:') ||
                    (this.hostname !== window.location.hostname && this.hostname !== '')) return;

                e.preventDefault();
                document.body.classList.add('page-fade-out');
                setTimeout(() => { window.location.href = href; }, 250);
            });
        });
    });
</script>