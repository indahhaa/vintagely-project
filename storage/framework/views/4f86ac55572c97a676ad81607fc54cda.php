<?php $__env->startSection('title', 'Pengaturan'); ?>
<?php $__env->startSection('header', 'Pengaturan Saluran Penjualan'); ?>

<?php $__env->startSection('content'); ?>
  <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 space-y-4">
    <h2 class="font-bold text-base">Tarif Biaya Admin per Saluran</h2>
    <?php $__currentLoopData = $channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <form method="POST" action="<?php echo e(route('settings.channels.update', $ch)); ?>" class="grid sm:grid-cols-4 gap-3 items-center p-3 rounded-xl bg-slate-50 text-sm">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <div class="font-semibold"><?php echo e($ch->name); ?></div>
        <input name="admin_percent" type="number" step="0.01" min="0" max="100" value="<?php echo e($ch->admin_percent); ?>" class="px-3 py-1.5 rounded-lg border border-slate-300" />
        <input name="admin_fixed_fee" type="number" min="0" value="<?php echo e($ch->admin_fixed_fee); ?>" class="px-3 py-1.5 rounded-lg border border-slate-300" />
        <button type="submit" class="btn-hover px-3 py-1.5 rounded-lg font-bold bg-blue-700 text-white hover:bg-blue-800 text-xs">Simpan</button>
      </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\vintagely-project\resources\views/settings/index.blade.php ENDPATH**/ ?>