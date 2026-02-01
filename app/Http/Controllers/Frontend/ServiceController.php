<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use App\Models\ServiceTag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    // Categories landing with search
    public function index(Request $request): View
    {
        $query = $request->input('q');

        $categories = ServiceCategory::query()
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
            $subcategories = ServiceSubCategory::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->orderBy('name')->take(10)->get();
            $tags = ServiceTag::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->orderBy('name')->take(10)->get();
        }

        return view('frontend.services.categories', compact('categories', 'query', 'subcategories', 'tags'));
    }

    // Subcategories of a category
    public function subcategories(ServiceCategory $category): View
    {
        $subcategories = ServiceSubCategory::where('service_category_id', $category->id)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')->orderBy('name')->get();
        
        // If no subcategories, show services directly
        if ($subcategories->isEmpty()) {
            $services = Service::where('status', 'active')
                ->where('service_category_id', $category->id)
                ->with('packages')
                ->orderBy('name')->get();
            return view('frontend.services.services-direct', compact('category', 'services'));
        }
        
        return view('frontend.services.subcategories', compact('category', 'subcategories'));
    }

    // Nested subcategories under a parent subcategory
    public function nested(ServiceCategory $category, ServiceSubCategory $sub): View
    {
        // child sub-sub categories
        $children = $sub->children()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        // services under this subcategory
        $services = Service::where('status', 'active')
            ->where('service_sub_category_id', $sub->id)
            ->orderBy('name')->get();
        return view('frontend.services.services', compact('category', 'sub', 'children', 'services'));
    }

    // Service detail page (with subcategory)
    public function show(ServiceCategory $category, ServiceSubCategory $sub, Service $service): View
    {
        $service->load(['packages', 'tags']);
        return view('frontend.services.show', compact('category', 'sub', 'service'));
    }

    // Service detail page (direct, no subcategory)
    public function showDirect(ServiceCategory $category, Service $service): View
    {
        $service->load(['packages', 'tags']);
        $sub = null;
        return view('frontend.services.show', compact('category', 'sub', 'service'));
    }
}
