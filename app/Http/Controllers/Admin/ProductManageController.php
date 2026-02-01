<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\ProductImage;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductManageController extends Controller
{
    public function index()
    {
        $products = Product::with(['packages', 'category', 'subCategory', 'tags'])->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::active()->orderBy('name')->get();
        $tags = ProductTag::active()->orderBy('name')->get();
        $subcategories = \App\Models\ProductSubCategory::active()
            ->select('id', 'name', 'product_category_id')
            ->orderBy('name')
            ->get();
        return view('admin.products.create', compact('categories', 'tags', 'subcategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'product_category_id' => 'nullable|exists:product_categories,id',
            'product_sub_category_id' => 'nullable|exists:product_sub_categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:product_tags,id',
            'purchase_option' => 'required|in:quotation,direct',
            'plan_type' => 'nullable|in:subscription,rental',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Get tags array
        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        // Create product
        $product = Product::create($validated);

        // Attach tags
        if (!empty($tags)) {
            $product->tags()->attach($tags);
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product created successfully. You can now add pricing plans and packages.');
    }

    public function show(Product $product)
    {
        $product->load('packages');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['packages', 'images', 'category', 'subCategory', 'tags']);
        $categories = ProductCategory::active()->orderBy('name')->get();
        $tags = ProductTag::active()->orderBy('name')->get();
        $subcategories = ProductSubCategory::active()
            ->select('id', 'name', 'product_category_id')
            ->orderBy('name')
            ->get();
        return view('admin.products.edit', compact('product', 'categories', 'tags', 'subcategories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'product_category_id' => 'nullable|exists:product_categories,id',
            'product_sub_category_id' => 'nullable|exists:product_sub_categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:product_tags,id',
            'purchase_option' => 'required|in:quotation,direct',
            'plan_type' => 'nullable|in:subscription,rental',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Get tags array
        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        // Update product
        $product->update($validated);

        // Sync tags
        $product->tags()->sync($tags);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function storePackage(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:200',
            'is_active' => 'boolean',
        ]);

        $product->packages()->create($validated);

        return back()->with('success', 'Package added successfully.');
    }

    public function updatePackage(Request $request, Product $product, ProductPackage $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:200',
            'is_active' => 'boolean',
        ]);

        $package->update($validated);

        return back()->with('success', 'Package updated successfully.');
    }

    public function destroyPackage(Product $product, ProductPackage $package)
    {
        $package->delete();

        return back()->with('success', 'Package deleted successfully.');
    }
}
