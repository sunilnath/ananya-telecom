<?php
// File Path: admin/index.php
session_start();
include_once 'includes/config.php';

// If already logged in, go to the dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']); // Shop ID or Phone
    $password = $_POST['password'];

    // Find the shop owner account
    $stmt = $conn->prepare("SELECT id, full_name, password, role, profile_image FROM users WHERE (email = ? OR phone = ?) AND role = 'admin' LIMIT 1");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Check password
        if (password_verify($password, $user['password'])) {
            // Save login details in session
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_img'] = $user['profile_image'];

            header("Location: dashboard");
            exit;
        } else {
            $error = "Wrong password. Please try again.";
        }
    } else {
        $error = "Shop account not found. Check your email or phone.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Login | Ananya Telecom</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .login-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); }
        .input-focus:focus { box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
    </style>
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4 sm:p-6">

    <!-- Background Lights -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-blue-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-indigo-600/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full max-w-[420px] relative z-10">
        <!-- Shop Logo -->
        <div class="text-center mb-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl shadow-2xl shadow-blue-500/20 mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-3.633L1.018 6.095A2 2 0 012.704 3h11.217a2 2 0 011.686.927L21 14.883v5.117a2 2 0 01-2 2H5a2 2 0 01-2-2V8.374"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tighter uppercase">ANANYA<span class="text-blue-500">.</span> TELECOM</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] mt-2">Store Management Login</p>
        </div>

        <!-- Login Box -->
        <div class="login-card p-8 rounded-[2.5rem] shadow-2xl animate-in fade-in zoom-in-95 duration-500 delay-150">
            <?php if($error): ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-2xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-xs font-bold text-red-400"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <!-- ID/Phone Field -->
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Email or Phone</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="identifier" required placeholder="Enter shop email or phone" class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm font-bold text-white placeholder:text-slate-600 outline-none focus:border-blue-500 focus:bg-white/[0.08] input-focus transition-all">
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Login Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" required placeholder="Enter your password" class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm font-bold text-white placeholder:text-slate-600 outline-none focus:border-blue-500 focus:bg-white/[0.08] input-focus transition-all">
                    </div>
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 transition-all active:scale-[0.98] mt-2">
                    Open Shop Panel
                </button>
            </form>
        </div>

        <!-- Protection Note -->
        <p class="text-center mt-8 text-[10px] font-bold text-slate-600 uppercase tracking-widest leading-loose px-4">
            Security Check: All logins are recorded.<br>Only the shop owner should enter here.
        </p>
    </div>

</body>
</html>