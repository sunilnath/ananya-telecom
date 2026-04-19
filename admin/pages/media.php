<?php // File Path: pages/media.php ?>
<?php
$pageTitle = "Media Library | Ananya Telecom";
include '../includes/header.php';
include '../includes/nav.php';

// --- SETTINGS & PATHS ---
$base_upload_dir = '../../uploads/'; // Server physical path
$base_display_url = '../uploads/';   // Browser display path

// --- LOGIC: DELETE MEDIA ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT filename, folder_path FROM media WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $file_to_del = $base_upload_dir . $row['folder_path'] . '/' . $row['filename'];
        if (file_exists($file_to_del)) unlink($file_to_del);
        
        $del_stmt = $conn->prepare("DELETE FROM media WHERE id = ?");
        $del_stmt->bind_param("i", $id);
        $del_stmt->execute();
        $message = "File removed successfully!";
    }
}

// --- LOGIC: UPLOAD MEDIA (AJAX/POST) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_media'])) {
    // Folder management
    $folder = !empty($_POST['custom_folder']) ? trim($_POST['custom_folder']) : ($_POST['folder'] ?: 'products');
    $folder = preg_replace('/[^A-Za-z0-9_-]/', '', $folder); 
    
    $alt = mysqli_real_escape_string($conn, $_POST['alt_text'] ?: '');
    $base64_data = $_POST['image_data']; 

    $target_dir = $base_upload_dir . $folder . '/';
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

    $data = explode(',', $base64_data);
    if (isset($data[1])) {
        $image_binary = base64_decode($data[1]);
        
        // Future-proofing: We currently optimize images to webp, but label it simply
        $filename = 'file-' . time() . '-' . rand(100, 999) . '.webp';
        $final_file_type = 'image/webp'; // This can be dynamic in future for videos/docs
        
        if (file_put_contents($target_dir . $filename, $image_binary)) {
            $size_kb = round(strlen($image_binary) / 1024, 2) . ' KB';
            $stmt = $conn->prepare("INSERT INTO media (filename, alt_text, folder_path, file_size, file_type) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $filename, $alt, $folder, $size_kb, $final_file_type);
            $stmt->execute();
            echo json_encode(['status' => 'success', 'message' => 'Uploaded!']);
            exit;
        }
    }
    echo json_encode(['status' => 'error', 'message' => 'Upload failed.']);
    exit;
}

// --- LOGIC: UPDATE MEDIA ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_media'])) {
    $id = intval($_POST['id']);
    $alt = mysqli_real_escape_string($conn, $_POST['alt_text']);
    $stmt = $conn->prepare("UPDATE media SET alt_text = ? WHERE id = ?");
    $stmt->bind_param("si", $alt, $id);
    if ($stmt->execute()) {
        $message = "Details updated!";
    } else {
        $error = "Failed to update.";
    }
}

// --- FETCH DATA ---
$folder_filter = $_GET['folder'] ?? '';
$search_q = mysqli_real_escape_string($conn, $_GET['search'] ?? '');

