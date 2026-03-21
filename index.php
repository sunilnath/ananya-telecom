<?php
// index.php
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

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

<?php include 'includes/footer.php'; ?>