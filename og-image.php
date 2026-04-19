<?php
// og-image.php
// Creates an Ultra-Premium 1200x630 OpenGraph Banner for products
// Advanced Level: Connects directly to DB, and CACHES the output for Lightning Speed!

// 🚀 MAGIC FIX: Turn off error reporting to screen so it doesn't corrupt image binary data
error_reporting(0);
ini_set('display_errors', 0);
ob_start(); // Start output buffering

// 1. Get Inputs
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$raw_title = isset($_GET['title']) ? trim($_GET['title']) : '';
$raw_price = isset($_GET['price']) ? trim($_GET['price']) : '';
$raw_img = isset($_GET['img']) ? trim($_GET['img']) : '';

// ==========================================
// ⚡ ULTRA-FAST CACHING SYSTEM ⚡
// ==========================================
$cache_dir = __DIR__ . '/uploads/og_cache';
if (!is_dir($cache_dir)) {
    @mkdir($cache_dir, 0755, true); // Create cache folder if it doesn't exist
}

// Generate a unique fingerprint for this specific request (Added v2 to auto-refresh old cached images)
$cache_hash = md5($slug . '_' . $raw_title . '_' . $raw_price . '_' . $raw_img . '_v2');
$cache_file = $cache_dir . '/og_' . $cache_hash . '.png';

// IF IMAGE IS ALREADY GENERATED, SERVE IT DIRECTLY (100x FASTER!)
if (file_exists($cache_file)) {
    ob_clean();
    header('Content-Type: image/png');
    header('Cache-Control: max-age=604800, public');
    readfile($cache_file);
    exit;
}
// ==========================================

// Include DB for live data fetching if cache is missed
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// Fallback Variables
$title = 'Ananya Telecom - Premium Mobile Store';
$price = '';
$reg_price = '';
$discount = 0;
$img_url = '';
$brand_name = 'ANANYA TELECOM';
$specs = [];

// 2. Fetch Complete Details from DB if slug is present
if (!empty($slug)) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, b.name as brand_name, pi.image_url 
            FROM products p 
            LEFT JOIN brands b ON p.brand_id = b.id 
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
            WHERE p.slug = ? LIMIT 1
        ");
        $stmt->execute([$slug]);
        $product = $stmt->fetch();

        if ($product) {
            $title = $product['name'];
            $brand_name = !empty($product['brand_name']) ? strtoupper($product['brand_name']) : 'ANANYA TELECOM';
            $img_url = $product['image_url'];
            
            // Pricing Logic
            $price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['regular_price'];
            if ($product['sale_price'] > 0 && $product['regular_price'] > $product['sale_price']) {
                $reg_price = $product['regular_price'];
                $discount = round((($reg_price - $price) / $reg_price) * 100);
            }

            // Fetch Top 3 Specs for the banner
            $stmtSpec = $pdo->prepare("SELECT spec_key, spec_value FROM product_specifications WHERE product_id = ? ORDER BY sort_order ASC LIMIT 3");
            $stmtSpec->execute([$product['id']]);
            $specs = $stmtSpec->fetchAll();
        }
    } catch (Exception $e) {
        // Silently fail and use fallback data
    }
} else {
    // Support for old GET parameters just in case
    $title = $raw_title ?: $title;
    $price = $raw_price ?: '';
    $img_url = $raw_img ?: '';
}

// Clean the title from extra SEO junk
$title = preg_replace('/Buy | \| Best Price at Ananya Telecom| at Ananya Telecom/i', '', $title);

// 3. Setup Canvas
$width = 1200;
$height = 630;
$image = imagecreatetruecolor($width, $height);

// Enable Alpha Blending for transparent PNGs
imagealphablending($image, true);
imagesavealpha($image, true);

