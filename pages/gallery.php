<?php
// pages/gallery.php
include '../includes/header.php';
include '../includes/nav.php';
?>

    <!-- Gallery Hero Section -->
    <section class="pt-32 pb-16 sm:pt-40 sm:pb-24 bg-slate-950 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-40 pointer-events-none">
            <div class="absolute top-0 right-0 w-[400px] md:w-[600px] h-[400px] md:h-[600px] bg-blue-600/20 rounded-full blur-[100px] md:blur-[140px]"></div>
            <div class="absolute bottom-0 left-0 w-[300px] md:w-[500px] h-[300px] md:h-[500px] bg-emerald-600/10 rounded-full blur-[100px] md:blur-[140px]"></div>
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
                            <span class="text-blue-500">Gallery</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="text-4xl sm:text-6xl md:text-7xl xl:text-8xl font-black mb-6 tracking-tighter leading-[0.9]">
                Our <span class="text-blue-500">Moments.</span>
            </h1>
            <p class="text-base sm:text-xl text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                Explore our state-of-the-art showroom, our happy customers, and the latest premium devices we deliver every day.
            </p>
        </div>
    </section>

    <!-- Gallery Content Section -->
    <section class="py-12 sm:py-20 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Filter Bar -->
            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-4 mb-12 sm:mb-16">
                <button class="filter-btn active px-6 py-3 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all border-2 border-transparent bg-slate-900 text-white shadow-xl" data-filter="all">All</button>
                <button class="filter-btn px-6 py-3 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all border-2 border-slate-200 bg-white text-slate-600 hover:border-blue-600 hover:text-blue-600" data-filter="store">Showroom</button>
                <button class="filter-btn px-6 py-3 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all border-2 border-slate-200 bg-white text-slate-600 hover:border-blue-600 hover:text-blue-600" data-filter="customers">Customers</button>
                <button class="filter-btn px-6 py-3 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all border-2 border-slate-200 bg-white text-slate-600 hover:border-blue-600 hover:text-blue-600" data-filter="phones">Phones</button>
                <button class="filter-btn px-6 py-3 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] transition-all border-2 border-slate-200 bg-white text-slate-600 hover:border-blue-600 hover:text-blue-600" data-filter="events">Events</button>
            </div>

            <!-- Advanced Masonry Grid -->
            <div id="gallery-grid" class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 sm:gap-6 space-y-4 sm:space-y-6">
                
                <!-- Item 1: Store -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="store">
                    <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&q=80&w=800" alt="Inside Ananya Telecom" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Showroom</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Premium Store Experience</h3>
                    </div>
                </div>

                <!-- Item 2: Phones -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="phones">
                    <img src="https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=800" alt="Latest iPhone Display" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Phones</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">iPhone 15 Series Launch</h3>
                    </div>
                </div>

                <!-- Item 3: Customers -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="customers">
                    <img src="https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&q=80&w=800" alt="Happy Customer Unboxing" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-emerald-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Customers</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Happy Unboxing Moments</h3>
                    </div>
                </div>

                <!-- Item 4: Phones -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="phones">
                    <img src="https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800" alt="Samsung Galaxy S24 Ultra" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Phones</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Samsung S24 Ultra Display</h3>
                    </div>
                </div>

                <!-- Item 5: Events -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="events">
                    <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&q=80&w=800" alt="Festive Offer Launch" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-pink-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Events</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Diwali Mega Sale Setup</h3>
                    </div>
                </div>

                <!-- Item 6: Store -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="store">
                    <img src="https://images.unsplash.com/photo-1541560052-5e137f229371?auto=format&fit=crop&q=80&w=800" alt="Accessories Section" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Showroom</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Premium Accessories Wall</h3>
                    </div>
                </div>

                <!-- Item 7: Customers -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="customers">
                    <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&q=80&w=800" alt="Store Service" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-emerald-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Customers</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Data Transfer & Setup</h3>
                    </div>
                </div>

                <!-- Item 8: Phones -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="phones">
                    <img src="https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&q=80&w=800" alt="Nothing Phone LED" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-blue-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Phones</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Exclusive Nothing (2) Demo</h3>
                    </div>
                </div>

                <!-- Item 9: Events -->
                <div class="gallery-item relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] group cursor-pointer break-inside-avoid shadow-sm border border-slate-100 bg-white" data-category="events">
                    <img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&q=80&w=800" alt="Tech Expo" class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <p class="text-pink-400 text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-1">Events</p>
                        <h3 class="text-white text-lg sm:text-xl font-bold leading-tight">Brand Meetup 2025</h3>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Lightbox Modal (Hidden by default) -->
    <div id="lightbox" class="fixed inset-0 z-[300] bg-slate-950/95 backdrop-blur-xl hidden flex-col items-center justify-center opacity-0 transition-opacity duration-300 p-4 sm:p-8">
        
        <!-- Mobile Responsive Close Button (Fixed positioning + High Z-index) -->
        <button id="lightbox-close" class="fixed top-4 right-4 sm:top-8 sm:right-8 z-[310] w-12 h-12 sm:w-14 sm:h-14 bg-white/20 hover:bg-white/30 backdrop-blur-md rounded-full flex items-center justify-center text-white transition-all active:scale-90 shadow-2xl">
            <svg class="w-6 h-6 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <!-- Image Container -->
        <div class="relative w-full max-w-5xl flex flex-col items-center transform scale-95 transition-transform duration-300 mt-12 sm:mt-0 px-2 sm:px-12" id="lightbox-content">
            <img id="lightbox-img" src="" alt="Gallery Image" class="max-h-[65vh] sm:max-h-[75vh] w-auto max-w-full object-contain rounded-xl sm:rounded-2xl shadow-2xl border border-white/10">
            <div class="mt-4 sm:mt-6 text-center px-4 w-full">
                <p id="lightbox-caption" class="text-white text-base sm:text-2xl font-black tracking-tight leading-tight truncate sm:whitespace-normal"></p>
                <p id="lightbox-category" class="text-blue-400 text-[9px] sm:text-xs font-black uppercase tracking-widest mt-1 sm:mt-2"></p>
            </div>
        </div>
    </div>

    <!-- Gallery Logic Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Filter Functionality
            const filterBtns = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remove active styling from all buttons
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-slate-900', 'text-white', 'border-transparent', 'active');
                        b.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
                    });
                    
                    // Add active styling to clicked button
                    btn.classList.add('bg-slate-900', 'text-white', 'border-transparent', 'active');
                    btn.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');

                    const filterValue = btn.getAttribute('data-filter');

                    // Filter images
                    galleryItems.forEach(item => {
                        if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                            item.style.display = 'block';
                            // Slight delay to allow display:block to apply before animating opacity
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 50);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.9)';
                            // Wait for animation to finish before hiding
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });

            // Lightbox Functionality
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxCaption = document.getElementById('lightbox-caption');
            const lightboxCategory = document.getElementById('lightbox-category');
            const closeBtn = document.getElementById('lightbox-close');
            const lightboxContent = document.getElementById('lightbox-content');

            // Open Lightbox
            galleryItems.forEach(item => {
                item.addEventListener('click', () => {
                    const img = item.querySelector('img');
                    const title = item.querySelector('h3').innerText;
                    const cat = item.querySelector('p').innerText;

                    lightboxImg.src = img.src;
                    lightboxCaption.innerText = title;
                    lightboxCategory.innerText = cat;

                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    
                    // Small delay to trigger transition
                    setTimeout(() => {
                        lightbox.classList.add('opacity-100');
                        lightboxContent.classList.remove('scale-95');
                        lightboxContent.classList.add('scale-100');
                    }, 10);
                    
                    document.body.style.overflow = 'hidden'; // Prevent background scrolling
                });
            });

            // Close Lightbox
            const closeLightbox = () => {
                lightbox.classList.remove('opacity-100');
                lightboxContent.classList.remove('scale-100');
                lightboxContent.classList.add('scale-95');
                
                setTimeout(() => {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    document.body.style.overflow = '';
                }, 300);
            };

            closeBtn.addEventListener('click', closeLightbox);
            
            // Close when clicking outside the image container
            lightbox.addEventListener('click', (e) => {
                // If user clicks the background directly (not the image or content)
                if (e.target === lightbox) {
                    closeLightbox();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                    closeLightbox();
                }
            });
        });
    </script>

<?php include '../includes/footer.php'; ?>