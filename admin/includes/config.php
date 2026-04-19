<?php // File Path: includes/config.php ?>
<?php
$host = "localhost";
$user = "ananya";
$pass = "ananya";
$db   = "ananya";
define('SITE_LINK', 'https://ananyatelecom.com');

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Fetch Site Settings into a global array
$site_settings = [];
$settings_query = $conn->query("SELECT * FROM site_settings");
while($row = $settings_query->fetch_assoc()){
    $site_settings[$row['setting_key']] = $row['setting_value'];
}

// Helper function for currency
function formatINR($number) {
    return '₹' . number_format($number, 0, '.', ',');
}

// Helper for relative time (e.g. 10 mins ago)
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) return "Just now";
    if ($diff < 3600) return round($diff/60) . " mins ago";
    if ($diff < 86400) return round($diff/3600) . " hours ago";
    return date('d M', $time);
}
?>