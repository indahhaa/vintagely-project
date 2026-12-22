<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToStore
{
    protected static function bootBelongsToStore(): void
    {
        static::addGlobalScope('store', function (Builder $builder) {
            if (Auth::check() && Auth::user()->store_id) {
                $builder->where(
                    $builder->getModel()->getTable() . '.store_id',
                    Auth::user()->store_id
                );
            }
        });

        static::creating(function ($model) {
            if (empty($model->store_id) && Auth::check()) {
                $model->store_id = Auth::user()->store_id;
            }
        });
    }
}
