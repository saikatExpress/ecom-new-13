<?php

namespace App\Services\Product;

use Exception;
use App\Enums\StatusEnum;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Exceptions\CustomException;
use App\Models\Product\CatalogType;
use App\Helpers\File\FileUploadHelper;

class CatalogTypeService
{
    public function __construct(protected CatalogType $model){}

    public function index($request)
    {
        $paginateSize = $request->input('paginate_size', 25);

        $catalogTypes = $this->model
        ->when($request->name, function ($query, $name) {
            $query->where('name', 'LIKE', "%{$name}%");
        })
        ->orderBy('id', 'desc')
        ->paginate($paginateSize);

        return $catalogTypes;
    }

    public function list()
    {
        $catalogTypes = $this->model
        ->select('id', 'name', 'slug')
        ->where('status', StatusEnum::ACTIVE)
        ->get();

        return $catalogTypes;
    }

    public function store($request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $catalogType = new $this->model();

                $catalogType->name   = Str::title($request->name);
                $catalogType->slug   = Str::slug($request->name, '-');
                $catalogType->status = $request->status;

                if ($request->hasFile('image') && $request->file('image')->isValid()) {
                    $catalogType->img_path = FileUploadHelper::upload($request->file('image'),'catalog_type');
                }

                $catalogType->save();

                return $catalogType;
            });
        } catch (\Throwable $e) {
            report($e);

            throw $e;
        }
    }

    public function show($id)
    {
        try {
            $catalogType = $this->model->find($id);

            if(!$catalogType){
                throw new CustomException("Catalog Type Not Found");
            }

            return $catalogType;
        } catch (Exception $e) {
            info($e);
            throw $e;
        }
    }

    public function update($request, $id)
    {
        try {
            return DB::transaction(function () use ($request, $id) {

                $catalogType = $this->model::find($id);

                if(!$catalogType){
                    throw new CustomException("Catalog Type not found");
                }

                $catalogType->name = Str::title($request->name);
                $catalogType->slug = Str::slug($request->name, '-');
                $catalogType->status = $request->status;

                if ($request->hasFile('image')) {
                    $catalogType->img_path = FileUploadHelper::replace($request->file('image'),$catalogType->img_path,'catalog_type');
                }

                $catalogType->save();

                return $catalogType;
            });

        } catch (\Throwable $e) {
            report($e);

            throw $e;
        }
    }

    public function destroy($id)
    {
        try {
            $catalogType = $this->model::find($id);

            if(!$catalogType){
                throw new CustomException("Catalog Type Not Found");
            }

            return $catalogType->delete();
        } catch (Exception $e) {
            info($e);
            throw $e;
        }
    }
}
