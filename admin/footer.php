      </main>

      <!-- Admin Footer Bar -->
      <footer class="h-14 border-t border-slate-200 bg-white px-6 lg:px-8 flex items-center justify-between text-xs text-slate-500">
        <p>&copy; <?= date('Y') ?> Unity Peak Management Portal. All rights reserved.</p>
        <p>PHP 8.4 &bull; MySQL Database &bull; Swindon, United Kingdom</p>
      </footer>

    </div>
  </div>

  <!-- Mobile Drawer Backdrop & Menu -->
  <div id="mobileDrawer" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden md:hidden">
    <div class="w-64 bg-[#0B1120] text-slate-300 h-full p-6 flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between pb-6 border-b border-white/10">
          <div class="flex items-center gap-2">
            <img src="../images/unity-peak-icon.svg" alt="Unity Peak" class="h-6 w-6">
            <span class="font-display font-bold text-white text-base">Unity Peak Admin</span>
          </div>
          <button id="closeDrawerBtn" class="text-slate-400 hover:text-white">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>
        <nav class="mt-6 space-y-2 text-sm">
          <a href="index.php" class="block py-2 text-white">Dashboard</a>
          <a href="projects.php" class="block py-2 text-white">Projects &amp; Inquiries</a>
          <a href="services.php" class="block py-2 text-white">Services</a>
          <a href="guest-posts.php" class="block py-2 text-white">Guest Post Sites</a>
          <a href="portfolio.php" class="block py-2 text-white">Portfolio</a>
          <a href="team.php" class="block py-2 text-white">Team Members</a>
          <a href="blog.php" class="block py-2 text-white">Blog &amp; Insights</a>
          <a href="messages.php" class="block py-2 text-white">Messages</a>
          <a href="users.php" class="block py-2 text-white">Users &amp; Roles</a>
          <a href="settings.php" class="block py-2 text-white">Website Settings</a>
        </nav>
      </div>
      <div>
        <a href="logout.php" class="block py-2 text-red-400 font-semibold text-sm">Sign Out</a>
      </div>
    </div>
  </div>

  <!-- jQuery & Admin JS Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    const adminMobBtn = document.getElementById('adminMobileBtn');
    const mobDrawer = document.getElementById('mobileDrawer');
    const closeDrawerBtn = document.getElementById('closeDrawerBtn');

    if (adminMobBtn && mobDrawer) {
      adminMobBtn.onclick = () => mobDrawer.classList.remove('hidden');
    }
    if (closeDrawerBtn && mobDrawer) {
      closeDrawerBtn.onclick = () => mobDrawer.classList.add('hidden');
    }
  </script>
</body>
</html>
