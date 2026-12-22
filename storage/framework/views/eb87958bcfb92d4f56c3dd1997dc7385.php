<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vintagely — Manajemen Stok Satuan, POS & Keuangan Thrifting</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

  <!-- Navbar -->
  <header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center text-yellow-300 font-extrabold shadow">V</div>
        <span class="font-extrabold text-xl text-blue-700">Vintage<span class="text-amber-500">ly</span></span>
      </a>

      <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
        <a href="#fitur" class="hover:text-blue-700 transition">Fitur Utama</a>
        <a href="#cara-kerja" class="hover:text-blue-700 transition">Cara Kerja</a>
        <a href="#harga" class="hover:text-blue-700 transition">Paket</a>
      </nav>

      <div class="flex items-center gap-2.5">
        <?php if(auth()->guard()->check()): ?>
          <a href="<?php echo e(route('dashboard')); ?>" class="btn-hover gold-glow px-4 py-2 rounded-xl text-sm font-bold bg-yellow-400 text-slate-900 hover:bg-yellow-300">Buka Dashboard</a>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>" class="btn-hover px-4 py-2 rounded-xl text-sm font-semibold text-blue-700 hover:bg-blue-50">Masuk</a>
          <a href="<?php echo e(route('register')); ?>" class="btn-hover gold-glow px-4 py-2 rounded-xl text-sm font-bold bg-yellow-400 text-slate-900 hover:bg-yellow-300 shadow-sm">Daftar Gratis</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="bg-gradient-to-br from-blue-700 via-blue-800 to-slate-900 text-white py-16 sm:py-24 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-7 space-y-6">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold bg-white/10 text-yellow-300 border border-white/20">
          <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
          Platform Manajemen Thrifting & Preloved
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold leading-[1.12] tracking-tight">
          Tahu Persis <span class="text-yellow-300">Stok, Modal</span> &amp; Laba Bersih Bisnis Thrift Kamu.
        </h1>
        <p class="text-blue-100 text-base sm:text-lg max-w-2xl leading-relaxed">
          Satukan katalog stok satuan (one-of-one), kasir ringkas lintas saluran (Instagram, TikTok Shop, Marketplace, Bazar), dan laporan laba-rugi real-time sampai level bal.
        </p>
        <div class="flex flex-wrap gap-3 pt-1">
          <a href="<?php echo e(route('register')); ?>" class="btn-hover gold-glow px-6 py-3.5 rounded-xl font-bold bg-yellow-400 text-slate-900 hover:bg-yellow-300 shadow-lg">Mulai Gratis Sekarang</a>
          <a href="#fitur" class="btn-hover px-6 py-3.5 rounded-xl font-semibold bg-white/10 border border-white/25 hover:bg-white/20">Lihat Fitur</a>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-2 pt-2 text-xs text-blue-200">
          <span>&#10003; Anti-overselling item unik</span>
          <span>&#10003; Hitung otomatis biaya admin</span>
          <span>&#10003; Auto-arsip bal habis</span>
        </div>
      </div>

      <!-- Preview Dashboard Card -->
      <div class="lg:col-span-5">
        <div class="card-hover bg-white text-slate-900 rounded-2xl p-6 shadow-2xl border border-slate-100">
          <div class="flex items-center justify-between mb-4">
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Preview Laba Bersih</p>
              <p class="text-3xl font-extrabold text-blue-700 mt-0.5">Rp 3.420.000</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">+28,4%</span>
          </div>

          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-blue-50 border border-blue-100">
              <div class="text-slate-500">Omset Bersih</div>
              <div class="font-bold text-blue-800 text-sm mt-0.5">Rp 6.850.000</div>
            </div>
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-100">
              <div class="text-slate-500">HPP Terjual</div>
              <div class="font-bold text-amber-700 text-sm mt-0.5">Rp 2.150.000</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
              <div class="text-slate-500">Biaya Admin</div>
              <div class="font-bold text-slate-700 text-sm mt-0.5">-Rp 380.000</div>
            </div>
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-100">
              <div class="text-slate-500">OpEx &amp; Cacat</div>
              <div class="font-bold text-rose-600 text-sm mt-0.5">-Rp 900.000</div>
            </div>
          </div>

          <!-- Mini Bar Preview -->
          <div class="mt-5 pt-4 border-t border-slate-100">
            <div class="flex justify-between text-[11px] text-slate-500 mb-2">
              <span class="font-semibold">Performa Saluran</span>
              <span>Bulan Ini</span>
            </div>
            <div class="space-y-2 text-xs">
              <div>
                <div class="flex justify-between mb-1"><span>Instagram</span><span class="font-bold text-blue-700">42%</span></div>
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-blue-700 rounded-full" style="width: 42%"></div></div>
              </div>
              <div>
                <div class="flex justify-between mb-1"><span>TikTok Shop</span><span class="font-bold text-amber-600">33%</span></div>
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-yellow-400 rounded-full" style="width: 33%"></div></div>
              </div>
              <div>
                <div class="flex justify-between mb-1"><span>Offline / Bazar</span><span class="font-bold text-slate-700">25%</span></div>
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-slate-500 rounded-full" style="width: 25%"></div></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fitur Utama -->
  <section id="fitur" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-2">Fitur Lengkap</p>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Dirancang Khusus untuk Ritme Toko Thrift</h2>
      <p class="text-slate-600 mt-3">Bukan aplikasi kasir umum — semua alur dari bongkar bal sampai laba bersih langsung nyambung.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
        $features = [
          ['icon' => '📦', 'title' => 'Manajemen Bal & Auto-Arsip', 'desc' => 'Catat modal bal, biaya tambahan, dan estimasi isi. HPP/pcs dihitung otomatis dan bal otomatis diarsipkan saat seluruh item habis terjual.'],
          ['icon' => '🏷️', 'title' => 'Inventaris One-of-One & Draft', 'desc' => 'SKU otomatis per bal, grade A/B/C, catatan minus, dan fitur simpan draft sebelum katalog siap dipublish serentak.'],
          ['icon' => '⚡', 'title' => 'Kasir POS Anti-Overselling', 'desc' => 'Dilengkapi transaksi database dan row locking agar satu item unik tidak mungkin terjual dua kali di saluran berbeda.'],
          ['icon' => '💰', 'title' => 'Potongan Admin Lintas Saluran', 'desc' => 'Atur persentase dan biaya tetap berbeda untuk Instagram, TikTok Shop, Marketplace, hingga bazar offline.'],
          ['icon' => '🧾', 'title' => 'Pencatatan Biaya OpEx', 'desc' => 'Catat biaya laundry, packing, iklan, sewa lapak, dan ongkir agar angka laba bersih benar-benar realistis.'],
          ['icon' => '📊', 'title' => 'Laporan Laba-Rugi & Ekspor CSV', 'desc' => 'Pantau performa omset, HPP, rugi barang cacat, dan laba bersih dengan fitur cetak/PDF serta unduh CSV kapan saja.'],
        ];
      ?>
      <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card-hover p-6 rounded-2xl bg-white border border-slate-200">
          <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center text-xl mb-4"><?php echo e($f['icon']); ?></div>
          <h3 class="font-bold text-lg text-slate-900"><?php echo e($f['title']); ?></h3>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed"><?php echo e($f['desc']); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </section>

  <!-- Alur Kerja -->
  <section id="cara-kerja" class="py-16 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <p class="text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">Cara Kerja</p>
        <h2 class="text-3xl font-extrabold text-slate-900">Tiga Langkah Rapi Setiap Bongkar Bal</h2>
      </div>
      <div class="grid md:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
          <span class="inline-flex w-8 h-8 rounded-full bg-blue-700 text-yellow-300 font-bold text-sm items-center justify-center mb-4">1</span>
          <h3 class="font-bold text-lg mb-2">Catat Bal Pembelian</h3>
          <p class="text-sm text-slate-600">Masukkan kode bal, modal, biaya tambahan, dan estimasi jumlah pcs untuk mendapatkan HPP awal per item.</p>
        </div>
        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
          <span class="inline-flex w-8 h-8 rounded-full bg-blue-700 text-yellow-300 font-bold text-sm items-center justify-center mb-4">2</span>
          <h3 class="font-bold text-lg mb-2">Input Item &amp; Publish</h3>
          <p class="text-sm text-slate-600">Simpan item sebagai draft selama proses sortir &amp; foto, lalu publish sekaligus agar HPP realisasi otomatis akurat.</p>
        </div>
        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
          <span class="inline-flex w-8 h-8 rounded-full bg-blue-700 text-yellow-300 font-bold text-sm items-center justify-center mb-4">3</span>
          <h3 class="font-bold text-lg mb-2">Jual via POS &amp; Cek Laba</h3>
          <p class="text-sm text-slate-600">Catat penjualan di kasir ringkas, pilih saluran, dan lihat laba bersih langsung terhitung di dashboard.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Paket Harga -->
  <section id="harga" class="py-16 sm:py-24 max-w-5xl mx-auto px-4 sm:px-6">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-2">Paket Sederhana</p>
      <h2 class="text-3xl font-extrabold text-slate-900">Mulai Gratis, Tumbuh Sesuai Kebutuhan</h2>
    </div>
    <div class="grid md:grid-cols-2 gap-6">
      <div class="card-hover p-7 rounded-2xl bg-white border border-slate-200 flex flex-col justify-between">
        <div>
          <span class="text-xs font-bold uppercase text-slate-500">Starter</span>
          <h3 class="text-2xl font-extrabold mt-1">Gratis</h3>
          <p class="text-sm text-slate-600 mt-1">Cocok untuk toko thrift yang baru merintis.</p>
          <ul class="space-y-2.5 text-sm text-slate-700 mt-6">
            <li>&#10003; 1 Toko &amp; 1 Akun Owner</li>
            <li>&#10003; Manajemen Bal &amp; Inventaris</li>
            <li>&#10003; Kasir POS Anti-Overselling</li>
            <li>&#10003; Dashboard Laba-Rugi Dasar</li>
          </ul>
        </div>
        <a href="<?php echo e(route('register')); ?>" class="btn-hover mt-8 block text-center py-2.5 rounded-xl font-bold border border-blue-700 text-blue-700 hover:bg-blue-50">Pilih Gratis</a>
      </div>

      <div class="card-hover p-7 rounded-2xl bg-gradient-to-br from-blue-700 to-blue-900 text-white flex flex-col justify-between shadow-xl">
        <div>
          <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-400 text-slate-900">Rekomendasi</span>
          <h3 class="text-2xl font-extrabold mt-2">Pro Studio</h3>
          <p class="text-sm text-blue-100 mt-1">Untuk bisnis thrift aktif di banyak saluran.</p>
          <ul class="space-y-2.5 text-sm text-blue-50 mt-6">
            <li>&#10003; Semua fitur Starter</li>
            <li>&#10003; Multi-peran (Owner &amp; Admin)</li>
            <li>&#10003; Ekspor Laporan CSV &amp; Cetak PDF</li>
            <li>&#10003; Pengaturan Tarif Admin Fleksibel</li>
          </ul>
        </div>
        <a href="<?php echo e(route('register')); ?>" class="btn-hover gold-glow mt-8 block text-center py-2.5 rounded-xl font-bold bg-yellow-400 text-slate-900 hover:bg-yellow-300">Coba Sekarang</a>
      </div>
    </div>
  </section>

  <!-- CTA Bawah -->
  <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16">
    <div class="rounded-3xl bg-gradient-to-r from-blue-700 to-slate-900 text-white p-8 sm:p-12 text-center">
      <h2 class="text-2xl sm:text-3xl font-extrabold">Siap Rapikan Pembukuan Toko Thrift Kamu?</h2>
      <p class="text-blue-100 mt-2 max-w-xl mx-auto text-sm sm:text-base">Daftar dalam 1 menit atau masuk menggunakan akun demo untuk langsung mencoba dashboard.</p>
      <div class="flex flex-wrap justify-center gap-3 mt-6">
        <a href="<?php echo e(route('register')); ?>" class="btn-hover gold-glow px-6 py-3 rounded-xl font-bold bg-yellow-400 text-slate-900 hover:bg-yellow-300">Daftar Gratis</a>
        <a href="<?php echo e(route('login')); ?>" class="btn-hover px-6 py-3 rounded-xl font-semibold bg-white/10 border border-white/25 hover:bg-white/20">Masuk ke Dashboard</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-8 text-center text-sm text-slate-500 bg-white border-t border-slate-200">
    &copy; 2026 <strong class="text-blue-700">Vintagely</strong> — Manajemen Stok Satuan, POS &amp; Keuangan Thrifting.
  </footer>

</body>
</html><?php /**PATH C:\laragon\www\vintagely-project\resources\views/welcome.blade.php ENDPATH**/ ?>