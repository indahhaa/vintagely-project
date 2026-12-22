<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use BelongsToStore;

    protected $fillable = ['store_id', 'category', 'note', 'amount', 'spent_at'];

    protected $casts = ['spent_at' => 'date'];
}
