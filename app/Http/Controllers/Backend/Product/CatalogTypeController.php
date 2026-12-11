<?php

namespace App\Http\Controllers\Backend\Product;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Services\Product\CatalogTypeService;
use App\Http\Requests\Backend\Product\CatalogTypeRequest;
use App\Http\Resources\Backend\Product\CatalogTypeResource;
use App\Http\Resources\Backend\Product\CatalogTypeCollection;

class CatalogTypeController extends BaseController
{
    public function __construct(protected CatalogTypeService $service){}

    public function index(Request $request)
    {
        $this->authorizePermission($request->user(), 'catalog_type_read', 'You have no permission for read this');

        $catalogTypes = $this->service->index($request);

        $catalogTypes = new CatalogTypeCollection($catalogTypes);

        return $this->sendResponse($catalogTypes, "All Catalog Types");
    }

    public function list()
    {
        $catalogTypes = $this->service->list();

        return $this->sendResponse($catalogTypes, 'Catalog Type List');
    }

    public function store(CatalogTypeRequest $request)
    {
        $this->authorizePermission($request->user(), 'catalog_type_create', 'You have no permission for create this');

        $catalogType = $this->service->store($request);

        $catalogType = new CatalogTypeResource($catalogType);

        return $this->sendResponse($catalogType, "Catalog Type Create Successfully");
    }

    public function show(Request $request, $id)
    {
        $this->authorizePermission($request->user(), 'catalog_type_read', 'You have no permission for show this');

        $catalogType = $this->service->show($id);

        $catalogType = new CatalogTypeResource($catalogType);

        return $this->sendResponse($catalogType, "Catalog Type Show");
    }

    public function update(CatalogTypeRequest $request, $id)
    {
        $this->authorizePermission($request->user(), 'catalog_type_update', 'You have no permission for update this');

        $catalogType = $this->service->update($request, $id);

        $catalogType = new CatalogTypeResource($catalogType);

        return $this->sendResponse($catalogType, "Catalog Type Update Successfully");
    }

    public function destroy(Request $request, $id)
    {
        $this->authorizePermission($request->user(), 'catalog_type_delete', 'You have no permission for delete this');

        $this->service->destroy($id);

        return $this->sendResponse([], "Catalog Type Delete Successfully");
    }
}
