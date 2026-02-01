<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate and display XML sitemap
     */
    public function index(): Response
    {
        $baseUrl = config('app.url');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"' . "\n";
        $xml .= '        xmlns:xhtml="http://www.w3.org/1999/xhtml"' . "\n";
        $xml .= '        xmlns:mobile="http://www.google.com/schemas/sitemap-mobile/1.0"' . "\n";
        $xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"' . "\n";
        $xml .= '        xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">' . "\n";

        // Homepage
        $xml .= $this->addUrl($baseUrl, 1.0, 'daily', now());

        // Static Pages
        $staticPages = [
            'about' => ['route' => 'about', 'priority' => 0.8],
            'services' => ['route' => 'services', 'priority' => 0.9],
            'products' => ['route' => 'products', 'priority' => 0.9],
            'contact' => ['route' => 'contact', 'priority' => 0.7],
        ];

        foreach ($staticPages as $page => $config) {
            try {
                $url = route($config['route']);
                $xml .= $this->addUrl($url, $config['priority'], 'weekly', now());
            } catch (\Exception $e) {
                // Route doesn't exist, skip
            }
        }

        // Services - get all services with their categories
        try {
            $services = Service::where('status', 'active')->with(['category', 'subCategory'])->get();
            foreach ($services as $service) {
                try {
                    // Try nested route first (category/subcategory/service)
                    if ($service->subCategory && $service->category) {
                        $url = route('services.show', [
                            'category' => $service->category->slug,
                            'sub' => $service->subCategory->slug,
                            'service' => $service->slug
                        ]);
                    } elseif ($service->category) {
                        // Try direct route (category/service)
                        $url = route('services.show-direct', [
                            'category' => $service->category->slug,
                            'service' => $service->slug
                        ]);
                    } else {
                        continue; // Skip if no category
                    }
                    $xml .= $this->addUrl($url, 0.8, 'monthly', $service->updated_at ?? $service->created_at);
                } catch (\Exception $e) {
                    // Route doesn't exist, skip
                    continue;
                }
            }
        } catch (\Exception $e) {
            // Services table or relationships don't exist, skip
        }

        // Products - get all products with their categories
        try {
            $products = Product::where('status', 'active')->with(['category', 'subCategory'])->get();
            foreach ($products as $product) {
                try {
                    // Try nested route first
                    if ($product->subCategory && $product->category) {
                        $url = route('products.show', [
                            'category' => $product->category->slug,
                            'sub' => $product->subCategory->slug,
                            'product' => $product->slug
                        ]);
                    } elseif ($product->category) {
                        // Try direct route
                        $url = route('products.show-direct', [
                            'category' => $product->category->slug,
                            'product' => $product->slug
                        ]);
                    } else {
                        continue;
                    }
                    $xml .= $this->addUrl($url, 0.7, 'monthly', $product->updated_at ?? $product->created_at);
                } catch (\Exception $e) {
                    // Route doesn't exist, skip
                    continue;
                }
            }
        } catch (\Exception $e) {
            // Products table or relationships don't exist, skip
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    /**
     * Generate sitemap index for large sites
     */
    public function indexFile(): Response
    {
        $baseUrl = config('app.url');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $xml .= '  <sitemap>' . "\n";
        $xml .= '    <loc>' . $baseUrl . '/sitemap.xml</loc>' . "\n";
        $xml .= '    <lastmod>' . now()->toAtomString() . '</lastmod>' . "\n";
        $xml .= '  </sitemap>' . "\n";
        $xml .= '</sitemapindex>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    /**
     * Add URL to sitemap
     */
    private function addUrl(string $url, float $priority, string $changefreq, $lastmod): string
    {
        $xml = '  <url>' . "\n";
        $xml .= '    <loc>' . htmlspecialchars($url, ENT_XML1, 'UTF-8') . '</loc>' . "\n";
        $xml .= '    <lastmod>' . ($lastmod ? $lastmod->toAtomString() : now()->toAtomString()) . '</lastmod>' . "\n";
        $xml .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
        $xml .= '    <priority>' . number_format($priority, 1) . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
        return $xml;
    }
}
