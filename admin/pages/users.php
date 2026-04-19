<?php // File Path: pages/users.php ?>
<?php
include_once '../includes/config.php';

// --- CRUD LOGIC START ---
$message = "";
$error = "";
$upload_dir = '../../uploads/user-profiles/';
$display_path = '../uploads/user-profiles/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 1. Handle Delete User
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Cleanup Image
    $stmt_img = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $img_res = $stmt_img->get_result()->fetch_assoc();
    if ($img_res && !empty($img_res['profile_image'])) {
        if (file_exists($upload_dir . $img_res['profile_image'])) {
            unlink($upload_dir . $img_res['profile_image']);
        }
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: users?success=deleted");
        exit;
    }
}

// 2. Handle Add / Update User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_user'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $alt_phone = mysqli_real_escape_string($conn, $_POST['alt_phone']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password_raw = $_POST['password'];
    
    $profile_image = mysqli_real_escape_string($conn, $_POST['existing_image'] ?? '');
    if (!empty($_POST['image_base64'])) {
        $base64_string = $_POST['image_base64'];
        $data = explode(',', $base64_string);
        if (isset($data[1])) {
            $image_data = base64_decode($data[1]);
            $filename = 'user-' . time() . '.webp';
            if (file_put_contents($upload_dir . $filename, $image_data)) {
                $profile_image = $filename; 
            }
        }
    }

    // Validation
    $check_stmt = $conn->prepare($id > 0 ? "SELECT id FROM users WHERE (email = ? OR phone = ?) AND id != ?" : "SELECT id FROM users WHERE email = ? OR phone = ?");
    if ($id > 0) { $check_stmt->bind_param("ssi", $email, $phone, $id); } else { $check_stmt->bind_param("ss", $email, $phone); }
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows > 0) {
        $error = "Error: Email or Phone is already in use.";
    } else {
        if ($id > 0) {
            if (!empty($password_raw)) {
                $hashed = password_hash($password_raw, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET full_name=?, email=?, phone=?, alt_phone=?, profile_image=?, password=?, role=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssssi", $full_name, $email, $phone, $alt_phone, $profile_image, $hashed, $role, $id);
            } else {
                $sql = "UPDATE users SET full_name=?, email=?, phone=?, alt_phone=?, profile_image=?, role=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssi", $full_name, $email, $phone, $alt_phone, $profile_image, $role, $id);
            }
        } else {
            $hashed = password_hash($password_raw, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (full_name, email, phone, alt_phone, profile_image, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $full_name, $email, $phone, $alt_phone, $profile_image, $hashed, $role);
        }

        if ($stmt->execute()) {
            header("Location: users?success=saved");
            exit;
        }
    }
}

// Messaging
if (isset($_GET['success'])) $message = "User database updated successfully!";

// 3. Search & Filter
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$role_f = mysqli_real_escape_string($conn, $_GET['role'] ?? '');
$where = [];
if (!empty($search)) $where[] = "(full_name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
if (!empty($role_f)) $where[] = "role = '$role_f'";
$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

