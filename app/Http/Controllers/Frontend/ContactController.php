<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\WhatsAppService;
use App\Services\DripCampaignService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $services = \App\Models\Service::where('status', 'active')->get();
        return view('frontend.contact', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'message' => 'required|string|max:2000',
        ]);

        $lead = \App\Models\Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'message' => $validated['message'],
            'source' => 'contact_form',
            'status' => 'new',
        ]);

        // Send WhatsApp notification if phone is provided
        if ($lead->phone) {
            $whatsappService = new WhatsAppService();
            $whatsappService->sendLeadNotification($lead);
        }

        // Trigger drip campaigns for new lead
        $dripCampaignService = new DripCampaignService();
        $dripCampaignService->triggerForLead($lead);

        return redirect()->route('contact')->with('success', 'Thank you! We\'ll get back to you soon.');
    }
}
