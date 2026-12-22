@extends('layouts.app')
@section('title', 'Laporan')
@section('header', 'Laporan Laba-Rugi & Ekspor')

@section('content')
  <div class="no-print flex justify-end gap-2 mb-5">
    <a href="{{ route('reports.csv') }}" class="btn-hover px-4 py-2 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800">Unduh CSV</a>
    <button onclick="window.print()" class="btn-hover gold-glow px-4 py-2 rounded-xl text-xs font-bold bg-yellow-400 text-slate-900 hover:bg-yellow-300">Cetak / PDF</button>
  </div>

  <div class="card-hover p-6 sm:p-8 rounded-2xl bg-white border border-slate-200 space-y-3 text-sm">
    <div class="border-b pb-4">
      <h2 class="text-2xl font-extrabold text-blue-700">{{ auth()->user()->store->name ?? 'Toko' }}</h2>
      <p class="text-xs text-slate-500">Laporan Laba-Rugi Vintagely • {{ date('d M Y') }}</p>
    </div>
    <div class="flex justify-between py-2 border-b"><span>Omset Penjualan (stlh diskon)</span><span class="font-bold">Rp {{ number_format($omset, 0, ',', '.') }}</span></div>
    <div class="flex justify-between py-2 border-b text-amber-700"><span>Potongan Biaya Admin Platform</span><span>-Rp {{ number_format($adminFee, 0, ',', '.') }}</span></div>
    <div class="flex justify-between py-2 border-b"><span>HPP Barang Terjual</span><span>-Rp {{ number_format($hppSold, 0, ',', '.') }}</span></div>
    <div class="flex justify-between py-2 border-b text-rose-600"><span>Rugi Barang Cacat</span><span>-Rp {{ number_format($defectLoss, 0, ',', '.') }}</span></div>
    <div class="flex justify-between py-2 border-b"><span>Total Biaya Operasional (OpEx)</span><span>-Rp {{ number_format($opex, 0, ',', '.') }}</span></div>
    <div class="flex justify-between py-3 text-lg font-extrabold text-blue-700"><span>LABA BERSIH</span><span>Rp {{ number_format($netProfit, 0, ',', '.') }}</span></div>
  </div>
@endsection
