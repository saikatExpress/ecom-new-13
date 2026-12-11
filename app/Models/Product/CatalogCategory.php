<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Model;

class CatalogCategory extends Model
{
    protected $guarded = ['id'];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class, "category_id", "id");
    }
}
