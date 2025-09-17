<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductService
{
    public function getAllProducts()
    {
        return Product::with('subcategory.category')->get();
    }

    public function createProduct(array $data)
    {
        $data['slug'] = Str::slug($data['name']);
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image']);
        }

        return Product::create($data);
    }

    public function getProductById($id)
    {
        return Product::with('subcategory.category')->findOrFail($id);
    }

    public function updateProduct(Product $product, array $data)
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image']);
        }

        $product->update($data);
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
    }

    private function uploadImage($image)
    {
        return $image->store('products', 'public');
    }

    public function getProductsByCategorySlug($slug)
    {
        return Product::whereHas('subcategory.category', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->with('subcategory.category')->get();
    }

    public function getProductsBySubcategorySlug($slug)
    {
        return Product::whereHas('subcategory', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->with('subcategory.category')->get();
    }
}
