<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class SalesChannel extends Model
{
    use BelongsToStore;

    protected $fillable = ['store_id', 'name', 'admin_percent', 'admin_fixed_fee'];
}
