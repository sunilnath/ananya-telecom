<?php
// pages/about.php
include '../includes/header.php';
include '../includes/nav.php';
?>

    <!-- About Hero Section -->
    <section class="pt-32 pb-16 sm:pt-40 sm:pb-24 lg:pt-48 lg:pb-32 bg-slate-950 text-white relative overflow-hidden">
        <!-- Abstract Background Gradients -->
        <div class="absolute inset-0 opacity-40 pointer-events-none">
            <div class="absolute top-0 right-0 w-[300px] sm:w-[500px] md:w-[700px] h-[300px] sm:h-[500px] md:h-[700px] bg-blue-600/20 rounded-full blur-[80px] md:blur-[120px]"></div>
            <div class="absolute -bottom-20 -left-20 w-[300px] sm:w-[400px] md:w-[600px] h-[300px] sm:h-[400px] md:h-[600px] bg-indigo-600/20 rounded-full blur-[80px] md:blur-[120px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10 w-full text-center">
            <!-- Breadcrumbs -->
            <nav class="flex justify-center mb-6 sm:mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[9px] sm:text-[11px] font-black uppercase tracking-[0.3em]">
                    <li class="inline-flex items-center">
                        <a href="<?= SITE_LINK ?>/" class="text-slate-400 hover:text-white transition-colors">Home</a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-slate-600 mx-1 sm:mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-blue-500">About Us</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="text-4xl sm:text-6xl md:text-7xl xl:text-8xl font-black mb-6 tracking-tighter leading-[0.9]">
                Building Khusrupur's <br class="hidden sm:block"><span class="text-blue-500">Tech Hub.</span>
            </h1>
            <p class="text-base sm:text-xl text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                Since 2012, Ananya Telecom has been more than just a mobile store. We are a destination for technology enthusiasts and everyday users alike.
            </p>
        </div>
    </section>

    <!-- Stats Banner -->
    <section class="bg-blue-600 text-white py-12 sm:py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIi8+PC9zdmc+')] opacity-50"></div>
        <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 sm:gap-12 divide-x-0 md:divide-x md:divide-white/20 text-center">
                <div class="space-y-2">
                    <p class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tighter">12<span class="text-blue-300">+</span></p>
                    <p class="text-[10px] sm:text-xs font-black uppercase tracking-widest opacity-80">Years Legacy</p>
                </div>
                <div class="space-y-2">
                    <p class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tighter">50<span class="text-blue-300">k</span></p>
                    <p class="text-[10px] sm:text-xs font-black uppercase tracking-widest opacity-80">Happy Clients</p>
                </div>
                <div class="space-y-2">
                    <p class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tighter">10<span class="text-blue-300">+</span></p>
                    <p class="text-[10px] sm:text-xs font-black uppercase tracking-widest opacity-80">Global Brands</p>
                </div>
                <div class="space-y-2">
                    <p class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tighter">100<span class="text-blue-300">%</span></p>
                    <p class="text-[10px] sm:text-xs font-black uppercase tracking-widest opacity-80">Original Stock</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section (Mobile First Layout) -->
    <section class="py-16 sm:py-24 lg:py-32 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-24">
                
                <!-- Story Image -->
                <div class="w-full lg:w-1/2 relative group">
                    <div class="absolute -inset-4 sm:-inset-6 bg-slate-100 rounded-[2.5rem] sm:rounded-[3.5rem] transform -rotate-3 group-hover:rotate-0 transition-transform duration-500 ease-in-out -z-10"></div>
                    <div class="aspect-square sm:aspect-[4/3] rounded-[2rem] sm:rounded-[3rem] overflow-hidden relative shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&q=80&w=1000" alt="Ananya Telecom Store Interior" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 sm:bottom-10 sm:left-10 text-white">
                            <p class="text-[10px] sm:text-xs font-black uppercase tracking-[0.3em] mb-1 sm:mb-2 text-blue-400">Est. 2012</p>
                            <p class="text-2xl sm:text-3xl font-black leading-tight tracking-tighter">The Premium <br>Showroom</p>
                        </div>
                    </div>
                </div>

                <!-- Story Content -->
                <div class="w-full lg:w-1/2 space-y-6 sm:space-y-8 text-center lg:text-left">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-black uppercase tracking-[0.4em] text-blue-600 mb-3 sm:mb-4">The Origin</p>
                        <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tighter leading-[1.1] sm:leading-none">
                            A Vision for <br><span class="text-slate-400">Better Tech.</span>
                        </h2>
                    </div>
                    <div class="space-y-4 sm:space-y-6 text-slate-500 font-medium text-base sm:text-lg leading-relaxed">
                        <p>
                            Before Ananya Telecom, buying a premium smartphone meant traveling to the big city. We changed that. We brought the latest flagships, the authentic accessories, and the brand-level showroom experience right to the heart of Khusrupur.
                        </p>
                        <p>
                            Our philosophy is simple: Treat every customer like family, offer only 100% genuine products, and provide after-sales support that big online retailers simply cannot match.
                        </p>
                    </div>
                    <div class="pt-4 sm:pt-6">
                        <a href="<?= SITE_LINK ?>/contact" class="inline-flex items-center justify-center gap-3 sm:gap-4 bg-slate-950 text-white px-8 py-4 sm:px-10 sm:py-5 rounded-2xl sm:rounded-[1.5rem] font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] hover:bg-blue-600 transition-all active:scale-95 shadow-2xl btn-shine">
                            Visit Our Store
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="py-16 sm:py-24 lg:py-32 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-24">
                <h2 class="text-4xl sm:text-6xl lg:text-7xl font-black text-slate-900 tracking-tighter leading-[0.9]">
                    Our Core <br><span class="text-blue-600">Principles.</span>
                </h2>
                <p class="mt-6 text-base sm:text-xl text-slate-500 font-medium leading-relaxed">What makes Ananya Telecom the most trusted name in mobile retail across the region.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-10">
                
                <!-- Value Card 1 -->
                <div class="bg-white p-8 sm:p-10 lg:p-12 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 group hover:-translate-y-2 transition-all duration-500 text-center sm:text-left relative overflow-hidden">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-blue-50 text-blue-600 rounded-2xl sm:rounded-[1.5rem] flex items-center justify-center mb-8 mx-auto sm:mx-0 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-500">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 mb-4 tracking-tight">100% Genuine</h3>
                    <p class="text-sm sm:text-base text-slate-500 font-medium leading-relaxed">
                        We only source directly from authorized distributors. Every box is sealed, and every IMEI is official. No compromises on quality.
                    </p>
                    <!-- Decorative background element -->
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-blue-50 rounded-full blur-2xl group-hover:bg-blue-100 transition-colors pointer-events-none"></div>
                </div>

                <!-- Value Card 2 -->
                <div class="bg-white p-8 sm:p-10 lg:p-12 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 group hover:-translate-y-2 transition-all duration-500 text-center sm:text-left relative overflow-hidden">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-emerald-50 text-emerald-600 rounded-2xl sm:rounded-[1.5rem] flex items-center justify-center mb-8 mx-auto sm:mx-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-500">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 mb-4 tracking-tight">Expert Guidance</h3>
                    <p class="text-sm sm:text-base text-slate-500 font-medium leading-relaxed">
                        Not sure which phone to buy? Our trained staff understands your needs and suggests the best device that fits your budget.
                    </p>
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full blur-2xl group-hover:bg-emerald-100 transition-colors pointer-events-none"></div>
                </div>

                <!-- Value Card 3 -->
                <div class="bg-white p-8 sm:p-10 lg:p-12 rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 group hover:-translate-y-2 transition-all duration-500 text-center sm:text-left relative overflow-hidden">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-indigo-50 text-indigo-600 rounded-2xl sm:rounded-[1.5rem] flex items-center justify-center mb-8 mx-auto sm:mx-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-500">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 mb-4 tracking-tight">Lifetime Support</h3>
                    <p class="text-sm sm:text-base text-slate-500 font-medium leading-relaxed">
                        We don't just sell boxes. From free data migration on day one to software troubleshooting years later, we are always here.
                    </p>
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-indigo-50 rounded-full blur-2xl group-hover:bg-indigo-100 transition-colors pointer-events-none"></div>
                </div>

            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>