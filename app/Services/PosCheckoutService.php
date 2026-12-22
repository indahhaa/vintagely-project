<?php

namespace App\Services;

use App\Models\Bale;
use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalesChannel;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PosCheckoutService
{
    public function checkoutSingleItem(int $storeId, int $itemId, int $channelId, int $discount = 0): Sale
    {
        return DB::transaction(function () use ($storeId, $itemId, $channelId, $discount) {
            $item = Item::withoutGlobalScopes()
                ->where('store_id', $storeId)
                ->where('id', $itemId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($item->status, ['Tersedia', 'Booked'], true) || $item->publish_state !== 'active') {
                throw new RuntimeException("Item {$item->sku} tidak bisa dijual (status: {$item->status}).");
            }

            if ($discount < 0 || $discount > $item->target_price) {
                throw new RuntimeException('Diskon tidak valid.');
            }

            $channel = SalesChannel::withoutGlobalScopes()
                ->where('store_id', $storeId)
                ->findOrFail($channelId);

            $finalPrice = $item->target_price - $discount;
            $adminFee = (int) round($finalPrice * ($channel->admin_percent / 100) + $channel->admin_fixed_fee);

            $sale = Sale::create([
                'store_id' => $storeId,
                'sales_channel_id' => $channel->id,
                'sold_at' => now()->toDateString(),
                'subtotal' => $item->target_price,
                'discount_total' => $discount,
                'final_total' => $finalPrice,
                'admin_fee_total' => $adminFee,
            ]);

            SaleItem::create([
                'store_id' => $storeId,
                'sale_id' => $sale->id,
                'item_id' => $item->id,
                'sale_price' => $item->target_price,
                'discount' => $discount,
                'final_price' => $finalPrice,
                'admin_fee_snapshot' => $adminFee,
                'hpp_snapshot' => $item->cost_price,
            ]);

            $item->update(['status' => 'Terjual']);

            $hasOpenItems = Item::withoutGlobalScopes()
                ->where('store_id', $storeId)
                ->where('bale_id', $item->bale_id)
                ->where('publish_state', 'active')
                ->whereIn('status', ['Tersedia', 'Booked'])
                ->exists();

            if (!$hasOpenItems) {
                Bale::withoutGlobalScopes()
                    ->where('store_id', $storeId)
                    ->where('id', $item->bale_id)
                    ->update(['is_archived' => true]);
            }

            return $sale;
        });
    }
}
