<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductSubCategoryController extends Controller
{
    public function index(): View
    {
        $subcategories = ProductSubCategory::with(['category', 'parent'])
            ->orderBy('product_category_id')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->paginate(20);
        return view('admin.product-sub-categories.index', compact('subcategories'));
    }

    public function create(): View
    {
        $categories = ProductCategory::active()->orderBy('name')->get();
        $parents = ProductSubCategory::orderBy('name')->get();
        return view('admin.product-sub-categories.create', compact('categories', 'parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_category_id' => 'required|exists:product_categories,id',
            'parent_id' => 'nullable|exists:product_sub_categories,id',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon')->store('product-subcategories', 'public');
        }
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('product-subcategories', 'public');
        }

        ProductSubCategory::create($validated);

        return redirect()->route('admin.product-sub-categories.index')
            ->with('success', 'Subcategory created successfully.');
    }

    public function edit(ProductSubCategory $productSubCategory): View
    {
        $categories = ProductCategory::active()->orderBy('name')->get();
        $parents = ProductSubCategory::where('id', '!=', $productSubCategory->id)->orderBy('name')->get();
        return view('admin.product-sub-categories.edit', compact('productSubCategory', 'categories', 'parents'));
    }

    public function update(Request $request, ProductSubCategory $productSubCategory): RedirectResponse
    {
        $validated = $request->validate([
            'product_category_id' => 'required|exists:product_categories,id',
            'parent_id' => 'nullable|exists:product_sub_categories,id',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('icon')) {
            if ($productSubCategory->icon) {
                Storage::disk('public')->delete($productSubCategory->icon);
            }
            $validated['icon'] = $request->file('icon')->store('product-subcategories', 'public');
        }
        if ($request->hasFile('image')) {
            if ($productSubCategory->image) {
                Storage::disk('public')->delete($productSubCategory->image);
            }
            $validated['image'] = $request->file('image')->store('product-subcategories', 'public');
        }

        $productSubCategory->update($validated);

        return redirect()->route('admin.product-sub-categories.index')
            ->with('success', 'Subcategory updated successfully.');
    }

    public function destroy(ProductSubCategory $productSubCategory): RedirectResponse
    {
        if ($productSubCategory->children()->count() > 0) {
            return redirect()->route('admin.product-sub-categories.index')
                ->with('error', 'Cannot delete subcategory with children.');
        }

        if ($productSubCategory->icon) {
            Storage::disk('public')->delete($productSubCategory->icon);
        }
        if ($productSubCategory->image) {
            Storage::disk('public')->delete($productSubCategory->image);
        }

        $productSubCategory->delete();

        return redirect()->route('admin.product-sub-categories.index')
            ->with('success', 'Subcategory deleted successfully.');
    }
}
