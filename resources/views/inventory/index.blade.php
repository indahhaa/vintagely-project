@extends('layouts.app')
@section('title', 'Inventaris')
@section('header', 'Inventaris & Draft Katalog')

@section('content')
  <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 mb-5">
    <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
      <h2 class="font-bold text-base">Tambah Item Unik</h2>
      @if($draftCount > 0)
        <form method="POST" action="{{ route('inventory.publish') }}">
          @csrf
          <button type="submit" class="btn-hover px-4 py-1.5 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800">Publish Draft ({{ $draftCount }})</button>
        </form>
      @endif
    </div>
    <form method="POST" action="{{ route('inventory.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
      @csrf
      <select name="bale_id" required class="px-3 py-2 rounded-xl border border-slate-300">
        @foreach($bales as $b)
          <option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>
        @endforeach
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

  <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
        <tr><th class="px-4 py-3">SKU</th><th class="px-4 py-3">Item</th><th class="px-4 py-3">Grade</th><th class="px-4 py-3">HPP</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y">
        @forelse($items as $item)
          <tr class="hover:bg-blue-50/40">
            <td class="px-4 py-3 font-mono text-xs font-bold text-blue-700">{{ $item->sku }}</td>
            <td class="px-4 py-3">
              <div class="font-semibold">{{ $item->name }}</div>
              <div class="text-xs text-slate-500">{{ $item->category }} • {{ $item->size }} • {{ $item->color ?? '-' }}</div>
            </td>
            <td class="px-4 py-3 text-xs">{{ $item->grade }}</td>
            <td class="px-4 py-3 text-xs">Rp {{ number_format($item->cost_price, 0, ',', '.') }}</td>
            <td class="px-4 py-3 font-semibold">Rp {{ number_format($item->target_price, 0, ',', '.') }}</td>
            <td class="px-4 py-3 text-xs font-bold">
              @if($item->publish_state === 'draft')
                <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-700">Draft</span>
              @else
                <span class="px-2 py-0.5 rounded-full {{ $item->status === 'Booked' ? 'bg-yellow-100 text-amber-800' : ($item->status === 'Terjual' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'Rugi/Cacat' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-800')) }}">{{ $item->status }}</span>
              @endif
            </td>
            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
              @if($item->publish_state === 'active' && in_array($item->status, ['Tersedia', 'Booked']))
                <form class="inline" method="POST" action="{{ route('inventory.book', $item) }}">
                  @csrf @method('PATCH')
                  <button class="px-2.5 py-1 rounded-lg bg-yellow-100 text-amber-800 text-xs font-bold">{{ $item->status === 'Booked' ? 'Unbook' : 'Book' }}</button>
                </form>
                <form class="inline" method="POST" action="{{ route('inventory.defect', $item) }}">
                  @csrf @method('PATCH')
                  <button class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 text-xs font-bold">Cacat</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="p-8 text-center text-slate-500">Belum ada item.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $items->links() }}</div>
@endsection
