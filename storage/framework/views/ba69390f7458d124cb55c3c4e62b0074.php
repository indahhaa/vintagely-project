<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Vintagely</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script>
    // Terapkan dark mode lebih awal agar tidak berkedip
    if (localStorage.getItem('vintagely_theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
  <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="h-full bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased">

  <div class="min-h-screen flex">

    <!-- Overlay Mobile -->
    <div id="sidebarOverlay" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="appSidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
      <!-- Brand -->
      <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200 dark:border-slate-800">
        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm text-white shrink-0"
               style="background-color: #2563eb; color: #ffffff;">
            V
          </div>
          <div class="min-w-0">
            <div class="font-bold text-base leading-none text-slate-900 dark:text-white tracking-tight">
              Vintage<span class="text-blue-600 dark:text-blue-400">ly</span>
            </div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[130px] mt-0.5">
              <?php echo e(auth()->user()->store->name ?? 'Toko Thrift'); ?>

            </div>
          </div>
        </a>
        <button onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" aria-label="Tutup menu">
          <svg width="20" height="20" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Navigasi -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
        <?php
          $navItems = [
            [
              'label' => 'Dashboard',
              'route' => 'dashboard',
              'pattern' => 'dashboard',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />'
            ],
            [
              'label' => 'Bal Pembelian',
              'route' => 'bales.index',
              'pattern' => 'bales.*',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />'
            ],
            [
              'label' => 'Inventaris Item',
              'route' => 'items.index',
              'pattern' => 'items.*',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />'
            ],
            [
              'label' => 'Kasir',
              'route' => 'pos.index',
              'pattern' => 'pos.*',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />'
            ],
            [
              'label' => 'Biaya Operasional',
              'route' => 'expenses.index',
              'pattern' => 'expenses.*',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25 15 8.25m0 6-6-6M19.5 4.5v15a1.5 1.5 0 0 1-1.5 1.5h-12a1.5 1.5 0 0 1-1.5-1.5v-15a1.5 1.5 0 0 1 1.5-1.5h12a1.5 1.5 0 0 1 1.5 1.5Z" />'
            ],
            [
              'label' => 'Laporan',
              'route' => 'reports.index',
              'pattern' => 'reports.*',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />'
            ],
            [
              'label' => 'Pengaturan',
              'route' => 'settings.index',
              'pattern' => 'settings.*',
              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />'
            ],
          ];
        ?>

        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(Route::has($item['route'])): ?>
            <?php $active = request()->routeIs($item['pattern']); ?>
            <a href="<?php echo e(route($item['route'])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e($active ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/70 hover:text-slate-900 dark:hover:text-slate-100'); ?>">
              <svg width="18" height="18" class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <?php echo $item['icon']; ?>

              </svg>
              <span class="truncate"><?php echo e($item['label']); ?></span>
            </a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </nav>

      <!-- Info Akun & Logout -->
      <div class="p-3 border-t border-slate-200 dark:border-slate-800 space-y-2.5">
        <div class="flex items-center gap-2.5 px-1">
          <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold text-xs flex items-center justify-center shrink-0">
            <?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?>

          </div>
          <div class="min-w-0">
            <div class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate"><?php echo e(auth()->user()->name ?? 'Pengguna'); ?></div>
            <div class="text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400"><?php echo e(auth()->user()->role ?? 'owner'); ?></div>
          </div>
        </div>
        <form action="<?php echo e(route('logout')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <form action="<?php echo e(route('logout')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <button type="submit"
                  class="btn-logout w-full py-2 px-3 rounded-lg text-xs font-medium text-slate-600 dark:text-slate-400 flex items-center justify-center gap-2 transition-colors cursor-pointer"
                  onmouseover="this.style.backgroundColor = document.documentElement.classList.contains('dark') ? 'rgba(159, 18, 57, 0.25)' : '#ffe4e6'; this.style.color = document.documentElement.classList.contains('dark') ? '#fb7185' : '#e11d48';"
                  onmouseout="this.style.backgroundColor = ''; this.style.color = '';">
            <svg width="16" height="16" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <span>Keluar Akun</span>
          </button>
        </form>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Topbar -->
      <header class="sticky top-0 z-30 w-full bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
  
      <!-- Kiri: Tombol Menu (Mobile) + Judul Halaman -->
      <div class="flex items-center gap-3 min-w-0">
        <button onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-full border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" aria-label="Buka menu">
          <svg width="18" height="18" class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="min-w-0">
          <h1 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-tight truncate">
            <?php echo $__env->yieldContent('page_title', 'Dashboard Vintagely'); ?>
          </h1>
          <p class="hidden sm:block text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
            <?php echo $__env->yieldContent('page_subtitle', 'Ringkasan stok satuan, penjualan lintas saluran, dan profit bersih.'); ?>
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2.5 shrink-0">

        <select class="rounded-full bg-amber-50 dark:bg-slate-800 border border-amber-200/70 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-400/40 cursor-pointer transition">
          <option value="7">7 Hari Terakhir</option>
          <option value="30" selected>30 Hari Terakhir</option>
          <option value="90">90 Hari Terakhir</option>
        </select>

       <!-- Tombol Gelap/Terang -->
       <button onclick="toggleTheme()" class="flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition hover:opacity-90 cursor-pointer"
               style="background-color: #fbbf24; color: #0f172a;">
         <svg id="themeIcon" width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
           <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
         </svg>
         <span id="themeLabel">Gelap</span>
       </button>
      </div>

    </header>

      <!-- Area Halaman -->
      <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-5">

        <?php if(session('success')): ?>
          <div class="p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm font-medium">
            &#10003; <?php echo e(session('success')); ?>

          </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
          <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm font-medium">
            &#9888; <?php echo e(session('error')); ?>

          </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
          <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm">
            <div class="font-bold mb-1">Periksa kembali input berikut:</div>
            <ul class="list-disc list-inside space-y-0.5">
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
      </main>
    </div>
  </div>

  <script>
    function toggleSidebar(open) {
      const sidebar = document.getElementById('appSidebar');
      const overlay = document.getElementById('sidebarOverlay');
      if (open) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      }
    }

    function syncThemeButton() {
      const isDark = document.documentElement.classList.contains('dark');
      const icon = document.getElementById('themeIcon');
      const label = document.getElementById('themeLabel');

      if (label) {
        label.textContent = isDark ? 'Terang' : 'Gelap';
      }
      if (icon) {
        icon.innerHTML = isDark
          ? '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />'
          : '<path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />';
      }
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('vintagely_theme', isDark ? 'dark' : 'light');
      syncThemeButton();
      window.dispatchEvent(new CustomEvent('vintagely:theme-changed', { detail: { dark: isDark } }));
    }

    syncThemeButton();
  </script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\vintagely-project\resources\views/layouts/app.blade.php ENDPATH**/ ?>