<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\WhatsAppTemplate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Check if WhatsApp is configured
     */
    private function isConfigured(): bool
    {
        $apiToken = SystemSetting::get('whatsapp_api_token');
        $phoneNumberId = SystemSetting::get('whatsapp_phone_number_id');
        
        return !empty($apiToken) && !empty($phoneNumberId);
    }

    /**
     * Get WhatsApp API endpoint
     */
    private function getApiUrl(): string
    {
        $phoneNumberId = SystemSetting::get('whatsapp_phone_number_id');
        return "https://graph.facebook.com/v18.0/{$phoneNumberId}/messages";
    }

    /**
     * Send WhatsApp message using WhatsApp Business API
     */
    public function sendMessage($to, $message, $templateName = null)
    {
        try {
            if (!$this->isConfigured()) {
                Log::warning('WhatsApp not configured. Message not sent.', [
                    'to' => $to,
                    'message' => substr($message, 0, 50) . '...'
                ]);
                return false;
            }

            $apiToken = SystemSetting::get('whatsapp_api_token');
            
            // Format phone number (remove + and spaces)
            $phoneNumber = preg_replace('/[^0-9]/', '', $to);
            
            // If using template message
            if ($templateName) {
                return $this->sendTemplateMessage($phoneNumber, $templateName);
            }

            // Send text message
            $response = Http::withToken($apiToken)
                ->post($this->getApiUrl(), [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $phoneNumber,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => $message
                    ]
                ]);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully', [
                    'to' => $phoneNumber,
                    'response' => $response->json()
                ]);
                return true;
            } else {
                Log::error('Failed to send WhatsApp message', [
                    'to' => $phoneNumber,
                    'response' => $response->body()
                ]);
                return false;
            }

        } catch (\Exception $e) {
            Log::error('WhatsApp message exception', [
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send template message
     */
    private function sendTemplateMessage($phoneNumber, $templateName)
    {
        $apiToken = SystemSetting::get('whatsapp_api_token');
        
        $response = Http::withToken($apiToken)
            ->post($this->getApiUrl(), [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $phoneNumber,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => 'en'
                    ]
                ]
            ]);

        return $response->successful();
    }

    /**
     * Send lead notification
     */
    public function sendLeadNotification($lead, $user = null)
    {
        if (!$user && $lead->phone) {
            // Try to use template from database
            $template = WhatsAppTemplate::where('type', 'lead')
                ->where('is_active', true)
                ->first();

            if ($template) {
                $data = [
                    'user_name' => $lead->name,
                    'service_name' => $lead->service->name ?? 'our services',
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                ];

                $message = $template->render($data);
                return $this->sendMessage($lead->phone, $message, $template->template_name);
            } else {
                // Fallback to default message
                $message = "Hello! Thank you for contacting WMP Creative Agency. We have received your enquiry regarding {$lead->service->name ?? 'our services'}. Our team will get back to you soon!";
                return $this->sendMessage($lead->phone, $message);
            }
        }
        
        return false;
    }

    /**
     * Send payment confirmation
     */
    public function sendPaymentConfirmation($payment, $bill, $user)
    {
        if ($user && $user->phone) {
            // Try to use template from database
            $template = WhatsAppTemplate::where('type', 'payment')
                ->where('is_active', true)
                ->first();

            if ($template) {
                $data = [
                    'user_name' => $user->name,
                    'transaction_id' => $payment->transaction_id,
                    'amount' => number_format($payment->amount, 2),
                    'bill_number' => $bill->bill_number,
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                ];

                $message = $template->render($data);
                return $this->sendMessage($user->phone, $message, $template->template_name);
            } else {
                // Fallback to default message
                $message = "Payment Confirmed!\n\nTransaction ID: {$payment->transaction_id}\nAmount: ₹" . number_format($payment->amount, 2) . "\nBill: #{$bill->bill_number}\n\nThank you for your payment!";
                return $this->sendMessage($user->phone, $message);
            }
        }
        
        return false;
    }

    /**
     * Send quotation notification
     */
    public function sendQuotationNotification($quotation, $user)
    {
        if ($user && $user->phone) {
            // Try to use template from database
            $template = WhatsAppTemplate::where('type', 'quotation')
                ->where('is_active', true)
                ->first();

            if ($template) {
                $data = [
                    'user_name' => $user->name,
                    'quotation_number' => $quotation->quotation_number,
                    'amount' => number_format($quotation->total, 2),
                    'link' => url('/my/quotations/' . $quotation->id),
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                ];

                $message = $template->render($data);
                return $this->sendMessage($user->phone, $message, $template->template_name);
            } else {
                // Fallback to default message
                $message = "Hello {$user->name}!\n\nA new quotation has been sent to you.\nQuotation #{$quotation->quotation_number}\nAmount: ₹" . number_format($quotation->total, 2) . "\n\nView here: " . url('/my/quotations/' . $quotation->id);
                return $this->sendMessage($user->phone, $message);
            }
        }
        
        return false;
    }
}

