<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DripCampaign;
use App\Models\DripCampaignEmail;
use Illuminate\Http\Request;

class DripCampaignController extends Controller
{
    /**
     * Display a listing of drip campaigns.
     */
    public function index(Request $request)
    {
        $query = DripCampaign::withCount('emails')->latest();

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search by name
        if ($request->has('search') && $request->search !== '') {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $campaigns = $query->paginate(15)->withQueryString();

        return view('admin.drip-campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new campaign.
     */
    public function create()
    {
        return view('admin.drip-campaigns.create');
    }

    /**
     * Store a newly created campaign.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trigger_type' => 'required|in:lead_created,enquiry_created,user_registered',
            'delay_minutes' => 'required|integer|min:0',
            'channel' => 'required|in:email,whatsapp,both',
            'is_active' => 'boolean',
            'emails' => 'required|array|min:1',
            'emails.*.subject' => 'required|string|max:255',
            'emails.*.body' => 'required|string',
            'emails.*.sequence_order' => 'required|integer|min:1',
            'emails.*.delay_minutes' => 'required|integer|min:0',
            'emails.*.is_active' => 'boolean',
        ]);

        $campaign = DripCampaign::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'trigger_type' => $validated['trigger_type'],
            'delay_minutes' => $validated['delay_minutes'],
            'channel' => $validated['channel'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Create campaign emails
        foreach ($validated['emails'] as $emailData) {
            $campaign->emails()->create([
                'subject' => $emailData['subject'],
                'body' => $emailData['body'],
                'sequence_order' => $emailData['sequence_order'],
                'delay_minutes' => $emailData['delay_minutes'],
                'is_active' => $emailData['is_active'] ?? true,
            ]);
        }

        return redirect()->route('admin.drip-campaigns.show', $campaign)
            ->with('success', 'Drip campaign created successfully.');
    }

    /**
     * Display the specified campaign.
     */
    public function show(DripCampaign $dripCampaign)
    {
        $dripCampaign->load(['emails' => function($query) {
            $query->orderBy('sequence_order');
        }]);

        return view('admin.drip-campaigns.show', compact('dripCampaign'));
    }

    /**
     * Show the form for editing the campaign.
     */
    public function edit(DripCampaign $dripCampaign)
    {
        $dripCampaign->load(['emails' => function($query) {
            $query->orderBy('sequence_order');
        }]);

        return view('admin.drip-campaigns.edit', compact('dripCampaign'));
    }

    /**
     * Update the campaign.
     */
    public function update(Request $request, DripCampaign $dripCampaign)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trigger_type' => 'required|in:lead_created,enquiry_created,user_registered',
            'delay_minutes' => 'required|integer|min:0',
            'channel' => 'required|in:email,whatsapp,both',
            'is_active' => 'boolean',
            'emails' => 'required|array|min:1',
            'emails.*.id' => 'nullable|exists:drip_campaign_emails,id',
            'emails.*.subject' => 'required|string|max:255',
            'emails.*.body' => 'required|string',
            'emails.*.sequence_order' => 'required|integer|min:1',
            'emails.*.delay_minutes' => 'required|integer|min:0',
            'emails.*.is_active' => 'boolean',
        ]);

        $dripCampaign->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'trigger_type' => $validated['trigger_type'],
            'delay_minutes' => $validated['delay_minutes'],
            'channel' => $validated['channel'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Update or create emails
        $existingEmailIds = [];
        foreach ($validated['emails'] as $emailData) {
            if (isset($emailData['id'])) {
                // Update existing email
                $email = DripCampaignEmail::where('id', $emailData['id'])
                    ->where('drip_campaign_id', $dripCampaign->id)
                    ->first();
                
                if ($email) {
                    $email->update([
                        'subject' => $emailData['subject'],
                        'body' => $emailData['body'],
                        'sequence_order' => $emailData['sequence_order'],
                        'delay_minutes' => $emailData['delay_minutes'],
                        'is_active' => $emailData['is_active'] ?? true,
                    ]);
                    $existingEmailIds[] = $email->id;
                }
            } else {
                // Create new email
                $email = $dripCampaign->emails()->create([
                    'subject' => $emailData['subject'],
                    'body' => $emailData['body'],
                    'sequence_order' => $emailData['sequence_order'],
                    'delay_minutes' => $emailData['delay_minutes'],
                    'is_active' => $emailData['is_active'] ?? true,
                ]);
                $existingEmailIds[] = $email->id;
            }
        }

        // Delete emails that were removed
        $dripCampaign->emails()->whereNotIn('id', $existingEmailIds)->delete();

        return redirect()->route('admin.drip-campaigns.show', $dripCampaign)
            ->with('success', 'Drip campaign updated successfully.');
    }

    /**
     * Remove the campaign.
     */
    public function destroy(DripCampaign $dripCampaign)
    {
        $dripCampaign->delete();

        return redirect()->route('admin.drip-campaigns.index')
            ->with('success', 'Drip campaign deleted successfully.');
    }

    /**
     * Toggle campaign status
     */
    public function toggleStatus(DripCampaign $dripCampaign)
    {
        $dripCampaign->update([
            'is_active' => !$dripCampaign->is_active
        ]);

        return back()->with('success', 'Campaign status updated successfully.');
    }
}

