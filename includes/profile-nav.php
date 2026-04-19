<?php
// includes/profile-nav.php
// Pata lagana ki user abhi kis page par hai (Dashboard ya Orders)
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- 🔥 Sidebar Navigation (Sticky on Mobile & Desktop) 🔥 -->
<div class="lg:col-span-1 sticky top-20 sm:top-24 lg:top-32 z-40 transition-all">
    <!-- Mobile pe glassmorphism aur compact padding -->
    <div class="bg-white/95 backdrop-blur-2xl rounded-[1.2rem] lg:rounded-[2rem] p-3 sm:p-5 lg:p-6 border border-slate-200/60 shadow-lg lg:shadow-sm shadow-slate-200/50">
        
        <!-- Profile Card Header with Upload Overlay -->
        <div class="flex items-center gap-3 lg:gap-4 mb-3 lg:mb-8 pb-3 lg:pb-8 border-b border-slate-100">
            <div class="relative group shrink-0">
                <div class="w-12 h-12 lg:w-16 lg:h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center font-black text-lg lg:text-2xl shadow-lg shadow-blue-600/30 overflow-hidden">
                    <?php if(!empty($user['profile_image']) && file_exists('../uploads/user-profiles/' . $user['profile_image'])): ?>
                        <img src="<?= SITE_LINK ?>/uploads/user-profiles/<?= $user['profile_image'] ?>" class="w-full h-full object-cover" alt="Profile">
                    <?php else: ?>
                        <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <!-- Camera Overlay -->
                <button onclick="openImageModal()" class="absolute inset-0 bg-black/40 text-white flex items-center justify-center rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer border-none outline-none" title="Change Photo">
                    <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </button>
            </div>
            <div class="overflow-hidden">
                <p class="font-black text-slate-900 leading-none mb-1 lg:mb-1.5 truncate text-sm lg:text-lg"><?= htmlspecialchars($user['full_name'] ?? 'User') ?></p>
                <p class="text-[8px] lg:text-[9px] font-black uppercase tracking-widest text-blue-600 bg-blue-50 px-2 lg:px-2.5 py-0.5 lg:py-1 rounded-md inline-block">
                    <?= htmlspecialchars($user['role'] ?? 'Customer') ?>
                </p>
            </div>
        </div>
        
        <nav class="flex flex-row lg:flex-col gap-1.5 lg:gap-2 overflow-x-auto no-scrollbar">
            <a href="<?= SITE_LINK ?>/dashboard" class="flex-1 lg:flex-none flex items-center justify-center lg:justify-start gap-1.5 lg:gap-3 px-3 py-2.5 lg:px-4 lg:py-3.5 rounded-[0.8rem] lg:rounded-xl font-bold text-[11px] lg:text-sm transition-colors border whitespace-nowrap <?= ($current_page == 'dashboard.php') ? 'bg-blue-50 text-blue-700 border-blue-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 border-transparent' ?>">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="hidden sm:inline lg:inline">My Profile</span>
                <span class="sm:hidden">Profile</span>
            </a>
            
            <a href="<?= SITE_LINK ?>/orders" class="flex-1 lg:flex-none flex items-center justify-center lg:justify-start gap-1.5 lg:gap-3 px-3 py-2.5 lg:px-4 lg:py-3.5 rounded-[0.8rem] lg:rounded-xl font-bold text-[11px] lg:text-sm transition-colors border whitespace-nowrap <?= ($current_page == 'orders.php') ? 'bg-blue-50 text-blue-700 border-blue-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 border-transparent' ?>">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span class="hidden sm:inline lg:inline">My Orders</span>
                <span class="sm:hidden">Orders</span>
            </a>

            <a href="<?= SITE_LINK ?>/cart" class="flex-1 lg:flex-none flex items-center justify-center lg:justify-start gap-1.5 lg:gap-3 px-3 py-2.5 lg:px-4 lg:py-3.5 rounded-[0.8rem] lg:rounded-xl font-bold text-[11px] lg:text-sm transition-colors border whitespace-nowrap <?= ($current_page == 'cart.php') ? 'bg-blue-50 text-blue-700 border-blue-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 border-transparent' ?>">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="hidden sm:inline lg:inline">My Cart</span>
                <span class="sm:hidden">Cart</span>
            </a>
            
            <a href="<?= SITE_LINK ?>/dashboard?logout=1" class="flex-1 lg:flex-none flex items-center justify-center lg:justify-start gap-1.5 lg:gap-3 px-3 py-2.5 lg:px-4 lg:py-3.5 text-red-500 hover:bg-red-50 rounded-[0.8rem] lg:rounded-xl font-bold text-[11px] lg:text-sm transition-colors lg:mt-6 border border-transparent hover:border-red-100 whitespace-nowrap ml-auto lg:ml-0">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="hidden sm:inline lg:inline">Sign Out</span>
                <span class="sm:hidden">Logout</span>
            </a>
        </nav>
    </div>
</div>