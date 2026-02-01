<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    protected $fillable = [
        'ticket_number',
        'user_id',
        'subject',
        'description',
        'priority',
        'status',
        'assigned_staff_id',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    /**
     * Get conversations for this ticket
     */
    public function conversations()
    {
        return $this->hasMany(SupportTicketConversation::class)->orderBy('created_at');
    }

    /**
     * Get all attachments for this ticket
     */
    public function attachments()
    {
        return $this->hasMany(SupportTicketAttachment::class)->orderBy('created_at');
    }

    /**
     * Get public conversations (non-internal)
     */
    public function publicConversations()
    {
        return $this->conversations()->where('is_internal', false);
    }

    /**
     * Get internal notes (visible only to staff/admin)
     */
    public function internalNotes()
    {
        return $this->conversations()->where('is_internal', true);
    }
}
