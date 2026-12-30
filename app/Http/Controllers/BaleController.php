<?php

namespace App\Http\Controllers;

use App\Models\Bale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BaleController extends Controller
{
    public function index()
    {
        $bales = Bale::withCount([
            'items as active_items_count' => fn($q) => $q->where('publish_state', 'active'),
            'items as sold_items_count' => fn($q) => $q->where('publish_state', 'active')->where('status', 'Terjual'),
        ])->latest()->get();

        return view('bales.index', compact('bales'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:120',
            'supplier' => 'nullable|string|max:120',
            'purchased_at' => 'required|date',
            'modal_cost' => 'required|integer|min:1',
            'extra_cost' => 'nullable|integer|min:0',
            'estimated_qty' => 'required|integer|min:1',
        ]);

        $extra = $data['extra_cost'] ?? 0;
        $data['extra_cost'] = $extra;
        $data['code'] = strtoupper($data['code']);
        $data['hpp_per_pcs'] = (int) round(($data['modal_cost'] + $extra) / $data['estimated_qty']);

        Bale::create($data);

        return redirect()->route('bales.index')->with('success', 'Bal pembelian berhasil dicatat.');
    }

    public function update(Request $request, Bale $bale)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:120',
            'supplier' => 'nullable|string|max:120',
            'purchased_at' => 'required|date',
            'modal_cost' => 'required|integer|min:1',
            'extra_cost' => 'nullable|integer|min:0',
            'estimated_qty' => 'required|integer|min:1',
        ]);

        $extra = $data['extra_cost'] ?? 0;
        $data['extra_cost'] = $extra;
        $data['code'] = strtoupper($data['code']);

        DB::transaction(function () use ($bale, $data, $extra) {
            $activeCount = $bale->items()->where('publish_state', 'active')->count();
            $divisor = $activeCount > 0 ? $activeCount : $data['estimated_qty'];
            $newHpp = (int) round(($data['modal_cost'] + $extra) / $divisor);

            $data['hpp_per_pcs'] = $newHpp;
            $bale->update($data);

            // Perbarui HPP item aktif yang belum terjual
            if ($activeCount > 0) {
                $bale->items()
                    ->where('publish_state', 'active')
                    ->where('status', '!=', 'Terjual')
                    ->update(['cost_price' => $newHpp]);
            }
        });

        return redirect()->route('bales.index')->with('success', "Bal {$data['code']} berhasil diperbarui & HPP disesuaikan.");
    }

    public function destroy(Bale $bale)
    {
        if ($bale->items()->exists()) {
            return back()->with('error', "Bal {$bale->code} tidak dapat dihapus karena masih memiliki item di dalamnya. Hapus item terkait terlebih dahulu.");
        }

        $code = $bale->code;
        $bale->delete();

        return redirect()->route('bales.index')->with('success', "Bal {$code} berhasil dihapus.");
    }
}