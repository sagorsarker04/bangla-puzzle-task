<?php

namespace App\Services;

use App\Models\Subcategory;

class SubcategoryService
{
    public function getAllSubcategories()
    {
        return Subcategory::with('category')->get();
    }

    public function createSubcategory(array $data)
    {
        return Subcategory::create($data);
    }

    public function getSubcategoryById($id)
    {
        return Subcategory::with('category')->findOrFail($id);
    }

    public function updateSubcategory(Subcategory $subcategory, array $data)
    {
        $subcategory->update($data);
        return $subcategory;
    }

    public function deleteSubcategory(Subcategory $subcategory)
    {
        $subcategory->delete();
    }

    public function getSubcategoriesByCategoryId($categoryId)
    {
        return Subcategory::where('category_id', $categoryId)->get();
    }
}