$where = [];
if ($folder_filter) $where[] = "folder_path = '$folder_filter'";
if ($search_q) $where[] = "(filename LIKE '%$search_q%' OR alt_text LIKE '%$search_q%')";
$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$media_list = $conn->query("SELECT * FROM media $where_sql ORDER BY id DESC");
$folders_query = $conn->query("SELECT DISTINCT folder_path FROM media ORDER BY folder_path ASC");
$existing_folders = [];
while($f = $folders_query->fetch_assoc()) {
    $existing_folders[] = $f['folder_path'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<main class="lg:ml-72 min-h-screen bg-slate-50 transition-all">
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200 px-6 py-4 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight leading-none uppercase">Media Library</h1>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Upload and manage your files</p>
            </div>
        </div>
        <button onclick="openUploadModal()" class="bg-indigo-600 text-white px-6 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl active:scale-95 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
            Add Files
        </button>
    </header>

    <div class="p-6 space-y-6">
        <?php if(isset($message)): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 p-4 rounded-2xl flex items-center gap-3 animate-in fade-in">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm"><?= $message ?></span>
            </div>
        <?php endif; ?>

        <!-- Search Bar -->
        <div class="bg-white p-4 rounded-[2rem] border border-slate-200 shadow-sm flex flex-col md:flex-row gap-4 items-center">
            <form method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4 w-full">
                <input type="text" name="search" value="<?= htmlspecialchars($search_q) ?>" placeholder="Search by name or description..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3 text-xs font-bold outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                <select name="folder" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3 text-xs font-bold outline-none cursor-pointer">
                    <option value="">All Folders</option>
                    <?php foreach($existing_folders as $folder_name): ?>
                        <option value="<?= $folder_name ?>" <?= $folder_filter == $folder_name ? 'selected' : '' ?>><?= ucfirst($folder_name) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-indigo-600 transition-all">Search</button>
                    <a href="media.php" class="bg-slate-100 text-slate-500 p-3 rounded-2xl">↺</a>
                </div>
            </form>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            <?php if($media_list->num_rows > 0): while($row = $media_list->fetch_assoc()): 
                $full_url = SITE_LINK . '/uploads/' . $row['folder_path'] . '/' . $row['filename'];
            ?>
            <div class="group bg-white p-3 rounded-[1.8rem] border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-500 relative">
                <div class="aspect-square rounded-2xl bg-slate-50 overflow-hidden flex items-center justify-center mb-3 relative">
                    <img src="<?= $base_display_url . $row['folder_path'] . '/' . $row['filename'] ?>" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button onclick="copyLink('<?= $full_url ?>')" class="w-8 h-8 bg-white text-slate-900 rounded-lg flex items-center justify-center shadow-lg active:scale-90" title="Copy URL">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                        <button onclick='editMedia(<?= json_encode($row) ?>)' class="w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center shadow-lg active:scale-90" title="Edit Info">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                    </div>
                </div>
                <div class="px-1 flex items-center justify-between">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter truncate max-w-[70%]"><?= $row['folder_path'] ?></p>
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete permanently?')" class="text-rose-400 hover:text-rose-600 transition-colors">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </a>
                </div>
            </div>
            <?php endwhile; else: ?>
                <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border border-dashed border-slate-200">
                    <p class="text-slate-400 font-bold uppercase text-xs">No files found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- MODAL: UPLOAD -->
    <div id="uploadModal" class="fixed inset-0 z-50 invisible flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-md" onclick="closeUploadModal()"></div>
        <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl relative overflow-hidden flex flex-col transform scale-95 opacity-0 transition-all duration-300" id="uploadContent">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                <h2 class="text-lg font-black text-slate-900 uppercase tracking-tight">Upload Files</h2>
                <button onclick="closeUploadModal()" class="text-slate-400 hover:text-slate-900 transition-all">✕</button>
            </div>
            <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto custom-scrollbar bg-white">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Destination Folder</label>
                            <select id="up_folder" class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-2.5 text-xs font-bold outline-none mt-1.5 focus:border-indigo-500 transition-all">
                                <option value="products">Products</option>
                                <option value="categories">Categories</option>
                                <option value="banners">Banners</option>
                                <?php foreach($existing_folders as $folder_name): ?>
                                    <?php if(!in_array($folder_name, ['products', 'categories', 'banners'])): ?>
                                        <option value="<?= $folder_name ?>"><?= ucfirst($folder_name) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="text-[9px] font-black text-indigo-600 uppercase tracking-widest ml-1">New Folder Name (Optional)</label>
                            <input type="text" id="up_custom_folder" placeholder="Example: spring-collection" class="w-full bg-indigo-50/50 border-2 border-indigo-100 rounded-xl px-4 py-2.5 text-xs font-bold outline-none mt-1.5 focus:bg-white focus:border-indigo-500 transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Description</label>
                        <input type="text" id="up_alt" placeholder="Describe these files..." class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-2.5 text-xs font-bold outline-none mt-1.5 focus:border-indigo-500 transition-all">
                    </div>
                </div>

                <div id="dropZone" class="group border-2 border-dashed border-slate-200 rounded-[1.8rem] p-8 text-center hover:border-indigo-500 hover:bg-indigo-50/40 transition-all cursor-pointer relative overflow-hidden">
                    <input type="file" id="mediaInput" multiple accept="image/*" class="hidden">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                    </div>
                    <p class="font-black text-slate-900 text-xs uppercase tracking-widest">Select Files</p>
                    <p class="text-[9px] text-slate-400 font-bold mt-1 uppercase tracking-tighter">Automatically optimized for speed</p>
                </div>

                <div id="uploadQueue" class="space-y-2"></div>
            </div>
            <div class="p-6 border-t border-slate-100 bg-slate-50 shrink-0 flex gap-3">
                <button onclick="closeUploadModal()" class="flex-1 py-3.5 text-[10px] font-black uppercase text-slate-400">Cancel</button>
                <button id="startUploadBtn" onclick="processUploads()" class="flex-[2] bg-indigo-600 text-white py-3.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl hidden active:scale-95 transition-all">Upload Now</button>
            </div>
        </div>
    </div>

    <!-- MODAL: EDIT -->
    <div id="editModal" class="fixed inset-0 z-50 invisible flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-md" onclick="closeEditModal()"></div>
        <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl relative overflow-hidden flex flex-col transform scale-95 opacity-0 transition-all duration-300" id="editContent">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                <h2 class="text-lg font-black text-slate-900 uppercase tracking-tight">Edit Details</h2>
                <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-900">✕</button>
            </div>
            <form method="POST" action="" class="p-6 space-y-6 bg-white">
                <input type="hidden" name="id" id="edit_id">
                <div class="aspect-video bg-slate-50 rounded-2xl overflow-hidden flex items-center justify-center p-4 border border-slate-100">
                    <img id="edit_preview" src="" class="max-w-full max-h-full object-contain mix-blend-multiply">
                </div>
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">File Description</label>
                    <input type="text" name="alt_text" id="edit_alt" placeholder="Update description..." class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 font-bold mt-1.5 focus:border-indigo-600 outline-none transition-all text-sm">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3.5 text-[10px] font-black uppercase text-slate-400">Cancel</button>
                    <button type="submit" name="update_media" class="flex-[2] bg-slate-900 text-white py-3.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div id="toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] flex items-center gap-3 bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl transition-all duration-500 translate-y-24 opacity-0">
        <div class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <span id="toast-msg" class="text-xs font-black uppercase tracking-widest mt-0.5">URL Copied!</span>
    </div>

</main>

<script>
    const upModal = document.getElementById('uploadModal');
    const upContent = document.getElementById('uploadContent');
    const edModal = document.getElementById('editModal');
    const edContent = document.getElementById('editContent');
    const dropZone = document.getElementById('dropZone');
    const mediaInput = document.getElementById('mediaInput');
    const queue = document.getElementById('uploadQueue');
    const startBtn = document.getElementById('startUploadBtn');

    let filesToUpload = [];

    function openUploadModal() { 
        filesToUpload = []; queue.innerHTML = ''; startBtn.classList.add('hidden');
        upModal.classList.remove('invisible'); 
        setTimeout(() => { upContent.classList.replace('opacity-0', 'opacity-100'); upContent.classList.replace('scale-95', 'scale-100'); }, 10); 
    }
    function closeUploadModal() { 
        upContent.classList.replace('opacity-100', 'opacity-0'); upContent.classList.replace('scale-100', 'scale-95');
        setTimeout(() => { upModal.classList.add('invisible'); }, 300); 
    }

    function editMedia(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_alt').value = data.alt_text || '';
        document.getElementById('edit_preview').src = '<?= $base_display_url ?>' + data.folder_path + '/' + data.filename;
        edModal.classList.remove('invisible'); 
        setTimeout(() => { edContent.classList.replace('opacity-0', 'opacity-100'); edContent.classList.replace('scale-95', 'scale-100'); }, 10);
    }
    function closeEditModal() { 
        edContent.classList.replace('opacity-100', 'opacity-0'); edContent.classList.replace('scale-100', 'scale-95');
        setTimeout(() => { edModal.classList.add('invisible'); }, 300); 
    }

    dropZone.onclick = () => mediaInput.click();
    mediaInput.onchange = (e) => {
        startBtn.classList.remove('hidden');
        for (let file of e.target.files) {
            const div = document.createElement('div');
            div.className = "flex items-center justify-between p-3 bg-slate-50 border border-slate-200 rounded-xl text-[9px] font-black uppercase";
            div.innerHTML = `<span class="truncate max-w-[180px]">${file.name}</span><span class="status text-indigo-500 tracking-widest">Ready</span>`;
            queue.appendChild(div);
            filesToUpload.push({ file, el: div });
        }
    };

    async function processUploads() {
        startBtn.disabled = true;
        startBtn.innerText = 'Syncing...';
        const folder = document.getElementById('up_folder').value;
        const customFolder = document.getElementById('up_custom_folder').value;
        const alt = document.getElementById('up_alt').value;

        // Simple English labels for technical process
        const options = { maxSizeMB: 0.4, maxWidthOrHeight: 1280, useWebWorker: true, fileType: 'image/webp' };

        for (let item of filesToUpload) {
            const statusEl = item.el.querySelector('.status');
            statusEl.innerText = 'Processing...';
            try {
                const compressed = await imageCompression(item.file, options);
                const reader = new FileReader();
                reader.readAsDataURL(compressed);
                reader.onloadend = async () => {
                    const formData = new FormData();
                    formData.append('upload_media', '1');
                    formData.append('folder', folder);
                    formData.append('custom_folder', customFolder);
                    formData.append('alt_text', alt);
                    formData.append('image_data', reader.result);

                    const res = await fetch('', { method: 'POST', body: formData, headers: {'X-Requested-With': 'XMLHttpRequest'} });
                    const data = await res.json();
                    if(data.status === 'success') {
                        statusEl.innerText = '✓ Success';
                        statusEl.className = 'status text-emerald-500';
                    }
                };
            } catch (e) { statusEl.innerText = 'Failed'; }
        }
        setTimeout(() => window.location.reload(), 1500);
    }

    function showToast(msg) {
        const toast = document.getElementById('toast');
        document.getElementById('toast-msg').innerText = msg;
        toast.classList.replace('translate-y-24', 'translate-y-0');
        toast.classList.replace('opacity-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.replace('translate-y-0', 'translate-y-24');
            toast.classList.replace('opacity-100', 'opacity-0');
        }, 3000);
    }

    function copyLink(url) {
        const input = document.createElement('input');
        input.value = url;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        showToast("Image link copied!");
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<?php include '../includes/footer.php'; ?>