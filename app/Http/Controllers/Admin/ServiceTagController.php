<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ServiceTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tags = ServiceTag::orderBy('name')->paginate(20);
        return view('admin.service-tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.service-tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:service_tags',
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
            $validated['icon'] = $request->file('icon')->store('tags', 'public');
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('tags', 'public');
        }

        ServiceTag::create($validated);

        return redirect()->route('admin.service-tags.index')
            ->with('success', 'Tag created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceTag $serviceTag): View
    {
        return view('admin.service-tags.edit', compact('serviceTag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceTag $serviceTag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:service_tags,name,' . $serviceTag->id,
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
            if ($serviceTag->icon) {
                Storage::disk('public')->delete($serviceTag->icon);
            }
            $validated['icon'] = $request->file('icon')->store('tags', 'public');
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($serviceTag->image) {
                Storage::disk('public')->delete($serviceTag->image);
            }
            $validated['image'] = $request->file('image')->store('tags', 'public');
        }

        $serviceTag->update($validated);

        return redirect()->route('admin.service-tags.index')
            ->with('success', 'Tag updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceTag $serviceTag): RedirectResponse
    {
        // Delete icon if exists
        if ($serviceTag->icon) {
            Storage::disk('public')->delete($serviceTag->icon);
        }

        // Delete image if exists
        if ($serviceTag->image) {
            Storage::disk('public')->delete($serviceTag->image);
        }

        $serviceTag->delete();

        return redirect()->route('admin.service-tags.index')
            ->with('success', 'Tag deleted successfully.');
    }
}
