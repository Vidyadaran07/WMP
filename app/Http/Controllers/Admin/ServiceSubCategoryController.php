<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ServiceSubCategoryController extends Controller
{
    public function index(): View
    {
        $subcategories = ServiceSubCategory::with(['category', 'parent'])
            ->orderBy('service_category_id')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->paginate(20);
        return view('admin.service-sub-categories.index', compact('subcategories'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::active()->orderBy('name')->get();
        $parents = ServiceSubCategory::orderBy('name')->get();
        return view('admin.service-sub-categories.create', compact('categories', 'parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'parent_id' => 'nullable|exists:service_sub_categories,id',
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
            $validated['icon'] = $request->file('icon')->store('subcategories', 'public');
        }
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('subcategories', 'public');
        }

        ServiceSubCategory::create($validated);

        return redirect()->route('admin.service-sub-categories.index')
            ->with('success', 'Subcategory created successfully.');
    }

    public function edit(ServiceSubCategory $serviceSubCategory): View
    {
        $categories = ServiceCategory::active()->orderBy('name')->get();
        $parents = ServiceSubCategory::where('id', '!=', $serviceSubCategory->id)->orderBy('name')->get();
        return view('admin.service-sub-categories.edit', compact('serviceSubCategory', 'categories', 'parents'));
    }

    public function update(Request $request, ServiceSubCategory $serviceSubCategory): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'parent_id' => 'nullable|exists:service_sub_categories,id',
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
            if ($serviceSubCategory->icon) {
                Storage::disk('public')->delete($serviceSubCategory->icon);
            }
            $validated['icon'] = $request->file('icon')->store('subcategories', 'public');
        }
        if ($request->hasFile('image')) {
            if ($serviceSubCategory->image) {
                Storage::disk('public')->delete($serviceSubCategory->image);
            }
            $validated['image'] = $request->file('image')->store('subcategories', 'public');
        }

        $serviceSubCategory->update($validated);

        return redirect()->route('admin.service-sub-categories.index')
            ->with('success', 'Subcategory updated successfully.');
    }

    public function destroy(ServiceSubCategory $serviceSubCategory): RedirectResponse
    {
        if ($serviceSubCategory->children()->count() > 0) {
            return redirect()->route('admin.service-sub-categories.index')
                ->with('error', 'Cannot delete subcategory with children.');
        }

        if ($serviceSubCategory->icon) {
            Storage::disk('public')->delete($serviceSubCategory->icon);
        }
        if ($serviceSubCategory->image) {
            Storage::disk('public')->delete($serviceSubCategory->image);
        }

        $serviceSubCategory->delete();

        return redirect()->route('admin.service-sub-categories.index')
            ->with('success', 'Subcategory deleted successfully.');
    }
}
