<?php

namespace App\Services\Product;

use App\Enums\StatusEnum;
use App\Exceptions\CustomException;
use App\Models\Product\Product;
use App\Models\Product\ProductCatalog;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductCatalogService
{
    public function __construct(protected ProductCatalog $model){}

    public function index($request)
    {
        $paginateSize = $request->input('paginate_size', 25);

        $catalogs = $this->model
        ->with([
            'catalogType:id,name',
            'categories.category:id,name'
        ])
        ->when($request->name, function($query, $name){
            $query->where('name', 'LIKE', "%$name%");
        })
        ->when($request->catalog_type_id, function($query, $catalogId) {
            $query->where('catalog_type_id', $catalogId);
        })
        ->when($request->status, function($query, $status){
            $query->where('status', $status);
        })
        ->paginate($paginateSize);

        return $catalogs;
    }

    public function store($request)
    {
        try {
            return DB::transaction(function() use ($request) {
                $categoryIds = $request->input("category_ids", []);

                $products = Product::with([
                    'variants' => function ($query) {
                        $query->where('status', StatusEnum::ACTIVE)
                            ->with('attributeValues');
                    },
                    'brand',
                    'category',
                    'subCategory',
                ])
                ->whereIn('category_id', $categoryIds)
                ->where('status', StatusEnum::ACTIVE)
                ->get();

                $xml = new \SimpleXMLElement('<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0"/>');

                $channel = $xml->addChild('channel');
                $channel->addChild('title', htmlspecialchars(config('app.name') . ' Products'));
                $channel->addChild('link', $this->escapeXml($this->storefrontUrl()));
                $channel->addChild('description', 'Product List RSS Feed');

                foreach ($products as $product) {
                    if ($product->variants->isEmpty()) {
                        $this->addProductToXml($channel, $product);
                    } else {
                        foreach ($product->variants as $variation) {
                            $this->addVariationToXml($channel, $product, $variation);
                        }
                    }
                }

                $fileName = 'facebook_product_catalog_' . time() . '.xml';
                $filePath = public_path("uploads/feeds/{$fileName}");
                File::put($filePath, $xml->asXML());

                $productCatalog                     = new $this->model();
                $productCatalog->name               = Str::title($request->name);
                $productCatalog->slug               = Str::slug($request->name, '-');
                $productCatalog->status             = $request->status;
                $productCatalog->url                = "uploads/feeds/{$fileName}";
                $productCatalog->catalog_type_id    = $request->catalog_type_id;
                $productCatalog->number_of_products = $products->count();
                $productCatalog->save();

                if (!empty($categoryIds)) {
                    $categoryDetails = collect($categoryIds)->map(fn($id) => [
                        "product_catalog_id" => $productCatalog->id,
                        "category_id" => $id,
                        "created_at" => now(),
                    ])->toArray();

                    $productCatalog->categories()->insert($categoryDetails);
                }

                return $productCatalog;
            });
        } catch (\Throwable $e) {
            info($e);
            throw $e;
        }
    }

    public function show($id)
    {
        try {
            $catalog = $this->model
            ->with([
                'catalogType:id,name',
                'categories.category:id,name'
            ])
            ->find($id);

            if(!$catalog){
                throw new CustomException("Catalog Not Found");
            }

            return $catalog;
        } catch (Exception $e) {
            info($e);
            throw $e;
        }
    }

    public function update($request, $id)
    {
        $newFilePath = null;
        $oldFilePath = null;

        try {
            $productCatalog = DB::transaction(function () use ($request,$id,&$newFilePath,&$oldFilePath) {
                $productCatalog = $this->model->find($id);

                if (!$productCatalog) {
                    throw new CustomException("Catalog Not Found");
                }

                $categoryIds = $request->input('category_ids', []);

                $products = Product::withCount('variants')
                ->with([
                    'variants' => function ($query) {
                        $query->where('status', StatusEnum::ACTIVE)
                            ->with('attributeValues');
                    },
                    'brand',
                    'category',
                    'subCategory',
                ])
                ->whereIn('category_id', $categoryIds)
                ->where('status', StatusEnum::ACTIVE)
                ->get();

                $xml = new \SimpleXMLElement('<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0"/>');

                $channel = $xml->addChild('channel');
                $channel->addChild('title',htmlspecialchars(config('app.name') . ' Products', ENT_XML1, 'UTF-8'));
                $channel->addChild('link',$this->escapeXml($this->storefrontUrl()));
                $channel->addChild('description', 'Product List RSS Feed');

                $numberOfProducts = 0;

                foreach ($products as $product) {
                    if ($product->variants_count === 0) {
                        $this->addProductToXml($channel, $product);

                        $numberOfProducts++;

                        continue;
                    }

                    foreach ($product->variants as $variation) {
                        $this->addVariationToXml($channel,$product,$variation);

                        $numberOfProducts++;
                    }
                }

                $directory = public_path('uploads/feeds');

                if (!File::exists($directory)) {
                    File::makeDirectory($directory, 0755, true);
                }

                $fileName = 'facebook_product_catalog_' . Str::uuid() . '.xml';

                $newFilePath = $directory . DIRECTORY_SEPARATOR . $fileName;

                if (File::put($newFilePath, $xml->asXML()) === false) {
                    throw new \RuntimeException('Unable to generate catalog XML file.');
                }

                $oldFilePath = $productCatalog->url ? public_path($productCatalog->url) : null;

                $productCatalog->name               = Str::title($request->name);
                $productCatalog->slug               = Str::slug($request->name, '-');
                $productCatalog->status             = $request->status;
                $productCatalog->url                = 'uploads/feeds/' . $fileName;
                $productCatalog->catalog_type_id    = $request->catalog_type_id;
                $productCatalog->number_of_products = $numberOfProducts;

                $productCatalog->save();

                $productCatalog->categories()->delete();

                if (!empty($categoryIds)) {
                    $categoryDetails = collect($categoryIds)
                    ->unique()
                    ->map(fn ($categoryId) => [
                        'product_catalog_id' => $productCatalog->id,
                        'category_id' => $categoryId,
                        'created_at' => now(),
                    ])
                    ->values()
                    ->toArray();

                    $productCatalog->categories()->insert($categoryDetails);
                }

                return $productCatalog->refresh();
            });

        } catch (\Throwable $e) {

            if ($newFilePath && File::exists($newFilePath)) {
                File::delete($newFilePath);
            }

            info($e);

            throw $e;
        }

        if ($oldFilePath && $oldFilePath !== $newFilePath && File::exists($oldFilePath)) {
            try {
                File::delete($oldFilePath);
            } catch (\Throwable $e) {
                info('Old catalog XML deletion failed: ' . $e->getMessage());
            }
        }

        return $productCatalog;
    }

    public function destroy($id)
    {
        $filePath = null;

        try {
            DB::transaction(function () use ($id, &$filePath) {

                $catalog = $this->model->find($id);

                if (!$catalog) {
                    throw new CustomException("Catalog Not Found");
                }

                $filePath = $catalog->url ? public_path($catalog->url) : null;

                $catalog->categories()->delete();

                $catalog->delete();
            });

            if ($filePath && File::exists($filePath)) {
                File::delete($filePath);
            }

            return true;

        } catch (\Throwable $e) {
            info($e);
            throw $e;
        }
    }

    protected function addProductToXml($channel, $product)
    {
        $item = $channel->addChild('item');

        $item->addChild('g:id', $product->id, 'http://base.google.com/ns/1.0');

        $item->addChild('g:quantity_to_sell_on_facebook', $product->current_stock, 'http://base.google.com/ns/1.0');

        $item->addChild('g:description', htmlspecialchars($product->short_description), 'http://base.google.com/ns/1.0');

        $item->addChild('g:condition', 'new', 'http://base.google.com/ns/1.0');

        $item->addChild('g:mpn', $product->id, 'http://base.google.com/ns/1.0');

        $item->addChild('g:title', htmlspecialchars($product->name), 'http://base.google.com/ns/1.0');

        $item->addChild('g:availability', $product->current_stock > 0 ? 'in stock' : 'out of stock', 'http://base.google.com/ns/1.0');

        $item->addChild('g:price', number_format($product->mrp, 2) . ' BDT', 'http://base.google.com/ns/1.0');

        $item->addChild('g:link', $this->escapeXml($this->storefrontUrl() . '/product/' . rawurlencode(rawurldecode($product->slug))), 'http://base.google.com/ns/1.0');

        $this->addImageToXml($item, $product->img_path);

        $item->addChild('g:sale_price', number_format($product->sell_price, 2) . ' BDT', 'http://base.google.com/ns/1.0');

        $item->addChild('g:item_group_id', $product->id, 'http://base.google.com/ns/1.0');

        $item->addChild('g:custom_label_0', 'recent-product on-sale', 'http://base.google.com/ns/1.0');

        $item->addChild('g:product_type',htmlspecialchars($this->getProductType($product), ENT_XML1, 'UTF-8'),'http://base.google.com/ns/1.0');

        $item->addChild('g:shipping_label', 'shipping-charge-2', 'http://base.google.com/ns/1.0');
    }

    protected function addVariationToXml($channel, $product, $variation)
    {
        $item = $channel->addChild('item');

        $variationName = $this->getVariationName($variation);

        $title = $product->name;

        if ($variationName !== '') {
            $title .= ' - ' . $variationName;
        }

        $item->addChild('g:id', $variation->id, 'http://base.google.com/ns/1.0');

        $item->addChild('g:quantity_to_sell_on_facebook', $variation->current_stock, 'http://base.google.com/ns/1.0');

        $item->addChild('g:description', htmlspecialchars($product->short_description), 'http://base.google.com/ns/1.0');

        $item->addChild('g:condition', 'new', 'http://base.google.com/ns/1.0');

        $item->addChild('g:mpn', $variation->sku, 'http://base.google.com/ns/1.0');

        $item->addChild('g:title', htmlspecialchars($title), 'http://base.google.com/ns/1.0');

        $item->addChild('g:availability', $variation->current_stock > 0 ? 'in stock' : 'out of stock', 'http://base.google.com/ns/1.0');

        $item->addChild('g:price', number_format($variation->mrp, 2) . ' BDT', 'http://base.google.com/ns/1.0');

        $item->addChild('g:link', $this->escapeXml($this->storefrontUrl() . '/product/' . rawurlencode(rawurldecode($product->slug))), 'http://base.google.com/ns/1.0');

        $this->addImageToXml($item, $product->img_path, $variation->img_path);

        $item->addChild('g:sale_price', number_format($variation->sell_price, 2) . ' BDT', 'http://base.google.com/ns/1.0');

        $item->addChild('g:item_group_id', $product->id, 'http://base.google.com/ns/1.0');

        $item->addChild('g:custom_label_0', 'recent-product on-sale', 'http://base.google.com/ns/1.0');

        $item->addChild('g:product_type',htmlspecialchars($this->getProductType($product), ENT_XML1, 'UTF-8'),'http://base.google.com/ns/1.0');

        $item->addChild('g:shipping_label', 'shipping-charge-2', 'http://base.google.com/ns/1.0');
    }

    private function addImageToXml(\SimpleXMLElement $item, ?string $productPath, ?string $variationPath = null): void
    {
        $path = trim((string) $variationPath) ?: trim((string) $productPath);
        if ($path === '') {
            return;
        }

        $url = asset($path);
        $url = preg_replace_callback('/["<>\x00-\x20\x7f-\xff]/', fn ($match) => rawurlencode($match[0]), $url);
        $item->addChild('g:image_link', $this->escapeXml($url), 'http://base.google.com/ns/1.0');
    }

    private function storefrontUrl(): string
    {
        return rtrim(trim((string) config('app.frontend_url')) ?: 'http://localhost:3000', '/');
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    protected function getVariationName($variation): string
    {
        return $variation->attributeValues->pluck('value')->filter()->implode(', ');
    }

    protected function getProductType($product): string
    {
        $categoryName = $product->category?->name;
        $subCategoryName = $product->subCategory?->name;

        if ($categoryName && $subCategoryName) {
            return "{$categoryName} > {$subCategoryName}";
        }

        return $categoryName ?: ($subCategoryName ?: 'All Products');
    }
}
