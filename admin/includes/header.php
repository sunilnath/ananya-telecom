<?php // File Path: includes/header.php ?>
<?php 
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'config.php'; 

// --- SECURITY GATE ---
// If the admin_id is not set, the user is not logged in
if (!isset($_SESSION['admin_id'])) {
    // Redirect to the shop login page
    // Since pages are in /pages/ folder, we go up one level
    header("Location: login");
    exit;
}

// Set helpful variables for UI usage in nav.php or dashboard.php
$current_admin_name = $_SESSION['admin_name'] ?? 'Shop Owner';
$current_admin_img = $_SESSION['admin_img'] ?? '';

// Generate initials for the avatar (e.g., "Ananya Telecom" -> "AT")
$name_parts = explode(" ", $current_admin_name);
$admin_initials = strtoupper(($name_parts[0][0] ?? 'S') . ($name_parts[1][0] ?? 'A'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : ($site_settings['site_title'] ?? 'Ananya Telecom | Admin'); ?></title>
    
    <!-- Scripts & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Dynamic theme color from DB with fallback */
            --primary-color: <?php echo $site_settings['theme_color'] ?? '#2563eb'; ?>;
            --primary-light: <?php echo ($site_settings['theme_color'] ?? '#2563eb') . '1A'; ?>; /* 10% opacity */
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            letter-spacing: -0.01em;
        }

        /* Premium Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
            transition: all 0.3s;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }

        /* Glassmorphism sidebar */
        .glass-sidebar {
            background: rgba(2, 6, 23, 0.98);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Active Navigation */
        .nav-item-active {
            background: linear-gradient(90deg, var(--primary-light), transparent);
            border-left: 4px solid var(--primary-color);
            color: var(--primary-color) !important;
        }

        /* Card Hover Effects */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        /* Header UI Fixes */
        .header-glass {
            background: #ffffff;
        }

        #sidebar {
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .transition-soft {
            transition: all 0.3s ease;
        }

        /* Utility classes for animations */
        .animate-in { animation: animateIn 0.3s ease-out; }
        @keyframes animateIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="overflow-x-hidden">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/60 z-40 hidden lg:hidden backdrop-blur-sm transition-opacity duration-300"></div>