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
      <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 space-y-3">
        <div class="flex justify-between items-start gap-2">
          <div>
            <span class="px-2 py-0.5 rounded bg-blue-700 text-yellow-300 font-mono text-xs font-bold"><?php echo e($bale->code); ?></span>
            <h3 class="font-bold text-lg mt-1"><?php echo e($bale->name); ?></h3>
            <p class="text-xs text-slate-500"><?php echo e($bale->supplier ?? '-'); ?> • <?php echo e($bale->purchased_at->format('d M Y')); ?></p>
          </div>
          <span class="px-2.5 py-0.5 rounded-full text-xs font-bold shrink-0 <?php echo e($bale->is_archived ? 'bg-slate-200 text-slate-700' : 'bg-blue-100 text-blue-800'); ?>">
            <?php echo e($bale->is_archived ? 'Arsip' : 'Aktif'); ?>

          </span>
        </div>

        <div class="grid grid-cols-3 gap-2 text-xs pt-1">
          <div class="p-2.5 rounded-xl bg-slate-50"><div class="text-slate-500">Modal</div><div class="font-bold">Rp <?php echo e(number_format($bale->modal_cost + $bale->extra_cost, 0, ',', '.')); ?></div></div>
          <div class="p-2.5 rounded-xl bg-blue-50"><div class="text-slate-500">HPP / pcs</div><div class="font-bold text-blue-700">Rp <?php echo e(number_format($bale->hpp_per_pcs, 0, ',', '.')); ?></div></div>
          <div class="p-2.5 rounded-xl bg-amber-50"><div class="text-slate-500">Terjual</div><div class="font-bold text-amber-700"><?php echo e($bale->sold_items_count); ?> / <?php echo e($bale->active_items_count); ?></div></div>
        </div>

          <?php
            $balePayload = [
              'url' => route('bales.update', $bale),
              'code' => $bale->code,
              'name' => $bale->name,
              'supplier' => $bale->supplier ?? '',
              'purchased_at' => $bale->purchased_at->format('Y-m-d'),
              'modal_cost' => $bale->modal_cost,
              'extra_cost' => $bale->extra_cost ?? 0,
              'estimated_qty' => $bale->estimated_qty,
            ];
          ?>

        <div class="flex justify-end items-center gap-2 pt-2 border-t border-slate-100">
          <button type="button"
                  onclick="openEditBaleModal(<?php echo e(Js::from($balePayload)); ?>)"
                  class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold cursor-pointer">
            Edit
          </button>

          <form class="inline" method="POST" action="<?php echo e(route('bales.destroy', $bale)); ?>"
                onsubmit="return confirm('Yakin ingin menghapus bal <?php echo e($bale->code); ?>?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold cursor-pointer">
              Hapus
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-span-2 p-8 text-center rounded-2xl border border-dashed border-slate-300 text-slate-500">Belum ada bal pembelian.</div>
    <?php endif; ?>
  </div>

  <!-- Modal Edit Bal -->
  <div id="editBaleModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 shadow-xl">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Edit Bal <span id="editBaleTitle" class="text-blue-600 font-mono text-sm"></span></h3>
        <button type="button" onclick="closeEditBaleModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
      </div>
      <form id="editBaleForm" method="POST" class="space-y-3 text-sm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold mb-1">Kode</label>
            <input id="edit_bale_code" type="text" name="code" required class="w-full px-3 py-2 rounded-xl border border-slate-300 uppercase dark:bg-slate-800 dark:border-slate-700">
          </div>
          <div class="col-span-2">
            <label class="block text-xs font-semibold mb-1">Nama Bal</label>
            <input id="edit_bale_name" type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold mb-1">Supplier</label>
            <input id="edit_bale_supplier" type="text" name="supplier" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Tanggal Beli</label>
            <input id="edit_bale_purchased_at" type="date" name="purchased_at" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold mb-1">Modal Bal (Rp)</label>
            <input id="edit_bale_modal_cost" type="number" name="modal_cost" min="1" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Biaya Tambahan</label>
            <input id="edit_bale_extra_cost" type="number" name="extra_cost" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Estimasi Isi</label>
            <input id="edit_bale_estimated_qty" type="number" name="estimated_qty" min="1" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeEditBaleModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  function openEditBaleModal(bale) {
    document.getElementById('editBaleForm').action = bale.url;
    document.getElementById('editBaleTitle').textContent = bale.code;
    document.getElementById('edit_bale_code').value = bale.code;
    document.getElementById('edit_bale_name').value = bale.name;
    document.getElementById('edit_bale_supplier').value = bale.supplier;
    document.getElementById('edit_bale_purchased_at').value = bale.purchased_at;
    document.getElementById('edit_bale_modal_cost').value = bale.modal_cost;
    document.getElementById('edit_bale_extra_cost').value = bale.extra_cost;
    document.getElementById('edit_bale_estimated_qty').value = bale.estimated_qty;

    const modal = document.getElementById('editBaleModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeEditBaleModal() {
    const modal = document.getElementById('editBaleModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\vintagely-project\resources\views/bales/index.blade.php ENDPATH**/ ?>