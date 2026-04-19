<?php // File Path: includes/nav.php ?>
<?php
$current_page = basename($_SERVER['PHP_SELF'], ".php");
// Mock data for admin - in production, fetch from $_SESSION
$admin_name = "Ananya Telecom";
$admin_initials = "AT";
$admin_image = ""; 
?>
<aside id="sidebar" class="fixed top-0 left-0 h-full w-72 glass-sidebar text-slate-400 z-50 -translate-x-full lg:translate-x-0">
    <div class="p-8 h-full flex flex-col">
        <!-- Logo Branding -->
        <div class="flex items-center gap-3 mb-8">
            <!-- <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2-2v14a2 2 0 002 2z"></path>
                </svg>
            </div> -->
            <div>
                <h1 class="font-black text-xl tracking-tighter leading-none text-white uppercase">ANANYA<span class="text-blue-500">.</span></h1>
                <p class="text-[9px] font-black tracking-[0.4em] text-slate-500 uppercase mt-0.5">Admin Portal</p>
            </div>
        </div>

        <!-- Admin Quick Profile -->
        <div class="mb-8 px-4 py-4 bg-white/5 rounded-2xl border border-white/5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-black text-xs ring-4 ring-blue-500/10">
                <?php echo $admin_initials; ?>
            </div>
            <div>
                <p class="text-xs font-black text-white leading-none"><?php echo $admin_name; ?></p>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Super Admin</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <!-- Added pb-28 to ensure links don't hide under the absolute footer -->
        <nav class="space-y-1 h-[calc(100vh-240px)] overflow-y-auto pr-2 pb-28 custom-scrollbar">
            <!-- Section: Main -->
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-600 mb-4 ml-4">Main Menu</p>
            
            <a href="dashboard" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'dashboard') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <a href="orders" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'orders') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Orders
            </a>

            <!-- Section: Inventory -->
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-600 mt-8 mb-4 ml-4">Inventory</p>
            
            <a href="products" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'products') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>

            <a href="categories" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'categories') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                Categories
            </a>

            <a href="brands" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'brands') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                Brands
            </a>

            <!-- Section: CRM -->
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-600 mt-8 mb-4 ml-4">Interactions</p>
            
            <a href="callbacks" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'callbacks') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                Callbacks
            </a>

            <a href="users" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'users') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Customers
            </a>

            <!-- Section: Media -->
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-600 mt-8 mb-4 ml-4">Media</p>
            <a href="gallery" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'gallery') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Gallery
            </a>

            <!-- Section: CMS -->
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-600 mt-8 mb-4 ml-4">Page Content</p>
            
            <a href="home-settings" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'home-settings') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Home Page
            </a>

            <a href="about-settings" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'about-settings') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                About Us
            </a>

            <a href="privacy-settings" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'privacy-settings') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Privacy Policy
            </a>

            <!-- Section: System -->
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-600 mt-8 mb-4 ml-4">Settings</p>

            <a href="site-settings" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'site-settings') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Configuration
            </a>
            <a href="nav-settings" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'nav-settings') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Nav Settings
            </a>
            <a href="upi-settingss" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'upi-settings') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Upi Settings
            </a>
            <a href="profile" class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-bold transition-all <?php echo ($current_page == 'profile') ? 'nav-item-active' : 'hover:text-white hover:bg-white/5'; ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Profile
            </a>
        </nav>
    </div>

    <!-- Sticky Logout Footer -->
    <div class="absolute bottom-0 left-0 w-full p-6 border-t border-white/5 bg-slate-900/50 backdrop-blur-sm">
        <a href="logout" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold text-red-400 hover:bg-red-500/10 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            Log Out
        </a>
    </div>
</aside>

<style>
    /* Premium scrollbar for the menu list */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>