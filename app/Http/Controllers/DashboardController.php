<?php

namespace App\Http\Controllers;

use App\Models\Bale;
use App\Models\Expense;
use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period =$request->get('period', '30d');
        $startDate = match ($period) {
            '7d' => now()->subDays(6)->startOfDay(),
            'month' => now()->startOfMonth(),
            'all' => null,
            default => now()->subDays(29)->startOfDay(),
        };

        // Filter Penjualan
        $salesQuery = Sale::with(['channel', 'items.item'])
            ->when($startDate, fn ($q) => $q->whereDate('sold_at', '>=',$startDate->toDateString()));
        $sales =$salesQuery->orderByDesc('sold_at')->orderByDesc('id')->get();

        // Filter OpEx
        $expensesQuery = Expense::when($startDate, fn ($q) => $q->whereDate('spent_at', '>=',$startDate->toDateString()));
        $expenses =$expensesQuery->orderByDesc('spent_at')->orderByDesc('id')->get();

        // Perhitungan Laba-Rugi
        $grossSales = (int)$sales->sum('subtotal');
        $discountTotal = (int)$sales->sum('discount_total');
        $netRevenue = (int)$sales->sum('final_total');
        $adminFees = (int)$sales->sum('admin_fee_total');
        $opexTotal = (int)$expenses->sum('amount');

        $hppSold = 0;
        foreach ($sales as$sale) {
            $hppSold += (int)$sale->items->sum('hpp_snapshot');
        }

        // Rugi barang cacat (tidak difilter tanggal jika kolom tidak ada, atau pakai updated_at)
        $defectItemsQuery = Item::where('status', 'Rugi/Cacat')
            ->when($startDate, fn ($q) => $q->where('updated_at', '>=',$startDate));
        $defectLoss = (int)$defectItemsQuery->sum('cost_price');

        $grossProfit = $netRevenue -$hppSold;
        $netProfit =$netRevenue - $hppSold -$adminFees - $opexTotal -$defectLoss;
        $marginPercent =$netRevenue > 0 ? round(($netProfit / $netRevenue) * 100, 1) : 0;

        // Ringkasan Stok
        $stockCounts = [
            'tersedia' => Item::where('status', 'Tersedia')->count(),
            'booked' => Item::where('status', 'Booked')->count(),
            'terjual' => Item::where('status', 'Terjual')->count(),
            'cacat' => Item::where('status', 'Rugi/Cacat')->count(),
            'draft' => Item::where('publish_state', 'draft')->count(),
        ];
        $availableStockValue = (int) Item::where('status', 'Tersedia')->sum('target_price');$availableStockCost = (int) Item::where('status', 'Tersedia')->sum('cost_price');

        // Data Grafik Harian (Omset vs Laba Bersih Transaksi)
        $dailyMap = [];
        foreach ($sales as$sale) {
            $dayKey = Carbon::parse($sale->sold_at)->toDateString();
            if (!isset($dailyMap[$dayKey])) {$dailyMap[$dayKey] = ['revenue' => 0, 'profit' => 0]; }$saleHpp = (int) $sale->items->sum('hpp_snapshot');$dailyMap[$dayKey]['revenue'] += (int)$sale->final_total;
            $dailyMap[$dayKey]['profit'] += (int) ($sale->final_total - $saleHpp -$sale->admin_fee_total);
        }
        ksort($dailyMap);

        $chartLabels = [];
        $chartRevenue = [];$chartProfit = [];
        foreach ($dailyMap as $day =>$val) {
            $chartLabels[] = Carbon::parse($day)->format('d M');
            $chartRevenue[] =$val['revenue'];
            $chartProfit[] =$val['profit'];
        }

        // Performa per Saluran Penjualan
        $channelStats =$sales->groupBy(fn ($s) =>$s->channel->name ?? 'Lainnya')
            ->map(function ($group,$name) {
                $rev = (int)$group->sum('final_total');
                $fee = (int)$group->sum('admin_fee_total');
                return [
                    'name' => $name,
                    'count' => $group->count(),
                    'revenue' => $rev,
                    'admin_fee' => $fee,
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        // Performa per Bal
        $baleStats = Bale::with('items')
            ->where('is_archived', false)
            ->orderByDesc('purchased_at')
            ->take(5)
            ->get()
            ->map(function ($bale) {
                $totalModal = (int) ($bale->modal_cost + $bale->extra_cost);$soldIds = $bale->items->where('status', 'Terjual')->pluck('id');$soldCount = $soldIds->count();$totalItems = $bale->items->count();$baleRevenue = (int) SaleItem::whereIn('item_id', $soldIds)->sum('final_price');$baleFee = (int) SaleItem::whereIn('item_id', $soldIds)->sum('admin_fee_snapshot');$netReturned = $baleRevenue -$baleFee;
                $bepPercent =$totalModal > 0 ? min(100, (int) round(($netReturned / $totalModal) * 100)) : 0;

                return [
                    'code' => $bale->code,
                    'name' => $bale->name,
                    'sold_count' => $soldCount,
                    'total_items' => $totalItems,
                    'modal' => $totalModal,
                    'returned' => $netReturned,
                    'bep_percent' => $bepPercent,
                ];
            });

        $recentSales =$sales->take(6);
        $recentExpenses =$expenses->take(5);

        return view('dashboard', compact(
            'period',
            'grossSales',
            'discountTotal',
            'netRevenue',
            'adminFees',
            'opexTotal',
            'hppSold',
            'defectLoss',
            'grossProfit',
            'netProfit',
            'marginPercent',
            'stockCounts',
            'availableStockValue',
            'availableStockCost',
            'chartLabels',
            'chartRevenue',
            'chartProfit',
            'channelStats',
            'baleStats',
            'recentSales',
            'recentExpenses',
        ));
    }
}