<?php $__env->startSection('title', 'Kasir POS'); ?>
<?php $__env->startSection('header', 'Kasir Ringkas (POS)'); ?>

<?php $__env->startSection('content'); ?>
  <div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 card-hover p-5 rounded-2xl bg-white border border-slate-200 h-fit">
      <h2 class="font-bold text-base mb-4">Catat Penjualan</h2>
      <form method="POST" action="<?php echo e(route('pos.store')); ?>" class="space-y-3 text-sm">
        <?php echo csrf_field(); ?>
        <div>
          <label class="block text-xs font-semibold mb-1">Pilih Item</label>
          <select name="item_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
            <?php $__empty_1 = true; $__currentLoopData = $sellableItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <option value="<?php echo e($it->id); ?>"><?php echo e($it->sku); ?> — <?php echo e($it->name); ?> (Rp <?php echo e(number_format($it->target_price, 0, ',', '.')); ?>) [<?php echo e($it->status); ?>]</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <option value="">Tidak ada item Tersedia/Booked</option>
            <?php endif; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Saluran Penjualan</label>
          <select name="sales_channel_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
            <?php $__currentLoopData = $channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($ch->id); ?>"><?php echo e($ch->name); ?> (<?php echo e($ch->admin_percent); ?>% + Rp <?php echo e(number_format($ch->admin_fixed_fee, 0, ',', '.')); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Diskon (Rp)</label>
          <input name="discount" type="number" min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-300" />
        </div>
        <button type="submit" class="btn-hover gold-glow w-full py-2.5 rounded-xl font-bold bg-yellow-400 hover:bg-yellow-300 text-slate-900">Simpan Transaksi</button>
      </form>
    </div>

    <div class="lg:col-span-7 card-hover p-5 rounded-2xl bg-white border border-slate-200 overflow-x-auto">
      <h2 class="font-bold text-base mb-4">Riwayat Transaksi</h2>
      <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase text-slate-500 border-b">
          <tr><th class="py-2">SKU</th><th class="py-2">Saluran</th><th class="py-2 text-right">Akhir</th><th class="py-2 text-right">Admin</th><th class="py-2 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y">
          <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-blue-50/40">
              <td class="py-2.5 font-mono text-xs font-bold text-blue-700"><?php echo e($sale->items->first()?->item?->sku ?? '-'); ?></td>
              <td class="py-2.5 text-xs"><?php echo e($sale->channel->name ?? '-'); ?></td>
              <td class="py-2.5 text-right font-semibold">Rp <?php echo e(number_format($sale->final_total, 0, ',', '.')); ?></td>
              <td class="py-2.5 text-right text-xs text-amber-600">Rp <?php echo e(number_format($sale->admin_fee_total, 0, ',', '.')); ?></td>
              <td class="py-2.5 text-right">
                <form method="POST" action="<?php echo e(route('pos.destroy', $sale)); ?>">
                  <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                  <button class="text-xs text-rose-600 font-semibold hover:underline">Batal</button>
                </form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada transaksi.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\vintagely-project\resources\views/pos/index.blade.php ENDPATH**/ ?>