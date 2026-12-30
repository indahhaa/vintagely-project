<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vintagely — Manajemen Toko Thrift, Bal & POS Modern</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-hidden" style="font-family: 'Plus Jakarta Sans', sans-serif;">

  <!-- STICKY NAVBAR -->
  <header id="navbar" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 group">
        <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center font-extrabold text-white text-lg transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
          V
        </div>
        <span class="text-xl font-extrabold tracking-tight text-white">Vintagely</span>
      </a>

      <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-blue-100">
        <a href="#fitur" class="hover:text-white transition-colors">Fitur</a>
        <a href="#toolbox" class="hover:text-white transition-colors">Preview App</a>
        <a href="#alur" class="hover:text-white transition-colors">Alur Kerja</a>
        <a href="#channel" class="hover:text-white transition-colors">Channel</a>
        <a href="#peran" class="hover:text-white transition-colors">Solusi</a>
      </nav>

      <div class="flex items-center gap-3">
        <?php if(auth()->guard()->check()): ?>
          <a href="<?php echo e(route('dashboard')); ?>" class="btn-interactive px-5 py-2.5 rounded-xl bg-white text-blue-700 hover:bg-blue-50 text-sm font-bold shadow-lg">
            Buka Dashboard
          </a>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>" class="btn-interactive px-4 py-2 rounded-xl text-sm font-semibold text-white/95 hover:text-white hover:bg-white/15">
            Masuk
          </a>
          <a href="<?php echo e(route('register')); ?>" class="btn-interactive px-5 py-2.5 rounded-xl bg-white text-blue-700 hover:bg-blue-50 text-sm font-bold shadow-lg">
            Mulai Gratis
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- HERO SECTION -->
  <div class="hero-bg text-white relative">
    <section class="relative z-10 max-w-7xl mx-auto px-6 pt-32 pb-20 lg:pt-40 lg:pb-24 grid lg:grid-cols-12 gap-12 items-center">
      <!-- Left Copy -->
      <div class="lg:col-span-6 space-y-6">
        <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold leading-[1.1] tracking-tight">
          Kelola Bal, Item Unik &amp; POS Lebih Rapi tanpa Pusing
        </h1>

        <p class="text-base sm:text-lg text-blue-100 leading-relaxed max-w-xl">
          Ukur modal HPP per potong otomatis, pantau status barang dari Draft hingga Terjual, dan rekap omzet toko thrift dalam satu tempat yang saling terhubung.
        </p>

        <div class="flex flex-wrap items-center gap-4 pt-2">
          <a href="<?php echo e(route('register')); ?>" class="btn-interactive px-7 py-3.5 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-900 font-bold text-sm shadow-xl">
            Mulai Gratis Sekarang
          </a>
          <a href="#toolbox" class="btn-interactive inline-flex items-center gap-2.5 px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-sm font-semibold backdrop-blur-sm">
            Coba Preview Interaktif
          </a>
        </div>
      </div>

      <!-- Right Floating Dashboard Mockup -->
      <div class="lg:col-span-6">
        <div class="animate-float relative bg-white/15 backdrop-blur-lg border border-white/25 rounded-[2rem] p-4 shadow-2xl">
          <div class="bg-white text-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="px-5 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
              </div>
              <span class="text-[11px] font-semibold text-slate-400">vintagely.app / dashboard</span>
              <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Live</span>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
              <div class="grid grid-cols-3 gap-3">
                <div class="p-3.5 rounded-xl bg-blue-50/80 border border-blue-100 hover:-translate-y-1 hover:shadow-md transition-all cursor-default">
                  <div class="text-[11px] font-semibold text-blue-600">Bal Aktif</div>
                  <div class="text-xl font-extrabold text-slate-900 mt-1">4 Bal</div>
                </div>
                <div class="p-3.5 rounded-xl bg-emerald-50/80 border border-emerald-100 hover:-translate-y-1 hover:shadow-md transition-all cursor-default">
                  <div class="text-[11px] font-semibold text-emerald-600">Terjual</div>
                  <div class="text-xl font-extrabold text-slate-900 mt-1">86 Pcs</div>
                </div>
                <div class="p-3.5 rounded-xl bg-indigo-50/80 border border-indigo-100 hover:-translate-y-1 hover:shadow-md transition-all cursor-default">
                  <div class="text-[11px] font-semibold text-indigo-600">Laba Bersih</div>
                  <div class="text-xl font-extrabold text-slate-900 mt-1">4,2 Jt</div>
                </div>
              </div>

              <!-- Interactive Chart Bars -->
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <div class="flex items-center justify-between mb-3">
                  <span class="text-xs font-bold text-slate-700">Omzet Penjualan Mingguan</span>
                  <span id="chartValue" class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Arahkan kursor</span>
                </div>
                <div class="flex items-end gap-2.5 h-24">
                  <div onmouseenter="setChart('Senin: Rp 420rb')" onmouseleave="setChart('Arahkan kursor')" class="flex-1 bg-blue-200 hover:bg-blue-500 transition-all duration-300 rounded-t-lg h-[42%] hover:h-[58%] cursor-pointer"></div>
                  <div onmouseenter="setChart('Selasa: Rp 640rb')" onmouseleave="setChart('Arahkan kursor')" class="flex-1 bg-blue-300 hover:bg-blue-600 transition-all duration-300 rounded-t-lg h-[64%] hover:h-[78%] cursor-pointer"></div>
                  <div onmouseenter="setChart('Rabu: Rp 500rb')" onmouseleave="setChart('Arahkan kursor')" class="flex-1 bg-cyan-300 hover:bg-cyan-500 transition-all duration-300 rounded-t-lg h-[50%] hover:h-[66%] cursor-pointer"></div>
                  <div onmouseenter="setChart('Kamis: Rp 820rb')" onmouseleave="setChart('Arahkan kursor')" class="flex-1 bg-blue-500 hover:bg-indigo-600 transition-all duration-300 rounded-t-lg h-[82%] hover:h-[96%] cursor-pointer"></div>
                  <div onmouseenter="setChart('Jumat: Rp 720rb')" onmouseleave="setChart('Arahkan kursor')" class="flex-1 bg-indigo-400 hover:bg-indigo-600 transition-all duration-300 rounded-t-lg h-[72%] hover:h-[88%] cursor-pointer"></div>
                  <div onmouseenter="setChart('Sabtu: Rp 950rb')" onmouseleave="setChart('Arahkan kursor')" class="flex-1 bg-emerald-400 hover:bg-emerald-500 transition-all duration-300 rounded-t-lg h-[92%] hover:h-full cursor-pointer"></div>
                </div>
              </div>

              <div class="flex items-center justify-between px-4 py-3 rounded-xl border border-slate-100 hover:border-blue-300 hover:bg-blue-50/40 transition text-xs bg-white cursor-default">
                <div class="flex items-center gap-2.5">
                  <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                  <span class="font-mono font-bold text-blue-600">VTG-BL01-004</span>
                  <span class="font-semibold text-slate-800 hidden sm:inline">Adidas Trefoil Crewneck</span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold">Terjual</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Seamless Bottom Wave -->
    <div class="wave-divider">
      <svg class="block" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,64 C320,130 640,0 960,55 C1200,96 1350,25 1440,52 L1440,120 L0,120 Z" fill="#ffffff"></path>
      </svg>
    </div>
  </div>

  <!-- SECTION 2: 3 FLOATING CARDS + ORGANIC BLOB -->
  <section id="fitur" class="relative z-[3] py-20 lg:py-28 overflow-hidden bg-white">
    <div class="hidden lg:block pointer-events-none absolute -right-16 top-16 w-[520px] h-[520px] blob-flow animate-morph opacity-90 -z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 items-start">
      <div class="lg:col-span-5 space-y-6 reveal">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
          Bagaimana Vintagely membantu tokomu berkembang
        </h2>
        <p class="text-slate-600 leading-relaxed">
          Tidak ada lagi catatan stok tercecer di buku atau spreadsheet. Setiap pergerakan item dari satu bal hingga terjual di POS saling terhubung otomatis.
        </p>

        <div class="pt-4">
          <div class="card-interactive rounded-2xl p-7 max-w-sm">
            <div class="icon-box w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
            </div>
            <h3 class="font-bold text-lg text-slate-900 mb-2">HPP &amp; Bal Otomatis</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-4">
              Catat modal bal dan estimasi isi. Sistem otomatis menghitung HPP per potong serta mengunci bal agar tidak terhapus sembarangan.
            </p>
            <a href="#alur" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:gap-2.5 transition-all">
              Pelajari alurnya <span>&rarr;</span>
            </a>
          </div>
        </div>
      </div>

      <div class="lg:col-span-7 grid sm:grid-cols-2 gap-7 lg:pl-8 lg:pt-8">
        <div class="card-interactive rounded-2xl p-7 reveal">
          <div class="icon-box w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
          </div>
          <h3 class="font-bold text-lg text-slate-900 mb-2">Inventaris Item Unik</h3>
          <p class="text-sm text-slate-500 leading-relaxed mb-4">
            Setiap potong baju punya SKU sendiri, grade A/B/C, catatan minus, dan status jelas: Draft, Tersedia, Booked, atau Cacat.
          </p>
          <a href="#toolbox" class="inline-flex items-center gap-1.5 text-xs font-bold text-cyan-600 hover:gap-2.5 transition-all">
            Lihat preview <span>&rarr;</span>
          </a>
        </div>

        <div class="card-interactive rounded-2xl p-7 sm:mt-16 reveal">
          <div class="icon-box w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="font-bold text-lg text-slate-900 mb-2">POS &amp; Laporan Laba</h3>
          <p class="text-sm text-slate-500 leading-relaxed mb-4">
            Sekali catat transaksi di POS, status item otomatis berubah jadi Terjual, terkunci aman, dan laba bersih langsung masuk laporan.
          </p>
          <a href="#peran" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:gap-2.5 transition-all">
            Cek manfaatnya <span>&rarr;</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: INTERACTIVE TOOLBOX TABS -->
  <section id="toolbox" class="relative z-[3] py-16 lg:py-24 max-w-7xl mx-auto px-6 bg-white">
    <div class="grid lg:grid-cols-12 gap-12 items-center">
      <!-- Left Interactive Preview Card -->
      <div class="lg:col-span-6 reveal">
        <div class="p-1.5 rounded-3xl bg-gradient-to-tr from-blue-100 via-cyan-100 to-indigo-100 shadow-xl">
          <div class="bg-white rounded-[1.35rem] p-6 space-y-5">
            <!-- Tab Buttons -->
            <div class="flex gap-2 bg-slate-100 p-1 rounded-xl text-xs font-bold">
              <button type="button" onclick="switchTab('inventaris', this)" class="toolbox-tab flex-1 py-2 rounded-lg bg-white text-blue-600 shadow-sm transition cursor-pointer">
                Inventaris
              </button>
              <button type="button" onclick="switchTab('bal', this)" class="toolbox-tab flex-1 py-2 rounded-lg text-slate-500 hover:text-slate-800 transition cursor-pointer">
                HPP Bal
              </button>
              <button type="button" onclick="switchTab('pos', this)" class="toolbox-tab flex-1 py-2 rounded-lg text-slate-500 hover:text-slate-800 transition cursor-pointer">
                POS Kasir
              </button>
            </div>

            <!-- Tab Content: Inventaris -->
            <div id="tab-inventaris" class="toolbox-content space-y-3 text-xs">
              <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 hover:bg-blue-50 transition">
                <div>
                  <div class="font-bold text-slate-800">Russell Athletic Hoodie</div>
                  <div class="text-slate-500 mt-0.5">Hoodie • L • Cream • Grade B</div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold">Booked</span>
              </div>
              <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 hover:bg-blue-50 transition">
                <div>
                  <div class="font-bold text-slate-800">Carhartt Pocket Tee</div>
                  <div class="text-slate-500 mt-0.5">Kaos • XL • Navy • Grade A</div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 font-bold">Tersedia</span>
              </div>
              <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 hover:bg-emerald-50 transition">
                <div>
                  <div class="font-bold text-slate-800">Nike Windbreaker Vintage</div>
                  <div class="text-slate-500 mt-0.5">Jaket • L • Hijau • Grade A</div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-bold">Terjual</span>
              </div>
            </div>

            <!-- Tab Content: HPP Bal -->
            <div id="tab-bal" class="toolbox-content hidden space-y-3 text-xs">
              <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 space-y-2">
                <div class="flex justify-between items-center">
                  <span class="font-mono font-bold text-blue-700">BL-01 • Crewneck Mix Korea</span>
                  <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold">Aktif</span>
                </div>
                <div class="grid grid-cols-3 gap-2 pt-1 text-center">
                  <div class="bg-white rounded-lg p-2"><div class="text-slate-400">Modal</div><div class="font-bold text-slate-800">Rp 2,25 Jt</div></div>
                  <div class="bg-white rounded-lg p-2"><div class="text-slate-400">Estimasi</div><div class="font-bold text-slate-800">50 Pcs</div></div>
                  <div class="bg-white rounded-lg p-2"><div class="text-slate-400">HPP/Pcs</div><div class="font-bold text-blue-600">Rp 45.000</div></div>
                </div>
              </div>
              <div class="p-3 rounded-xl bg-slate-50 text-slate-600">
                Bal otomatis terkunci dari penghapusan selama masih ada item aktif di dalamnya.
              </div>
            </div>

            <!-- Tab Content: POS -->
            <div id="tab-pos" class="toolbox-content hidden space-y-3 text-xs">
              <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 space-y-2.5">
                <div class="flex justify-between font-bold text-slate-800">
                  <span>Adidas Trefoil Crewneck</span>
                  <span class="text-emerald-700">Rp 145.000</span>
                </div>
                <div class="flex justify-between text-slate-500">
                  <span>Channel: Shopee</span>
                  <span>HPP: Rp 45.000</span>
                </div>
                <div class="pt-2 border-t border-emerald-200/70 flex justify-between font-extrabold text-emerald-800">
                  <span>Estimasi Laba Bersih</span>
                  <span>+Rp 100.000</span>
                </div>
              </div>
              <div class="p-3 rounded-xl bg-slate-50 text-slate-600">
                Begitu disimpan, status item di Inventaris otomatis berubah menjadi <strong>Terjual</strong>.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Features List -->
      <div class="lg:col-span-6 space-y-6 reveal">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
          Klik tab di samping untuk lihat cara kerjanya
        </h2>
        <div class="space-y-4">
          <div class="flex gap-4 p-4 rounded-2xl border border-transparent hover:border-blue-100 hover:bg-blue-50/40 transition">
            <div class="shrink-0 w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-extrabold text-sm">01</div>
            <div>
              <h3 class="font-bold text-slate-900">Katalog Draft &rarr; Publish</h3>
              <p class="text-sm text-slate-500 mt-0.5">Simpan item hasil bongkar bal sebagai draft dulu, lalu publish serentak saat siap dijual.</p>
            </div>
          </div>
          <div class="flex gap-4 p-4 rounded-2xl border border-transparent hover:border-cyan-100 hover:bg-cyan-50/40 transition">
            <div class="shrink-0 w-10 h-10 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center font-extrabold text-sm">02</div>
            <div>
              <h3 class="font-bold text-slate-900">Proteksi Anti-Salah Hapus</h3>
              <p class="text-sm text-slate-500 mt-0.5">Item yang sudah terjual otomatis terkunci, dan menu aksi titik tiga mencegah salah klik hapus.</p>
            </div>
          </div>
          <div class="flex gap-4 p-4 rounded-2xl border border-transparent hover:border-indigo-100 hover:bg-indigo-50/40 transition">
            <div class="shrink-0 w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-extrabold text-sm">03</div>
            <div>
              <h3 class="font-bold text-slate-900">Export Laporan CSV</h3>
              <p class="text-sm text-slate-500 mt-0.5">Unduh rekap penjualan, HPP, dan pengeluaran toko kapan saja untuk evaluasi bulanan.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 4: FULL WAVE 3-STEP FLOW (AUTO-PLAY & ANIMATED BG) -->
  <section id="alur" class="wave-section-bg text-white relative">
    <!-- Top Wave -->
    <div class="wave-divider">
      <svg class="block" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,0 L1440,0 L1440,40 C1100,115 450,0 0,70 Z" fill="#ffffff"></path>
      </svg>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16 lg:py-24">
      <div class="text-center max-w-xl mx-auto mb-14 reveal">
        <h2 class="text-3xl sm:text-4xl font-extrabold mb-3">Tiga Langkah yang Saling Terhubung</h2>
        <p class="text-blue-100 text-sm sm:text-base">
          Setiap langkah otomatis memperbarui data di tahap berikutnya tanpa input berulang.
        </p>
      </div>

      <div id="flowStepsWrapper" class="grid md:grid-cols-3 gap-7 items-center">
        <div onclick="setActiveStep(0)" class="flow-step is-active backdrop-blur-md rounded-2xl p-7 text-center cursor-pointer">
          <div class="step-num w-12 h-12 mx-auto mb-4 rounded-2xl flex items-center justify-center font-extrabold text-lg">1</div>
          <h3 class="font-bold text-lg mb-2">Input Bal</h3>
          <p class="text-sm text-blue-50 leading-relaxed">Catat kode bal, harga beli, dan estimasi jumlah potong. HPP dasar langsung terbentuk.</p>
          <div class="flow-progress"></div>
        </div>

        <div onclick="setActiveStep(1)" class="flow-step backdrop-blur-md rounded-2xl p-7 text-center cursor-pointer">
          <div class="step-num w-12 h-12 mx-auto mb-4 rounded-2xl flex items-center justify-center font-extrabold text-lg">2</div>
          <h3 class="font-bold text-lg mb-2">Kurasi Item</h3>
          <p class="text-sm text-blue-50 leading-relaxed">Masukkan detail baju, grade, harga jual, dan tandai kondisi minus jika ada.</p>
          <div class="flow-progress"></div>
        </div>

        <div onclick="setActiveStep(2)" class="flow-step backdrop-blur-md rounded-2xl p-7 text-center cursor-pointer">
          <div class="step-num w-12 h-12 mx-auto mb-4 rounded-2xl flex items-center justify-center font-extrabold text-lg">3</div>
          <h3 class="font-bold text-lg mb-2">Catat di POS</h3>
          <p class="text-sm text-blue-50 leading-relaxed">Pilih channel, simpan transaksi, dan status item, arsip bal, serta laba otomatis update.</p>
          <div class="flow-progress"></div>
        </div>
      </div>

      <!-- Indikator Titik di Bawah -->
      <div class="flex justify-center items-center gap-2.5 mt-10">
        <button type="button" onclick="setActiveStep(0)" class="flow-dot h-2 w-7 rounded-full bg-emerald-400 transition-all duration-300 cursor-pointer" aria-label="Langkah 1"></button>
        <button type="button" onclick="setActiveStep(1)" class="flow-dot h-2 w-2 rounded-full bg-white/40 transition-all duration-300 cursor-pointer" aria-label="Langkah 2"></button>
        <button type="button" onclick="setActiveStep(2)" class="flow-dot h-2 w-2 rounded-full bg-white/40 transition-all duration-300 cursor-pointer" aria-label="Langkah 3"></button>
      </div>
    </div>

    <!-- Bottom Wave -->
    <div class="wave-divider">
      <svg class="block" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,55 C380,125 1040,0 1440,60 L1440,120 L0,120 Z" fill="#ffffff"></path>
      </svg>
    </div>
  </section>

  <!-- SECTION 5: INTERACTIVE CHANNELS -->
  <section id="channel" class="relative z-[3] py-20 lg:py-24 max-w-6xl mx-auto px-6 bg-white">
    <div class="grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-5 reveal">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
          Satu tempat untuk semua channel jualanmu
        </h2>
        <p class="text-slate-600 text-sm sm:text-base max-w-md leading-relaxed">
          Klik salah satu channel di bawah untuk melihat bagaimana Vintagely mencatat setiap transaksi masuk.
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <button type="button" onclick="selectChannel('shopee', this)" class="channel-pill active px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 transition-all cursor-pointer">
            Shopee
          </button>
          <button type="button" onclick="selectChannel('tiktok', this)" class="channel-pill px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 hover:border-blue-300 transition-all cursor-pointer">
            TikTok Shop
          </button>
          <button type="button" onclick="selectChannel('ig', this)" class="channel-pill px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 hover:border-blue-300 transition-all cursor-pointer">
            Instagram
          </button>
          <button type="button" onclick="selectChannel('offline', this)" class="channel-pill px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 hover:border-blue-300 transition-all cursor-pointer">
            Offline
          </button>
        </div>
      </div>

      <div class="lg:col-span-6 reveal">
        <div class="rounded-3xl p-8 bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-2xl transition-all duration-300 hover:-translate-y-2 hover:shadow-blue-900/30">
          <div class="text-xs font-semibold uppercase tracking-wider text-blue-200 mb-2">Channel Terpilih</div>
          <h3 id="ch-title" class="text-2xl font-extrabold mb-3">Shopee</h3>
          <p id="ch-desc" class="text-sm text-blue-100 leading-relaxed mb-5">
            Catat pesanan masuk dari Shopee di menu POS. Stok item otomatis terkunci menjadi Terjual dan potongan biaya admin channel bisa ikut dipantau di Pengaturan.
          </p>
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 text-xs font-bold">
            <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
            <span id="ch-badge">Sinkron ke Laporan Laba &amp; CSV</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 6: TWO ROLE CARDS -->
  <section id="peran" class="relative z-[3] py-12 pb-20 max-w-5xl mx-auto px-6 bg-white">
    <h2 class="text-2xl sm:text-3xl font-extrabold text-center text-slate-900 mb-10 reveal">
      Dirancang untuk Owner &amp; Tim Operasional
    </h2>
    <div class="grid md:grid-cols-2 gap-7">
      <div class="reveal rounded-2xl p-8 text-white bg-gradient-to-br from-emerald-400 to-teal-500 shadow-xl transition-all duration-300 hover:-translate-y-2.5 hover:shadow-2xl hover:shadow-emerald-500/30 cursor-default">
        <h3 class="text-xl font-extrabold mb-2">Untuk Owner Toko</h3>
        <p class="text-sm text-emerald-50 leading-relaxed">
          Pantau laba bersih, modal bal, pengeluaran toko, dan kelola pengaturan channel penjualan kapan saja dari satu layar.
        </p>
      </div>

      <div class="reveal rounded-2xl p-8 text-white bg-gradient-to-br from-blue-500 to-indigo-600 shadow-xl transition-all duration-300 hover:-translate-y-2.5 hover:shadow-2xl hover:shadow-blue-500/30 cursor-default">
        <h3 class="text-xl font-extrabold mb-2">Untuk Admin &amp; Kasir</h3>
        <p class="text-sm text-blue-100 leading-relaxed">
          Input item hasil bongkar bal lebih cepat, kelola status Booked/Cacat, dan catat transaksi POS tanpa ribet.
        </p>
      </div>
    </div>
  </section>

  <!-- CTA & FOOTER -->
  <div class="navy-footer-bg text-white relative">
    <div class="wave-divider">
      <svg class="block" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,0 L1440,0 L1440,45 C1060,115 400,10 0,68 Z" fill="#ffffff"></path>
      </svg>
    </div>

    <section class="max-w-4xl mx-auto px-6 pt-16 pb-20 text-center space-y-5 reveal">
      <h2 class="text-3xl sm:text-4xl font-extrabold">Siap Merapikan Toko Thrift Kamu?</h2>
      <p class="text-slate-400 text-sm sm:text-base max-w-lg mx-auto">
        Buat akun toko sekarang dan mulai kelola bal, inventaris, serta POS dalam satu dashboard modern.
      </p>
      <div class="pt-4 flex flex-wrap justify-center gap-3.5">
        <a href="<?php echo e(route('register')); ?>" class="btn-interactive px-8 py-3.5 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-sm shadow-xl">
          Daftar Gratis Sekarang
        </a>
        <a href="<?php echo e(route('login')); ?>" class="btn-interactive px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white font-semibold text-sm">
          Sudah Punya Akun? Masuk
        </a>
      </div>
    </section>

    <footer class="border-t border-white/10 max-w-7xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
      <div class="flex items-center gap-2 font-bold text-white">
        <span class="w-6 h-6 rounded-md bg-blue-600 flex items-center justify-center text-xs">V</span>
        Vintagely
      </div>
      <div>&copy; <?php echo e(date('Y')); ?> Vintagely. Hak cipta dilindungi.</div>
    </footer>
  </div>

  <script>
    // Navbar blur on scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('nav-scrolled', window.scrollY > 40);
    });

    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('is-visible');
      });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Hero interactive chart label
    function setChart(text) {
      document.getElementById('chartValue').textContent = text;
    }

    // Toolbox interactive tabs
    function switchTab(name, btn) {
      document.querySelectorAll('.toolbox-content').forEach(el => el.classList.add('hidden'));
      document.getElementById('tab-' + name).classList.remove('hidden');

      document.querySelectorAll('.toolbox-tab').forEach(t => {
        t.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
        t.classList.add('text-slate-500');
      });
      btn.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
      btn.classList.remove('text-slate-500');
    }

    // Interactive channel info
    const channelData = {
      shopee: {
        title: 'Shopee',
        desc: 'Catat pesanan masuk dari Shopee di menu POS. Stok item otomatis terkunci menjadi Terjual dan potongan biaya admin channel bisa ikut dipantau di Pengaturan.',
        badge: 'Sinkron ke Laporan Laba & CSV'
      },
      tiktok: {
        title: 'TikTok Shop',
        desc: 'Rekap hasil live atau keranjang kuning dari TikTok Shop dengan cepat. Setiap item unik yang terjual langsung terhitung ke progres bal terkait.',
        badge: 'Auto-Update Progres Bal'
      },
      ig: {
        title: 'Instagram',
        desc: 'Ada yang DM atau komen "Keep"? Ubah status item ke Booked dulu supaya nggak kejual dua kali, lalu catat di POS saat sudah dibayar.',
        badge: 'Status Booked → Terjual'
      },
      offline: {
        title: 'Offline / Toko Fisik',
        desc: 'Pembeli langsung datang ke store atau bazar? Input transaksi di POS dalam hitungan detik dan omzet hari itu langsung masuk Dashboard.',
        badge: 'Tanpa Potongan Admin'
      }
    };

    function selectChannel(key, btn) {
      document.querySelectorAll('.channel-pill').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById('ch-title').textContent = channelData[key].title;
      document.getElementById('ch-desc').textContent = channelData[key].desc;
      document.getElementById('ch-badge').textContent = channelData[key].badge;
    }

    // Auto-play 3 Langkah yang Saling Terhubung
    let activeStep = 0;
    const flowSteps = document.querySelectorAll('.flow-step');
    const flowDots = document.querySelectorAll('.flow-dot');
    let flowTimer;

    function setActiveStep(index) {
      activeStep = index;
      flowSteps.forEach((step, i) => {
        step.classList.remove('is-active');
        void step.offsetWidth;
        if (i === index) step.classList.add('is-active');
      });

      flowDots.forEach((dot, i) => {
        if (i === index) {
          dot.classList.remove('w-2', 'bg-white/40');
          dot.classList.add('w-7', 'bg-emerald-400');
        } else {
          dot.classList.remove('w-7', 'bg-emerald-400');
          dot.classList.add('w-2', 'bg-white/40');
        }
      });

      resetFlowTimer();
    }

    function resetFlowTimer() {
      clearInterval(flowTimer);
      flowTimer = setInterval(() => {
        setActiveStep((activeStep + 1) % flowSteps.length);
      }, 3200);
    }

    const flowWrapper = document.getElementById('flowStepsWrapper');
    if (flowWrapper) {
      flowWrapper.addEventListener('mouseenter', () => clearInterval(flowTimer));
      flowWrapper.addEventListener('mouseleave', () => resetFlowTimer());
      resetFlowTimer();
    }
  </script>
</body>
</html><?php /**PATH C:\laragon\www\vintagely-project\resources\views/welcome.blade.php ENDPATH**/ ?>