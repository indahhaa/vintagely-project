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
          [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />',
            'title' => 'Manajemen Bal & Auto-Arsip',
            'desc' => 'Catat modal bal, biaya tambahan, dan estimasi isi. HPP/pcs dihitung otomatis dan bal otomatis diarsipkan saat seluruh item habis terjual.'
          ],
          [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />',
            'title' => 'Inventaris One-of-One & Draft',
            'desc' => 'SKU otomatis per bal, grade A/B/C, catatan minus, dan fitur simpan draft sebelum katalog siap dipublish serentak.'
          ],
          [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />',
            'title' => 'Kasir POS Anti-Overselling',
            'desc' => 'Dilengkapi transaksi database dan row locking agar satu item unik tidak mungkin terjual dua kali di saluran berbeda.'
          ],
          [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
            'title' => 'Potongan Admin Lintas Saluran',
            'desc' => 'Atur persentase dan biaya tetap berbeda untuk Instagram, TikTok Shop, Marketplace, hingga bazar offline.'
          ],
          [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25 15 8.25m0 6-6-6M19.5 4.5v15a1.5 1.5 0 0 1-1.5 1.5h-12a1.5 1.5 0 0 1-1.5-1.5v-15a1.5 1.5 0 0 1 1.5-1.5h12a1.5 1.5 0 0 1 1.5 1.5Z" />',
            'title' => 'Pencatatan Biaya OpEx',
            'desc' => 'Catat biaya laundry, packing, iklan, sewa lapak, dan ongkir agar angka laba bersih benar-benar realistis.'
          ],
          [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />',
            'title' => 'Laporan Laba-Rugi & Ekspor CSV',
            'desc' => 'Pantau performa omset, HPP, rugi barang cacat, dan laba bersih dengan fitur cetak/PDF serta unduh CSV kapan saja.'
          ],
        ];
      ?>
      <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card-hover p-6 rounded-2xl bg-white border border-slate-200">
          <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-4 shrink-0" style="background-color: #eff6ff; color: #2563eb;">
            <svg width="22" height="22" class="w-[22px] h-[22px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <?php echo $f['icon']; ?>

            </svg>
          </div>
          <h3 class="font-bold text-lg text-slate-900"><?php echo e($f['title']); ?></h3>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed"><?php echo e($f['desc']); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </section>

  <!-- Alur Kerja -->
  <section id="cara-kerja" class="py-16 sm:py-20 bg-slate-50/70 border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <p class="text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">Cara Kerja</p>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Tiga Langkah Rapi Setiap Bongkar Bal</h2>
      </div>

      <?php
        $steps = [
          [
            'watermark' => '01',
            'title' => 'Catat Bal Pembelian',
            'desc' => 'Masukkan kode bal, modal, biaya tambahan, dan estimasi jumlah pcs untuk mendapatkan HPP awal per item.',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />',
          ],
          [
            'watermark' => '02',
            'title' => 'Input Item & Publish',
            'desc' => 'Simpan item sebagai draft selama proses sortir & foto, lalu publish sekaligus agar HPP realisasi otomatis akurat.',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />',
          ],
          [
            'watermark' => '03',
            'title' => 'Jual via POS & Cek Laba',
            'desc' => 'Catat penjualan di kasir ringkas, pilih saluran, dan lihat laba bersih langsung terhitung di dashboard.',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />',
          ],
        ];
      ?>

      <div class="grid md:grid-cols-3 gap-6">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="step-card p-6 sm:p-7 rounded-2xl bg-white border border-slate-200">
            <!-- Watermark angka besar di pojok kanan atas -->
            <span class="step-watermark"><?php echo e($s['watermark']); ?></span>

            <!-- Ikon saja (lingkaran angka kiri sudah dihapus) -->
            <div style="position: relative; z-index: 1; display: flex; align-items: center; margin-bottom: 20px;">
              <div style="width: 44px; height: 44px; border-radius: 12px; background-color: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <?php echo $s['icon']; ?>

                </svg>
              </div>
            </div>

            <!-- Judul & Deskripsi -->
            <h3 class="font-bold text-lg text-slate-900" style="position: relative; z-index: 1;"><?php echo e($s['title']); ?></h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed" style="position: relative; z-index: 1;"><?php echo e($s['desc']); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
  <footer class="vintagely-footer relative overflow-hidden bg-white border-t border-slate-200/80 pt-14 pb-8">
    <!-- Latar Belakang Ilustrasi Low-Poly / Geometris Halus -->
    <svg class="footer-bg-art" viewBox="0 0 1440 240" fill="none" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
      <polygon points="0,190 220,70 460,150 740,55 1020,165 1280,85 1440,145 1440,240 0,240" fill="currentColor" fill-opacity="0.035"/>
      <polygon points="220,70 360,180 460,150" fill="currentColor" fill-opacity="0.025"/>
      <polygon points="0,190 180,140 220,70" fill="currentColor" fill-opacity="0.02"/>
      <polygon points="740,55 620,175 880,190" fill="currentColor" fill-opacity="0.03"/>
      <polygon points="740,55 880,190 1020,165" fill="currentColor" fill-opacity="0.02"/>
      <polygon points="1280,85 1140,185 1440,145" fill="currentColor" fill-opacity="0.03"/>
      <polygon points="140,180 152,148 164,180" fill="currentColor" fill-opacity="0.06"/>
      <polygon points="580,165 594,128 608,165" fill="currentColor" fill-opacity="0.06"/>
      <polygon points="940,195 950,168 960,195" fill="currentColor" fill-opacity="0.05"/>
      <polygon points="1210,192 1226,152 1242,192" fill="currentColor" fill-opacity="0.06"/>
    </svg>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6">
      <!-- Layout 3 Kolom PASTI Sejajar (Inline Grid) -->
      <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2.5rem; align-items: start; padding-bottom: 2.5rem;">

        <!-- Kolom Kiri: Navigasi -->
        <div style="text-align: left;">
          <h4 class="text-sm font-bold text-slate-900 mb-4">Navigasi</h4>
          <ul class="space-y-2.5 text-sm text-slate-600" style="list-style: none; padding: 0; margin: 0;">
            <li><a href="#fitur" class="underline underline-offset-4 decoration-slate-300 hover:text-blue-600">Fitur</a></li>
            <li><a href="#cara-kerja" class="underline underline-offset-4 decoration-slate-300 hover:text-blue-600">Cara Kerja</a></li>
            <li><a href="<?php echo e(route('login')); ?>" class="underline underline-offset-4 decoration-slate-300 hover:text-blue-600">Masuk Dashboard</a></li>
            <li><a href="<?php echo e(route('register')); ?>" class="underline underline-offset-4 decoration-slate-300 hover:text-blue-600">Daftar Akun</a></li>
          </ul>
        </div>

        <!-- Kolom Tengah: Kontak -->
        <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
          <h4 class="text-sm font-bold text-slate-900 mb-4">Kontak</h4>
          <div class="text-sm text-slate-600 space-y-1">
            <p style="margin: 0;">halo@vintagely.id</p>
            <p style="margin: 0;">Yogyakarta, Indonesia</p>
          </div>

          <div style="margin-top: 1rem;">
            <a href="mailto:halo@vintagely.id" style="display: inline-flex; align-items: center; justify-content: center; padding: 0.5rem 1.5rem; border-radius: 9999px; border: 1px solid #cbd5e1; font-size: 0.875rem; font-weight: 500; color: #0f172a; text-decoration: none;">
              Hubungi Kami
            </a>
          </div>

          <div style="display: flex; align-items: center; gap: 1rem; margin-top: 1rem; color: #1e293b;">
            <a href="#" aria-label="Instagram Vintagely" style="color: inherit;">
              <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
              </svg>
            </a>
            <a href="#" aria-label="TikTok Vintagely" style="color: inherit;">
              <svg width="19" height="19" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
              </svg>
            </a>
          </div>
        </div>

        <!-- Kolom Kanan: Logo Vintagely -->
        <div style="display: flex; justify-content: flex-end; align-items: center; padding-top: 1.5rem;">
          <div style="display: flex; align-items: center; gap: 0.875rem;">
            <div style="width: 44px; height: 44px; border-radius: 1rem; background: linear-gradient(135deg, #2563eb, #4f46e5); color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.25);">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6L10.3 18.5C10.95 19.9 13.05 19.9 13.7 18.5L19.5 6" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="6.5" r="1.5" fill="#fde047"/>
              </svg>
            </div>
            <span style="font-size: 2.25rem; font-weight: 800; letter-spacing: -0.025em; color: #0f172a; line-height: 1;">Vintagely</span>
          </div>
        </div>

      </div>

      <!-- Garis Pemisah Tipis & Copyright -->
      <div class="h-px bg-slate-200/70 mb-6 footer-divider"></div>
      <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">
        <span>&copy; <?php echo e(date('Y')); ?> Vintagely</span>
        <span>Smart Thrift Management</span>
      </div>
    </div>
  </footer>

  <script>
    document.getElementById('footer-theme-toggle')?.addEventListener('click', function () {
      const html = document.documentElement;
      const isDark = html.classList.toggle('dark');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
  </script>

</body>
</html><?php /**PATH C:\laragon\www\vintagely-project\resources\views/welcome.blade.php ENDPATH**/ ?>