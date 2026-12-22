@extends('layouts.app')
@section('title', 'Biaya OpEx')
@section('header', 'Biaya Operasional (OpEx)')

@section('content')
  <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 mb-5">
    <h2 class="font-bold text-base mb-3">Catat Biaya Operasional</h2>
    <form method="POST" action="{{ route('expenses.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 text-sm">
      @csrf
      <select name="category" class="px-3 py-2 rounded-xl border border-slate-300">
        <option>Laundry</option><option>Packing</option><option>Sewa Lapak</option><option>Iklan</option><option>Ongkir</option><option>Lainnya</option>
      </select>
      <input name="note" required placeholder="Keterangan" class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="amount" type="number" min="1" required placeholder="Nominal (Rp)" class="px-3 py-2 rounded-xl border border-slate-300" />
      <input name="spent_at" type="date" value="{{ date('Y-m-d') }}" required class="px-3 py-2 rounded-xl border border-slate-300" />
      <button type="submit" class="btn-hover gold-glow px-4 py-2 rounded-xl font-bold bg-yellow-400 hover:bg-yellow-300 text-slate-900">+ Simpan</button>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3 text-right">Nominal</th><th class="px-4 py-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y">
        @forelse($expenses as $e)
          <tr class="hover:bg-blue-50/40">
            <td class="px-4 py-3 text-xs">{{ $e->spent_at->format('d M Y') }}</td>
            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">{{ $e->category }}</span></td>
            <td class="px-4 py-3">{{ $e->note }}</td>
            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
            <td class="px-4 py-3 text-right">
              <form method="POST" action="{{ route('expenses.destroy', $e) }}">
                @csrf @method('DELETE')
                <button class="text-xs text-rose-600 font-semibold hover:underline">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada biaya operasional.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3 text-right font-bold text-blue-700">Total OpEx: Rp {{ number_format($total, 0, ',', '.') }}</div>
@endsection
