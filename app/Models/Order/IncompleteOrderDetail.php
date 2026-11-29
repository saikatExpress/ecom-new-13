<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncompleteOrderDetail extends Model
{
    protected $guarded = ['id'];

    // Relations
    public function incompleteOrder(): BelongsTo
    {
        return $this->belongsTo(IncompleteOrder::class, 'incomplete_order_id');
    }

    protected function casts(): array
    {
        return [
            'variant_options' => 'array',
        ];
    }
}