// 4. Define Premium Colors
$color_dark_bg   = imagecolorallocate($image, 2, 6, 23);     // slate-950 (Very Dark Left)
$color_light_bg  = imagecolorallocate($image, 248, 250, 252);// slate-50 (Crisp Right)
$color_white     = imagecolorallocate($image, 255, 255, 255);
$color_blue      = imagecolorallocate($image, 37, 99, 235);  // blue-600
$color_emerald   = imagecolorallocate($image, 16, 185, 129); // emerald-500
$color_red       = imagecolorallocate($image, 239, 68, 68);  // red-500 (For Badge)
$color_slate_400 = imagecolorallocate($image, 148, 163, 184);
$color_slate_500 = imagecolorallocate($image, 100, 116, 139);

// 5. Draw Split Background (Dark 65%, Light 35%)
$split_x = 750;
imagefilledrectangle($image, 0, 0, $split_x, $height, $color_dark_bg);
imagefilledrectangle($image, $split_x, 0, $width, $height, $color_light_bg);

// Top Accent Line
imagefilledrectangle($image, 0, 0, $width, 10, $color_blue); 

// 6. Load EXACT Fonts from your server
$font_bold  = __DIR__ . '/assets/fonts/static/Inter_28pt-Bold.ttf';
$font_black = __DIR__ . '/assets/fonts/static/Inter_28pt-Black.ttf';
$font_med   = __DIR__ . '/assets/fonts/static/Inter_28pt-Medium.ttf';

// Function to wrap text automatically based on width
function wrapText($fontSize, $fontFace, $string, $maxWidth) {
    $ret = "";
    $arr = explode(' ', $string);
    foreach ($arr as $word) {
        $teststring = $ret . ' ' . $word;
        $testbox = @imagettfbbox($fontSize, 0, $fontFace, $teststring);
        if ($testbox && $testbox[2] > $maxWidth) {
            $ret .= ($ret == "" ? "" : "\n") . $word;
        } else {
            $ret .= ($ret == "" ? "" : ' ') . $word;
        }
    }
    return ltrim($ret);
}

// 7. Draw Text Content
if (file_exists($font_bold)) {
    // Brand Name (Top Left)
    @imagettftext($image, 16, 0, 60, 80, $color_blue, $font_black, $brand_name);

    // 🚀 FIXED: Smart Visual Truncation (Max 2 Lines)
    $wrapped_title = wrapText(40, $font_black, $title, 640);
    $title_lines = explode("\n", $wrapped_title);
    
    if (count($title_lines) > 2) {
        // Force limit to 2 lines and add ellipsis
        $wrapped_title = $title_lines[0] . "\n" . $title_lines[1] . "...";
        $lines = 2;
    } else {
        $lines = count($title_lines);
    }
    
    $title_y = 140; 
    @imagettftext($image, 40, 0, 60, $title_y, $color_white, $font_black, $wrapped_title);

    // Draw Specs as Bullet Points (Dynamic positioning based on title lines)
    $spec_y = $title_y + ($lines * 60) + 30; // Added safe gap
    if (!empty($specs)) {
        foreach($specs as $spec) {
            $spec_text = "• " . strtoupper($spec['spec_key']) . ": " . $spec['spec_value'];
            // Trim long specs
            if(strlen($spec_text) > 45) $spec_text = substr($spec_text, 0, 42) . '...';
            @imagettftext($image, 18, 0, 60, $spec_y, $color_slate_400, $font_med, $spec_text);
            $spec_y += 35;
        }
    }

    // Price Tag Section (Fixed securely at the bottom)
    $price_y = 510;
    if (!empty($price)) {
        $price_text = "Rs " . number_format((float)$price);
        @imagettftext($image, 40, 0, 60, $price_y, $color_emerald, $font_black, $price_text);
        
        // Calculate width of Sale Price to position Regular Price next to it
        $bbox_price = @imagettfbbox(40, 0, $font_black, $price_text);
        $price_w = $bbox_price[2] - $bbox_price[0];
        
        // Draw Regular Price & Strikethrough if discount exists
        if (!empty($reg_price) && $discount > 0) {
            $reg_text = "Rs " . number_format((float)$reg_price);
            $reg_x = 60 + $price_w + 30;
            @imagettftext($image, 22, 0, $reg_x, $price_y - 4, $color_slate_500, $font_med, $reg_text);
            
            // Strikethrough Line
            $bbox_reg = @imagettfbbox(22, 0, $font_med, $reg_text);
            $reg_w = $bbox_reg[2] - $bbox_reg[0];
            $line_y = $price_y - 12;
            imagefilledrectangle($image, $reg_x - 2, $line_y - 1, $reg_x + $reg_w + 2, $line_y + 2, $color_slate_500);

            // Discount Badge (Red Box)
            $badge_x = $reg_x + $reg_w + 25;
            $badge_text = $discount . "% OFF";
            $bbox_badge = @imagettfbbox(16, 0, $font_bold, $badge_text);
            $badge_w = $bbox_badge[2] - $bbox_badge[0];
            
            imagefilledrectangle($image, $badge_x, $price_y - 35, $badge_x + $badge_w + 20, $price_y + 5, $color_red);
            @imagettftext($image, 16, 0, $badge_x + 10, $price_y - 10, $color_white, $font_bold, $badge_text);
        }
    }

    // Website URL (Bottom Left)
    @imagettftext($image, 16, 0, 60, 580, $color_slate_500, $font_med, "Shop securely at ananyatelecom.com");

} else {
    // Strict Fallback if fonts somehow fail
    imagestring($image, 5, 60, 100, $brand_name, $color_blue);
    imagestring($image, 5, 60, 200, substr($title, 0, 50), $color_white);
    if (!empty($price)) imagestring($image, 5, 60, 300, "Price: Rs " . $price, $color_emerald);
    imagestring($image, 5, 60, 500, "ananyatelecom.com", $color_slate_400);
}

