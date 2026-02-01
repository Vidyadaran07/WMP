<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use Symfony\Component\HttpFoundation\Response;

class InjectGoogleCodes
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only inject on HTML responses for frontend pages
        if ($response->headers->get('Content-Type') && strpos($response->headers->get('Content-Type'), 'text/html') !== false) {
            $content = $response->getContent();

            // Get Google codes from settings
            $googleAnalyticsId = SystemSetting::get('google_analytics_id');
            $googleTagManagerId = SystemSetting::get('google_tag_manager_id');
            $googleSearchConsoleMeta = SystemSetting::get('google_search_console_meta');

            // Inject Google Analytics
            if ($googleAnalyticsId) {
                $analyticsCode = "<!-- Google Analytics -->\n";
                $analyticsCode .= "<script async src=\"https://www.googletagmanager.com/gtag/js?id={$googleAnalyticsId}\"></script>\n";
                $analyticsCode .= "<script>\n";
                $analyticsCode .= "  window.dataLayer = window.dataLayer || [];\n";
                $analyticsCode .= "  function gtag(){dataLayer.push(arguments);}\n";
                $analyticsCode .= "  gtag('js', new Date());\n";
                $analyticsCode .= "  gtag('config', '{$googleAnalyticsId}');\n";
                $analyticsCode .= "</script>";

                // Inject before </head>
                $content = str_replace('</head>', $analyticsCode . "\n</head>", $content);
            }

            // Inject Google Tag Manager
            if ($googleTagManagerId) {
                $gtmHeadCode = "<!-- Google Tag Manager -->\n";
                $gtmHeadCode .= "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':\n";
                $gtmHeadCode .= "new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],\n";
                $gtmHeadCode .= "j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=\n";
                $gtmHeadCode .= "'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);\n";
                $gtmHeadCode .= "})(window,document,'script','dataLayer','{$googleTagManagerId}');</script>\n";
                $gtmHeadCode .= "<!-- End Google Tag Manager -->";

                // Inject GTM head code before </head>
                $content = str_replace('</head>', $gtmHeadCode . "\n</head>", $content);

                // Inject GTM body code after <body>
                $gtmBodyCode = "<!-- Google Tag Manager (noscript) -->\n";
                $gtmBodyCode .= "<noscript><iframe src=\"https://www.googletagmanager.com/ns.html?id={$googleTagManagerId}\"\n";
                $gtmBodyCode .= "height=\"0\" width=\"0\" style=\"display:none;visibility:hidden\"></iframe></noscript>\n";
                $gtmBodyCode .= "<!-- End Google Tag Manager (noscript) -->";

                // Find <body> tag and inject after it
                $content = preg_replace('/(<body[^>]*>)/', '$1' . "\n" . $gtmBodyCode, $content, 1);
            }

            // Inject Google Search Console verification meta tag
            if ($googleSearchConsoleMeta) {
                // Extract content from meta tag if provided as full tag or just the content
                $metaContent = $googleSearchConsoleMeta;
                if (preg_match('/content=["\']([^"\']+)["\']/', $googleSearchConsoleMeta, $matches)) {
                    $metaContent = $matches[1];
                }

                $searchConsoleCode = "<meta name=\"google-site-verification\" content=\"{$metaContent}\" />";

                // Inject before </head>
                $content = str_replace('</head>', $searchConsoleCode . "\n</head>", $content);
            }

            $response->setContent($content);
        }

        return $response;
    }
}

