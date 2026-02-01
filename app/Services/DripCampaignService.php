<?php

namespace App\Services;

use App\Models\DripCampaign;
use App\Models\DripCampaignEmail;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DripCampaignService
{
    protected $emailService;
    protected $whatsappService;

    public function __construct()
    {
        $this->emailService = new EmailService();
        $this->whatsappService = new WhatsAppService();
    }

    /**
     * Trigger campaigns for a lead
     */
    public function triggerForLead(Lead $lead)
    {
        $campaigns = DripCampaign::where('trigger_type', 'lead_created')
            ->where('is_active', true)
            ->with('activeEmails')
            ->get();

        foreach ($campaigns as $campaign) {
            $this->scheduleCampaign($campaign, $lead, $lead->email, $lead->phone);
        }
    }

    /**
     * Trigger campaigns for a user registration
     */
    public function triggerForUser(User $user)
    {
        $campaigns = DripCampaign::where('trigger_type', 'user_registered')
            ->where('is_active', true)
            ->with('activeEmails')
            ->get();

        foreach ($campaigns as $campaign) {
            $this->scheduleCampaign($campaign, $user, $user->email, $user->phone);
        }
    }

    /**
     * Schedule a campaign for execution
     */
    protected function scheduleCampaign(DripCampaign $campaign, $recipient, $email = null, $phone = null)
    {
        $startTime = Carbon::now()->addMinutes($campaign->delay_minutes);
        $currentTime = $startTime;

        foreach ($campaign->activeEmails as $emailTemplate) {
            // Schedule email
            if (in_array($campaign->channel, ['email', 'both']) && $email) {
                DB::table('drip_campaign_queue')->insert([
                    'drip_campaign_id' => $campaign->id,
                    'drip_campaign_email_id' => $emailTemplate->id,
                    'recipient_type' => get_class($recipient),
                    'recipient_id' => $recipient->id,
                    'email' => $email,
                    'phone' => $phone,
                    'scheduled_at' => $currentTime,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Schedule WhatsApp (if enabled)
            if (in_array($campaign->channel, ['whatsapp', 'both']) && $phone) {
                // WhatsApp scheduling would go here
                // For now, we'll handle it the same way
            }

            // Increment time for next email
            $currentTime = $currentTime->addMinutes($emailTemplate->delay_minutes);
        }
    }

    /**
     * Process pending campaign emails
     */
    public function processPendingEmails()
    {
        $pendingEmails = DB::table('drip_campaign_queue')
            ->where('status', 'pending')
            ->where('scheduled_at', '<=', now())
            ->limit(50)
            ->get();

        foreach ($pendingEmails as $queueItem) {
            try {
                $this->sendCampaignEmail($queueItem);
                DB::table('drip_campaign_queue')
                    ->where('id', $queueItem->id)
                    ->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                        'updated_at' => now(),
                    ]);
            } catch (\Exception $e) {
                Log::error('Failed to send campaign email', [
                    'queue_id' => $queueItem->id,
                    'error' => $e->getMessage()
                ]);

                DB::table('drip_campaign_queue')
                    ->where('id', $queueItem->id)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                        'updated_at' => now(),
                    ]);
            }
        }
    }

    /**
     * Send a single campaign email
     */
    protected function sendCampaignEmail($queueItem)
    {
        $campaign = DripCampaign::find($queueItem->drip_campaign_id);
        $emailTemplate = DripCampaignEmail::find($queueItem->drip_campaign_email_id);

        if (!$campaign || !$emailTemplate) {
            throw new \Exception('Campaign or email template not found');
        }

        // Get recipient
        $recipient = $queueItem->recipient_type::find($queueItem->recipient_id);

        if (!$recipient) {
            throw new \Exception('Recipient not found');
        }

        // Send email
        if ($campaign->channel === 'email' || $campaign->channel === 'both') {
            $this->emailService->sendCampaignEmail($emailTemplate, $recipient, $queueItem->email);
        }

        // Send WhatsApp
        if (($campaign->channel === 'whatsapp' || $campaign->channel === 'both') && $queueItem->phone) {
            $this->whatsappService->sendMessage($queueItem->phone, $emailTemplate->body);
        }
    }
}

