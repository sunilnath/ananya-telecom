<?php
// pages/auth.php
session_start();

// Include database & config (Adjust path if needed based on your folder structure)
require_once '../includes/config.php';
require_once '../includes/db.php';

// Agar user pehle se login hai toh account page par bhej do
if (isset($_SESSION['user_id'])) {
    header("Location: " . SITE_LINK . "/dashboard");
    exit;
}

$error = '';
$success = '';
$action = ''; // Fixed: Initialize action to prevent undefined variable PHP warnings in script tag

// Form Handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $alt_phone = trim($_POST['alt_phone'] ?? '');
        
        // New Extended Address Fields
        $address_type = trim($_POST['address_type'] ?? 'Home');
        $contact_name = trim($_POST['contact_name'] ?? '');
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $address_line1 = trim($_POST['address_line1'] ?? '');
        $address_line2 = trim($_POST['address_line2'] ?? '');
        $landmark = trim($_POST['landmark'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        
        $password = $_POST['password'] ?? '';
        $cpassword = $_POST['cpassword'] ?? '';

        // Fallback for receiver contact info if left blank
        if (empty($contact_name)) $contact_name = $name;
        if (empty($contact_phone)) $contact_phone = $phone;

        if (empty($name) || empty($email) || empty($phone) || empty($address_line1) || empty($city) || empty($state) || empty($pincode) || empty($password)) {
            $error = "Please fill all required fields.";
        } elseif ($password !== $cpassword) {
            $error = "Passwords do not match.";
        } else {
            // Check if email or phone already exists
            $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
            $stmtCheck->execute([$email, $phone]);
            if ($stmtCheck->rowCount() > 0) {
                $error = "Email or Phone number is already registered.";
            } else {
                try {
                    // Start transaction taaki dono table me data ek sath safely jaye
                    $pdo->beginTransaction();

                    // 1. Insert User (address column is removed from this table)
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmtIns = $pdo->prepare("INSERT INTO users (full_name, email, phone, alt_phone, password) VALUES (?, ?, ?, ?, ?)");
                    $stmtIns->execute([$name, $email, $phone, $alt_phone, $hashed_password]);
                    
                    // Get new user ID
                    $user_id = $pdo->lastInsertId();

                    // 2. Insert Default Address into user_addresses table using ALL fields
                    $stmtAddr = $pdo->prepare("INSERT INTO user_addresses (user_id, address_type, contact_name, contact_phone, address_line1, address_line2, landmark, city, state, pincode, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
                    $stmtAddr->execute([$user_id, $address_type, $contact_name, $contact_phone, $address_line1, $address_line2, $landmark, $city, $state, $pincode]);

                    // Commit transaction
                    $pdo->commit();
                    $success = "Registration successful! Please login.";
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    } elseif ($action === 'login') {
        $login_id = trim($_POST['login_id']); // Can be email or phone
        $password = $_POST['password'];

        if (empty($login_id) || empty($password)) {
            $error = "Please enter Email/Phone and Password.";
        } else {
            $stmtLog = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ? LIMIT 1");
            $stmtLog->execute([$login_id, $login_id]);
            $user = $stmtLog->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                
                header("Location: " . SITE_LINK . "/shop"); // Login ke baad kahan bhejna hai
                exit;
            } else {
                $error = "Invalid credentials. Please try again.";
            }
        }
    }
}

include '../includes/header.php';
include '../includes/nav.php';
?>

<div class="min-h-screen bg-slate-50 flex items-center justify-center pt-24 pb-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    
    <!-- Background Decor -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[600px] h-[600px] bg-indigo-600/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-5xl w-full bg-white rounded-[2.5rem] sm:rounded-[3rem] shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10 border border-slate-100 min-h-[650px]">
        
        <!-- Left Side: Branding / Imagery -->
        <div class="w-full md:w-5/12 bg-slate-950 text-white p-10 sm:p-14 flex flex-col justify-between relative overflow-hidden hidden md:flex">
            <div class="absolute inset-0 opacity-30">
                <img src="https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800" alt="Premium Phones" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-slate-950/20"></div>
            </div>
            <div class="relative z-10">
                <h1 class="font-black text-3xl tracking-tighter leading-none mb-2">ANANYA<span class="text-blue-500 italic">.</span></h1>
                <p class="text-[10px] font-black tracking-[0.4em] text-slate-400 uppercase">Premium Telecom</p>
            </div>
            <div class="relative z-10">
                <h2 class="text-4xl font-black mb-6 leading-tight">Join the<br>Tech Revolution.</h2>
                <p class="text-slate-400 font-medium leading-relaxed mb-8">Get exclusive access to the latest smartphones, member-only discounts, and lightning-fast delivery across the city.</p>
                <div class="flex gap-2">
                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                    <div class="w-2 h-2 rounded-full bg-white/20"></div>
                    <div class="w-2 h-2 rounded-full bg-white/20"></div>
                </div>
            </div>
        </div>

        <!-- Right Side: Forms -->
        <div class="w-full md:w-7/12 p-8 sm:p-14 bg-white relative">
            
            <!-- Alert Messages -->
            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 border border-red-100 p-4 rounded-2xl mb-6 text-sm font-bold flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="bg-emerald-50 text-emerald-600 border border-emerald-100 p-4 rounded-2xl mb-6 text-sm font-bold flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <!-- Form Toggle Headers -->
            <div class="flex items-center gap-8 border-b-2 border-slate-100 mb-10">
                <button id="tab-login" class="pb-4 text-sm sm:text-base font-black uppercase tracking-widest text-slate-900 border-b-4 border-blue-600 transition-colors">Sign In</button>
                <button id="tab-register" class="pb-4 text-sm sm:text-base font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 border-b-4 border-transparent transition-colors">Create Account</button>
            </div>

            <!-- LOGIN FORM -->
            <form id="form-login" method="POST" action="" class="space-y-6">
                <input type="hidden" name="action" value="login">
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Email or Phone Number</label>
                    <input type="text" name="login_id" required placeholder="Enter email or phone" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                </div>
                
                <div>
                    <div class="flex justify-between items-center mb-2 ml-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Password</label>
                        <a href="#" class="text-[10px] font-black text-blue-600 hover:underline uppercase tracking-widest">Forgot?</a>
                    </div>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white font-black text-xs uppercase tracking-widest py-5 rounded-[1.5rem] shadow-xl hover:bg-blue-600 active:scale-95 transition-all mt-4">
                    Secure Sign In
                </button>
            </form>


            <!-- REGISTER FORM (Hidden by default) -->
            <form id="form-register" method="POST" action="" class="space-y-5 hidden h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                <input type="hidden" name="action" value="register">
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" required placeholder="John Doe" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Primary Phone <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" required placeholder="+91 00000 00000" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Alternate Phone</label>
                        <input type="tel" name="alt_phone" placeholder="Optional" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                    </div>
                </div>

                <!-- Expanded Address Details Section -->
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <p class="text-xs font-black text-slate-900 uppercase tracking-widest mb-4 ml-2">Delivery Address Details</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Address Type</label>
                            <select name="address_type" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all appearance-none cursor-pointer">
                                <option value="Home">Home</option>
                                <option value="Office">Office</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Pincode <span class="text-red-500">*</span></label>
                            <input type="text" name="pincode" required placeholder="803202" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Contact Name</label>
                            <input type="text" name="contact_name" placeholder="Receiver's Name (Optional)" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Contact Phone</label>
                            <input type="tel" name="contact_phone" placeholder="Receiver's Phone (Optional)" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Address Line 1 <span class="text-red-500">*</span></label>
                        <input type="text" name="address_line1" required placeholder="Flat/House No., Building, Street" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Address Line 2</label>
                            <input type="text" name="address_line2" placeholder="Area, Sector, Locality" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Landmark</label>
                            <input type="text" name="landmark" placeholder="Near famous place" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-2">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">City <span class="text-red-500">*</span></label>
                            <input type="text" name="city" required placeholder="City Name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">State <span class="text-red-500">*</span></label>
                            <input type="text" name="state" required placeholder="State Name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Confirm Password <span class="text-red-500">*</span></label>
                        <input type="password" name="cpassword" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm font-bold rounded-2xl px-6 py-4 focus:outline-none focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all">
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-black text-xs uppercase tracking-widest py-5 rounded-[1.5rem] shadow-xl shadow-blue-600/20 hover:bg-slate-900 active:scale-95 transition-all mt-6">
                    Create Account
                </button>
            </form>

        </div>
    </div>
</div>

<style>
    /* Custom scrollbar for the register form if it gets too long */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const formLogin = document.getElementById('form-login');
        const formRegister = document.getElementById('form-register');

        // Logic to switch to Register
        tabRegister.addEventListener('click', () => {
            // Activate Register Tab
            tabRegister.classList.add('text-slate-900', 'border-blue-600');
            tabRegister.classList.remove('text-slate-400', 'border-transparent');
            
            // Deactivate Login Tab
            tabLogin.classList.remove('text-slate-900', 'border-blue-600');
            tabLogin.classList.add('text-slate-400', 'border-transparent');

            // Show/Hide Forms
            formLogin.classList.add('hidden');
            formRegister.classList.remove('hidden');
        });

        // Logic to switch to Login
        tabLogin.addEventListener('click', () => {
            // Activate Login Tab
            tabLogin.classList.add('text-slate-900', 'border-blue-600');
            tabLogin.classList.remove('text-slate-400', 'border-transparent');
            
            // Deactivate Register Tab
            tabRegister.classList.remove('text-slate-900', 'border-blue-600');
            tabRegister.classList.add('text-slate-400', 'border-transparent');

            // Show/Hide Forms
            formRegister.classList.add('hidden');
            formLogin.classList.remove('hidden');
        });

        <?php if($action === 'register' && $error): ?>
            // If registration failed, keep the register tab open on reload
            tabRegister.click();
        <?php endif; ?>
    });
</script>

<?php include '../includes/footer.php'; ?>