<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Create a new notification
     */
    public function create(User $user, string $type, string $title, string $message, ?string $link = null, ?array $data = null): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'data' => $data,
        ]);
    }

    /**
     * Notify user about new message
     */
    public function notifyNewMessage(User $user, string $senderName, ?string $link = null): Notification
    {
        return $this->create(
            $user,
            'message',
            'New Message',
            "You have a new message from {$senderName}",
            $link ?? route('user.messages.index')
        );
    }

    /**
     * Notify user about new bill
     */
    public function notifyNewBill(User $user, $bill, ?string $link = null): Notification
    {
        return $this->create(
            $user,
            'bill',
            'New Bill',
            "A new bill #{$bill->bill_number} has been generated. Amount: ₹" . number_format($bill->total, 2),
            $link ?? route('user.bills.show', $bill),
            ['bill_id' => $bill->id]
        );
    }

    /**
     * Notify user about new quotation
     */
    public function notifyNewQuotation(User $user, $quotation, ?string $link = null): Notification
    {
        return $this->create(
            $user,
            'quotation',
            'New Quotation',
            "A new quotation #{$quotation->quotation_number} has been sent to you. Amount: ₹" . number_format($quotation->total, 2),
            $link ?? route('user.quotations.show', $quotation),
            ['quotation_id' => $quotation->id]
        );
    }

    /**
     * Notify user about project update
     */
    public function notifyProjectUpdate(User $user, $project, string $message, ?string $link = null): Notification
    {
        return $this->create(
            $user,
            'project',
            'Project Update',
            $message,
            $link ?? route('user.projects.show', $project),
            ['project_id' => $project->id]
        );
    }

    /**
     * Notify user about support ticket reply
     */
    public function notifySupportTicketReply(User $user, $supportTicket, ?string $link = null): Notification
    {
        return $this->create(
            $user,
            'ticket',
            'Support Ticket Reply',
            "A new reply has been added to your support ticket #{$supportTicket->ticket_number}",
            $link ?? route('user.support-tickets.show', $supportTicket),
            ['ticket_id' => $supportTicket->id]
        );
    }

    /**
     * Notify user about payment confirmation
     */
    public function notifyPaymentConfirmation(User $user, $payment, $bill, ?string $link = null): Notification
    {
        return $this->create(
            $user,
            'payment',
            'Payment Confirmed',
            "Your payment of ₹" . number_format($payment->amount, 2) . " for bill #{$bill->bill_number} has been confirmed.",
            $link ?? route('user.bills.show', $bill),
            ['payment_id' => $payment->id, 'bill_id' => $bill->id]
        );
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId, int $userId): bool
    {
        $notification = Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->first();

        if ($notification) {
            $notification->markAsRead();
            return true;
        }

        return false;
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Delete notification
     */
    public function delete(int $notificationId, int $userId): bool
    {
        $notification = Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->first();

        if ($notification) {
            $notification->delete();
            return true;
        }

        return false;
    }
}