// Fetch Users with Address Count
$users = $conn->query("
    SELECT u.*, 
    (SELECT COUNT(*) FROM user_addresses WHERE user_id = u.id) as addr_count 
    FROM users u $where_sql 
    ORDER BY created_at DESC
");

$pageTitle = "User Management | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen flex flex-col transition-all">
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/60 px-4 sm:px-10 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-soft">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <div>
                <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">CRM</h2>
                <p class="text-base sm:text-lg font-bold text-slate-800 tracking-tight mt-1">Users & Staff</p>
            </div>
        </div>
        <button onclick="openSlideOver()" class="bg-blue-600 text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">+ Create User</button>
    </header>

    <div class="p-4 sm:p-10 space-y-8">
        <?php if($message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Filter Bar -->
        <div class="bg-white p-4 rounded-[2rem] border border-slate-100 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name, email..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3 text-xs font-bold focus:bg-white focus:border-blue-500 transition-all outline-none">
                <select name="role" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3 text-xs font-bold focus:bg-white outline-none">
                    <option value="">All Types</option>
                    <option value="customer" <?php echo $role_f == 'customer' ? 'selected' : ''; ?>>Customer</option>
                    <option value="admin" <?php echo $role_f == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-2xl text-xs font-black uppercase tracking-widest">Apply</button>
                    <a href="users" class="bg-slate-100 text-slate-500 p-3 rounded-2xl hover:bg-slate-200">Reset</a>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="px-8 py-5">Identity</th>
                            <th class="px-8 py-5 hidden md:table-cell">Account</th>
                            <th class="px-8 py-5">Role</th>
                            <th class="px-8 py-5">Addresses</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php while($row = $users->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl overflow-hidden bg-slate-100 border-2 border-white shadow-sm">
                                        <?php if($row['profile_image']): ?>
                                            <img src="<?php echo $display_path . $row['profile_image']; ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center bg-blue-50 text-blue-600 font-black text-xs"><?php echo strtoupper(substr($row['full_name'], 0, 2)); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 text-sm"><?php echo $row['full_name']; ?></p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">ID: #<?php echo $row['id']; ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 hidden md:table-cell">
                                <p class="text-xs font-bold text-slate-700"><?php echo $row['email']; ?></p>
                                <p class="text-[10px] text-slate-400 mt-1"><?php echo $row['phone']; ?></p>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest ring-1 <?php echo $row['role'] == 'admin' ? 'bg-purple-50 text-purple-600 ring-purple-500/10' : 'bg-blue-50 text-blue-600 ring-blue-500/10'; ?>"><?php echo $row['role']; ?></span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-xs font-black text-slate-900"><?php echo $row['addr_count']; ?></span>
                                <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest ml-1">Entries</span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <?php 
                                        $uid = $row['id'];
                                        $addr_res = $conn->query("SELECT * FROM user_addresses WHERE user_id = $uid ORDER BY is_default DESC");
                                        $row['addresses'] = $addr_res->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <button onclick='editUser(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></button>
                                    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- User Detail Slide-over -->
    <div id="slideOver" class="fixed inset-0 z-50 overflow-hidden hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeSlideOver()"></div>
        <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
            <div id="slideOverContent" class="w-screen max-w-2xl translate-x-full transition-transform duration-500 bg-white shadow-2xl">
                <div class="flex h-full flex-col">
                    <!-- Header -->
                    <div class="p-8 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-black text-slate-900 tracking-tight" id="formTitle">Manage User</h2>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Profile & Data Control</p>
                        </div>
                        <button onclick="closeSlideOver()" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                    </div>

                    <!-- Tabs -->
                    <div class="flex items-center gap-2 bg-slate-50 p-2 mx-8 mt-6 rounded-2xl">
                        <button onclick="switchUserTab('profile')" id="btn-profile" class="flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-white text-blue-600 shadow-sm">User Profile</button>
                        <button onclick="switchUserTab('addresses')" id="btn-addresses" class="flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-400 hover:text-slate-600">Saved Addresses</button>
                    </div>

                    <!-- Scroll Content -->
                    <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                        <!-- TAB: PROFILE -->
                        <div id="tab-profile">
                            <form method="POST" id="userForm" class="space-y-8">
                                <input type="hidden" name="id" id="u_id">
                                <input type="hidden" name="image_base64" id="u_image_base64">
                                <input type="hidden" name="existing_image" id="u_existing_image">
                                
                                <div class="flex flex-col items-center gap-4 py-4">
                                    <div class="w-32 h-32 rounded-[2.5rem] bg-slate-50 border-2 border-dashed border-slate-200 overflow-hidden relative group">
                                        <img id="imagePreview" src="https://placehold.co/200x200?text=Avatar" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer" onclick="document.getElementById('imageUpload').click()"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                                    </div>
                                    <input type="file" id="imageUpload" accept="image/*" class="hidden">
                                    <p id="uploadStatus" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Profile Visual</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div class="sm:col-span-2">
                                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Full Name</label>
                                        <input type="text" name="full_name" id="u_name" required placeholder="e.g. Rahul Sharma" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Email</label>
                                        <input type="email" name="email" id="u_email" required placeholder="e.g. rahul@example.com" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Account Role</label>
                                        <select name="role" id="u_role" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                            <option value="customer">Customer</option>
                                            <option value="admin">Administrator</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Phone</label>
                                        <input type="text" name="phone" id="u_phone" required placeholder="e.g. 9876543210" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Alternate Phone</label>
                                        <input type="text" name="alt_phone" id="u_alt" placeholder="Optional secondary phone..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1">Password</label>
                                        <input type="password" name="password" id="u_pass" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold focus:bg-white outline-none">
                                        <p class="text-[9px] text-slate-400 font-bold mt-2 ml-1 uppercase" id="pass_hint">Leave blank on edit to keep current</p>
                                    </div>
                                </div>
                                <button type="submit" name="save_user" class="w-full bg-blue-600 text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition-all">Save Account</button>
                            </form>
                        </div>

                        <!-- TAB: ADDRESSES -->
                        <div id="tab-addresses" class="hidden space-y-6">
                            <div id="address-list" class="space-y-4">
                                <!-- JS Injected Items -->
                            </div>
                            <div id="no-address" class="text-center py-20 hidden">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                                <p class="text-xs font-black text-slate-400 uppercase tracking-widest">No addresses found</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const slideOver = document.getElementById('slideOver');
    const slideOverContent = document.getElementById('slideOverContent');
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const base64Input = document.getElementById('u_image_base64');
    const uploadStatus = document.getElementById('uploadStatus');

    function openSlideOver() {
        document.getElementById('userForm').reset();
        document.getElementById('u_id').value = '';
        document.getElementById('u_existing_image').value = '';
        imagePreview.src = 'https://placehold.co/200x200?text=Avatar';
        base64Input.value = '';
        document.getElementById('formTitle').innerText = 'Create New User';
        document.getElementById('u_pass').required = true;
        document.getElementById('pass_hint').classList.add('hidden');
        switchUserTab('profile');
        slideOver.classList.remove('hidden');
        setTimeout(() => { slideOverContent.classList.remove('translate-x-full'); }, 10);
    }

    function closeSlideOver() {
        slideOverContent.classList.add('translate-x-full');
        setTimeout(() => { slideOver.classList.add('hidden'); }, 500);
    }

    function switchUserTab(tab) {
        document.getElementById('tab-profile').classList.toggle('hidden', tab !== 'profile');
        document.getElementById('tab-addresses').classList.toggle('hidden', tab !== 'addresses');
        
        document.getElementById('btn-profile').className = tab === 'profile' ? 'flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-white text-blue-600 shadow-sm' : 'flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-400 hover:text-slate-600';
        document.getElementById('btn-addresses').className = tab === 'addresses' ? 'flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-white text-blue-600 shadow-sm' : 'flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-400 hover:text-slate-600';
    }

    function editUser(data) {
        openSlideOver();
        document.getElementById('formTitle').innerText = 'Edit User Directory';
        document.getElementById('u_id').value = data.id;
        document.getElementById('u_name').value = data.full_name;
        document.getElementById('u_email').value = data.email;
        document.getElementById('u_phone').value = data.phone;
        document.getElementById('u_alt').value = data.alt_phone || '';
        document.getElementById('u_role').value = data.role;
        document.getElementById('u_pass').required = false;
        document.getElementById('pass_hint').classList.remove('hidden');
        
        if (data.profile_image) {
            document.getElementById('u_existing_image').value = data.profile_image;
            imagePreview.src = '../uploads/user-profiles/' + data.profile_image;
        }

        // Handle Addresses
        const list = document.getElementById('address-list');
        const empty = document.getElementById('no-address');
        list.innerHTML = '';
        if (data.addresses && data.addresses.length > 0) {
            empty.classList.add('hidden');
            data.addresses.forEach(addr => {
                const card = document.createElement('div');
                card.className = "bg-slate-50 p-6 rounded-3xl border border-slate-100 group relative";
                card.innerHTML = `
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-lg bg-blue-100 text-blue-700 text-[9px] font-black uppercase tracking-widest">${addr.address_type}</span>
                        ${addr.is_default == 1 ? '<span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest">★ Default</span>' : ''}
                    </div>
                    <p class="text-sm font-black text-slate-900">${addr.contact_name}</p>
                    <p class="text-xs font-bold text-slate-500 mt-1">${addr.contact_phone}</p>
                    <div class="mt-4 pt-4 border-t border-slate-200/60">
                        <p class="text-[11px] font-medium text-slate-600 leading-relaxed">
                            ${addr.address_line1}, ${addr.address_line2 || ''}<br>
                            ${addr.landmark ? 'Landmark: ' + addr.landmark + '<br>' : ''}
                            ${addr.city}, ${addr.state} - <span class="font-black">${addr.pincode}</span>
                        </p>
                    </div>
                `;
                list.appendChild(card);
            });
        } else {
            empty.classList.remove('hidden');
        }
    }

    imageUpload.addEventListener('change', async (event) => {
        const file = event.target.files[0];
        if (!file) return;
        uploadStatus.innerText = 'Optimizing...';
        const options = { maxSizeMB: 0.2, maxWidthOrHeight: 500, useWebWorker: true, fileType: 'image/webp' };
        try {
            const compressedFile = await imageCompression(file, options);
            const reader = new FileReader();
            reader.readAsDataURL(compressedFile);
            reader.onloadend = () => {
                base64Input.value = reader.result;
                imagePreview.src = reader.result;
                uploadStatus.innerText = 'WebP Ready';
            };
        } catch (error) { uploadStatus.innerText = 'Error'; }
    });
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
</style>

<?php include '../includes/footer.php'; ?>