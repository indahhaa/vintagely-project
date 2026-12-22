<?php

namespace Database\Seeders;

use App\Models\Bale;
use App\Models\Expense;
use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalesChannel;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::firstOrCreate(
            ['slug' => 'rani-thrift-studio'],
            ['name' => 'Rani Thrift Studio', 'plan' => 'pro']
        );

        User::firstOrCreate(
            ['email' => 'owner@vintagely.id'],
            [
                'store_id' => $store->id,
                'name' => 'Rani (Demo)',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        // 1. Saluran Penjualan
        $channelData = [
            'Instagram' => ['admin_percent' => 0, 'admin_fixed_fee' => 0],
            'TikTok Shop' => ['admin_percent' => 6.50, 'admin_fixed_fee' => 1000],
            'Marketplace' => ['admin_percent' => 8.00, 'admin_fixed_fee' => 1250],
            'Offline / Bazar' => ['admin_percent' => 0, 'admin_fixed_fee' => 0],
        ];

        $channels = [];
        foreach ($channelData as $name => $fee) {
            $channels[$name] = SalesChannel::firstOrCreate(
                ['store_id' => $store->id, 'name' => $name],
                $fee
            );
        }

        // Hentikan jika data demo sudah pernah dimasukkan
        if (Bale::withoutGlobalScopes()->where('store_id', $store->id)->exists()) {
            return;
        }

        // 2. Bal Pembelian
        $bale1 = Bale::create([
            'store_id' => $store->id,
            'code' => 'BL01',
            'name' => 'Crewneck & Hoodie Vintage Mix',
            'supplier' => 'Gudang Thrift Bandung',
            'purchased_at' => now()->subDays(25)->toDateString(),
            'modal_cost' => 1200000,
            'extra_cost' => 150000,
            'estimated_qty' => 30,
            'hpp_per_pcs' => 45000,
            'is_archived' => false,
        ]);

        $bale2 = Bale::create([
            'store_id' => $store->id,
            'code' => 'BL02',
            'name' => 'Jaket Windbreaker & Flannel 90s',
            'supplier' => 'Supplier Bal Jakarta',
            'purchased_at' => now()->subDays(12)->toDateString(),
            'modal_cost' => 950000,
            'extra_cost' => 100000,
            'estimated_qty' => 25,
            'hpp_per_pcs' => 42000,
            'is_archived' => false,
        ]);

        // 3. Item Unik
        $itemsSpec = [
            [$bale1, 'VTG-BL01-001', 'Nike Center Swoosh Crewneck', 'Crewneck', 'L', 'Navy', 'A', null, 185000, 'active', 'Terjual'],
            [$bale1, 'VTG-BL01-002', 'Champion Reverse Weave Hoodie', 'Hoodie', 'XL', 'Abu', 'A', null, 220000, 'active', 'Terjual'],
            [$bale1, 'VTG-BL01-003', 'Carhartt Pocket Sweatshirt', 'Crewneck', 'M', 'Hitam', 'B', 'Fading tipis di lengan', 160000, 'active', 'Terjual'],
            [$bale1, 'VTG-BL01-004', 'Adidas Trefoil Crewneck', 'Crewneck', 'L', 'Hijau', 'A', null, 145000, 'active', 'Tersedia'],
            [$bale1, 'VTG-BL01-005', 'Russell Athletic Blank Hoodie', 'Hoodie', 'L', 'Cream', 'B', null, 130000, 'active', 'Booked'],
            [$bale1, 'VTG-BL01-006', 'Hanes Graphic Crewneck', 'Crewneck', 'M', 'Putih', 'C', 'Noda tinta di dada', 95000, 'active', 'Rugi/Cacat'],
            [$bale1, 'VTG-BL01-007', 'Lee Heavyweight Sweatshirt', 'Crewneck', 'XL', 'Maroon', 'A', null, 150000, 'draft', 'Tersedia'],

            [$bale2, 'VTG-BL02-001', 'The North Face Windbreaker', 'Jaket', 'L', 'Hitam', 'A', null, 295000, 'active', 'Terjual'],
            [$bale2, 'VTG-BL02-002', 'Uniqlo Flannel Tartan', 'Kemeja', 'M', 'Merah', 'A', null, 125000, 'active', 'Terjual'],
            [$bale2, 'VTG-BL02-003', 'Columbia Half-Zip Fleece', 'Jaket', 'XL', 'Biru', 'B', null, 240000, 'active', 'Terjual'],
            [$bale2, 'VTG-BL02-004', 'Patagonia Retro Windbreaker', 'Jaket', 'L', 'Teal', 'A', null, 310000, 'active', 'Tersedia'],
            [$bale2, 'VTG-BL02-005', 'Dickies Work Jacket', 'Jaket', 'L', 'Coklat', 'B', null, 260000, 'active', 'Tersedia'],
            [$bale2, 'VTG-BL02-006', 'Wrangler Vintage Flannel', 'Kemeja', 'L', 'Hijau', 'B', null, 115000, 'draft', 'Tersedia'],
        ];

        $createdItems = [];
        foreach ($itemsSpec as [$bale, $sku, $name, $cat, $size, $color, $grade, $defect, $price, $pub, $status]) {
            $createdItems[$sku] = Item::create([
                'store_id' => $store->id,
                'bale_id' => $bale->id,
                'sku' => $sku,
                'name' => $name,
                'category' => $cat,
                'size' => $size,
                'color' => $color,
                'grade' => $grade,
                'defect_notes' => $defect,
                'cost_price' => $bale->hpp_per_pcs,
                'target_price' => $price,
                'publish_state' => $pub,
                'status' => $status,
            ]);
        }

        // 4. Transaksi Penjualan (tersebar beberapa hari terakhir)
        $salesSpec = [
            ['VTG-BL01-001', 'Instagram', 10000, 18],
            ['VTG-BL01-002', 'TikTok Shop', 15000, 14],
            ['VTG-BL01-003', 'Marketplace', 0, 10],
            ['VTG-BL02-001', 'Offline / Bazar', 20000, 6],
            ['VTG-BL02-002', 'Instagram', 0, 3],
            ['VTG-BL02-003', 'TikTok Shop', 10000, 1],
        ];

        foreach ($salesSpec as [$sku, $chName, $discount, $daysAgo]) {
            $item = $createdItems[$sku];
            $ch = $channels[$chName];
            $finalPrice = $item->target_price - $discount;
            $adminFee = (int) round($finalPrice * ($ch->admin_percent / 100) + $ch->admin_fixed_fee);

            $sale = Sale::create([
                'store_id' => $store->id,
                'sales_channel_id' => $ch->id,
                'sold_at' => now()->subDays($daysAgo)->toDateString(),
                'subtotal' => $item->target_price,
                'discount_total' => $discount,
                'final_total' => $finalPrice,
                'admin_fee_total' => $adminFee,
            ]);

            SaleItem::create([
                'store_id' => $store->id,
                'sale_id' => $sale->id,
                'item_id' => $item->id,
                'sale_price' => $item->target_price,
                'discount' => $discount,
                'final_price' => $finalPrice,
                'admin_fee_snapshot' => $adminFee,
                'hpp_snapshot' => $item->cost_price,
            ]);
        }

        // 5. Biaya Operasional (OpEx)
        $expensesSpec = [
            ['Laundry', 'Cuci & setrika uap BL01', 120000, 20],
            ['Packing', 'Plastik polymailer + stiker thank you', 85000, 15],
            ['Iklan', 'Boost post Instagram Reels', 150000, 9],
            ['Laundry', 'Cuci jaket BL02', 95000, 7],
            ['Ongkir', 'Ongkir kargo bal Jakarta–Jogja', 110000, 12],
        ];

        foreach ($expensesSpec as [$cat, $note, $amount, $daysAgo]) {
            Expense::create([
                'store_id' => $store->id,
                'category' => $cat,
                'note' => $note,
                'amount' => $amount,
                'spent_at' => now()->subDays($daysAgo)->toDateString(),
            ]);
        }
    }
}