<?php
// pages/search.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// HELPER FUNCTION: To handle full URLs vs Local filenames for images safely
if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl($path, $folder = 'products', $fallback = 'https://via.placeholder.com/400x500') {
        if (empty($path)) return $fallback;
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        return rtrim(SITE_LINK, '/') . '/uploads/' . $folder . '/' . ltrim($path, '/');
    }
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$is_ajax = isset($_GET['ajax']) && $_GET['ajax'] == '1';

$products = [];
$search_performed = false;

if (!empty($q)) {
    $search_performed = true;
    try {
        $searchTerm = "%{$q}%";
        // Search in product name and short description
        $stmt = $pdo->prepare("
            SELECT p.*, c.name as category_name, pi.image_url as thumb
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
            WHERE (p.name LIKE ? OR p.short_description LIKE ?) AND p.status = 'active'
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$searchTerm, $searchTerm]);
        $products = $stmt->fetchAll();
    } catch (PDOException $e) {
        $products = [];
    }
}

// ==========================================
// RENDER HTML PAGE (Only if NOT an AJAX request)
// ==========================================
if (!$is_ajax) {
    // Fetch popular categories for cute suggestions
    try {
        $stmtCats = $pdo->query("SELECT name, slug FROM categories WHERE status = 'active' LIMIT 5");
        $quick_cats = $stmtCats->fetchAll();
    } catch (PDOException $e) {
        $quick_cats = [];
    }

    // ==========================================
    // 🚀 DYNAMIC SEO: NOINDEX FOR SEARCH PAGES
    // ==========================================
    $seo = [
        'title'       => !empty($q) ? 'Search Results for "' . htmlspecialchars($q) . '" | Ananya Telecom' : 'Search | Ananya Telecom',
        'description' => 'Search our premium mobile phones, smartwatches, earbuds, and accessories catalog.',
        'robots'      => 'noindex, nofollow', // ❌ PREVENTS SEARCH ENGINES FROM INDEXING DYNAMIC SEARCH QUERIES
        'url'         => SITE_LINK . '/search' . (!empty($q) ? '?q=' . urlencode($q) : '')
    ];

    include '../includes/header.php';
    include '../includes/nav.php';
?>

<style>
    /* Cute floating animation for background elements */
    @keyframes float-cute {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    .animate-float { animation: float-cute 6s ease-in-out infinite; }
    .animate-float-delayed { animation: float-cute 7s ease-in-out 1s infinite; }
    
    /* Search Bar Glow */
    .search-glow:focus-within {
        box-shadow: 0 0 40px -10px rgba(59, 130, 246, 0.4), 0 0 20px -5px rgba(236, 72, 153, 0.3);
        border-color: transparent;
    }

    /* AJAX Fade In & Loader */
    .fade-in { animation: fadeIn 0.4s ease-out forwards; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .search-loader { 
        width: 48px; height: 48px; 
        border: 4px solid #e2e8f0; 
        border-top-color: #3b82f6; 
        border-right-color: #ec4899;
        border-radius: 50%; 
        animation: spin 1s linear infinite; 
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50 pt-24 sm:pt-32 pb-24 relative overflow-hidden">
    
    <!-- Cute Background Blobs -->
    <div class="absolute top-20 left-10 w-32 h-32 bg-blue-300/20 rounded-full blur-2xl animate-float pointer-events-none"></div>
    <div class="absolute bottom-40 right-20 w-48 h-48 bg-pink-300/20 rounded-full blur-3xl animate-float-delayed pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-300/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Interactive Search Header -->
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-16">
            <h1 class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tighter mb-4 flex items-center justify-center gap-3">
                <span class="inline-block animate-float text-blue-600">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                Find Magic!
            </h1>
            <p class="text-slate-500 font-medium text-sm sm:text-base mb-8">Search for the latest smartphones, accessories, and tech goodies.</p>
            
            <!-- Cute Search Bar (Unique IDs assigned to prevent header conflicts) -->
            <form id="advanced-search-form" action="" method="GET" class="relative group">
                <div class="search-glow relative bg-white border-2 border-slate-200 rounded-[2rem] p-2 flex items-center transition-all duration-300 hover:border-blue-300">
                    <div class="pl-4 sm:pl-6 text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" id="advanced-search-input" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Type 'iPhone' or 'Earphones'..." class="w-full bg-transparent border-none px-4 py-3 sm:py-4 text-base sm:text-lg font-black text-slate-900 focus:outline-none placeholder-slate-300" autocomplete="off" autofocus>
                    <button type="submit" class="bg-slate-900 text-white px-6 sm:px-10 py-3 sm:py-4 rounded-[1.5rem] font-black text-[10px] sm:text-xs uppercase tracking-widest hover:bg-blue-600 transition-colors shadow-lg active:scale-95 shrink-0">
                        Search
                    </button>
                </div>
            </form>

            <!-- Quick Suggestions -->
            <?php if(!empty($quick_cats)): ?>
            <div id="quick-suggestions" class="mt-8 flex flex-wrap items-center justify-center gap-2 sm:gap-3 transition-opacity duration-300 <?= $search_performed ? 'opacity-0 pointer-events-none hidden' : '' ?>">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest w-full sm:w-auto mb-2 sm:mb-0">Popular Picks:</span>
                <?php foreach($quick_cats as $q_cat): ?>
                    <a href="<?= SITE_LINK ?>/shop?cat=<?= $q_cat['slug'] ?>" class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-xl text-[10px] sm:text-xs font-bold hover:bg-pink-50 hover:text-pink-600 hover:border-pink-200 transition-all shadow-sm">
                        <?= htmlspecialchars($q_cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Dynamic Results Container -->
        <div id="dynamic-results" class="mt-12 min-h-[400px]">
<?php 
} // End if !$is_ajax 

// ==========================================
// DYNAMIC RESULTS BLOCK (Loaded normally OR via AJAX)
// ==========================================
?>
            <?php if (!$search_performed): ?>
                <!-- INITIAL EMPTY STATE -->
                <div class="flex flex-col items-center justify-center py-16 sm:py-24 opacity-80 fade-in">
                    <div class="mb-6 animate-float-delayed text-blue-400">
                        <svg class="w-24 h-24 sm:w-32 sm:h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-800 mb-2 tracking-tight">Ready to explore?</h2>
                    <p class="text-sm sm:text-base font-medium text-slate-500 max-w-sm text-center">Type something in the search bar above to see the magic happen!</p>
                </div>

            <?php elseif ($search_performed && empty($products)): ?>
                <!-- NO RESULTS STATE (CUTE OOPS) -->
                <div class="flex flex-col items-center justify-center py-16 sm:py-20 bg-white rounded-[3rem] border border-slate-100 shadow-sm text-center px-4 fade-in">
                    <div class="mb-6 animate-float text-slate-300">
                        <svg class="w-24 h-24 sm:w-32 sm:h-32 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-800 mb-2 tracking-tight">Oopsie! No magic found.</h2>
                    <p class="text-sm sm:text-base font-medium text-slate-500 max-w-md mx-auto mb-8">We couldn't find any products matching "<span class="text-slate-900 font-black"><?= htmlspecialchars($q) ?></span>". Maybe try different keywords or check our categories?</p>
                    <a href="<?= SITE_LINK ?>/shop" class="bg-slate-100 text-slate-900 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition-colors inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Browse All Products
                    </a>
                </div>

            <?php else: ?>
                <!-- RESULTS FOUND STATE -->
                <div class="fade-in">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 flex items-center">
                            Yay! Found <span class="text-blue-600 mx-2"><?= count($products) ?></span> items
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-emerald-500 ml-1 animate-float-delayed" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </h2>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6">
                        <?php foreach($products as $p): ?>
                            <div class="bg-white rounded-[1.5rem] sm:rounded-[2rem] border border-slate-200 overflow-hidden group hover:shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all duration-500 flex flex-col relative">
                                
                                <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="relative aspect-square sm:aspect-[4/5] bg-slate-50/50 p-4 sm:p-6 flex items-center justify-center overflow-hidden border-b border-slate-100">
                                    <?php if(!empty($p['badge_text'])): ?>
                                        <span class="absolute top-3 left-3 sm:top-4 sm:left-4 <?= htmlspecialchars($p['badge_color']) ?> text-white text-[7px] sm:text-[9px] font-black px-2 py-1 sm:px-2.5 sm:py-1 rounded sm:rounded-md uppercase tracking-widest z-10 shadow-sm"><?= htmlspecialchars($p['badge_text']) ?></span>
                                    <?php endif; ?>

                                    <!-- BUG FIXED: Cleaned up inline PHP logic, replaced with robust resolveImageUrl helper -->
                                    <img src="<?= htmlspecialchars(resolveImageUrl($p['thumb'], 'products', 'https://via.placeholder.com/400x500')) ?>" 
                                         alt="<?= htmlspecialchars($p['name']) ?>" 
                                         class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700 ease-out">
                                </a>

                                <div class="p-4 sm:p-5 flex flex-col flex-1">
                                    <div class="flex items-center gap-1 sm:gap-1.5 mb-1.5 sm:mb-2">
                                        <span class="bg-emerald-50 text-emerald-600 text-[8px] sm:text-[10px] font-black px-1 sm:px-1.5 py-0.5 rounded sm:rounded-md flex items-center gap-0.5 sm:gap-1"><svg class="w-2 h-2 sm:w-3 sm:h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg> <?= number_format($p['rating'] ?? 0, 1) ?></span>
                                    </div>
                                    
                                    <h3 class="text-xs sm:text-base font-black text-slate-900 leading-tight mb-1 line-clamp-2">
                                        <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="hover:text-blue-600 transition-colors"><?= htmlspecialchars($p['name']) ?></a>
                                    </h3>
                                    
                                    <div class="mt-auto pt-3 sm:pt-4 border-t border-slate-100 flex items-end sm:items-center justify-between gap-1 sm:gap-2">
                                        <div class="flex flex-col">
                                            <p class="text-[8px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Price</p>
                                            <div class="flex flex-wrap items-baseline gap-1 sm:gap-1.5">
                                                <p class="text-sm sm:text-lg font-black text-blue-600">₹<?= number_format($p['sale_price'] > 0 ? $p['sale_price'] : $p['regular_price']) ?></p>
                                                <?php if($p['sale_price'] > 0): ?>
                                                    <p class="text-[8px] sm:text-[10px] text-slate-400 line-through font-bold hidden sm:block">₹<?= number_format($p['regular_price']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <a href="<?= SITE_LINK ?>/product/<?= $p['slug'] ?>" class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center hover:bg-pink-600 hover:text-white hover:rotate-12 transition-all duration-300 shadow-sm active:scale-95 shrink-0" title="View Magic">
                                            <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

<?php 
// ==========================================
// CLOSING HTML TAGS (Only if NOT an AJAX request)
// ==========================================
if (!$is_ajax) { 
?>
        </div>
    </div>
</div>

<!-- Mobile sticky search button -->
<div id="sticky-search" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] transition-transform duration-300 translate-y-24 lg:hidden">
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'}); document.getElementById('advanced-search-input').focus();" class="bg-slate-900 text-white px-6 py-3.5 rounded-full font-black text-[10px] uppercase tracking-widest shadow-[0_10px_40px_rgba(0,0,0,0.3)] flex items-center gap-2 border border-slate-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        Search Again
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Updated IDs to prevent conflict with global header search bar
        const searchInput = document.getElementById('advanced-search-input');
        const searchForm = document.getElementById('advanced-search-form');
        const resultsContainer = document.getElementById('dynamic-results');
        const suggestionsBox = document.getElementById('quick-suggestions');
        let debounceTimer;

        // Prevent normal form submission to keep it fully AJAX
        if(searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                triggerSearch(searchInput.value);
            });
        }

        // Trigger AJAX on input (typing)
        if(searchInput) {
            searchInput.addEventListener('input', (e) => {
                triggerSearch(e.target.value);
            });
        }

        function triggerSearch(query) {
            clearTimeout(debounceTimer);

            // Hide suggestions when typing starts
            if (suggestionsBox && query.trim() !== '') {
                suggestionsBox.classList.add('opacity-0', 'pointer-events-none', 'hidden');
            } else if (suggestionsBox && query.trim() === '') {
                suggestionsBox.classList.remove('opacity-0', 'pointer-events-none', 'hidden');
            }

            // Show cute loader state immediately
            const loadingText = query.trim() ? `Hunting for "${query}"...` : "Clearing the magic dust...";
            resultsContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center py-16 sm:py-24 opacity-90 fade-in">
                    <div class="search-loader mb-6 shadow-lg shadow-blue-500/20"></div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-800 mb-2 tracking-tight">Casting spells...</h2>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">${loadingText}</p>
                </div>
            `;

            // Wait 400ms after user stops typing to fetch results (Debounce)
            debounceTimer = setTimeout(() => {
                performSearch(query);
            }, 400);
        }

        function performSearch(query) {
            // Ensure the URL is purely pointing to the current script perfectly
            const baseUrl = window.location.href.split('?')[0];
            const fetchUrl = `${baseUrl}?q=${encodeURIComponent(query)}&ajax=1`;

            fetch(fetchUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network Error');
                return response.text();
            })
            .then(html => {
                if (html.trim() === '') {
                    resultsContainer.innerHTML = '<p class="text-center text-slate-500 py-10 font-bold">No data returned from server.</p>';
                } else {
                    resultsContainer.innerHTML = html;
                }
                
                // Update the URL quietly so users can copy-paste the link
                const newUrl = query ? `?q=${encodeURIComponent(query)}` : baseUrl;
                window.history.replaceState({path: newUrl}, '', newUrl);
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                resultsContainer.innerHTML = `<p class="text-center text-red-500 py-10 font-bold">Oops! Connection error. Please check your internet and try again.</p>`;
            });
        }

        // Show sticky search button on scroll for mobile
        window.addEventListener('scroll', () => {
            const stickySearch = document.getElementById('sticky-search');
            if (stickySearch) {
                if (window.scrollY > 200) {
                    stickySearch.classList.remove('translate-y-24');
                } else {
                    stickySearch.classList.add('translate-y-24');
                }
            }
        });
    });
</script>

<?php 
    include '../includes/footer.php'; 
} // End of outer !$is_ajax condition
?>