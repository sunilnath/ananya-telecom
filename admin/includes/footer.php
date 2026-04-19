<?php // File Path: includes/   .php ?>
<footer class="mt-auto py-8 px-10 border-t border-slate-100 bg-white flex flex-col sm:flex-row justify-between items-center gap-4">
    <p class="text-slate-400 text-xs font-bold">© <?php echo date('Y'); ?> Ananya Telecom. All rights reserved.</p>
    <div class="flex gap-6">
        <a href="#" class="text-slate-400 hover:text-blue-600 text-xs font-bold transition-all">Support</a>
        <a href="#" class="text-slate-400 hover:text-blue-600 text-xs font-bold transition-all">Docs</a>
        <a href="#" class="text-slate-400 hover:text-blue-600 text-xs font-bold transition-all">Privacy Policy</a>
    </div>
</footer>
</main>

<script>
    // Sidebar Toggle Logic for Mobile
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    const toggleSidebar = () => {
        if (sidebar && backdrop) {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }
    };

    if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
    if (backdrop) backdrop.addEventListener('click', toggleSidebar);

    // Adjust sidebar on window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
        }
    });
</script>
</body>
</html>