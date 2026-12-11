<?php

namespace App\Http\Resources\Backend\Product;

use Illuminate\Http\Request;
use App\Helpers\File\FileUrlHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'slug'               => $this->slug,
            'url'                => FileUrlHelper::url($this->url),
            'number_of_products' => $this->number_of_products,
            'status'             => $this->status,
            'catalog_type'       => $this->whenLoaded('catalogType', function () {
                return [
                    'id'   => $this->catalogType->id,
                    'name' => $this->catalogType->name,
                ];
            }),
            'categories' => $this->whenLoaded('categories', function () {
                return $this->categories
                    ->map(function ($catalogCategory) {
                        return [
                            'id'   => $catalogCategory->category?->id,
                            'name' => $catalogCategory->category?->name,
                        ];
                    })
                    ->filter(fn ($category) => $category['id'] !== null)
                    ->values();
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
