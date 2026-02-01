<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Send quotation email to user
     */
    public function sendQuotation($quotation, $user)
    {
        try {
            $smtpConfigured = $this->isSmtpConfigured();
            
            if (!$smtpConfigured) {
                Log::warning('SMTP not configured. Email not sent.', [
                    'quotation_id' => $quotation->id,
                    'user_id' => $user->id
                ]);
                return false;
            }

            // Try to use template from database
            $template = EmailTemplate::where('type', 'quotation')
                ->where('is_active', true)
                ->first();

            if ($template) {
                // Prepare template variables
                $data = [
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                    'quotation_number' => $quotation->quotation_number,
                    'amount' => number_format($quotation->total, 2),
                    'date' => $quotation->created_at->format('F d, Y'),
                    'valid_until' => $quotation->valid_until ? $quotation->valid_until->format('F d, Y') : 'N/A',
                ];

                $rendered = $template->render($data);

                Mail::send([], [], function ($message) use ($user, $rendered) {
                    $message->to($user->email, $user->name)
                            ->subject($rendered['subject'])
                            ->html($rendered['body']);
                });
            } else {
                // Fallback to default Blade template
                Mail::send('emails.quotation', [
                    'quotation' => $quotation,
                    'user' => $user,
                ], function ($message) use ($quotation, $user) {
                    $message->to($user->email, $user->name)
                            ->subject('Quotation #' . $quotation->quotation_number);
                });
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send quotation email', [
                'quotation_id' => $quotation->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send bill notification email
     */
    public function sendBillNotification($bill, $user)
    {
        try {
            $smtpConfigured = $this->isSmtpConfigured();
            
            if (!$smtpConfigured) {
                Log::warning('SMTP not configured. Email not sent.', [
                    'bill_id' => $bill->id,
                    'user_id' => $user->id
                ]);
                return false;
            }

            // Try to use template from database
            $template = EmailTemplate::where('type', 'bill')
                ->where('is_active', true)
                ->first();

            if ($template) {
                $data = [
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                    'bill_number' => $bill->bill_number,
                    'amount' => number_format($bill->total, 2),
                    'date' => $bill->created_at->format('F d, Y'),
                    'due_date' => $bill->due_date ? $bill->due_date->format('F d, Y') : 'N/A',
                ];

                $rendered = $template->render($data);

                Mail::send([], [], function ($message) use ($user, $rendered) {
                    $message->to($user->email, $user->name)
                            ->subject($rendered['subject'])
                            ->html($rendered['body']);
                });
            } else {
                // Fallback to default Blade template
                Mail::send('emails.bill-notification', [
                    'bill' => $bill,
                    'user' => $user,
                ], function ($message) use ($bill, $user) {
                    $message->to($user->email, $user->name)
                            ->subject('Bill #' . $bill->bill_number);
                });
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send bill notification email', [
                'bill_id' => $bill->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send payment confirmation email
     */
    public function sendPaymentConfirmation($payment, $bill, $user)
    {
        try {
            $smtpConfigured = $this->isSmtpConfigured();
            
            if (!$smtpConfigured) {
                Log::warning('SMTP not configured. Email not sent.', [
                    'payment_id' => $payment->id,
                    'bill_id' => $bill->id,
                ]);
                return false;
            }

            // Try to use template from database
            $template = EmailTemplate::where('type', 'payment')
                ->where('is_active', true)
                ->first();

            if ($template) {
                $data = [
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                    'transaction_id' => $payment->transaction_id,
                    'amount' => number_format($payment->amount, 2),
                    'bill_number' => $bill->bill_number,
                    'date' => $payment->created_at->format('F d, Y'),
                ];

                $rendered = $template->render($data);

                Mail::send([], [], function ($message) use ($user, $rendered) {
                    $message->to($user->email, $user->name)
                            ->subject($rendered['subject'])
                            ->html($rendered['body']);
                });
            } else {
                // Fallback to default Blade template
                Mail::send('emails.payment-confirmation', [
                    'payment' => $payment,
                    'bill' => $bill,
                    'user' => $user,
                ], function ($message) use ($payment, $user) {
                    $message->to($user->email, $user->name)
                            ->subject('Payment Confirmation - Transaction #' . $payment->transaction_id);
                });
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send payment confirmation email', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send support ticket reply notification
     */
    public function sendSupportReply($supportTicket, $conversation, $user)
    {
        try {
            $smtpConfigured = $this->isSmtpConfigured();
            
            if (!$smtpConfigured) {
                Log::warning('SMTP not configured. Email not sent.', [
                    'ticket_id' => $supportTicket->id,
                    'user_id' => $user->id
                ]);
                return false;
            }

            // Try to use template from database
            $template = EmailTemplate::where('type', 'support')
                ->where('is_active', true)
                ->first();

            if ($template) {
                $data = [
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'company_name' => SystemSetting::get('company_name', 'WMP Creative Agency'),
                    'ticket_number' => $supportTicket->ticket_number,
                    'subject' => $supportTicket->subject,
                    'message' => $conversation->message ?? '',
                    'date' => now()->format('F d, Y'),
                ];

                $rendered = $template->render($data);

                Mail::send([], [], function ($message) use ($user, $rendered) {
                    $message->to($user->email, $user->name)
                            ->subject($rendered['subject'])
                            ->html($rendered['body']);
                });
            } else {
                // Fallback to default Blade template
                Mail::send('emails.support-reply', [
                    'supportTicket' => $supportTicket,
                    'conversation' => $conversation,
                    'user' => $user,
                ], function ($message) use ($supportTicket, $user) {
                    $message->to($user->email, $user->name)
                            ->subject('Re: Support Ticket #' . $supportTicket->ticket_number);
                });
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send support reply email', [
                'ticket_id' => $supportTicket->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send campaign email
     */
    public function sendCampaignEmail($emailTemplate, $recipient, $email)
    {
        try {
            $smtpConfigured = $this->isSmtpConfigured();
            
            if (!$smtpConfigured) {
                Log::warning('SMTP not configured. Campaign email not sent.', [
                    'email_template_id' => $emailTemplate->id,
                    'recipient_email' => $email
                ]);
                return false;
            }

            Mail::send([], [], function ($message) use ($emailTemplate, $recipient, $email) {
                $message->to($email, $recipient->name ?? 'User')
                        ->subject($emailTemplate->subject)
                        ->html($emailTemplate->body);
            });

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send campaign email', [
                'email_template_id' => $emailTemplate->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Check if SMTP is configured
     */
    private function isSmtpConfigured(): bool
    {
        $host = SystemSetting::get('smtp_host');
        $username = SystemSetting::get('smtp_username');
        $password = SystemSetting::get('smtp_password');
        
        return !empty($host) && !empty($username) && !empty($password);
    }
}

