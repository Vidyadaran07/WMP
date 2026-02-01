<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\RazorpayCredential;
use App\Services\EmailService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Create Razorpay order for bill payment
     */
    public function createOrder(Bill $bill)
    {
        // Check if bill is already paid
        if ($bill->isPaid()) {
            return back()->with('error', 'This bill has already been paid.');
        }

        if ($bill->status !== 'pending') {
            return back()->with('error', 'This bill cannot be paid.');
        }

        // Get Razorpay credentials
        $credentials = RazorpayCredential::where('is_active', true)->first();

        if (!$credentials) {
            return back()->with('error', 'Payment gateway is not configured. Please contact administrator.');
        }

        // Initialize Razorpay
        $api = new Api($credentials->key_id, $credentials->key_secret);

        try {
            // Create order
            $orderData = [
                'receipt' => 'bill-' . $bill->bill_number,
                'amount' => $bill->total * 100, // Amount in paise
                'currency' => 'INR',
                'notes' => [
                    'bill_id' => $bill->id,
                    'bill_number' => $bill->bill_number,
                    'user_id' => auth()->id(),
                ]
            ];

            $razorpayOrder = $api->order->create($orderData);

            // Create payment record
            $payment = Payment::create([
                'user_id' => auth()->id(),
                'bill_id' => $bill->id,
                'payment_id' => 'PAY-' . strtoupper(Str::random(10)),
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $bill->total,
                'status' => 'pending',
            ]);

            return view('payments.razorpay', [
                'bill' => $bill,
                'payment' => $payment,
                'order' => $razorpayOrder,
                'keyId' => $credentials->key_id,
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create payment order: ' . $e->getMessage());
        }
    }

    /**
     * Handle Razorpay payment callback
     */
    public function callback(Request $request)
    {
        $input = $request->all();

        // Get Razorpay credentials
        $credentials = RazorpayCredential::where('is_active', true)->first();

        if (!$credentials) {
            return redirect()->route('dashboard')->with('error', 'Payment gateway configuration error.');
        }

        // Initialize Razorpay
        $api = new Api($credentials->key_id, $credentials->key_secret);

        try {
            // Verify payment signature
            $attributes = [
                'razorpay_order_id' => $input['razorpay_order_id'],
                'razorpay_payment_id' => $input['razorpay_payment_id'],
                'razorpay_signature' => $input['razorpay_signature']
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Find payment record
            $payment = Payment::where('razorpay_order_id', $input['razorpay_order_id'])->first();

            if (!$payment) {
                return redirect()->route('dashboard')->with('error', 'Payment record not found.');
            }

            // Update payment
            $payment->update([
                'razorpay_payment_id' => $input['razorpay_payment_id'],
                'status' => 'completed',
                'payment_method' => 'razorpay',
            ]);

            // Update bill status if fully paid
            $bill = $payment->bill;
            if ($bill && $bill->isPaid()) {
                $bill->update(['status' => 'paid']);
            }

            // Send payment confirmation email
            if ($bill) {
                $emailService = new EmailService();
                $emailService->sendPaymentConfirmation($payment, $bill, $bill->user);
                
                // Send WhatsApp notification
                $whatsappService = new \App\Services\WhatsAppService();
                $whatsappService->sendPaymentConfirmation($payment, $bill, $bill->user);
                
                // Send in-app notification
                $notificationService = new \App\Services\NotificationService();
                $notificationService->notifyPaymentConfirmation($bill->user, $payment, $bill);
            }

            return redirect()->route('user.bills.show', $bill)
                ->with('success', 'Payment completed successfully!');

        } catch (\Exception $e) {
            // Payment verification failed
            if (isset($payment)) {
                $payment->update(['status' => 'failed']);
            }

            return redirect()->route('dashboard')
                ->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}
