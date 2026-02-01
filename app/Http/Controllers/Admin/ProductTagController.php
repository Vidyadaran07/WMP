<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tags = ProductTag::orderBy('name')->paginate(20);
        return view('admin.product-tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.product-tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:product_tags',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
        ]);

        // Handle icon upload
        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon')->store('product-tags', 'public');
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('product-tags', 'public');
        }

        ProductTag::create($validated);

        return redirect()->route('admin.product-tags.index')
            ->with('success', 'Tag created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductTag $productTag): View
    {
        return view('admin.product-tags.edit', compact('productTag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductTag $productTag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:product_tags,name,' . $productTag->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
        ]);

        // Handle icon upload
        if ($request->hasFile('icon')) {
            // Delete old icon if exists
            if ($productTag->icon) {
                Storage::disk('public')->delete($productTag->icon);
            }
            $validated['icon'] = $request->file('icon')->store('product-tags', 'public');
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($productTag->image) {
                Storage::disk('public')->delete($productTag->image);
            }
            $validated['image'] = $request->file('image')->store('product-tags', 'public');
        }

        $productTag->update($validated);

        return redirect()->route('admin.product-tags.index')
            ->with('success', 'Tag updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductTag $productTag): RedirectResponse
    {
        // Delete icon if exists
        if ($productTag->icon) {
            Storage::disk('public')->delete($productTag->icon);
        }

        // Delete image if exists
        if ($productTag->image) {
            Storage::disk('public')->delete($productTag->image);
        }

        $productTag->delete();

        return redirect()->route('admin.product-tags.index')
            ->with('success', 'Tag deleted successfully.');
    }
}
