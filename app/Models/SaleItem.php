<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id', 'sale_id', 'item_id', 'sale_price',
        'discount', 'final_price', 'admin_fee_snapshot', 'hpp_snapshot',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
