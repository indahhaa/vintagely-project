<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar — Vintagely</title>
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <div class="text-center mb-6">
      <div class="font-extrabold text-2xl text-blue-700">Vintage<span class="text-amber-500">ly</span></div>
      <p class="text-sm text-slate-500 mt-1">Buat akun toko thrift baru</p>
    </div>
    <?php if($errors->any()): ?>
      <div class="mb-4 p-3 rounded-xl bg-rose-50 text-rose-700 text-xs"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>
    <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-3.5 text-sm">
      <?php echo csrf_field(); ?>
      <div>
        <label class="block text-xs font-semibold mb-1">Nama Toko</label>
        <input name="store_name" value="<?php echo e(old('store_name')); ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
        <input name="name" value="<?php echo e(old('name')); ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold mb-1">Email</label>
        <input name="email" type="email" value="<?php echo e(old('email')); ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold mb-1">Password</label>
        <input name="password" type="password" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold mb-1">Ulangi Password</label>
        <input name="password_confirmation" type="password" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
      </div>
      <button type="submit" class="btn-hover gold-glow w-full py-2.5 rounded-xl font-bold bg-yellow-400 hover:bg-yellow-300 text-slate-900">Daftar Gratis</button>
    </form>
    <p class="text-xs text-center text-slate-500 mt-5">Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="text-blue-700 font-bold hover:underline">Masuk</a></p>
  </div>
</body>
</html>
<?php /**PATH C:\laragon\www\vintagely-project\resources\views/auth/register.blade.php ENDPATH**/ ?>