<?php
/**
 * ANANYA TELECOM - Admin Profile Page
 * File Path: admin/profile.php
 * Uses 'users' table with role-based check
 */
include_once '../includes/config.php';

session_start();

// --- AUTH CHECK ---
// Assuming you store the admin's user ID in $_SESSION['admin_id']
if (!isset($_SESSION['admin_id'])) {
    header("Location: login"); 
    exit;
}

$admin_id = $_SESSION['admin_id'];
$message = "";
$error = "";

// 1. Fetch Current Admin Data from 'users' table
// We ensure the role is 'admin' for security
$stmt = $conn->prepare("SELECT full_name, email, phone, alt_phone, password FROM users WHERE id = ? AND role = 'admin'");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    // If not found or role changed, logout
    session_destroy();
    header("Location: login?error=unauthorized");
    exit;
}

// 2. Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $alt_phone = mysqli_real_escape_string($conn, $_POST['alt_phone']);
    
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $conn->begin_transaction();
    try {
        // Update Basic Info (Full Name, Email, Phone, Alt Phone)
        $upd_stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, alt_phone = ? WHERE id = ? AND role = 'admin'");
        $upd_stmt->bind_param("ssssi", $full_name, $email, $phone, $alt_phone, $admin_id);
        $upd_stmt->execute();

        // Handle Password Update (Only if new password field is not empty)
        if (!empty($new_password)) {
            // 1. Verify Current Password
            if (!password_verify($current_password, $admin['password'])) {
                throw new Exception("Current password is incorrect.");
            }

            // 2. Match New Passwords
            if ($new_password !== $confirm_password) {
                throw new Exception("New passwords do not match.");
            }
            
            if (strlen($new_password) < 6) {
                throw new Exception("Password must be at least 6 characters.");
            }

            // 3. Update Hashed Password
            $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ? AND role = 'admin'");
            $stmt_pass->bind_param("si", $new_hashed, $admin_id);
            $stmt_pass->execute();
        }

        $conn->commit();
        header("Location: profile?success=1");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = $e->getMessage();
    }
}

if (isset($_GET['success'])) $message = "Profile updated successfully!";

// --- UI COMPONENTS ---
$pageTitle = "My Profile | Admin Panel";
include '../includes/header.php';
include '../includes/nav.php';
?>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all bg-slate-50">
    <!-- Header -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">Settings</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Admin Profile</p>
            </div>
        </div>
        <div>
            <button type="button" onclick="document.getElementById('profileForm').submit()" class="bg-blue-600 text-white px-6 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">Save Changes</button>
        </div>
    </header>

    <div class="p-4 sm:p-10">
        <!-- Feedback Messages -->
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

        <!-- Form Grid -->
        <form method="POST" id="profileForm" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <input type="hidden" name="update_profile" value="1">
            
            <!-- Left: Identity & Contact -->
            <div class="lg:col-span-7 space-y-8">
                <section class="bg-white p-6 sm:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
                    <div class="flex items-center gap-4 border-b border-slate-50 pb-6">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Identity</h3>
                            <p class="text-xs text-slate-400 font-medium uppercase tracking-widest mt-1">Manage personal information</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Full Name</label>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>" placeholder="Full Name" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>" placeholder="admin@example.com" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Phone Number</label>
                                <input type="text" name="phone" value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>" placeholder="Primary Phone" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Alternate Phone</label>
                                <input type="text" name="alt_phone" value="<?php echo htmlspecialchars($admin['alt_phone'] ?? ''); ?>" placeholder="Alternate Phone" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Right: Security/Password -->
            <div class="lg:col-span-5 space-y-8">
                <section class="bg-white p-6 sm:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
                    <div class="flex items-center gap-4 border-b border-slate-50 pb-6">
                        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Security</h3>
                            <p class="text-xs text-slate-400 font-medium uppercase tracking-widest mt-1">Access Control</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Current Password</label>
                            <input type="password" name="current_password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all">
                        </div>

                        <div class="border-t border-slate-50 pt-6">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">New Password</label>
                            <input type="password" name="new_password" placeholder="New Password" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Confirm New Password</label>
                            <input type="password" name="confirm_password" placeholder="Repeat New Password" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all">
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100">
                            <p class="text-[10px] font-bold text-blue-600 leading-relaxed italic">Leave the password fields blank if you do not want to change your password.</p>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    </div>
</main>

<style>
    .transition-soft { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .no-scrollbar::-webkit-scrollbar { display: none; }
</style>

<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        const sidebar = document.querySelector('aside');
        if(sidebar) sidebar.classList.toggle('-translate-x-full');
    });
</script>

<?php include '../includes/footer.php'; ?>