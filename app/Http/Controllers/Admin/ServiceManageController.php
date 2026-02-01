<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\ServiceCategory;
use App\Models\ServiceTag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceManageController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::with(['packages', 'category', 'tags'])->latest()->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $categories = ServiceCategory::active()->orderBy('name')->get();
        $tags = ServiceTag::active()->orderBy('name')->get();
        $subcategories = \App\Models\ServiceSubCategory::active()
            ->select('id', 'name', 'service_category_id')
            ->orderBy('name')
            ->get();
        return view('admin.services.create', compact('categories', 'tags', 'subcategories'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'description' => 'nullable|string',
            'service_category_id' => 'nullable|exists:service_categories,id',
            'service_sub_category_id' => 'nullable|exists:service_sub_categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:service_tags,id',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'service_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:active,inactive',
        ]);

        // Handle icon upload
        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon')->store('services', 'public');
        }

        // Handle service image upload
        if ($request->hasFile('service_image')) {
            $validated['service_image'] = $request->file('service_image')->store('services', 'public');
        }

        // Get tags array
        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        // Create service
        $service = Service::create($validated);

        // Attach tags
        if (!empty($tags)) {
            $service->tags()->attach($tags);
        }

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        $service->load('packages');
        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $service->load(['packages', 'category', 'subCategory', 'tags']);
        $categories = ServiceCategory::active()->orderBy('name')->get();
        $tags = ServiceTag::active()->orderBy('name')->get();
        $subcategories = \App\Models\ServiceSubCategory::active()
            ->select('id', 'name', 'service_category_id')
            ->orderBy('name')
            ->get();
        return view('admin.services.edit', compact('service', 'categories', 'tags', 'subcategories'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'description' => 'nullable|string',
            'service_category_id' => 'nullable|exists:service_categories,id',
            'service_sub_category_id' => 'nullable|exists:service_sub_categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:service_tags,id',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'service_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:active,inactive',
        ]);

        // Handle icon upload
        if ($request->hasFile('icon')) {
            // Delete old icon if exists
            if ($service->icon) {
                Storage::disk('public')->delete($service->icon);
            }
            $validated['icon'] = $request->file('icon')->store('services', 'public');
        }

        // Handle service image upload
        if ($request->hasFile('service_image')) {
            // Delete old service image if exists
            if ($service->service_image) {
                Storage::disk('public')->delete($service->service_image);
            }
            $validated['service_image'] = $request->file('service_image')->store('services', 'public');
        }

        // Get tags array
        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        // Update service
        $service->update($validated);

        // Sync tags
        $service->tags()->sync($tags);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        // Delete icon if exists
        if ($service->icon) {
            Storage::disk('public')->delete($service->icon);
        }

        // Delete service image if exists
        if ($service->service_image) {
            Storage::disk('public')->delete($service->service_image);
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }

    /**
     * Store a new package for the service.
     */
    public function storePackage(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'duration_days' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Handle features - convert from textarea to array if needed
        if ($request->has('features_text')) {
            $featuresText = $request->input('features_text');
            $featuresArray = explode("\n", $featuresText);
            $featuresArray = array_map('trim', $featuresArray);
            $featuresArray = array_filter($featuresArray);
            $validated['features'] = $featuresArray;
        }

        // Handle is_active checkbox
        if (!$request->has('is_active')) {
            $validated['is_active'] = false;
        } else {
            $validated['is_active'] = true;
        }

        $service->packages()->create($validated);

        return back()->with('success', 'Package created successfully.');
    }

    /**
     * Update the specified package.
     */
    public function updatePackage(Request $request, Service $service, ServicePackage $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'duration_days' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Handle features - convert from textarea to array if needed
        if ($request->has('features_text')) {
            $featuresText = $request->input('features_text');
            $featuresArray = explode("\n", $featuresText);
            $featuresArray = array_map('trim', $featuresArray);
            $featuresArray = array_filter($featuresArray);
            $validated['features'] = $featuresArray;
        }

        // Handle is_active checkbox
        if (!$request->has('is_active')) {
            $validated['is_active'] = false;
        } else {
            $validated['is_active'] = true;
        }

        $package->update($validated);

        return back()->with('success', 'Package updated successfully.');
    }

    /**
     * Remove the specified package.
     */
    public function destroyPackage(Service $service, ServicePackage $package)
    {
        $package->delete();

        return back()->with('success', 'Package deleted successfully.');
    }
}
