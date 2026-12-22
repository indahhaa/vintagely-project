@extends('layouts.app')
@section('title', 'Kasir POS')
@section('header', 'Kasir Ringkas (POS)')

@section('content')
  <div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 card-hover p-5 rounded-2xl bg-white border border-slate-200 h-fit">
      <h2 class="font-bold text-base mb-4">Catat Penjualan</h2>
      <form method="POST" action="{{ route('pos.store') }}" class="space-y-3 text-sm">
        @csrf
        <div>
          <label class="block text-xs font-semibold mb-1">Pilih Item</label>
          <select name="item_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
            @forelse($sellableItems as $it)
              <option value="{{ $it->id }}">{{ $it->sku }} — {{ $it->name }} (Rp {{ number_format($it->target_price, 0, ',', '.') }}) [{{ $it->status }}]</option>
            @empty
              <option value="">Tidak ada item Tersedia/Booked</option>
            @endforelse
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Saluran Penjualan</label>
          <select name="sales_channel_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
            @foreach($channels as $ch)
              <option value="{{ $ch->id }}">{{ $ch->name }} ({{ $ch->admin_percent }}% + Rp {{ number_format($ch->admin_fixed_fee, 0, ',', '.') }})</option>
            @endforeach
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
          @forelse($sales as $sale)
            <tr class="hover:bg-blue-50/40">
              <td class="py-2.5 font-mono text-xs font-bold text-blue-700">{{ $sale->items->first()?->item?->sku ?? '-' }}</td>
              <td class="py-2.5 text-xs">{{ $sale->channel->name ?? '-' }}</td>
              <td class="py-2.5 text-right font-semibold">Rp {{ number_format($sale->final_total, 0, ',', '.') }}</td>
              <td class="py-2.5 text-right text-xs text-amber-600">Rp {{ number_format($sale->admin_fee_total, 0, ',', '.') }}</td>
              <td class="py-2.5 text-right">
                <form method="POST" action="{{ route('pos.destroy', $sale) }}">
                  @csrf @method('DELETE')
                  <button class="text-xs text-rose-600 font-semibold hover:underline">Batal</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada transaksi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
