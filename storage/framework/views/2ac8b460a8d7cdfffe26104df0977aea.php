<?php $__env->startSection('title', 'Inventaris'); ?>
<?php $__env->startSection('header', 'Inventaris & Draft Katalog'); ?>

<?php $__env->startSection('content'); ?>
  <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 mb-5">
    <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
      <h2 class="font-bold text-base">Tambah Item Unik</h2>
      <?php if($draftCount > 0): ?>
        <form method="POST" action="<?php echo e(route('inventory.publish')); ?>">
          <?php echo csrf_field(); ?>
          <button type="submit" class="btn-hover px-4 py-1.5 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800">Publish Draft (<?php echo e($draftCount); ?>)</button>
        </form>
      <?php endif; ?>
    </div>
    <form method="POST" action="<?php echo e(route('inventory.store')); ?>" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
      <?php echo csrf_field(); ?>
      <select name="bale_id" required class="px-3 py-2 rounded-xl border border-slate-300">
        <?php $__currentLoopData = $bales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($b->id); ?>"><?php echo e($b->code); ?> — <?php echo e($b->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <input name="name" required placeholder="Nama / Merek Item" class="px-3 py-2 rounded-xl border border-slate-300" />
      <select name="category" class="px-3 py-2 rounded-xl border border-slate-300">
        <option>Crewneck</option><option>Hoodie</option><option>Jaket</option><option>Kaos</option><option>Kemeja</option><option>Celana</option><option>Lainnya</option>
      </select>
      <select name="size" class="px-3 py-2 rounded-xl border border-slate-300">
        <option>S</option><option selected>M</option><option>L</option><option>XL</option><option>XXL</option><option>All Size</option>
      </select>
      <input name="color" placeholder="Warna" class="px-3 py-2 rounded-xl border border-slate-300" />
      <select name="grade" class="px-3 py-2 rounded-xl border border-slate-300">
        <option>A</option><option selected>B</option><option>C</option>
      </select>
      <input name="target_price" type="number" min="1000" required placeholder="Harga Jual (Rp)" class="px-3 py-2 rounded-xl border border-slate-300" />
      <select name="publish_state" class="px-3 py-2 rounded-xl border border-slate-300">
        <option value="active">Langsung Aktif</option>
        <option value="draft">Simpan Draft</option>
      </select>
      <input name="defect_notes" placeholder="Catatan minus (opsional)" class="sm:col-span-2 lg:col-span-3 px-3 py-2 rounded-xl border border-slate-300" />
      <button type="submit" class="btn-hover gold-glow px-4 py-2 rounded-xl font-bold bg-yellow-400 hover:bg-yellow-300 text-slate-900">+ Simpan Item</button>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto pb-16">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
        <tr>
          <th class="px-4 py-3">SKU</th>
          <th class="px-4 py-3">Item</th>
          <th class="px-4 py-3">Grade</th>
          <th class="px-4 py-3">HPP</th>
          <th class="px-4 py-3">Harga</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-center">Aksi</th>
          <th class="w-10 pr-3 py-3"></th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="hover:bg-blue-50/40">
            <td class="px-4 py-3 font-mono text-xs font-bold text-blue-700 whitespace-nowrap"><?php echo e($item->sku); ?></td>
            <td class="px-4 py-3">
              <div class="font-semibold"><?php echo e($item->name); ?></div>
              <div class="text-xs text-slate-500"><?php echo e($item->category); ?> • <?php echo e($item->size); ?> • <?php echo e($item->color ?? '-'); ?></div>
            </td>
            <td class="px-4 py-3 text-xs"><?php echo e($item->grade); ?></td>
            <td class="px-4 py-3 text-xs whitespace-nowrap">Rp <?php echo e(number_format($item->cost_price, 0, ',', '.')); ?></td>
            <td class="px-4 py-3 font-semibold whitespace-nowrap">Rp <?php echo e(number_format($item->target_price, 0, ',', '.')); ?></td>
            <td class="px-4 py-3 text-xs font-bold whitespace-nowrap">
              <?php if($item->publish_state === 'draft'): ?>
                <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-700">Draft</span>
              <?php else: ?>
                <span class="px-2 py-0.5 rounded-full <?php echo e($item->status === 'Booked' ? 'bg-yellow-100 text-amber-800' : ($item->status === 'Terjual' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'Rugi/Cacat' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-800'))); ?>"><?php echo e($item->status); ?></span>
              <?php endif; ?>
            </td>

            <!-- Kolom Aksi (tengah): Book/Unbook & Cacat -->
            <td class="px-4 py-3 text-center whitespace-nowrap">
              <div class="inline-flex items-center justify-center gap-1.5">
                <?php if($item->publish_state === 'active' && in_array($item->status, ['Tersedia', 'Booked'])): ?>
                  <form class="inline" method="POST" action="<?php echo e(route('inventory.book', $item)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="px-2.5 py-1 rounded-lg bg-yellow-100 text-amber-800 text-xs font-bold cursor-pointer"><?php echo e($item->status === 'Booked' ? 'Unbook' : 'Book'); ?></button>
                  </form>
                  <form class="inline" method="POST" action="<?php echo e(route('inventory.defect', $item)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 text-xs font-bold cursor-pointer">Cacat</button>
                  </form>
                <?php elseif($item->status === 'Terjual'): ?>
                  <span class="text-xs text-slate-400">Terkunci</span>
                <?php endif; ?>
              </div>
            </td>

            <!-- Kolom Titik Tiga (selalu di paling kanan) -->
            <td class="w-10 pr-3 py-3 text-right whitespace-nowrap">
              <?php if($item->status !== 'Terjual'): ?>
                <?php
                  $itemPayload = [
                    'url' => route('inventory.update', $item),
                    'sku' => $item->sku,
                    'name' => $item->name,
                    'category' => $item->category,
                    'size' => $item->size,
                    'color' => $item->color ?? '',
                    'grade' => $item->grade,
                    'defect_notes' => $item->defect_notes ?? '',
                    'target_price' => $item->target_price,
                    'publish_state' => $item->publish_state,
                  ];
                ?>
                <div class="relative inline-block text-left item-menu-wrapper">
                  <button type="button"
                          onclick="toggleItemMenu(event, 'menu-item-<?php echo e($item->id); ?>')"
                          class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer"
                          title="Aksi lainnya"
                          aria-label="Aksi lainnya">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M10 3a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM10 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM11.5 15.5a1.5 1.5 0 10-3 0 1.5 1.5 0 003 0z" />
                    </svg>
                  </button>

                  <div id="menu-item-<?php echo e($item->id); ?>"
                       class="item-dropdown hidden absolute right-0 mt-1 w-32 rounded-xl bg-white border border-slate-200 shadow-lg py-1 z-30 text-left">
                    <button type="button"
                            onclick="closeAllItemMenus(); openEditItemModal(<?php echo e(Js::from($itemPayload)); ?>)"
                            class="w-full px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700 flex items-center gap-2 cursor-pointer">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                      </svg>
                      Edit
                    </button>

                    <form method="POST" action="<?php echo e(route('inventory.destroy', $item)); ?>" onsubmit="return confirm('Hapus item <?php echo e($item->sku); ?>?')">
                      <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                      <button type="submit"
                              class="w-full px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Hapus
                      </button>
                    </form>
                  </div>
                </div>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="8" class="p-8 text-center text-slate-500">Belum ada item.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4"><?php echo e($items->links()); ?></div>

  <!-- Modal Edit Item -->
  <div id="editItemModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 shadow-xl">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Edit Item <span id="editItemSku" class="text-blue-600 font-mono text-sm"></span></h3>
        <button type="button" onclick="closeEditItemModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
      </div>
      <form id="editItemForm" method="POST" class="space-y-3 text-sm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <div>
          <label class="block text-xs font-semibold mb-1">Nama / Merek Item</label>
          <input id="edit_name" type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold mb-1">Kategori</label>
            <select id="edit_category" name="category" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
              <option>Crewneck</option><option>Hoodie</option><option>Jaket</option><option>Kaos</option><option>Kemeja</option><option>Celana</option><option>Lainnya</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Ukuran</label>
            <select id="edit_size" name="size" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
              <option>S</option><option>M</option><option>L</option><option>XL</option><option>XXL</option><option>All Size</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold mb-1">Warna</label>
            <input id="edit_color" type="text" name="color" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Grade</label>
            <select id="edit_grade" name="grade" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
              <option>A</option><option>B</option><option>C</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Catatan Minus (Opsional)</label>
          <input id="edit_defect_notes" type="text" name="defect_notes" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold mb-1">Harga Jual (Rp)</label>
            <input id="edit_target_price" type="number" name="target_price" min="1000" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Status Publish</label>
            <select id="edit_publish_state" name="publish_state" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:bg-slate-800 dark:border-slate-700">
              <option value="active">Langsung Aktif</option>
              <option value="draft">Simpan Draft</option>
            </select>
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeEditItemModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  function closeAllItemMenus() {
    document.querySelectorAll('.item-dropdown').forEach(el => el.classList.add('hidden'));
  }

  function toggleItemMenu(event, menuId) {
    event.stopPropagation();
    const target = document.getElementById(menuId);
    const isHidden = target.classList.contains('hidden');
    closeAllItemMenus();
    if (isHidden) {
      target.classList.remove('hidden');
    }
  }

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.item-menu-wrapper')) {
      closeAllItemMenus();
    }
  });

  function openEditItemModal(item) {
    document.getElementById('editItemForm').action = item.url;
    document.getElementById('editItemSku').textContent = item.sku;
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_category').value = item.category;
    document.getElementById('edit_size').value = item.size;
    document.getElementById('edit_color').value = item.color;
    document.getElementById('edit_grade').value = item.grade;
    document.getElementById('edit_defect_notes').value = item.defect_notes;
    document.getElementById('edit_target_price').value = item.target_price;
    document.getElementById('edit_publish_state').value = item.publish_state;

    const modal = document.getElementById('editItemModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeEditItemModal() {
    const modal = document.getElementById('editItemModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\vintagely-project\resources\views/inventory/index.blade.php ENDPATH**/ ?>