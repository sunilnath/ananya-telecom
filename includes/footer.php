    <?php
    // includes/footer.php

    // --- Newsletter Logic ---
    $newsletter_msg = '';
    $newsletter_type = ''; // success, info, or error

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_email'])) {
        $email = filter_var($_POST['newsletter_email'], FILTER_SANITIZE_EMAIL);
        
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO newsletter_subscriptions (email) VALUES (?)");
                $stmt->execute([$email]);
                $newsletter_msg = "Thank you for joining our community!";
                $newsletter_type = "success";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { // Duplicate entry error code
                    $newsletter_msg = "You are already subscribed!";
                    $newsletter_type = "info";
                } else {
                    $newsletter_msg = "Error: Could not save your subscription.";
                    $newsletter_type = "error";
                }
            }
        } else {
            $newsletter_msg = "Please enter a valid email address.";
            $newsletter_type = "error";
        }
    }

    // Fetch Footer Groups and their Links
    try {
        $stmtGroups = $pdo->query("SELECT * FROM footer_groups ORDER BY sort_order ASC");
        $footer_groups = $stmtGroups->fetchAll();
        
        foreach($footer_groups as &$group) {
            $stmtLinks = $pdo->prepare("SELECT * FROM footer_links WHERE group_id = ? ORDER BY sort_order ASC");
            $stmtLinks->execute([$group['id']]);
            $group['links'] = $stmtLinks->fetchAll();
        }
    } catch (PDOException $e) {
        $footer_groups = [];
    }

    // Fetch Social Media Links
    try {
        $stmtSocial = $pdo->query("SELECT * FROM social_links ORDER BY sort_order ASC");
        $social_links = $stmtSocial->fetchAll();
    } catch (PDOException $e) {
        $social_links = [];
    }

    // Fetch settings from $settings (already fetched in header.php)
    $footer_desc = $settings['footer_desc'] ?? 'The best mobile shop in Bihar.';
    $copyright = $settings['footer_copyright'] ?? '© 2026 Ananya Telecom.';
    $footer_slogan = $settings['footer_slogan'] ?? "Khusrupur's Best Mobile Shop";
    ?>
        <!-- Footer -->
        <footer class="bg-slate-950 text-white pt-24 sm:pt-36 pb-12 sm:pb-20 border-t border-white/5">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 text-center md:text-left">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 md:gap-20 lg:gap-24 pb-20 sm:pb-28 border-b border-white/5">
                    
                    <!-- About Section -->
                    <div class="space-y-8 sm:space-y-10">
                        <h1 class="font-black text-3xl sm:text-4xl tracking-tighter leading-none uppercase">ANANYA<span class="text-blue-500 italic">.</span></h1>
                        <p class="text-slate-500 text-base sm:text-lg leading-relaxed font-medium"><?= htmlspecialchars($footer_desc) ?></p>
                        
                        <!-- Dynamic Social Icons -->
                        <div class="flex justify-center md:justify-start gap-4">
                            <?php foreach($social_links as $social): ?>
                            <a href="<?= htmlspecialchars($social['url']) ?>" 
                            target="_blank"
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-white/5 text-slate-300 rounded-2xl flex items-center justify-center transition-all cursor-pointer border border-white/5 hover:-translate-y-2 group shadow-lg hover:text-white"
                            style="--hover-bg: <?= $social['hover_bg_color'] ?>;"
                            onmouseover="this.style.backgroundColor='<?= $social['hover_bg_color'] ?>'"
                            onmouseout="this.style.backgroundColor='rgba(255,255,255,0.05)'"
                            aria-label="<?= htmlspecialchars($social['platform']) ?>">
                                <?= $social['icon_svg'] ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Dynamic Menu Groups -->
                    <?php foreach($footer_groups as $group): ?>
                    <div class="space-y-8 sm:space-y-12">
                        <h4 class="font-black uppercase tracking-[0.5em] text-[10px] sm:text-[11px] text-slate-600 border-l-4 border-blue-600 pl-4">
                            <?= htmlspecialchars($group['group_name']) ?>
                        </h4>
                        <ul class="space-y-4 sm:space-y-6 font-black text-[11px] sm:text-[12px] uppercase tracking-[0.2em] text-slate-400">
                            <?php foreach($group['links'] as $link): ?>
                            <li><a href="<?= SITE_LINK ?><?= htmlspecialchars($link['url']) ?>" class="hover:text-blue-500 transition-colors"><?= htmlspecialchars($link['title']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>

                    <!-- Newsletter Section (Working) -->
                    <div id="newsletter-section" class="space-y-8 sm:space-y-12">
                        <h4 class="font-black uppercase tracking-[0.5em] text-[10px] sm:text-[11px] text-slate-600 border-l-4 border-blue-600 pl-4">Get Updates</h4>
                        <p class="text-slate-500 text-xs font-bold leading-relaxed">Sign up to know about new phones and special offers.</p>
                        
                        <div class="relative max-w-sm mx-auto md:mx-0">
                            <!-- Message Feedback -->
                            <?php if($newsletter_msg): ?>
                                <div id="newsletter-message" class="mb-4 p-3 rounded-xl text-xs font-bold 
                                    <?= $newsletter_type === 'success' ? 'bg-emerald-500/10 text-emerald-500' : ($newsletter_type === 'info' ? 'bg-blue-500/10 text-blue-500' : 'bg-red-500/10 text-red-500') ?>">
                                    <?= htmlspecialchars($newsletter_msg) ?>
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST" class="relative group">
                                <input type="email" name="newsletter_email" required placeholder="Your Email" class="w-full bg-white/5 border border-white/10 px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:border-blue-600 transition-all placeholder:opacity-50">
                                <button type="submit" class="absolute right-2 top-2 bg-blue-600 text-white p-2.5 rounded-xl hover:scale-105 transition-transform active:scale-95 shadow-lg shadow-blue-600/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="pt-16 flex flex-col md:flex-row justify-between items-center gap-6 md:gap-8 opacity-60">
                    <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.4em] sm:tracking-[0.6em] text-slate-500"><?= htmlspecialchars($copyright) ?></p>
                    
                    <!-- Payment / Security Badges -->
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-6 sm:w-12 sm:h-8 bg-white/5 rounded border border-white/10 flex items-center justify-center" title="Credit & Debit Cards">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <div class="w-10 h-6 sm:w-12 sm:h-8 bg-white/5 rounded border border-white/10 flex items-center justify-center" title="Mobile Payments & UPI">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="w-10 h-6 sm:w-12 sm:h-8 bg-white/5 rounded border border-white/10 flex items-center justify-center" title="100% Secure Transaction">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                    </div>

                    <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] sm:tracking-[0.3em] text-slate-500 italic"><?= htmlspecialchars($footer_slogan) ?></p>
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
                    if(mobileTrendingContent) mobileTrendingContent.classList.remove('open');
                    if(chevronIcon) chevronIcon.classList.remove('rotate');
                }
            }

            // Mobile Trending Accordion Toggle
            if(mobileTrendingTrigger) {
                mobileTrendingTrigger.addEventListener('click', () => {
                    mobileTrendingContent.classList.toggle('open');
                    chevronIcon.classList.toggle('rotate');
                });
            }

            // Search Modal Functions
            function openSearch() {
                if(!searchModal) return;
                searchModal.classList.add('active');
                document.body.style.overflow = 'hidden';
                setTimeout(() => searchInput.focus(), 500);
            }

            function closeSearch() {
                if(!searchModal) return;
                searchModal.classList.remove('active');
                if (!mobileMenu.classList.contains('active')) {
                    document.body.style.overflow = '';
                }
            }

            if(searchOpenBtn) searchOpenBtn.addEventListener('click', openSearch);
            if(searchCloseBtn) searchCloseBtn.addEventListener('click', closeSearch);
            if(searchCloseOverlay) searchCloseOverlay.addEventListener('click', closeSearch);

            // Close on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeSearch();
                    if(mobileMenu.classList.contains('active')) toggleMenu();
                }
            });

            if(menuBtn) menuBtn.addEventListener('click', toggleMenu);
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

            // --- Auto Scroll Logic for Newsletter feedback ---
            <?php if($newsletter_msg): ?>
            window.addEventListener('load', () => {
                const newsletterEl = document.getElementById('newsletter-section');
                if (newsletterEl) {
                    newsletterEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
            <?php endif; ?>
        </script>
        <?php if (isset($page_assets['js']) && is_array($page_assets['js'])): ?>
    <?php foreach ($page_assets['js'] as $js_file): ?>
        <script src="<?= SITE_LINK ?>/assets/js/<?= htmlspecialchars($js_file) ?>?v=<?= time() ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
    </body>
    </html>