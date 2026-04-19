<?php
/**
 * ANANYA TELECOM - UPI Settings Page
 * File Path: admin/upi-settings.php
 */
include_once '../includes/config.php';

// --- SETTINGS LOGIC START (Handled before HTML output) ---
$message = "";
$error = "";

// Path Logic based on nav-settings.php
$upload_dir = '../../uploads/qrcode/';
$display_path = '../uploads/qrcode/';

// Create directory if it doesn't exist (using @ to suppress permission warnings if folder exists but is not readable)
if (!is_dir($upload_dir)) { 
    if (!@mkdir($upload_dir, 0755, true)) {
        // Fallback or silent log
    }
}

// 1. Fetch Current UPI Settings (Using MySQLi as per site-settings structure)
$upi_query = $conn->query("SELECT * FROM upi_settings LIMIT 1");
$upi = $upi_query->fetch_assoc();

// 2. Handle Settings Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_upi'])) {
    $upi_id = mysqli_real_escape_string($conn, $_POST['upi_id']);
    $account_name = mysqli_real_escape_string($conn, $_POST['account_name']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Existing image filename from DB
    $qr_filename = $upi['qr_image_path'] ?? '';

    // Handle Compressed WebP Base64 Upload (Logic from nav-settings)
    if (!empty($_POST['qr_base64'])) {
        $data = explode(',', $_POST['qr_base64']);
        if (isset($data[1])) {
            $new_filename = 'upi-qr-' . time() . '.webp';
            if (file_put_contents($upload_dir . $new_filename, base64_decode($data[1]))) {
                // Delete old file if it exists to save space
                if (!empty($qr_filename) && !filter_var($qr_filename, FILTER_VALIDATE_URL)) {
                    $old_file = $upload_dir . basename($qr_filename);
                    if (file_exists($old_file)) {
                        @unlink($old_file);
                    }
                }
                // Save only the new filename or full path based on your preference
                // We'll save the filename to be consistent with nav-settings
                $qr_filename = $new_filename;
            }
        }
    }

    $conn->begin_transaction();
    try {
        if ($upi) {
            $stmt = $conn->prepare("UPDATE upi_settings SET upi_id = ?, account_name = ?, qr_image_path = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("sssii", $upi_id, $account_name, $qr_filename, $is_active, $upi['id']);
        } else {
            $stmt = $conn->prepare("INSERT INTO upi_settings (upi_id, account_name, qr_image_path, is_active) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $upi_id, $account_name, $qr_filename, $is_active);
        }
        $stmt->execute();
        $conn->commit();
        header("Location: upi-settings?success=1");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Update failed: " . $e->getMessage();
    }
}

if (isset($_GET['success'])) $message = "UPI Configuration updated successfully!";

// --- UI COMPONENTS ---
$pageTitle = "UPI Configuration | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<!-- Include Image Compression Library -->
<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all bg-slate-50">
    <!-- Header synced with site-settings structure -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Payments</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">UPI Settings</p>
            </div>
        </div>
        <div>
            <button type="button" onclick="document.getElementById('upiForm').submit()" class="bg-blue-600 text-white px-6 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">Save Changes</button>
        </div>
    </header>

    <div class="p-4 sm:p-10">
        <?php if($message): ?>
            <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300 shadow-sm">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="mb-8 bg-red-50 border border-red-100 text-red-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-sm"><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <!-- Content Area -->
        <form method="POST" id="upiForm" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <input type="hidden" name="update_upi" value="1">
            <input type="hidden" name="qr_base64" id="qr_base64">
            
            <!-- Left Column: Credentials -->
            <div class="lg:col-span-7 space-y-8">
                <section class="bg-white p-6 sm:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
                    <div class="flex items-center gap-4 border-b border-slate-50 pb-6">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Payment Account</h3>
                            <p class="text-xs text-slate-400 font-medium uppercase tracking-widest mt-1">Configure your receiving UPI</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">UPI ID (VPA)</label>
                            <input type="text" name="upi_id" value="<?php echo htmlspecialchars($upi['upi_id'] ?? ''); ?>" placeholder="e.g. store@upi" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Account Holder Name</label>
                            <input type="text" name="account_name" value="<?php echo htmlspecialchars($upi['account_name'] ?? ''); ?>" placeholder="Store Name" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all" required>
                        </div>

                        <div class="pt-2">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" name="is_active" class="sr-only peer" <?php echo ($upi['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                    <div class="w-12 h-6 bg-slate-200 rounded-full peer peer-checked:bg-blue-600 transition-all after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-6"></div>
                                </div>
                                <span class="text-xs font-black text-slate-500 uppercase tracking-widest group-hover:text-blue-600 transition-colors">Show UPI QR Option on Checkout</span>
                            </label>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Right Column: QR Preview & Upload -->
            <div class="lg:col-span-5 space-y-8">
                <section class="bg-white p-6 sm:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight mb-8 flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        QR Code Image
                    </h3>

                    <div class="flex flex-col items-center">
                        <div class="relative group w-full aspect-square max-w-[280px] bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2.5rem] flex items-center justify-center overflow-hidden mb-8 p-4">
                            <?php 
                                $raw_img = $upi['qr_image_path'] ?? '';
                                if (!empty($raw_img)) {
                                    $current_qr = (strpos($raw_img, 'http') === 0) ? $raw_img : $display_path . $raw_img;
                                } else {
                                    $current_qr = '';
                                }
                            ?>
                            <img id="qrPreview" src="<?php echo $current_qr ?: 'https://placehold.co/400x400?text=Upload+QR'; ?>" class="w-full h-full object-contain rounded-2xl <?php echo empty($current_qr) ? 'opacity-20' : ''; ?>">
                            
                            <label class="absolute inset-0 bg-blue-900/60 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center cursor-pointer rounded-[2.5rem] backdrop-blur-sm">
                                <span class="text-white text-[10px] font-black uppercase tracking-widest border border-white/20 px-5 py-2 rounded-xl">Change Image</span>
                                <input type="file" id="qrUpload" accept="image/*" class="hidden">
                            </label>
                        </div>

                        <div class="w-full bg-blue-50 border border-blue-100 p-6 rounded-[1.5rem]">
                            <p class="text-[10px] font-black text-blue-700 uppercase tracking-widest mb-2 text-center">Auto-Optimizer Active</p>
                            <p class="text-[10px] font-bold text-blue-600/80 leading-relaxed text-center">
                                Your image will be automatically converted to high-performance WebP format and resized for the best mobile experience.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    </div>
</main>

<script>
    // Logic for Image Compression and Preview (As per nav-settings)
    document.getElementById('qrUpload').addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;

        // Compression Settings: WebP, max 100KB
        const options = {
            maxSizeMB: 0.1,
            maxWidthOrHeight: 800,
            useWebWorker: true,
            fileType: 'image/webp'
        };

        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                const base64data = reader.result;
                document.getElementById('qr_base64').value = base64data;
                const preview = document.getElementById('qrPreview');
                preview.src = base64data;
                preview.classList.remove('opacity-20');
            };
        } catch (error) {
            console.error("Compression Error:", error);
        }
    });

    // Sidebar Toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        const sidebar = document.querySelector('aside');
        if(sidebar) sidebar.classList.toggle('-translate-x-full');
    });
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .transition-soft { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
</style>

<?php include '../includes/footer.php'; ?>