<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Sale;
use App\Models\SalesChannel;
use App\Services\PosCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PosController extends Controller
{
    public function index()
    {
        $sellableItems = Item::where('publish_state', 'active')
            ->whereIn('status', ['Tersedia', 'Booked'])
            ->orderBy('sku')
            ->get();
        $channels = SalesChannel::orderBy('name')->get();
        $sales = Sale::with(['channel', 'items.item'])->latest('sold_at')->latest('id')->take(25)->get();

        return view('pos.index', compact('sellableItems', 'channels', 'sales'));
    }

    public function store(Request $request, PosCheckoutService $service)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'sales_channel_id' => 'required|exists:sales_channels,id',
            'discount' => 'nullable|integer|min:0',
        ]);

        try {
            $service->checkoutSingleItem(
                $request->user()->store_id,
                (int) $data['item_id'],
                (int) $data['sales_channel_id'],
                (int) ($data['discount'] ?? 0)
            );
            return redirect()->route('pos.index')->with('success', 'Transaksi penjualan berhasil disimpan!');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $saleItem) {
                Item::where('id', $saleItem->item_id)->update(['status' => 'Tersedia']);
            }
            $sale->delete();
        });

        return redirect()->route('pos.index')->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
    }
}
