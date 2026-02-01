<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductTag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    // Categories landing with search
    public function index(Request $request): View
    {
        $query = $request->input('q');

        $categories = ProductCategory::query()
            ->where('is_active', true)
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('meta_title', 'like', "%{$query}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $subcategories = collect();
        $tags = collect();

        if ($query) {
            $subcategories = ProductSubCategory::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->orderBy('name')->take(10)->get();
            $tags = ProductTag::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->orderBy('name')->take(10)->get();
        }

        return view('frontend.products.categories', compact('categories', 'query', 'subcategories', 'tags'));
    }

    // Subcategories of a category
    public function subcategories(ProductCategory $category): View
    {
        $subcategories = ProductSubCategory::where('product_category_id', $category->id)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')->orderBy('name')->get();
        
        // If no subcategories, show products directly
        if ($subcategories->isEmpty()) {
            $products = Product::where('status', 'active')
                ->where('product_category_id', $category->id)
                ->with('packages')
                ->orderBy('name')->get();
            return view('frontend.products.products-direct', compact('category', 'products'));
        }
        
        return view('frontend.products.subcategories', compact('category', 'subcategories'));
    }

    // Nested subcategories under a parent subcategory
    public function nested(ProductCategory $category, ProductSubCategory $sub): View
    {
        // child sub-sub categories
        $children = $sub->children()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        // products under this subcategory
        $products = Product::where('status', 'active')
            ->where('product_sub_category_id', $sub->id)
            ->orderBy('name')->get();
        return view('frontend.products.products', compact('category', 'sub', 'children', 'products'));
    }

    // Product detail page (with subcategory)
    public function show(ProductCategory $category, ProductSubCategory $sub, Product $product): View
    {
        $product->load(['packages', 'tags']);
        return view('frontend.products.show', compact('category', 'sub', 'product'));
    }

    // Product detail page (direct, no subcategory)
    public function showDirect(ProductCategory $category, Product $product): View
    {
        $product->load(['packages', 'tags']);
        $sub = null;
        return view('frontend.products.show', compact('category', 'sub', 'product'));
    }
}
