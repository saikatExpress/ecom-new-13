<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class MetaOrder extends Model
{
    protected $fillable = [
        'fbclid',
        'utm_source',
        'utm_medium',
        'utm_id',
        'utm_content',
        'utm_term',
        'utm_campaign',
    ];
}
