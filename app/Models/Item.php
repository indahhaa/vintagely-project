<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id', 'bale_id', 'sku', 'name', 'category', 'size', 'color',
        'grade', 'defect_notes', 'photo_path', 'cost_price', 'target_price',
        'publish_state', 'status',
    ];

    public function bale()
    {
        return $this->belongsTo(Bale::class);
    }
}
