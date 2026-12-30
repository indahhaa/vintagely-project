<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page_title', 'Dashboard Vintagely'); ?>
<?php $__env->startSection('page_subtitle', 'Ringkasan stok satuan, penjualan lintas saluran, dan profit bersih.'); ?>

<?php $__env->startSection('topbar_actions'); ?>
  <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="flex items-center">
    <select name="period" onchange="this.form.submit()"
            class="px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500">
      <option value="7d" <?php if($period === '7d'): echo 'selected'; endif; ?>>7 Hari Terakhir</option>
      <option value="30d" <?php if($period === '30d'): echo 'selected'; endif; ?>>30 Hari Terakhir</option>
      <option value="month" <?php if($period === 'month'): echo 'selected'; endif; ?>>Bulan Ini</option>
      <option value="all" <?php if($period === 'all'): echo 'selected'; endif; ?>>Semua Waktu</option>
    </select>
  </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <!-- KPI Utama (6 Kartu Laba-Rugi) -->
  <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
    <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-700 to-blue-900 text-white shadow-sm col-span-2 lg:col-span-1 xl:col-span-2">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-blue-100">Laba Bersih</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold <?php echo e($netProfit >= 0 ? 'bg-yellow-400 text-slate-900' : 'bg-rose-500 text-white'); ?>">
          <?php echo e($marginPercent); ?>% margin
        </span>
      </div>
      <div class="text-2xl sm:text-3xl font-extrabold mt-2">
        <?php echo e($netProfit < 0 ? '-' : ''); ?>Rp <?php echo e(number_format(abs($netProfit), 0, ',', '.')); ?>

      </div>
      <div class="text-[11px] text-blue-200 mt-1">Omset − HPP − Admin − OpEx − Cacat</div>
    </div>

    <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Omset Bersih</div>
      <div class="text-lg font-extrabold text-blue-700 dark:text-blue-400 mt-1">Rp <?php echo e(number_format($netRevenue, 0, ',', '.')); ?></div>
      <div class="text-[11px] text-slate-400 mt-1">Diskon: Rp <?php echo e(number_format($discountTotal, 0, ',', '.')); ?></div>
    </div>

    <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">HPP Terjual</div>
      <div class="text-lg font-extrabold text-amber-600 dark:text-amber-400 mt-1">Rp <?php echo e(number_format($hppSold, 0, ',', '.')); ?></div>
      <div class="text-[11px] text-slate-400 mt-1">Laba Kotor: Rp <?php echo e(number_format($grossProfit, 0, ',', '.')); ?></div>
    </div>

    <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Biaya Admin</div>
      <div class="text-lg font-extrabold text-slate-700 dark:text-slate-200 mt-1">Rp <?php echo e(number_format($adminFees, 0, ',', '.')); ?></div>
      <div class="text-[11px] text-slate-400 mt-1">Potongan saluran</div>
    </div>

    <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">OpEx &amp; Rugi Cacat</div>
      <div class="text-lg font-extrabold text-rose-600 dark:text-rose-400 mt-1">Rp <?php echo e(number_format($opexTotal + $defectLoss, 0, ',', '.')); ?></div>
      <div class="text-[11px] text-slate-400 mt-1">OpEx <?php echo e(number_format($opexTotal, 0, ',', '.')); ?> • Cacat <?php echo e(number_format($defectLoss, 0, ',', '.')); ?></div>
    </div>
  </div>

  <!-- Grafik & Ringkasan Status Stok -->
  <div class="grid lg:grid-cols-12 gap-5">
    <div class="lg:col-span-8 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="font-bold text-base">Tren Omset vs Laba Kotor (Setelah Admin)</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Berdasarkan tanggal transaksi penjualan pada periode terpilih.</p>
        </div>
      </div>
      <?php if(count($chartLabels) > 0): ?>
        <div class="h-64">
          <canvas id="revenueChart"></canvas>
        </div>
      <?php else: ?>
        <div class="h-64 flex items-center justify-center text-sm text-slate-400 border border-dashed border-slate-200 dark:border-slate-700 rounded-xl">
          Belum ada data penjualan pada periode ini.
        </div>
      <?php endif; ?>
    </div>

    <!-- Status Stok -->
    <div class="lg:col-span-4 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex flex-col justify-between gap-4">
      <div>
        <h2 class="font-bold text-base mb-3">Status Inventaris</h2>
        <div class="space-y-2.5 text-sm">
          <div class="flex justify-between items-center p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40">
            <span class="font-medium text-emerald-800 dark:text-emerald-300">Tersedia</span>
            <span class="font-extrabold text-emerald-700 dark:text-emerald-300"><?php echo e($stockCounts['tersedia']); ?> pcs</span>
          </div>
          <div class="flex justify-between items-center p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40">
            <span class="font-medium text-amber-800 dark:text-amber-300">Booked</span>
            <span class="font-extrabold text-amber-700 dark:text-amber-300"><?php echo e($stockCounts['booked']); ?> pcs</span>
          </div>
          <div class="flex justify-between items-center p-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/40">
            <span class="font-medium text-blue-800 dark:text-blue-300">Terjual</span>
            <span class="font-extrabold text-blue-700 dark:text-blue-300"><?php echo e($stockCounts['terjual']); ?> pcs</span>
          </div>
          <div class="flex justify-between items-center p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40">
            <span class="font-medium text-rose-800 dark:text-rose-300">Rugi / Cacat</span>
            <span class="font-extrabold text-rose-700 dark:text-rose-300"><?php echo e($stockCounts['cacat']); ?> pcs</span>
          </div>
          <div class="flex justify-between items-center p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800">
            <span class="font-medium text-slate-600 dark:text-slate-300">Masih Draft</span>
            <span class="font-extrabold text-slate-700 dark:text-slate-200"><?php echo e($stockCounts['draft']); ?> pcs</span>
          </div>
        </div>
      </div>

      <div class="pt-3 border-t border-slate-200 dark:border-slate-800 text-xs">
        <div class="flex justify-between mb-1">
          <span class="text-slate-500 dark:text-slate-400">Potensi Omset Stok Tersedia</span>
          <span class="font-bold text-blue-700 dark:text-blue-400">Rp <?php echo e(number_format($availableStockValue, 0, ',', '.')); ?></span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-500 dark:text-slate-400">Modal Tertahan (HPP)</span>
          <span class="font-semibold">Rp <?php echo e(number_format($availableStockCost, 0, ',', '.')); ?></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Performa Saluran & Progress Bal -->
  <div class="grid lg:grid-cols-2 gap-5">
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <h2 class="font-bold text-base mb-4">Performa per Saluran Penjualan</h2>
      <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $channelStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php
            $pct = $netRevenue > 0 ? round(($ch['revenue'] / $netRevenue) * 100) : 0;
          ?>
          <div>
            <div class="flex justify-between text-sm mb-1">
              <span class="font-semibold"><?php echo e($ch['name']); ?> <span class="text-xs text-slate-400 font-normal">(<?php echo e($ch['count']); ?> transaksi)</span></span>
              <span class="font-bold text-blue-700 dark:text-blue-400">Rp <?php echo e(number_format($ch['revenue'], 0, ',', '.')); ?> <span class="text-xs text-slate-400">(<?php echo e($pct); ?>%)</span></span>
            </div>
            <div class="h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
              <div class="h-full bg-gradient-to-r from-blue-600 to-yellow-400 rounded-full" style="width: <?php echo e($pct); ?>%"></div>
            </div>
            <div class="text-[11px] text-slate-400 mt-1">Biaya admin: Rp <?php echo e(number_format($ch['admin_fee'], 0, ',', '.')); ?></div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="text-sm text-slate-400">Belum ada penjualan pada periode ini.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <h2 class="font-bold text-base mb-4">Progress Balik Modal Bal Aktif</h2>
      <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $baleStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
            <div class="flex justify-between items-start gap-2 mb-2">
              <div>
                <div class="font-bold text-sm"><?php echo e($b['code']); ?> — <?php echo e($b['name']); ?></div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Terjual <?php echo e($b['sold_count']); ?> / <?php echo e($b['total_items']); ?> item terdata</div>
              </div>
              <span class="px-2 py-0.5 rounded-full text-xs font-bold <?php echo e($b['bep_percent'] >= 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700'); ?>">
                <?php echo e($b['bep_percent']); ?>% BEP
              </span>
            </div>
            <div class="h-2 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden mb-1.5">
              <div class="h-full <?php echo e($b['bep_percent'] >= 100 ? 'bg-emerald-500' : 'bg-blue-600'); ?> rounded-full" style="width: <?php echo e($b['bep_percent']); ?>%"></div>
            </div>
            <div class="flex justify-between text-[11px] text-slate-500 dark:text-slate-400">
              <span>Kembali: <strong>Rp <?php echo e(number_format($b['returned'], 0, ',', '.')); ?></strong></span>
              <span>Modal: Rp <?php echo e(number_format($b['modal'], 0, ',', '.')); ?></span>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="text-sm text-slate-400">Belum ada bal aktif.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Transaksi & Biaya Terbaru -->
  <div class="grid lg:grid-cols-12 gap-5">
    <div class="lg:col-span-7 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-x-auto">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-bold text-base">Transaksi Penjualan Terbaru</h2>
        <?php if(Route::has('pos.index')): ?>
          <a href="<?php echo e(route('pos.index')); ?>" class="text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">+ Kasir POS</a>
        <?php endif; ?>
      </div>
      <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800">
          <tr>
            <th class="py-2 pr-3">Tanggal</th>
            <th class="py-2 pr-3">Saluran</th>
            <th class="py-2 pr-3">Item</th>
            <th class="py-2 text-right">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="py-2.5 pr-3 whitespace-nowrap text-xs text-slate-500"><?php echo e(\Carbon\Carbon::parse($sale->sold_at)->format('d M Y')); ?></td>
              <td class="py-2.5 pr-3 font-medium"><?php echo e($sale->channel->name ?? '-'); ?></td>
              <td class="py-2.5 pr-3 text-xs text-slate-600 dark:text-slate-300">
                <?php echo e($sale->items->map(fn ($si) => $si->item->name ?? 'Item')->implode(', ')); ?>

              </td>
              <td class="py-2.5 text-right font-bold text-blue-700 dark:text-blue-400 whitespace-nowrap">
                Rp <?php echo e(number_format($sale->final_total, 0, ',', '.')); ?>

              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="4" class="py-6 text-center text-slate-400">Belum ada transaksi.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="lg:col-span-5 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-bold text-base">Biaya Operasional Terbaru</h2>
        <?php if(Route::has('expenses.index')): ?>
          <a href="<?php echo e(route('expenses.index')); ?>" class="text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">Lihat Semua</a>
        <?php endif; ?>
      </div>
      <div class="space-y-2.5">
        <?php $__empty_1 = true; $__currentLoopData = $recentExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60">
            <div class="min-w-0 pr-3">
              <div class="text-sm font-semibold truncate"><?php echo e($exp->category); ?></div>
              <div class="text-xs text-slate-500 dark:text-slate-400 truncate"><?php echo e($exp->note ?: '-'); ?> • <?php echo e(\Carbon\Carbon::parse($exp->spent_at)->format('d M')); ?></div>
            </div>
            <div class="text-sm font-bold text-rose-600 dark:text-rose-400 whitespace-nowrap">
              -Rp <?php echo e(number_format($exp->amount, 0, ',', '.')); ?>

            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="text-sm text-slate-400 py-4 text-center">Belum ada biaya OpEx.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if(count($chartLabels) > 0): ?>
