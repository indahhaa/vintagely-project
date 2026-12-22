<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleItem;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $omset = Sale::sum('final_total');
        $adminFee = Sale::sum('admin_fee_total');
        $hppSold = SaleItem::sum('hpp_snapshot');
        $defectLoss = Item::where('publish_state', 'active')->where('status', 'Rugi/Cacat')->sum('cost_price');
        $opex = Expense::sum('amount');
        $netProfit = $omset - $adminFee - $hppSold - $defectLoss - $opex;

        return view('reports.index', compact('omset', 'adminFee', 'hppSold', 'defectLoss', 'opex', 'netProfit'));
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'laporan-vintagely-' . now()->format('Y-m-d') . '.csv';
        $sales = Sale::with(['channel', 'items.item'])->latest('sold_at')->get();

        return response()->streamDownload(function () use ($sales) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'SKU', 'Nama Item', 'Saluran', 'Harga Jual', 'Diskon', 'Harga Akhir', 'Biaya Admin', 'HPP']);
            foreach ($sales as $sale) {
                foreach ($sale->items as $si) {
                    fputcsv($out, [
                        $sale->sold_at->format('Y-m-d'),
                        $si->item->sku ?? '-',
                        $si->item->name ?? '-',
                        $sale->channel->name ?? '-',
                        $si->sale_price,
                        $si->discount,
                        $si->final_price,
                        $si->admin_fee_snapshot,
                        $si->hpp_snapshot,
                    ]);
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
