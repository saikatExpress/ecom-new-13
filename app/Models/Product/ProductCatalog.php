<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCatalog extends Model
{
    protected $guarded = ['id'];

    // Relations
    public function catalogType(): BelongsTo
    {
        return $this->belongsTo(CatalogType::class, "catalog_type_id", "id");
    }

    public function categories(): HasMany
    {
        return $this->hasMany(CatalogCategory::class, "product_catalog_id", "id");
    }
}
