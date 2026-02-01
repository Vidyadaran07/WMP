<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Cache services and products for 1 hour (home page content changes infrequently)
        $services = cache()->remember('home.services', 3600, function () {
            return Service::where('status', 'active')->limit(6)->get();
        });
        
        $products = cache()->remember('home.products', 3600, function () {
            return Product::where('status', 'active')->limit(6)->get();
        });
        
        return view('frontend.home', compact('services', 'products'));
    }
}
