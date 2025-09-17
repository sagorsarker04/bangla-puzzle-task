<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use App\Services\SubcategoryService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categories', CategoryController::class);
Route::resource('subcategories', SubcategoryController::class);
Route::resource('products', ProductController::class);

Route::get('/get-subcategories/{categoryId}', function ($categoryId, SubcategoryService $subcategoryService) {
    return $subcategoryService->getSubcategoriesByCategoryId($categoryId);
});
