<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    /**
     * Generate robots.txt dynamically
     */
    public function index(): Response
    {
        $sitemapUrl = config('app.url') . '/sitemap.xml';
        $customRobots = SystemSetting::get('robots_txt', '');
        
        $robots = "# Robots.txt for " . config('app.name') . "\n\n";
        $robots .= "User-agent: *\n";
        
        if ($customRobots) {
            $robots .= $customRobots . "\n";
        } else {
            // Default robots.txt rules
            $robots .= "Allow: /\n";
            $robots .= "Disallow: /admin/\n";
            $robots .= "Disallow: /user/\n";
            $robots .= "Disallow: /api/\n";
            $robots .= "Disallow: /_dusk/\n";
        }
        
        $robots .= "\n# Sitemap\n";
        $robots .= "Sitemap: {$sitemapUrl}\n";

        return response($robots, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}

