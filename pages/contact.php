<?php
// pages/contact.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// ==========================================
// 1. AJAX HANDLER (Working Backend)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $msg = trim($_POST['message'] ?? '');

    if (empty($name) || empty($phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Name and Phone are required!']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO callback_requests (full_name, phone, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $phone, $msg]);
        echo json_encode(['status' => 'success', 'message' => 'Thank you! We will call you soon.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error. Please try again.']);
    }
    exit;
}

// ==========================================
// 🚀 DYNAMIC SEO & ADVANCED JSON-LD SETUP
// ==========================================
$seo = [
    'title'       => 'Contact Us | Ananya Telecom - Mobile Shop in Khusrupur',
    'description' => 'Reach out to Ananya Telecom in Khusrupur. Contact us for premium smartphones, accessories, and expert tech support. Visit our store today.',
    'keywords'    => 'contact ananya telecom, mobile shop contact, khusrupur mobile store address, phone number ananya telecom, buy mobile khusrupur',
    'image'       => SITE_LINK . '/assets/images/contact-og-banner.jpg',
    'url'         => SITE_LINK . '/contact',
    'type'        => 'website',
    'canonical'   => SITE_LINK . '/contact',
    'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1', // ✅ SEO BEAST MODE: INDEX ENABLED
    'author'      => 'Ananya Telecom'
];

$json_ld = [
    // 1. ContactPage Schema
    [
        "@context" => "https://schema.org",
        "@type" => "ContactPage",
        "name" => "Contact Ananya Telecom",
        "description" => "Get in touch with Ananya Telecom for the best mobile phones and accessories in Khusrupur.",
        "url" => SITE_LINK . "/contact"
    ],
    // 2. LocalBusiness / MobilePhoneStore Schema (SUPER POWERFUL FOR LOCAL SEO)
    [
        "@context" => "https://schema.org",
        "@type" => "MobilePhoneStore",
        "name" => "Ananya Telecom",
        "image" => SITE_LINK . "/assets/images/store-front.jpg",
        "@id" => SITE_LINK . "/contact",
        "url" => SITE_LINK,
        "telephone" => "+917779999458",
        "priceRange" => "₹₹",
        "address" => [
            "@type" => "PostalAddress",
            "streetAddress" => "Station Rd, Near Police Station",
            "addressLocality" => "Khusrupur",
            "addressRegion" => "Bihar",
            "postalCode" => "803202",
            "addressCountry" => "IN"
        ],
        "geo" => [
            "@type" => "GeoCoordinates",
            "latitude" => 25.4849237,
            "longitude" => 85.3868378
        ],
        "openingHoursSpecification" => [
            [
                "@type" => "OpeningHoursSpecification",
                "dayOfWeek" => [
                    "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"
                ],
                "opens" => "09:00",
                "closes" => "21:00"
            ]
        ]
    ],
    // 3. Breadcrumb Schema
    [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => SITE_LINK . "/"
            ],
            [
                "@type" => "ListItem",
                "position" => 2,
                "name" => "Contact",
                "item" => SITE_LINK . "/contact"
            ]
        ]
    ]
];
// ==========================================

include '../includes/header.php';
include '../includes/nav.php';

$display_phone = $settings['contact_phone'] ?? '+91 77799 99458';
$display_address = $settings['address'] ?? 'Station Rd, Near Police Station, Khusrupur, Bihar 803202';
$store_hours = $settings['store_hours'] ?? 'Mon-Sun: 9 AM - 9 PM';
?>

