<?php

namespace App\Http\Controllers;

use App\Models\Bale;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('bale');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($w) => $w->where('sku', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%"));
        }
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'Draft') {
                $query->where('publish_state', 'draft');
            } else {
                $query->where('publish_state', 'active')->where('status', $request->status);
            }
        }
        if ($request->filled('bale_id') && $request->bale_id !== 'all') {
            $query->where('bale_id', $request->bale_id);
        }

        $items = $query->latest()->paginate(20)->withQueryString();
        $bales = Bale::orderBy('code')->get();
        $draftCount = Item::where('publish_state', 'draft')->count();

        return view('inventory.index', compact('items', 'bales', 'draftCount'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bale_id' => 'required|exists:bales,id',
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:60',
            'size' => 'required|string|max:20',
            'color' => 'nullable|string|max:40',
            'grade' => 'required|string|max:20',
            'defect_notes' => 'nullable|string|max:255',
            'target_price' => 'required|integer|min:1000',
            'publish_state' => 'required|in:draft,active',
        ]);

        $bale = Bale::findOrFail($data['bale_id']);
        $seq = Item::where('bale_id', $bale->id)->count() + 1;
        $data['sku'] = sprintf('VTG-%s-%03d', $bale->code, $seq);
        $data['cost_price'] = $bale->hpp_per_pcs;
        $data['status'] = 'Tersedia';

        Item::create($data);

        return redirect()->route('inventory.index')->with('success', "Item {$data['sku']} berhasil disimpan.");
    }

    public function update(Request $request, Item $item)
    {
        if ($item->status === 'Terjual') {
            return back()->with('error', "Item {$item->sku} sudah terjual dan tidak dapat diedit.");
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:60',
            'size' => 'required|string|max:20',
            'color' => 'nullable|string|max:40',
            'grade' => 'required|string|max:20',
            'defect_notes' => 'nullable|string|max:255',
            'target_price' => 'required|integer|min:1000',
            'publish_state' => 'required|in:draft,active',
        ]);

        DB::transaction(function () use ($item, $data) {
            $oldState = $item->publish_state;
            $item->update($data);

            // Hitung ulang HPP bal jika status publish berubah
            if ($oldState !== $data['publish_state']) {
                $this->recalculateBaleHpp($item->bale);
            }
        });

        return redirect()->route('inventory.index')->with('success', "Item {$item->sku} berhasil diperbarui.");
    }

    public function destroy(Item $item)
    {
        if ($item->status === 'Terjual') {
            return back()->with('error', "Item {$item->sku} sudah terjual. Batalkan transaksi di Kasir terlebih dahulu untuk menghapus.");
        }

        DB::transaction(function () use ($item) {
            $bale = $item->bale;
            $wasActive = $item->publish_state === 'active';
            $item->delete();

            if ($wasActive && $bale) {
                $this->recalculateBaleHpp($bale);
            }
        });

        return redirect()->route('inventory.index')->with('success', "Item {$item->sku} berhasil dihapus.");
    }

    public function publishDrafts()
    {
        DB::transaction(function () {
            Item::where('publish_state', 'draft')->update(['publish_state' => 'active']);

            Bale::all()->each(function (Bale $bale) {
                $this->recalculateBaleHpp($bale);
            });
        });

        return redirect()->route('inventory.index')->with('success', 'Seluruh draft dipublish & HPP diperbarui.');
    }

    public function toggleBooked(Item $item)
    {
        if ($item->publish_state === 'active' && in_array($item->status, ['Tersedia', 'Booked'], true)) {
            $item->update(['status' => $item->status === 'Booked' ? 'Tersedia' : 'Booked']);
        }
        return back()->with('success', "Status {$item->sku} diperbarui.");
    }

    public function markDefect(Item $item)
    {
        if ($item->publish_state === 'active' && in_array($item->status, ['Tersedia', 'Booked'], true)) {
            $item->update(['status' => 'Rugi/Cacat']);
        }
        return back()->with('success', "{$item->sku} ditandai Rugi/Cacat.");
    }

    private function recalculateBaleHpp(Bale $bale): void
    {
        $activeCount = $bale->items()->where('publish_state', 'active')->count();
        if ($activeCount > 0) {
            $newHpp = (int) round(($bale->modal_cost + $bale->extra_cost) / $activeCount);
            $bale->update(['hpp_per_pcs' => $newHpp]);
            $bale->items()
                ->where('publish_state', 'active')
                ->where('status', '!=', 'Terjual')
                ->update(['cost_price' => $newHpp]);
        }
    }
}