<?php
// pages/dashboard.php
session_start();

// Include database & config
require_once '../includes/config.php';
require_once '../includes/db.php';

// ==========================================
// 1. LOGOUT LOGIC
// ==========================================
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    session_destroy();
    header("Location: " . SITE_LINK . "/auth.php");
    exit;
}

// ==========================================
// 2. CHECK IF USER IS LOGGED IN (TOP SECURITY)
// ==========================================
if (!isset($_SESSION['user_id'])) {
    header("Location: " . SITE_LINK . "/auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$msg_type = '';

// Pre-fetch user data for logic usage
try {
    $stmtUserFetch = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmtUserFetch->execute([$user_id]);
    $user = $stmtUserFetch->fetch();
} catch (PDOException $e) { $user = null; }

// ==========================================
// 3. HANDLE FORM SUBMISSIONS
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // --- UPDATE PROFILE IMAGE LOGIC ---
    if ($action === 'update_profile_image') {
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile_image']['tmp_name'];
            $fileName = $_FILES['profile_image']['name'];
            $fileSize = $_FILES['profile_image']['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                if ($fileSize < 2097152) { // 2MB limit
                    $uploadDir = '../uploads/user-profiles/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                    // Create unique name: username-uniqe-id.ext
                    $cleanName = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $user['full_name'])));
                    $newFileName = $cleanName . '-' . bin2hex(random_bytes(4)) . '.' . $fileExtension;
                    $destPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        // Delete old image if exists
                        if (!empty($user['profile_image']) && file_exists($uploadDir . $user['profile_image'])) {
                            unlink($uploadDir . $user['profile_image']);
                        }

                        $stmtUpdImg = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                        $stmtUpdImg->execute([$newFileName, $user_id]);
                        
                        $message = "Profile photo updated successfully!";
                        $msg_type = "success";
                    } else {
                        $message = "Error moving the uploaded file.";
                        $msg_type = "error";
                    }
                } else {
                    $message = "Image too large. Max size 2MB.";
                    $msg_type = "error";
                }
            } else {
                $message = "Invalid file type. Use JPG, PNG or WebP.";
                $msg_type = "error";
            }
        }
    }

    // --- EDIT PROFILE LOGIC ---
    elseif ($action === 'edit_profile') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $alt_phone = trim($_POST['alt_phone'] ?? '');

        if (empty($full_name) || empty($email) || empty($phone)) {
            $message = "Name, Email, and Phone are required.";
            $msg_type = "error";
        } else {
            try {
                $stmtUpdProfile = $pdo->prepare("UPDATE users SET full_name=?, email=?, phone=?, alt_phone=? WHERE id=?");
                $stmtUpdProfile->execute([$full_name, $email, $phone, $alt_phone, $user_id]);
                $_SESSION['user_name'] = $full_name;
                $message = "Profile updated successfully!";
                $msg_type = "success";
            } catch(PDOException $e) {
                $message = ($e->getCode() == 23000) ? "Email or Phone already exists." : "Update failed.";
                $msg_type = "error";
            }
        }
    }

    // --- ADD OR EDIT ADDRESS LOGIC ---
    elseif ($action === 'add_address' || $action === 'edit_address') {
        $addr_id = $_POST['address_id'] ?? null;
        $address_type = $_POST['address_type'] ?? 'Home';
        $contact_name = trim($_POST['contact_name'] ?? '');
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $address_line1 = trim($_POST['address_line1'] ?? '');
        $address_line2 = trim($_POST['address_line2'] ?? '');
        $landmark = trim($_POST['landmark'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        $is_default = isset($_POST['is_default']) ? 1 : 0;

        if (empty($address_line1) || empty($city) || empty($state) || empty($pincode) || empty($contact_name) || empty($contact_phone)) {
            $message = "Please fill required address fields.";
            $msg_type = "error";
        } else {
            try {
                $pdo->beginTransaction();
                if ($is_default == 1) {
                    $stmtDef = $pdo->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?");
                    $stmtDef->execute([$user_id]);
                }
                if ($action === 'add_address') {
                    $stmtIns = $pdo->prepare("INSERT INTO user_addresses (user_id, address_type, contact_name, contact_phone, address_line1, address_line2, landmark, city, state, pincode, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmtIns->execute([$user_id, $address_type, $contact_name, $contact_phone, $address_line1, $address_line2, $landmark, $city, $state, $pincode, $is_default]);
                    $message = "New address added!";
                } else {
                    $stmtUpd = $pdo->prepare("UPDATE user_addresses SET address_type=?, contact_name=?, contact_phone=?, address_line1=?, address_line2=?, landmark=?, city=?, state=?, pincode=?, is_default=? WHERE id=? AND user_id=?");
                    $stmtUpd->execute([$address_type, $contact_name, $contact_phone, $address_line1, $address_line2, $landmark, $city, $state, $pincode, $is_default, $addr_id, $user_id]);
                    $message = "Address updated!";
                }
                $pdo->commit();
                $msg_type = "success";
            } catch(PDOException $e) {
                $pdo->rollBack();
                $message = "Error saving address."; $msg_type = "error";
            }
        }
    } 
    // --- DELETE ADDRESS LOGIC ---
    elseif ($action === 'delete_address') {
        $addr_id = $_POST['address_id'] ?? null;
        if ($addr_id) {
            $stmtDel = $pdo->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ?");
            $stmtDel->execute([$addr_id, $user_id]);
            $message = "Address removed!";
            $msg_type = "success";
        }
    }
}

// Fetch latest data for display after processing POST
try {
    $stmtUser = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmtUser->execute([$user_id]);
    $user = $stmtUser->fetch();
    $stmtAddr = $pdo->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmtAddr->execute([$user_id]);
    $addresses = $stmtAddr->fetchAll();
} catch (PDOException $e) { die("Data fetch error."); }

// ==========================================
// 🚀 DYNAMIC SEO: NOINDEX FOR DASHBOARD
// ==========================================
$seo = [
    'title'       => 'My Dashboard | Ananya Telecom',
    'description' => 'Manage your profile, addresses, and orders securely at Ananya Telecom.',
    'robots'      => 'noindex, nofollow', // ❌ PREVENTS GOOGLE FROM INDEXING PRIVATE PAGE
    'url'         => SITE_LINK . '/dashboard'
];

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 pt-20 sm:pt-28 pb-24 relative">
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] left-[-10%] w-[500px] h-[500px] bg-indigo-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-6 lg:mb-14 mt-4 lg:mt-0 px-1 sm:px-0 text-center lg:text-left">
            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tighter">My Account</h1>
            <p class="text-xs sm:text-base font-bold text-slate-500 mt-1 sm:mt-2">Welcome back, <span class="text-blue-600"><?= htmlspecialchars($user['full_name']) ?></span>!</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8 items-start">
            <?php include '../includes/profile-nav.php'; ?>

            <div class="lg:col-span-3 space-y-6 lg:space-y-8">
                <?php if ($message): ?>
                    <div class="<?= $msg_type === 'success' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100' ?> border p-4 rounded-2xl text-sm font-bold flex items-center gap-3 shadow-sm">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="<?= $msg_type === 'success' ? 'M5 13l4 4L19 7' : 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' ?>"></path></svg>
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <!-- Personal Info Section -->
                <div class="bg-white rounded-[1.5rem] lg:rounded-[2.5rem] p-5 lg:p-10 border border-slate-200 shadow-sm relative">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 lg:mb-8">
                        <h2 class="text-lg lg:text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                            <span class="w-8 h-8 lg:w-10 lg:h-10 bg-slate-50 rounded-[0.8rem] lg:rounded-xl flex items-center justify-center border border-slate-100 shrink-0">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </span>
                            Personal Information
                        </h2>
                        <button onclick="openProfileModal()" class="bg-slate-50 text-slate-600 border border-slate-200 px-4 py-2.5 rounded-[0.8rem] text-[10px] font-black uppercase tracking-widest hover:bg-blue-50 hover:text-blue-600 transition-all shadow-sm flex items-center justify-center gap-1.5 self-start sm:self-auto">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Edit Profile
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-8">
                        <div class="bg-slate-50/50 p-4 lg:p-5 rounded-xl border border-slate-100 overflow-hidden">
                            <p class="text-[9px] lg:text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Full Name</p>
                            <p class="text-sm lg:text-base font-bold text-slate-900 truncate"><?= htmlspecialchars($user['full_name']) ?></p>
                        </div>
                        <div class="bg-slate-50/50 p-4 lg:p-5 rounded-xl border border-slate-100 overflow-hidden">
                            <p class="text-[9px] lg:text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Email Address</p>
                            <p class="text-sm lg:text-base font-bold text-slate-900 truncate"><?= htmlspecialchars($user['email']) ?></p>
                        </div>
                        <div class="bg-slate-50/50 p-4 lg:p-5 rounded-xl border border-slate-100 overflow-hidden">
                            <p class="text-[9px] lg:text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Primary Phone</p>
                            <p class="text-sm lg:text-base font-bold text-slate-900 truncate">+91 <?= htmlspecialchars($user['phone']) ?></p>
                        </div>
                        <div class="bg-slate-50/50 p-4 lg:p-5 rounded-xl border border-slate-100 overflow-hidden">
                            <p class="text-[9px] lg:text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Alternate Phone</p>
                            <p class="text-sm lg:text-base font-bold text-slate-900 truncate">
                                <?= !empty($user['alt_phone']) ? '+91 '.htmlspecialchars($user['alt_phone']) : 'Not Provided' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Addresses Section -->
                <div class="bg-white rounded-[1.5rem] lg:rounded-[2.5rem] p-5 lg:p-10 border border-slate-200 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 lg:mb-8">
                        <h2 class="text-lg lg:text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                            <span class="w-8 h-8 lg:w-10 lg:h-10 bg-slate-50 rounded-[0.8rem] lg:rounded-xl flex items-center justify-center border border-slate-100 shrink-0">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </span>
                            Saved Addresses
                        </h2>
                        <button onclick="openAddressModal('add')" class="bg-slate-900 text-white px-4 py-2.5 rounded-[0.8rem] text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 active:scale-95 transition-all shadow-md flex items-center justify-center gap-1.5 self-start sm:self-auto">Add New</button>
                    </div>

                    <?php if (empty($addresses)): ?>
                        <p class="text-center py-10 text-slate-500 font-bold">No addresses found.</p>
                    <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
                            <?php foreach($addresses as $addr): ?>
                                <div class="border-2 <?= $addr['is_default'] ? 'border-blue-600 bg-blue-50/30' : 'border-slate-100' ?> rounded-[1.2rem] p-5 relative group transition-all">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="bg-slate-200 text-slate-700 text-[8px] lg:text-[9px] font-black uppercase tracking-widest px-2 py-1 rounded-lg"><?= htmlspecialchars($addr['address_type']) ?></span>
                                        <?php if($addr['is_default']): ?><span class="bg-blue-600 text-white text-[7px] font-black uppercase px-2 py-1 rounded-md">Default</span><?php endif; ?>
                                    </div>
                                    <p class="font-black text-slate-900 text-base"><?= htmlspecialchars($addr['contact_name']) ?></p>
                                    <p class="text-[10px] lg:text-xs font-black text-blue-600 mb-3">+91 <?= htmlspecialchars($addr['contact_phone']) ?></p>
                                    <p class="text-xs font-medium text-slate-500 leading-relaxed mb-4"><?= htmlspecialchars($addr['address_line1']) ?>, <?= htmlspecialchars($addr['city']) ?> - <?= htmlspecialchars($addr['pincode']) ?></p>
                                    <div class="flex gap-3 pt-4 border-t border-slate-100">
                                        <button type="button" onclick="openAddressModal('edit', <?= htmlspecialchars(json_encode($addr)) ?>)" class="text-[9px] font-black text-blue-600 uppercase tracking-widest hover:underline">Edit</button>
                                        <form method="POST" class="inline" onsubmit="return confirm('Delete address?');">
                                            <input type="hidden" name="action" value="delete_address">
                                            <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
                                            <button type="submit" class="text-[9px] font-black text-red-500 uppercase tracking-widest hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: PROFILE IMAGE (WITH DRAG & DROP PREVIEW) -->
<div id="image-modal" class="fixed inset-0 z-[9999] bg-slate-950/60 backdrop-blur-sm flex items-center justify-center hidden opacity-0 transition-opacity duration-300 p-4">
    <div class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl transform scale-95 transition-transform duration-300 relative p-8">
        <h3 class="text-xl font-black text-slate-900 tracking-tighter mb-6 text-center">Update Profile Photo</h3>
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="action" value="update_profile_image">
            <div id="drop-zone" class="border-2 border-dashed border-slate-200 rounded-2xl p-10 text-center hover:border-blue-400 hover:bg-blue-50/30 transition-all relative group">
                <input type="file" name="profile_image" id="profile_image_input" class="absolute inset-0 opacity-0 cursor-pointer z-10" accept="image/*" required>
                <div id="image-preview-container" class="space-y-4 pointer-events-none">
                    <div class="w-24 h-24 bg-slate-100 rounded-full mx-auto flex items-center justify-center text-slate-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-slate-600">Click or Drag Image Here</p>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeImageModal()" class="flex-1 px-6 py-4 bg-slate-100 text-slate-600 font-black text-[10px] uppercase rounded-xl">Cancel</button>
                <button type="submit" class="flex-1 px-6 py-4 bg-blue-600 text-white font-black text-[10px] uppercase rounded-xl">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT PROFILE -->
<div id="profile-modal" class="fixed inset-0 z-[9999] bg-slate-950/60 backdrop-blur-sm flex items-center justify-center hidden opacity-0 transition-opacity duration-300 p-4">
    <div class="bg-white w-full max-w-lg rounded-[2rem] p-8 shadow-2xl transform scale-95 transition-transform duration-300">
        <h3 class="text-xl font-black text-slate-900 tracking-tighter mb-6">Edit Profile</h3>
        <form method="POST" class="space-y-5">
            <input type="hidden" name="action" value="edit_profile">
            <input type="text" name="full_name" required value="<?= htmlspecialchars($user['full_name']) ?>" placeholder="Full Name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
            <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>" placeholder="Email" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
            <div class="grid grid-cols-2 gap-5">
                <input type="tel" name="phone" required value="<?= htmlspecialchars($user['phone']) ?>" placeholder="Phone" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
                <input type="tel" name="alt_phone" value="<?= htmlspecialchars($user['alt_phone'] ?? '') ?>" placeholder="Alt Phone" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
            </div>
            <div class="flex gap-3 pt-6 border-t border-slate-100">
                <button type="button" onclick="closeProfileModal()" class="flex-1 px-8 py-4 bg-slate-100 text-slate-600 font-black text-[10px] uppercase rounded-xl">Cancel</button>
                <button type="submit" class="flex-1 bg-blue-600 text-white font-black text-[10px] uppercase rounded-xl py-4 shadow-xl">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: ADDRESS -->
<div id="address-modal" class="fixed inset-0 z-[9999] bg-slate-950/60 backdrop-blur-sm flex items-center justify-center hidden opacity-0 transition-opacity duration-300 p-4">
    <div class="bg-white w-full max-w-3xl rounded-[2rem] shadow-2xl transform scale-95 transition-transform duration-300 overflow-y-auto max-h-[90vh]">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center sticky top-0 bg-white/90 backdrop-blur-md">
            <h3 id="modal-title" class="text-xl font-black text-slate-900 tracking-tighter">Add Address</h3>
            <button onclick="closeAddressModal()" class="text-slate-400 hover:text-slate-900">✕</button>
        </div>
        <form method="POST" class="p-8 space-y-6">
            <input type="hidden" name="action" id="modal-action" value="add_address">
            <input type="hidden" name="address_id" id="modal-address-id" value="">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <select name="address_type" id="modal-address_type" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
                    <option value="Home">Home</option><option value="Office">Office</option><option value="Other">Other</option>
                </select>
                <input type="text" name="contact_name" id="modal-contact_name" required placeholder="Contact Name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
                <input type="tel" name="contact_phone" id="modal-contact_phone" required placeholder="Contact Phone" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
            </div>
            <input type="text" name="address_line1" id="modal-address_line1" required placeholder="Address Line 1" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
            <div class="grid grid-cols-3 gap-5">
                <input type="text" name="city" id="modal-city" required placeholder="City" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
                <input type="text" name="state" id="modal-state" required placeholder="State" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
                <input type="text" name="pincode" id="modal-pincode" required placeholder="Pincode" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-5 py-4 focus:outline-none focus:border-blue-600">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_default" id="modal-is_default" value="1" class="w-5 h-5"> <label for="modal-is_default" class="text-sm font-bold text-slate-700">Set as Default</label>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-black text-xs uppercase py-5 rounded-2xl shadow-xl hover:bg-slate-900 active:scale-95 transition-all">Save Address</button>
        </form>
    </div>
</div>

<script>
    const fileInput = document.getElementById('profile_image_input');
    const previewContainer = document.getElementById('image-preview-container');
    const dropZone = document.getElementById('drop-zone');

    // --- Unified File Handler for Preview ---
    function handleFile(file) {
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.innerHTML = `
                    <div class="relative inline-block">
                        <img src="${e.target.result}" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-white shadow-xl ring-4 ring-blue-50">
                        <div class="absolute -bottom-2 -right-2 bg-blue-600 text-white p-1.5 rounded-full shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs font-black text-blue-600 uppercase tracking-widest mt-2">Image Selected!</p>
                `;
            }
            reader.readAsDataURL(file);
        }
    }

    // Input Change
    fileInput.addEventListener('change', function() { handleFile(this.files[0]); });

    // Drag & Drop
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => { e.preventDefault(); dropZone.classList.add('border-blue-500', 'bg-blue-50/50'); }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => { e.preventDefault(); dropZone.classList.remove('border-blue-500', 'bg-blue-50/50'); }, false);
    });

    dropZone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files; // Assign files to the hidden input
            handleFile(files[0]);
        }
    });

    // Modal Helpers
    function openImageModal() { const m = document.getElementById('image-modal'); m.classList.remove('hidden'); setTimeout(() => { m.classList.remove('opacity-0'); m.querySelector('div').classList.remove('scale-95'); }, 10); document.body.style.overflow = 'hidden'; }
    function closeImageModal() { const m = document.getElementById('image-modal'); m.classList.add('opacity-0'); m.querySelector('div').classList.add('scale-95'); setTimeout(() => { m.classList.add('hidden'); document.body.style.overflow = ''; }, 300); }
    function openProfileModal() { const m = document.getElementById('profile-modal'); m.classList.remove('hidden'); setTimeout(() => { m.classList.remove('opacity-0'); m.querySelector('div').classList.remove('scale-95'); }, 10); document.body.style.overflow = 'hidden'; }
    function closeProfileModal() { const m = document.getElementById('profile-modal'); m.classList.add('opacity-0'); m.querySelector('div').classList.add('scale-95'); setTimeout(() => { m.classList.add('hidden'); document.body.style.overflow = ''; }, 300); }
    function openAddressModal(mode, data = null) {
        const m = document.getElementById('address-modal');
        document.getElementById('modal-action').value = 'add_address';
        document.getElementById('modal-address-id').value = '';
        if (mode === 'edit' && data) {
            document.getElementById('modal-title').innerText = 'Edit Address';
            document.getElementById('modal-action').value = 'edit_address';
            document.getElementById('modal-address-id').value = data.id;
            document.getElementById('modal-address_type').value = data.address_type;
            document.getElementById('modal-contact_name').value = data.contact_name;
            document.getElementById('modal-contact_phone').value = data.contact_phone;
            document.getElementById('modal-address_line1').value = data.address_line1;
            document.getElementById('modal-city').value = data.city;
            document.getElementById('modal-state').value = data.state;
            document.getElementById('modal-pincode').value = data.pincode;
            document.getElementById('modal-is_default').checked = (data.is_default == 1);
        }
        m.classList.remove('hidden');
        setTimeout(() => { m.classList.remove('opacity-0'); m.querySelector('div').classList.remove('scale-95'); }, 10);
        document.body.style.overflow = 'hidden';
    }
    function closeAddressModal() { const m = document.getElementById('address-modal'); m.classList.add('opacity-0'); m.querySelector('div').classList.add('scale-95'); setTimeout(() => { m.classList.add('hidden'); document.body.style.overflow = ''; }, 300); }
    
    window.addEventListener('click', (e) => {
        if (e.target.id === 'image-modal') closeImageModal();
        if (e.target.id === 'profile-modal') closeProfileModal();
        if (e.target.id === 'address-modal') closeAddressModal();
    });
</script>

<?php include '../includes/footer.php'; ?>