<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SupportTicketController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::where('user_id', Auth::id())
            ->with(['assignedStaff', 'conversations' => function($query) {
                $query->where('is_internal', false)->latest()->limit(1);
            }])
            ->latest()
            ->paginate(15);

        return view('user.support-tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('user.support-tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB max
        ]);

        // Generate ticket number
        $ticketNumber = 'TCK-' . strtoupper(Str::random(8));
        while (SupportTicket::where('ticket_number', $ticketNumber)->exists()) {
            $ticketNumber = 'TCK-' . strtoupper(Str::random(8));
        }

        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        // Create initial conversation from description
        $conversation = $ticket->conversations()->create([
            'user_id' => Auth::id(),
            'message' => $validated['description'],
            'type' => 'user',
            'is_internal' => false,
        ]);

        // Handle file attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('support-tickets/' . $ticket->id, $fileName, 'public');

                $conversation->attachments()->create([
                    'support_ticket_id' => $ticket->id,
                    'user_id' => Auth::id(),
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('user.support-tickets.show', $ticket)
            ->with('success', 'Support ticket created successfully.');
    }

    public function show(SupportTicket $supportTicket)
    {
        // Ensure user can only view their own tickets
        if ($supportTicket->user_id !== Auth::id()) {
            abort(403);
        }

        $supportTicket->load([
            'user',
            'assignedStaff',
            'conversations.user',
            'conversations.attachments'
        ]);

        return view('user.support-tickets.show', compact('supportTicket'));
    }

    public function addConversation(Request $request, SupportTicket $supportTicket)
    {
        if ($supportTicket->user_id !== Auth::id()) {
            abort(403);
        }

        if ($supportTicket->status === 'closed') {
            return back()->with('error', 'Cannot add response to closed ticket.');
        }

        $validated = $request->validate([
            'message' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB max
        ]);

        // Create conversation
        $conversation = $supportTicket->conversations()->create([
            'user_id' => Auth::id(),
            'message' => $validated['message'],
            'type' => 'user',
            'is_internal' => false,
        ]);

        // Handle file attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('support-tickets/' . $supportTicket->id, $fileName, 'public');

                $conversation->attachments()->create([
                    'support_ticket_id' => $supportTicket->id,
                    'user_id' => Auth::id(),
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return back()->with('success', 'Response added successfully.');
    }
}
