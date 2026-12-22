@extends('layouts.app')
@section('title', 'Pengaturan')
@section('header', 'Pengaturan Saluran Penjualan')

@section('content')
  <div class="card-hover p-5 rounded-2xl bg-white border border-slate-200 space-y-4">
    <h2 class="font-bold text-base">Tarif Biaya Admin per Saluran</h2>
    @foreach($channels as $ch)
      <form method="POST" action="{{ route('settings.channels.update', $ch) }}" class="grid sm:grid-cols-4 gap-3 items-center p-3 rounded-xl bg-slate-50 text-sm">
        @csrf @method('PATCH')
        <div class="font-semibold">{{ $ch->name }}</div>
        <input name="admin_percent" type="number" step="0.01" min="0" max="100" value="{{ $ch->admin_percent }}" class="px-3 py-1.5 rounded-lg border border-slate-300" />
        <input name="admin_fixed_fee" type="number" min="0" value="{{ $ch->admin_fixed_fee }}" class="px-3 py-1.5 rounded-lg border border-slate-300" />
        <button type="submit" class="btn-hover px-3 py-1.5 rounded-lg font-bold bg-blue-700 text-white hover:bg-blue-800 text-xs">Simpan</button>
      </form>
    @endforeach
  </div>
@endsection
