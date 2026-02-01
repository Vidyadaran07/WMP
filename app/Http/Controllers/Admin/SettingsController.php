<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RazorpayCredential;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    /**
     * Show settings index page.
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Show Razorpay settings page.
     */
    public function razorpay()
    {
        $credentials = RazorpayCredential::first();
        return view('admin.settings.razorpay', compact('credentials'));
    }

    /**
     * Update Razorpay settings.
     */
    public function updateRazorpay(Request $request)
    {
        $validated = $request->validate([
            'key_id' => 'required|string',
            'key_secret' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $credentials = RazorpayCredential::first();
        
        if ($credentials) {
            $credentials->update($validated);
        } else {
            RazorpayCredential::create($validated);
        }

        return back()->with('success', 'Razorpay settings updated successfully.');
    }

    /**
     * Show SMTP settings page.
     */
    public function smtp()
    {
        $settings = [
            'mail_mailer' => SystemSetting::get('mail_mailer', 'smtp'),
            'mail_host' => SystemSetting::get('mail_host', ''),
            'mail_port' => SystemSetting::get('mail_port', '587'),
            'mail_username' => SystemSetting::get('mail_username', ''),
            'mail_password' => SystemSetting::get('mail_password', ''),
            'mail_encryption' => SystemSetting::get('mail_encryption', 'tls'),
            'mail_from_address' => SystemSetting::get('mail_from_address', ''),
            'mail_from_name' => SystemSetting::get('mail_from_name', 'WMP Creative Agency'),
        ];

        return view('admin.settings.smtp', compact('settings'));
    }

    /**
     * Update SMTP settings.
     */
    public function updateSmtp(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|string',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_encryption' => 'required|string|in:tls,ssl',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::set($key, $value, 'text', "SMTP {$key} configuration");
        }

        return back()->with('success', 'SMTP settings updated successfully.');
    }

    /**
     * Show WhatsApp settings page.
     */
    public function whatsapp()
    {
        $settings = [
            'whatsapp_api_token' => SystemSetting::get('whatsapp_api_token', ''),
            'whatsapp_phone_number_id' => SystemSetting::get('whatsapp_phone_number_id', ''),
            'whatsapp_business_account_id' => SystemSetting::get('whatsapp_business_account_id', ''),
            'whatsapp_is_active' => SystemSetting::get('whatsapp_is_active', '0'),
        ];

        return view('admin.settings.whatsapp', compact('settings'));
    }

    /**
     * Update WhatsApp settings.
     */
    public function updateWhatsapp(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_api_token' => 'nullable|string',
            'whatsapp_phone_number_id' => 'nullable|string',
            'whatsapp_business_account_id' => 'nullable|string',
            'whatsapp_is_active' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::set($key, $value ?? '', 'text', "WhatsApp {$key} configuration");
        }

        return back()->with('success', 'WhatsApp settings updated successfully.');
    }

    /**
     * Show Google integrations page.
     */
    public function integrations()
    {
        $settings = [
            'google_analytics_id' => SystemSetting::get('google_analytics_id', ''),
            'google_tag_manager_id' => SystemSetting::get('google_tag_manager_id', ''),
            'google_search_console_property_id' => SystemSetting::get('google_search_console_property_id', ''),
            'google_search_console_verification_token' => SystemSetting::get('google_search_console_verification_token', ''),
        ];

        return view('admin.settings.integrations', compact('settings'));
    }

    /**
     * Update Google integrations.
     */
    public function updateIntegrations(Request $request)
    {
        $validated = $request->validate([
            'google_analytics_id' => 'nullable|string',
            'google_tag_manager_id' => 'nullable|string',
            'google_search_console_property_id' => 'nullable|string',
            'google_search_console_verification_token' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::set($key, $value ?? '', 'text', "Google {$key} configuration");
        }

        return back()->with('success', 'Google integrations updated successfully.');
    }

    /**
     * Show SEO settings page.
     */
    public function seo()
    {
        $settings = [
            'site_title' => SystemSetting::get('site_title', 'WMP Creative Agency'),
            'site_description' => SystemSetting::get('site_description', ''),
            'site_keywords' => SystemSetting::get('site_keywords', ''),
            'og_image' => SystemSetting::get('og_image', ''),
            'twitter_card' => SystemSetting::get('twitter_card', 'summary_large_image'),
            'robots_txt' => SystemSetting::get('robots_txt', ''),
        ];

        return view('admin.settings.seo', compact('settings'));
    }

    /**
     * Update SEO settings.
     */
    public function updateSeo(Request $request)
    {
        $validated = $request->validate([
            'site_title' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_keywords' => 'nullable|string',
            'og_image' => 'nullable|string',
            'twitter_card' => 'nullable|string',
            'robots_txt' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::set($key, $value ?? '', 'text', "SEO {$key} configuration");
        }

        return back()->with('success', 'SEO settings updated successfully.');
    }
}