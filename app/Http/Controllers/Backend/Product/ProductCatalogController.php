<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Backend\Product\ProductCatalogRequest;
use App\Http\Resources\Backend\Product\CatalogCollection;
use App\Http\Resources\Backend\Product\CatalogResource;
use App\Services\Product\ProductCatalogService;
use Illuminate\Http\Request;

class ProductCatalogController extends BaseController
{
    public function __construct(protected ProductCatalogService $service){}

    public function index(Request $request)
    {
        $this->authorizePermission($request->user(), 'catalog_read', 'You have no permission for read this');

        $catalogs = $this->service->index($request);

        $catalogs = new CatalogCollection($catalogs);

        return $this->sendResponse($catalogs, "Catalog List");
    }

    public function store(ProductCatalogRequest $request)
    {
        $this->authorizePermission($request->user(), 'catalog_create', 'You have no permission for create this');

        $catalog = $this->service->store($request);

        $catalog = new CatalogResource($catalog);

        return $this->sendResponse($catalog, "Catalog Create Successfully");
    }

    public function show(Request $request, $id)
    {
        $this->authorizePermission($request->user(), 'catalog_read', 'You have no permission for show this');

        $catalog = $this->service->show($id);

        $catalog = new CatalogResource($catalog);

        return $this->sendResponse($catalog, "Catalog Show");
    }

    public function update(ProductCatalogRequest $request, $id)
    {
        $this->authorizePermission($request->user(), 'catalog_update', 'You have no permission for update this');

        $catalog = $this->service->update($request, $id);

        $catalog = new CatalogResource($catalog);

        return $this->sendResponse($catalog, "Catalog Update Successfully");
    }

    public function destroy(Request $request, $id)
    {
        $this->authorizePermission($request->user(), 'catalog_delete', 'You have no permission for delete this');

        $this->service->destroy($id);

        return $this->sendResponse([], "Catalog Delete Successfully");
    }
}