<style>
    /* Premium Animations */
    .fade-out { opacity: 0; transform: translateY(-20px); transition: all 0.5s ease; }
    .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    .loader-spin {
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

    <section id="contact" class="pt-32 pb-20 sm:pt-40 sm:pb-32 xl:pt-48 xl:pb-48 bg-slate-950 text-white relative overflow-hidden min-h-screen flex items-center">
        <!-- Background Decor -->
        <div class="absolute inset-0 opacity-40 pointer-events-none">
            <div class="absolute bottom-0 right-0 w-[600px] md:w-[1000px] h-[600px] md:h-[1000px] bg-blue-900/20 rounded-full blur-[120px] md:blur-[160px]"></div>
            <div class="absolute top-0 left-0 w-[400px] md:w-[800px] h-[400px] md:h-[800px] bg-indigo-900/10 rounded-full blur-[120px] md:blur-[160px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 sm:px-8 relative z-10 w-full">
            <div class="mb-16 sm:mb-24 text-center lg:text-left">
                <nav class="flex justify-center lg:justify-start mb-6 sm:mb-8">
                    <ol class="inline-flex items-center space-x-2 text-[9px] font-black uppercase tracking-[0.3em]">
                        <li><a href="<?= SITE_LINK ?>/" class="text-slate-500 hover:text-blue-500 transition-colors">Home</a></li>
                        <li class="flex items-center text-blue-400">
                            <svg class="w-3 h-3 text-slate-600 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            Contact
                        </li>
                    </ol>
                </nav>
                <h1 class="text-5xl sm:text-7xl xl:text-8xl font-black mb-6 tracking-tighter leading-[0.85]">
                    Let's Get <br class="hidden lg:block"><span class="text-blue-500 italic">Connected.</span>
                </h1>
                <p class="text-lg sm:text-xl text-slate-400 font-medium leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Looking for a specific model or need expert advice? Reach out and our team will assist you within minutes.
                </p>
            </div>

            <div class="flex flex-col lg:flex-row gap-16 sm:gap-24">
                <!-- Info Column -->
                <div class="lg:w-5/12 space-y-8 sm:space-y-12">
                    <div class="flex gap-6 group">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 bg-white/5 rounded-3xl flex items-center justify-center border border-white/10 group-hover:bg-blue-600 transition-all duration-500 shadow-xl group-hover:-translate-y-2">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-500 mb-2">Locate Store</p>
                            <p class="text-xl sm:text-2xl font-black leading-tight text-slate-100"><?= htmlspecialchars($display_address) ?></p>
                        </div>
                    </div>
                    
                    <div class="flex gap-6 group">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 bg-white/5 rounded-3xl flex items-center justify-center border border-white/10 group-hover:bg-emerald-600 transition-all duration-500 shadow-xl group-hover:-translate-y-2">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500 mb-2">Direct Line</p>
                            <p class="text-3xl sm:text-4xl font-black text-slate-100"><?= htmlspecialchars($display_phone) ?></p>
                        </div>
                    </div>

                    <div class="bg-blue-600/10 border border-blue-600/20 p-6 rounded-[2rem]">
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-2">Store Hours</p>
                        <p class="font-bold text-slate-200"><?= htmlspecialchars($store_hours) ?></p>
                    </div>
                </div>
                
                <!-- Form Column -->
                <div class="lg:w-7/12 relative">
                    <div id="contact-card" class="bg-white rounded-[3rem] p-8 sm:p-16 text-slate-900 shadow-2xl relative overflow-hidden transition-all duration-500">
                        <!-- Success View (Hidden by default) -->
                        <div id="success-view" class="hidden flex flex-col items-center text-center py-10 fade-in-up">
                            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h2 class="text-3xl font-black tracking-tight mb-4">Request Received!</h2>
                            <p class="text-slate-500 font-bold mb-8">Bhai, hamari team aapko agle 15-30 mins mein call karegi.</p>
                            <button onclick="location.reload()" class="text-xs font-black uppercase tracking-widest text-blue-600 hover:underline">Send another request</button>
                        </div>

                        <!-- Form View -->
                        <div id="form-view">
                            <div class="flex items-center gap-4 mb-10">
                                <div class="w-3 h-3 bg-blue-600 rounded-full animate-ping"></div>
                                <h3 class="text-2xl sm:text-3xl font-black tracking-tighter uppercase">Request a Callback</h3>
                            </div>
                            
                            <form id="callback-form" class="space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Your Name</label>
                                        <input type="text" name="full_name" required placeholder="Enter name" class="w-full bg-slate-50 border-2 border-slate-100 px-6 py-4 rounded-2xl focus:border-blue-600 outline-none transition-all font-bold">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Phone / WhatsApp</label>
                                        <input type="tel" name="phone" required placeholder="+91" class="w-full bg-slate-50 border-2 border-slate-100 px-6 py-4 rounded-2xl focus:border-blue-600 outline-none transition-all font-bold">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Requirement</label>
                                    <textarea name="message" rows="3" placeholder="I want to buy iPhone 16 Pro..." class="w-full bg-slate-50 border-2 border-slate-100 px-6 py-4 rounded-2xl focus:border-blue-600 outline-none transition-all font-bold resize-none"></textarea>
                                </div>
                                <button type="submit" id="submit-btn" class="w-full bg-slate-900 text-white py-6 rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:bg-blue-600 transition-all shadow-xl active:scale-95 flex items-center justify-center gap-3">
                                    <span>Send Request</span>
                                </button>
                                <p id="error-msg" class="text-center text-red-500 text-xs font-bold hidden"></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<script>
document.getElementById('callback-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const btn = document.getElementById('submit-btn');
    const errorMsg = document.getElementById('error-msg');
    const formView = document.getElementById('form-view');
    const successView = document.getElementById('success-view');
    const card = document.getElementById('contact-card');

    // Loading State
    btn.disabled = true;
    btn.innerHTML = '<div class="loader-spin"></div> <span>Processing...</span>';
    errorMsg.classList.add('hidden');

    const formData = new FormData(form);

    fetch('<?= SITE_LINK ?>/contact', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            formView.classList.add('fade-out');
            setTimeout(() => {
                formView.classList.add('hidden');
                successView.classList.remove('hidden');
                card.classList.add('border-emerald-100', 'shadow-emerald-500/10');
            }, 500);
        } else {
            btn.disabled = false;
            btn.innerHTML = '<span>Send Request</span>';
            errorMsg.innerText = data.message;
            errorMsg.classList.remove('hidden');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<span>Send Request</span>';
        errorMsg.innerText = "Something went wrong. Try again.";
        errorMsg.classList.remove('hidden');
    });
});
</script>

<?php include '../includes/footer.php'; ?>