// 8. Add Product Image (100% Reliable Local Fetch)
if (!empty($img_url)) {
    $local_path = __DIR__ . '/uploads/products/' . basename($img_url);
    
    // Check if it's a URL (fallback) or local
    if (file_exists($local_path)) {
        $img_data = file_get_contents($local_path);
    } elseif (filter_var($img_url, FILTER_VALIDATE_URL)) {
        // Fallback to cURL if it's an external URL
        $ch = curl_init($img_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $img_data = curl_exec($ch);
        curl_close($ch);
    } else {
        $img_data = false;
    }
    
    if ($img_data) {
        $product_img = @imagecreatefromstring($img_data);
        
        if ($product_img) {
            $p_width = imagesx($product_img);
            $p_height = imagesy($product_img);
            
            // Max bounds for the right-side image box
            $max_w = 380;
            $max_h = 500;
            
            if ($p_width > $p_height) {
                $new_w = $max_w;
                $new_h = ($p_height / $p_width) * $max_w;
            } else {
                $new_h = $max_h;
                $new_w = ($p_width / $p_height) * $max_h;
            }
            
            // Center the image in the right pane
            $dst_x = $split_x + ((($width - $split_x) - $new_w) / 2);
            $dst_y = (($height - $new_h) / 2);
            
            // Add a subtle shadow effect under the phone
            $shadow_color = imagecolorallocatealpha($image, 0, 0, 0, 110);
            @imagefilledellipse($image, $dst_x + ($new_w/2), $dst_y + $new_h - 10, $new_w - 80, 25, $shadow_color);
            
            // Copy Product Image onto Canvas
            @imagecopyresampled($image, $product_img, $dst_x, $dst_y, 0, 0, $new_w, $new_h, $p_width, $p_height);
            imagedestroy($product_img);
        }
    }
}

// 🚀 Clear any output buffers before sending headers
if (ob_get_length()) {
    ob_clean(); 
}

// 9. Send headers
header('Content-Type: image/png');
header('Cache-Control: max-age=604800, public'); // Cache for 1 week in browser

// ⚡ Save the generated image to cache folder so next request is instant
imagepng($image, $cache_file);

// Output image to browser
imagepng($image);

// Free up memory
imagedestroy($image);