<script>
  let revChart;
  function renderRevenueChart() {
    const ctx = document.getElementById('revenueChart');
    if (!ctx || typeof Chart === 'undefined') return;
    if (revChart) revChart.destroy();

    const isDark = document.documentElement.classList.contains('dark');
    const tickColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? 'rgba(148,163,184,0.12)' : 'rgba(15,23,42,0.06)';

    revChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
        datasets: [
          {
            label: 'Omset Bersih',
            data: <?php echo json_encode($chartRevenue, 15, 512) ?>,
            backgroundColor: 'rgba(29, 78, 216, 0.85)',
            borderRadius: 6,
          },
          {
            label: 'Laba Kotor (Setelah Admin)',
            data: <?php echo json_encode($chartProfit, 15, 512) ?>,
            backgroundColor: 'rgba(250, 204, 21, 0.9)',
            borderRadius: 6,
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { labels: { color: tickColor } },
          tooltip: {
            callbacks: {
              label: (c) => `${c.dataset.label}: Rp ${Number(c.raw).toLocaleString('id-ID')}`
            }
          }
        },
        scales: {
          x: { ticks: { color: tickColor }, grid: { display: false } },
          y: {
            ticks: {
              color: tickColor,
              callback: (v) => 'Rp ' + (v / 1000).toLocaleString('id-ID') + 'k'
            },
            grid: { color: gridColor }
          }
        }
      }
    });
  }

  renderRevenueChart();
  window.addEventListener('vintagely:theme-changed', renderRevenueChart);
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\vintagely-project\resources\views/dashboard.blade.php ENDPATH**/ ?>