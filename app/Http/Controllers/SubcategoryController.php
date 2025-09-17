<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubcategoryRequest;
use App\Http\Requests\UpdateSubcategoryRequest;
use App\Models\Subcategory;
use App\Services\CategoryService;
use App\Services\SubcategoryService;

class SubcategoryController extends Controller
{
    protected $subcategoryService;
    protected $categoryService;

    public function __construct(SubcategoryService $subcategoryService, CategoryService $categoryService)
    {
        $this->subcategoryService = $subcategoryService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $subcategories = $this->subcategoryService->getAllSubcategories();
        return view('subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = $this->categoryService->getAllCategories();
        return view('subcategories.create', compact('categories'));
    }

    public function store(StoreSubcategoryRequest $request)
    {
        $this->subcategoryService->createSubcategory($request->validated());

        return redirect()->route('subcategories.index')->with('success', 'Subcategory created successfully.');
    }

    public function show(Subcategory $subcategory)
    {
        return view('subcategories.show', compact('subcategory'));
    }

    public function edit(Subcategory $subcategory)
    {
        $categories = $this->categoryService->getAllCategories();
        return view('subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(UpdateSubcategoryRequest $request, Subcategory $subcategory)
    {
        $this->subcategoryService->updateSubcategory($subcategory, $request->validated());

        return redirect()->route('subcategories.index')->with('success', 'Subcategory updated successfully.');
    }

    public function destroy(Subcategory $subcategory)
    {
        $this->subcategoryService->deleteSubcategory($subcategory);

        return redirect()->route('subcategories.index')->with('success', 'Subcategory deleted successfully.');
    }
}
