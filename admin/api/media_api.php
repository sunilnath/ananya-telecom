<?php
// admin/api/media_api.php
// 🚀 FIXED: Switched from mysqli ($conn) to PDO ($pdo) to match project structure

error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't show errors in production, return JSON instead

session_start();

// Database connection include karte hain
require_once '../../includes/config.php';
require_once '../../includes/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$response = ['status' => 'error', 'message' => 'Invalid action'];

try {
    if ($action === 'get_library') {
        $limit = 18; // 3 rows of 6
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * $limit;
        $search = trim($_GET['search'] ?? '');
        
        $where = "";
        $params = [];
        
        if (!empty($search)) {
            $where = "WHERE filename LIKE :search OR alt_text LIKE :search";
            $params['search'] = "%$search%";
        }
        
        // Total count for pagination
        $countQuery = "SELECT COUNT(*) FROM media $where";
        $stmtCount = $pdo->prepare($countQuery);
        $stmtCount->execute($params);
        $total_items = $stmtCount->fetchColumn();
        $total_pages = ceil($total_items / $limit);
        
        // Fetch items
        $query = "SELECT * FROM media $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response = [
            'status' => 'success', 
            'items' => $items, 
            'total_pages' => $total_pages, 
            'current_page' => $page,
            'total_items' => $total_items
        ];
    }

    if ($action === 'upload') {
        $folder = preg_replace('/[^A-Za-z0-9_-]/', '', $_POST['folder'] ?: 'products');
        $base64_data = $_POST['image_data'] ?? '';
        
        // Root path calculation
        $target_dir = __DIR__ . '/../../uploads/' . $folder . '/';
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

        $data = explode(',', $base64_data);
        if (isset($data[1])) {
            $image_binary = base64_decode($data[1]);
            $filename = 'file-' . time() . '-' . rand(100, 999) . '.webp';
            
            if (file_put_contents($target_dir . $filename, $image_binary)) {
                $size_kb = round(strlen($image_binary) / 1024, 2) . ' KB';
                
                $stmt = $pdo->prepare("INSERT INTO media (filename, alt_text, folder_path, file_size, file_type) VALUES (?, '', ?, ?, 'image/webp')");
                $stmt->execute([$filename, $folder, $size_kb]);
                
                $response = ['status' => 'success', 'filename' => $folder . '/' . $filename];
            } else {
                $response = ['status' => 'error', 'message' => 'Failed to write file to disk'];
            }
        } else {
            $response = ['status' => 'error', 'message' => 'Invalid image data'];
        }
    }
} catch (Exception $e) {
    $response = ['status' => 'error', 'message' => 'Internal Server Error: ' . $e->getMessage()];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;