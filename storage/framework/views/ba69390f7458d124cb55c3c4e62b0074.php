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
          <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center text-yellow-300 font-extrabold shadow">V</div>
          <div>
            <div class="font-extrabold text-lg leading-none text-blue-700 dark:text-blue-400">Vintage<span class="text-amber-500">ly</span></div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[130px] mt-0.5">
              <?php echo e(auth()->user()->store->name ?? 'Toko Thrift'); ?>

            </div>
          </div>
        </a>
        <button onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Tutup menu">
          ✕
        </button>
      </div>

      <!-- Navigasi -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm font-medium">
        <?php
          $navItems = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => '📊'],
            ['label' => 'Bal Pembelian', 'route' => 'bales.index', 'pattern' => 'bales.*', 'icon' => '📦'],
            ['label' => 'Inventaris Item', 'route' => 'items.index', 'pattern' => 'items.*', 'icon' => '🏷️'],
            ['label' => 'Kasir (POS)', 'route' => 'pos.index', 'pattern' => 'pos.*', 'icon' => '⚡'],
            ['label' => 'Biaya OpEx', 'route' => 'expenses.index', 'pattern' => 'expenses.*', 'icon' => '🧾'],
            ['label' => 'Laporan', 'route' => 'reports.index', 'pattern' => 'reports.*', 'icon' => '📈'],
            ['label' => 'Pengaturan', 'route' => 'settings.index', 'pattern' => 'settings.*', 'icon' => '⚙️'],
          ];
        ?>

        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(Route::has($item['route'])): ?>
            <?php $active = request()->routeIs($item['pattern']); ?>
            <a href="<?php echo e(route($item['route'])); ?>"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?php echo e($active ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-700 dark:hover:text-blue-300'); ?>">
              <span class="text-base leading-none"><?php echo e($item['icon']); ?></span>
              <span><?php echo e($item['label']); ?></span>
            </a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </nav>

      <!-- Info Akun & Logout -->
      <div class="p-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 font-bold text-sm flex items-center justify-center shrink-0">
            <?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?>

          </div>
          <div class="min-w-0">
            <div class="text-sm font-bold truncate"><?php echo e(auth()->user()->name ?? 'Pengguna'); ?></div>
            <div class="text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400"><?php echo e(auth()->user()->role ?? 'owner'); ?></div>
          </div>
        </div>
        <form action="<?php echo e(route('logout')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/40 transition">
            Keluar Akun
          </button>
        </form>
      </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Topbar -->
      <header class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-slate-900/90 backdrop-blur border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
          <button onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Buka menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div class="truncate">
            <h1 class="text-base sm:text-lg font-extrabold truncate"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
            <?php if (! empty(trim($__env->yieldContent('page_subtitle')))): ?>
              <p class="text-xs text-slate-500 dark:text-slate-400 truncate"><?php echo $__env->yieldContent('page_subtitle'); ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
          <?php echo $__env->yieldContent('topbar_actions'); ?>
          <button id="themeToggle" onclick="toggleTheme()" title="Ganti tema terang/gelap"
                  class="px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-700 transition flex items-center gap-1.5">
            <span id="themeIcon">🌙</span>
            <span class="hidden sm:inline" id="themeLabel">Gelap</span>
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
      if (icon) icon.textContent = isDark ? '☀️' : '🌙';
      if (label) label.textContent = isDark ? 'Terang' : 'Gelap';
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