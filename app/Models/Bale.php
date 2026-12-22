<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Bale extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id', 'code', 'name', 'supplier', 'purchased_at',
        'modal_cost', 'extra_cost', 'estimated_qty', 'hpp_per_pcs', 'is_archived',
    ];

    protected $casts = [
        'purchased_at' => 'date',
        'is_archived' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
