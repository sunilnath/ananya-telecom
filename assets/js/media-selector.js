/**
 * ANANYA TELECOM - Reusable Media Selector Library
 * Restored: Input field now receives the full 'folder/filename.ext' path.
 */

const MediaSelector = {
    currentPage: 1,
    searchQuery: '',
    targetInput: null,
    targetPreview: null,
    apiPath: '/admin/api/media_api.php', 
    uploadFolder: 'products',

    init() {
        if (document.getElementById('ms-modal')) return;

        const modalHTML = `
            <div id="ms-modal" class="fixed inset-0 z-[1000] invisible flex items-center justify-center p-4 sm:p-10">
                <div id="ms-overlay" class="absolute inset-0 bg-slate-950/80 backdrop-blur-md opacity-0 transition-opacity duration-300"></div>
                <div id="ms-content" class="bg-white w-full max-w-5xl h-[85vh] rounded-[3rem] shadow-2xl relative overflow-hidden flex flex-col scale-95 opacity-0 transition-all duration-300">
                    
                    <!-- Header -->
                    <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                        <div>
                            <h3 class="text-lg font-black uppercase text-slate-900 tracking-tighter">Asset Library</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Pick an existing file or sync a new asset</p>
                        </div>
                        <button id="ms-close-btn" class="p-2 bg-slate-50 text-slate-400 hover:text-slate-900 rounded-xl transition-all">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="flex-1 flex flex-col lg:flex-row overflow-hidden">
                        <!-- Left Sidebar: Advanced Upload -->
                        <div class="w-full lg:w-80 bg-slate-50 border-r border-slate-100 p-8 space-y-8 overflow-y-auto custom-scrollbar">
                            <div class="space-y-6">
                                <div class="flex items-center gap-2"><div class="w-2 h-6 bg-indigo-600 rounded-full"></div><p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">Upload Settings</p></div>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Destination Folder</label>
                                        <select id="ms-up-folder" class="w-full bg-white border-2 border-slate-200 rounded-xl px-4 py-3 text-xs font-bold outline-none mt-1.5 focus:border-indigo-500 shadow-sm transition-all">
                                            <option value="products">Products Gallery</option>
                                            <option value="categories">Categories Icons</option>
                                            <option value="banners">Homepage Banners</option>
                                            <option value="others">Miscellaneous</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Or New Subfolder</label>
                                        <input type="text" id="ms-up-custom-folder" placeholder="Example: iphone-16-assets" class="w-full bg-white border-2 border-slate-200 rounded-xl px-4 py-3 text-xs font-bold outline-none mt-1.5 focus:border-indigo-500 shadow-sm">
                                    </div>

                                    <div>
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Search Alt Text (SEO)</label>
                                        <input type="text" id="ms-up-alt" placeholder="Example: iPhone 16 Blue Front View" class="w-full bg-white border-2 border-slate-200 rounded-xl px-4 py-3 text-xs font-bold outline-none mt-1.5 focus:border-indigo-500 shadow-sm">
                                    </div>
                                </div>
                            </div>

                            <div id="ms-drop-zone" class="border-2 border-dashed border-indigo-200 rounded-[2rem] p-10 text-center hover:border-indigo-600 hover:bg-indigo-50 transition-all cursor-pointer bg-white group shadow-inner">
                                <input type="file" id="ms-file-input" class="hidden" accept="image/*">
                                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                </div>
                                <p class="text-[10px] font-black text-slate-900 uppercase tracking-widest">Push to Sync</p>
                                <p class="text-[8px] text-slate-400 font-bold mt-1">Tap to select local file</p>
                            </div>
                            
                            <div id="ms-upload-status" class="text-[10px] font-black text-center uppercase tracking-widest py-3 rounded-xl"></div>
                        </div>

                        <!-- Right Side: Dynamic Grid -->
                        <div class="flex-1 flex flex-col min-w-0 bg-white">
                            <!-- Search & Filter Bar -->
                            <div class="p-5 border-b border-slate-50 bg-white">
                                <div class="relative group">
                                    <input type="text" id="ms-search" placeholder="Filter through your assets library..." class="w-full bg-slate-50 border-none rounded-2xl px-12 py-4 text-xs font-bold outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-inner">
                                    <svg class="w-5 h-5 text-slate-300 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                            </div>

                            <!-- Grid Container -->
                            <div id="ms-grid" class="flex-1 overflow-y-auto p-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 custom-scrollbar bg-slate-50/30">
                            </div>

                            <!-- Dashboard Controls -->
                            <div class="px-8 py-5 bg-white border-t border-slate-100 flex items-center justify-between shadow-2xl">
                                <p id="ms-info" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Library Ready</p>
                                <div class="flex gap-3">
                                    <button id="ms-prev" class="bg-slate-100 text-slate-900 px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white disabled:opacity-30 disabled:pointer-events-none transition-all">Back</button>
                                    <button id="ms-next" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-500/20 hover:bg-slate-900 disabled:opacity-30 disabled:pointer-events-none transition-all">Next</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <style>
                .custom-scrollbar::-webkit-scrollbar { width: 5px; }
                .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
            </style>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
        this.bindEvents();
    },

    bindEvents() {
        document.getElementById('ms-close-btn').onclick = () => this.close();
        document.getElementById('ms-overlay').onclick = () => this.close();
        
        let timer;
        document.getElementById('ms-search').oninput = (e) => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                this.searchQuery = e.target.value;
                this.fetch(1);
            }, 400);
        };

        document.getElementById('ms-drop-zone').onclick = () => document.getElementById('ms-file-input').click();
        document.getElementById('ms-file-input').onchange = (e) => this.handleUpload(e.target.files[0]);

        document.getElementById('ms-prev').onclick = () => this.fetch(this.currentPage - 1);
        document.getElementById('ms-next').onclick = () => this.fetch(this.currentPage + 1);
    },

    open(inputId, previewId, folder = 'products') {
        this.init();
        this.targetInput = document.getElementById(inputId);
        this.targetPreview = document.getElementById(previewId);
        this.uploadFolder = folder;
        
        const folderSelect = document.getElementById('ms-up-folder');
        if(folderSelect) folderSelect.value = folder;

        const modal = document.getElementById('ms-modal');
        const content = document.getElementById('ms-content');
        const overlay = document.getElementById('ms-overlay');

        modal.classList.remove('invisible');
        setTimeout(() => {
            overlay.classList.replace('opacity-0', 'opacity-100');
            content.classList.replace('opacity-0', 'opacity-100');
            content.classList.replace('scale-95', 'scale-100');
        }, 10);

        this.fetch(1);
    },

    close() {
        const content = document.getElementById('ms-content');
        const overlay = document.getElementById('ms-overlay');
        if(!content) return;
        content.classList.replace('opacity-100', 'opacity-0');
        content.classList.replace('scale-100', 'scale-95');
        overlay.classList.replace('opacity-100', 'opacity-0');
        setTimeout(() => document.getElementById('ms-modal').classList.add('invisible'), 300);
    },

    async fetch(page = 1) {
        const grid = document.getElementById('ms-grid');
        const info = document.getElementById('ms-info');
        grid.innerHTML = '<div class="col-span-full py-20 text-center animate-pulse font-black text-slate-300 uppercase text-[10px] tracking-[0.3em]">Querying Database...</div>';

        try {
            const url = `${this.apiPath}?action=get_library&page=${page}&search=${encodeURIComponent(this.searchQuery)}`;
            const res = await fetch(url);
            
            if (!res.ok) {
                grid.innerHTML = `<div class="col-span-full py-20 text-center text-red-500 font-bold uppercase">Backend Error ${res.status}: Check media_api.php</div>`;
                return;
            }

            const data = await res.json();

            if (data.status === 'success') {
                this.currentPage = data.current_page;
                grid.innerHTML = '';
                
                if (data.items.length === 0) {
                    grid.innerHTML = '<p class="col-span-full text-center py-20 text-slate-400 font-black uppercase text-xs tracking-widest">No assets in storage</p>';
                }

                data.items.forEach(item => {
                    const filePath = item.folder_path + '/' + item.filename;
                    const div = document.createElement('div');
                    div.className = "group relative aspect-square bg-white rounded-[1.8rem] border-2 border-slate-100 hover:border-indigo-600 cursor-pointer overflow-hidden transition-all shadow-sm active:scale-95";
                    
                    // Passing the full path (folder/filename) to both input and preview
                    div.onclick = () => this.select(filePath);
                    
                    div.innerHTML = `<img src="/uploads/${filePath}" class="w-full h-full object-contain mix-blend-multiply transition-transform group-hover:scale-110 duration-700">
                                     <div class="absolute inset-0 bg-indigo-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>`;
                    grid.appendChild(div);
                });

                info.innerText = `Vault Index: Page ${data.current_page} of ${data.total_pages}`;
                document.getElementById('ms-prev').disabled = (data.current_page === 1);
                document.getElementById('ms-next').disabled = (data.current_page >= data.total_pages);
            }
        } catch (e) {
            grid.innerHTML = '<p class="text-rose-500 col-span-full text-center font-black uppercase tracking-widest text-[10px]">Vault Connection Lost!</p>';
        }
    },

    select(filePath) {
        // Sets both the form hidden input and the preview image to the same full path
        if (this.targetInput) this.targetInput.value = filePath; 
        if (this.targetPreview) this.targetPreview.src = '/uploads/' + filePath;
        this.close();
    },

    async handleUpload(file) {
        if (!file) return;
        
        const statusEl = document.getElementById('ms-upload-status');
        const altInput = document.getElementById('ms-up-alt');
        const folderSelect = document.getElementById('ms-up-folder');
        const customFolderInput = document.getElementById('ms-up-custom-folder');

        statusEl.innerText = 'PROCESSING...';
        statusEl.className = 'text-[9px] font-black text-center uppercase tracking-widest text-indigo-500 bg-indigo-50 py-3 rounded-xl';

        try {
            const options = { maxSizeMB: 0.4, maxWidthOrHeight: 1280, useWebWorker: true, fileType: 'image/webp' };
            const compressed = await imageCompression(file, options);
            
            statusEl.innerText = 'UPLOADING TO VAULT...';
            const reader = new FileReader();
            reader.readAsDataURL(compressed);
            reader.onloadend = async () => {
                const fd = new FormData();
                fd.append('action', 'upload');
                const targetFolder = customFolderInput.value.trim() ? customFolderInput.value.trim() : folderSelect.value;
                fd.append('folder', targetFolder);
                fd.append('alt_text', altInput.value);
                fd.append('image_data', reader.result);

                const res = await fetch(this.apiPath, { method: 'POST', body: fd });
                const result = await res.json();
                
                if (result.status === 'success') {
                    statusEl.innerText = 'ENTRY SYNCED!';
                    statusEl.className = 'text-[9px] font-black text-center uppercase tracking-widest text-emerald-600 bg-emerald-50 py-3 rounded-xl';
                    altInput.value = '';
                    customFolderInput.value = '';
                    this.fetch(1);
                    setTimeout(() => { statusEl.innerText = ''; statusEl.className = ''; }, 3000);
                }
            };
        } catch (err) {
            statusEl.innerText = 'SYNC FAILED';
            statusEl.className = 'text-[9px] font-black text-center uppercase tracking-widest text-rose-500 bg-rose-50 py-3 rounded-xl';
        }
    }
};

window.openMediaSelector = (inputId, previewId, folder) => MediaSelector.open(inputId, previewId, folder);