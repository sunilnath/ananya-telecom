<?php
// pages/privacy.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

// 1. Fetch Privacy Policy Data from DB
try {
    $stmtPrivacy = $pdo->query("SELECT * FROM privacy_policy ORDER BY section_order ASC");
    $sections = $stmtPrivacy->fetchAll();
    
    // Get the latest update timestamp from the first row (or any)
    $last_updated = !empty($sections) ? date('F Y', strtotime($sections[0]['last_updated'])) : 'March 2026';
} catch (PDOException $e) {
    $sections = [];
    $last_updated = 'March 2026';
}

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 pt-24 sm:pt-32 pb-24 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] left-[-10%] w-[600px] h-[600px] bg-indigo-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header Section -->
        <div class="text-center mb-12 lg:mb-20">
            <h1 class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tighter mb-4">Privacy Policy</h1>
            <p class="text-slate-500 font-bold text-sm sm:text-base uppercase tracking-widest">Last Updated: <?= $last_updated ?></p>
            <div class="w-20 h-1.5 bg-blue-600 mx-auto mt-8 rounded-full"></div>
        </div>

        <!-- Dynamic Content Card -->
        <div class="bg-white rounded-[2.5rem] sm:rounded-[3.5rem] p-8 sm:p-16 border border-slate-200 shadow-xl shadow-slate-200/50 space-y-12 text-slate-600 leading-relaxed">
            
            <?php if(empty($sections)): ?>
                <div class="text-center py-10">
                    <p class="italic text-slate-400 text-lg">Our privacy policy is currently being updated. Please check back soon.</p>
                </div>
            <?php else: ?>
                <?php foreach($sections as $index => $section): ?>
                    <section class="fade-in-section">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-4 flex items-center gap-3">
                            <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center text-sm">
                                <?= str_pad($section['section_order'], 2, '0', STR_PAD_LEFT) ?>
                            </span>
                            <?= htmlspecialchars($section['title']) ?>
                        </h2>
                        <div class="prose prose-slate max-w-none">
                            <?= $section['content'] // Content is rendered as HTML to support links/lists stored in DB ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="pt-10 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                <p class="text-xs font-bold text-slate-400 italic">Thank you for trusting Ananya Telecom.</p>
                <a href="<?= SITE_LINK ?>/shop" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all shadow-xl active:scale-95">Back to Shopping</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>