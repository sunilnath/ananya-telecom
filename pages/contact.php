<?php
// pages/contact.php
include '../includes/header.php';
include '../includes/nav.php';
?>

    <!-- Visit Store & Contact -->
    <section id="contact" class="pt-32 pb-20 sm:pt-40 sm:pb-32 xl:pt-48 xl:pb-48 bg-slate-950 text-white relative overflow-hidden min-h-screen">
        <div class="absolute inset-0 opacity-40 pointer-events-none">
            <div class="absolute bottom-0 right-0 w-[600px] md:w-[1000px] h-[600px] md:h-[1000px] bg-blue-900/20 rounded-full blur-[120px] md:blur-[160px]"></div>
            <div class="absolute top-0 left-0 w-[400px] md:w-[800px] h-[400px] md:h-[800px] bg-indigo-900/10 rounded-full blur-[120px] md:blur-[160px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10 w-full mt-10">
            <!-- Page Header Section -->
            <div class="mb-16 sm:mb-24 text-center lg:text-left">
                <!-- Breadcrumbs -->
                <nav class="flex justify-center lg:justify-start mb-6 sm:mb-8" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2 text-[9px] sm:text-[11px] font-black uppercase tracking-[0.3em]">
                        <li class="inline-flex items-center">
                            <a href="<?= SITE_LINK ?>/" class="text-slate-500 hover:text-blue-500 transition-colors">Home</a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-slate-600 mx-1 sm:mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                                <span class="text-blue-400">Contact</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <!-- Page Name / Title -->
                <h1 class="text-4xl sm:text-6xl md:text-7xl xl:text-8xl font-black mb-6 sm:mb-8 tracking-tighter leading-[0.9] sm:leading-[0.85]">
                    Contact <br class="hidden lg:block"><span class="text-blue-500">Our Store.</span>
                </h1>
                <p class="text-lg sm:text-2xl text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Come see and test the latest phones at our store on Station Road. We're here to help you find your perfect device.
                </p>
            </div>

            <!-- Two Column Layout for Details & Form -->
            <div class="flex flex-col lg:flex-row gap-16 sm:gap-24">
                
                <!-- Contact Details -->
                <div class="lg:w-1/2 space-y-8 sm:space-y-12">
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

                    <div class="flex gap-6 sm:gap-10 group cursor-default">
                        <div class="w-14 h-14 sm:w-20 sm:h-20 shrink-0 bg-white/5 rounded-2xl sm:rounded-[2rem] flex items-center justify-center border border-white/10 group-hover:bg-pink-600 group-hover:border-pink-600 transition-all duration-700 shadow-4xl group-hover:-rotate-12">
                            <svg class="w-6 h-6 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] sm:text-[12px] font-black uppercase tracking-[0.3em] sm:tracking-[0.4em] text-pink-400 mb-2 sm:mb-3">Store Hours</p>
                            <p class="text-xl sm:text-3xl font-black tracking-tighter text-slate-100">Mon-Sun: 9 AM - 9 PM</p>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-[2.5rem] sm:rounded-[4.5rem] p-8 sm:p-12 xl:p-20 text-slate-900 relative shadow-4xl border border-slate-100">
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

<?php include '../includes/footer.php'; ?>