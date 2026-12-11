<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\Product\BrandController;
use App\Http\Controllers\Backend\Product\ProductController;
use App\Http\Controllers\Backend\Product\CategoryController;
use App\Http\Controllers\Backend\Product\AttributeController;
use App\Http\Controllers\Backend\Product\SubCategoryController;
use App\Http\Controllers\Backend\Product\AttributeValueController;
use App\Http\Controllers\Backend\Product\CatalogTypeController;
use App\Http\Controllers\Backend\Product\ProductCatalogController;

Route::middleware('auth:sanctum')->group(function(){
    Route::prefix('admin/category')->group(function(){
        Route::controller(CategoryController::class)->group(function(){
            Route::get('/',                         'index');
            Route::get('/list',                     'list');
            Route::get('/trash',                    'trashList');
            Route::post('/',                        'store');
            Route::get('/{id}',                     'show');
            Route::put('/{id}',                     'update');
            Route::delete('/{id}',                  'destroy');
            Route::patch('/{id}/restore',           'restore');
            Route::post('/reorder',                 'reorder');
            Route::delete('/permanent-delete/{id}', 'forceDelete');
        });
    });

    Route::prefix('admin/subcategory')->group(function(){
        Route::controller(SubCategoryController::class)->group(function(){
            Route::get('/',                         'index');
            Route::get('/list',                     'list');
            Route::get('/trash',                    'trashList');
            Route::post('/',                        'store');
            Route::get('/{id}',                     'show');
            Route::put('/{id}',                     'update');
            Route::delete('/{id}',                  'destroy');
            Route::patch('/{id}/restore',           'restore');
            Route::delete('/permanent-delete/{id}', 'forceDelete');
        });
    });

    Route::prefix('admin/brand')->group(function(){
        Route::controller(BrandController::class)->group(function(){
            Route::get('/',                         'index');
            Route::get('/list',                      'list');
            Route::get('/trash',                    'trashList');
            Route::post('/',                        'store');
            Route::get('/{id}',                     'show');
            Route::put('/{id}',                     'update');
            Route::delete('/{id}',                  'destroy');
            Route::patch('/{id}/restore',           'restore');
            Route::delete('/permanent-delete/{id}', 'forceDelete');
        });
    });

    Route::prefix('admin/attribute')->group(function(){
        Route::controller(AttributeController::class)->group(function(){
            Route::get('/',                         'index');
            Route::get('/trash',                    'trashList');
            Route::get('/list',                     'list');
            Route::post('/',                        'store');
            Route::get('/{id}',                     'show');
            Route::put('/{id}',                     'update');
            Route::delete('/{id}',                  'destroy');
            Route::patch('/{id}/restore',           'restore');
            Route::delete('/permanent-delete/{id}', 'forceDelete');
        });
    });

    Route::prefix('admin/attribute-value')->group(function(){
        Route::controller(AttributeValueController::class)->group(function(){
            Route::get('/',                         'index');
            Route::post('/',                        'store');
            Route::get('/{id}',                     'show');
            Route::put('/{id}',                     'update');
            Route::delete('/{id}',                  'destroy');
        });
    });

    Route::prefix('admin/product')->group(function(){
        Route::controller(ProductController::class)->group(function(){
            Route::get('/',                         'index');
            Route::get('/trash',                    'trashList');
            Route::get('/search',                   'search');
            Route::post('/',                        'store');
            Route::post('/copy/{id}',               'copy');
            Route::delete('/bulk-delete',           'bulkDelete');
            Route::delete('/bulk-permanent-delete', 'bulkPermanentDelete');
            Route::patch('/bulk-restore',           'bulkRestore');
            Route::patch('/bulk-status-update',     'bulkStatusUpdate');
            Route::patch('/quick-edit/{id}',        'quickEdit');
            Route::get('/{id}',                     'show');
            Route::put('/{id}',                     'update');
            Route::delete('/{id}',                  'destroy');
            Route::patch('/{id}/restore',           'restore');
            Route::delete('/permanent-delete/{id}', 'permanentDelete');
        });
    });

    Route::prefix('admin/catalog/type')->group(function(){
        Route::controller(CatalogTypeController::class)->group(function(){
            Route::get('/',          'index');
            Route::get('/list',      'list');
            Route::post('/',         'store');
            Route::get('/{id}',      'show');
            Route::put('/{id}',      'update');
            Route::delete('/{id}',   'destroy');
        });
    });

    Route::prefix('admin/catalog')->group(function(){
        Route::controller(ProductCatalogController::class)->group(function(){
            Route::get('/',          'index');
            Route::post('/',         'store');
            Route::get('/{id}',      'show');
            Route::put('/{id}',      'update');
            Route::delete('/{id}',   'destroy');
        });
    });
});
