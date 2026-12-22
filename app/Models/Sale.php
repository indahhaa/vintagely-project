<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id', 'sales_channel_id', 'sold_at',
        'subtotal', 'discount_total', 'final_total', 'admin_fee_total',
    ];

    protected $casts = ['sold_at' => 'date'];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function channel()
    {
        return $this->belongsTo(SalesChannel::class, 'sales_channel_id');
    }
}
