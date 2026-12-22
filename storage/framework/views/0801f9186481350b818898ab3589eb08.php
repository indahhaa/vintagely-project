<?php $__env->startSection('title', 'Bal Pembelian'); ?>
<?php $__env->startSection('header', 'Bal Pembelian & Auto-Arsip'); ?>

<?php $__env->startSection('content'); ?>
  <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 mb-6">
    <h2 class="font-bold text-base mb-3">Catat Bal Baru</h2>
    <form method="POST" action="<?php echo e(route('bales.store')); ?>" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
      <?php echo csrf_field(); ?>
      <input name="code" required placeholder="Kode (BL01)" class="px-3 py-2 rounded-xl border border-slate-300 uppercase" />
      <input name="name" required placeholder="Nama Bal" class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="supplier" placeholder="Supplier" class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="purchased_at" type="date" value="<?php echo e(date('Y-m-d')); ?>" required class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="modal_cost" type="number" min="1" required placeholder="Modal Bal (Rp)" class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="extra_cost" type="number" min="0" value="0" placeholder="Biaya Tambahan" class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="estimated_qty" type="number" min="1" required placeholder="Estimasi Isi (pcs)" class="px-3 py-2 rounded-xl border border-slate-300" />
      <button type="submit" class="btn-hover gold-glow px-4 py-2 rounded-xl font-bold bg-yellow-400 hover:bg-yellow-300 text-slate-900">+ Simpan Bal</button>
    </form>
  </div>

  <div class="grid md:grid-cols-2 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $bales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 space-y-2">
        <div class="flex justify-between items-start">
          <div>
            <span class="px-2 py-0.5 rounded bg-blue-700 text-yellow-300 font-mono text-xs font-bold"><?php echo e($bale->code); ?></span>
            <h3 class="font-bold text-lg mt-1"><?php echo e($bale->name); ?></h3>
            <p class="text-xs text-slate-500"><?php echo e($bale->supplier ?? '-'); ?> • <?php echo e($bale->purchased_at->format('d M Y')); ?></p>
          </div>
          <span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo e($bale->is_archived ? 'bg-slate-200 text-slate-700' : 'bg-blue-100 text-blue-800'); ?>">
            <?php echo e($bale->is_archived ? 'Arsip' : 'Aktif'); ?>

          </span>
        </div>
        <div class="grid grid-cols-3 gap-2 text-xs pt-2">
          <div class="p-2.5 rounded-xl bg-slate-50"><div class="text-slate-500">Modal</div><div class="font-bold">Rp <?php echo e(number_format($bale->modal_cost + $bale->extra_cost, 0, ',', '.')); ?></div></div>
          <div class="p-2.5 rounded-xl bg-blue-50"><div class="text-slate-500">HPP / pcs</div><div class="font-bold text-blue-700">Rp <?php echo e(number_format($bale->hpp_per_pcs, 0, ',', '.')); ?></div></div>
          <div class="p-2.5 rounded-xl bg-amber-50"><div class="text-slate-500">Terjual</div><div class="font-bold text-amber-700"><?php echo e($bale->sold_items_count); ?> / <?php echo e($bale->active_items_count); ?></div></div>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-span-2 p-8 text-center rounded-2xl border border-dashed border-slate-300 text-slate-500">Belum ada bal pembelian.</div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\vintagely-project\resources\views/bales/index.blade.php ENDPATH**/ ?>