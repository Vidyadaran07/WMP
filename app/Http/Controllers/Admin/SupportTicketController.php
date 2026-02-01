<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketConversation;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SupportTicketController extends Controller
{
    /**
     * Display a listing of support tickets.
     */
    public function index(Request $request)
    {
        $query = SupportTicket::with(['user', 'assignedStaff'])->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority !== '') {
            $query->where('priority', $request->priority);
        }

        // Filter by assigned staff (for staff users)
        if (auth()->user()->isStaff()) {
            $query->where('assigned_staff_id', auth()->id());
        }

        // Search by ticket number, subject, or client name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $tickets = $query->paginate(15)->withQueryString();
        $staffMembers = User::where('role', 'staff')->where('status', 'active')->orderBy('name')->get();

        return view('admin.support-tickets.index', compact('tickets', 'staffMembers'));
    }

    /**
     * Show the form for creating a new support ticket.
     */
    public function create()
    {
        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        $staffMembers = User::where('role', 'staff')->where('status', 'active')->orderBy('name')->get();
        return view('admin.support-tickets.create', compact('clients', 'staffMembers'));
    }

    /**
     * Store a newly created support ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'assigned_staff_id' => 'nullable|exists:users,id',
        ]);

        // Generate ticket number
        $ticketNumber = 'TCK-' . strtoupper(Str::random(8));

        // Ensure uniqueness
        while (SupportTicket::where('ticket_number', $ticketNumber)->exists()) {
            $ticketNumber = 'TCK-' . strtoupper(Str::random(8));
        }

        $validated['ticket_number'] = $ticketNumber;

        $ticket = SupportTicket::create($validated);

        return redirect()->route('admin.support-tickets.show', $ticket)
            ->with('success', 'Support ticket created successfully.');
    }

    /**
     * Display the specified support ticket.
     */
    public function show(SupportTicket $supportTicket)
    {
        try {
            $supportTicket->load([
                'user', 
                'assignedStaff',
                'conversations.user',
                'conversations.attachments',
                'attachments'
            ]);
            
            // Verify user relationship exists
            if (!$supportTicket->user) {
                return redirect()->route('admin.support-tickets.index')
                    ->with('error', 'Support ticket is not associated with a valid user.');
            }
            
            $staffMembers = User::where('role', 'staff')->where('status', 'active')->orderBy('name')->get();
            return view('admin.support-tickets.show', compact('supportTicket', 'staffMembers'));
        } catch (\Exception $e) {
            Log::error('Error loading support ticket: ' . $e->getMessage(), [
                'ticket_id' => $supportTicket->id ?? null,
                'exception' => $e
            ]);
            
            return redirect()->route('admin.support-tickets.index')
                ->with('error', 'An error occurred while loading the support ticket.');
        }
    }

    /**
     * Show the form for editing the specified support ticket.
     */
    public function edit(SupportTicket $supportTicket)
    {
        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        $staffMembers = User::where('role', 'staff')->where('status', 'active')->orderBy('name')->get();
        return view('admin.support-tickets.edit', compact('supportTicket', 'clients', 'staffMembers'));
    }

    /**
     * Update the specified support ticket.
     */
    public function update(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'assigned_staff_id' => 'nullable|exists:users,id',
        ]);

        $supportTicket->update($validated);

        return redirect()->route('admin.support-tickets.show', $supportTicket)
            ->with('success', 'Support ticket updated successfully.');
    }

    /**
     * Remove the specified support ticket.
     */
    public function destroy(SupportTicket $supportTicket)
    {
        $supportTicket->delete();

        return redirect()->route('admin.support-tickets.index')
            ->with('success', 'Support ticket deleted successfully.');
    }

    /**
     * Assign ticket to staff member.
     */
    public function assign(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'assigned_staff_id' => 'nullable|exists:users,id',
        ]);

        $updateData = ['assigned_staff_id' => $validated['assigned_staff_id'] ?? null];
        
        // Only set status to in_progress if assigning to someone
        if (!empty($validated['assigned_staff_id'])) {
            $updateData['status'] = 'in_progress';
        }

        $supportTicket->update($updateData);

        return back()->with('success', $validated['assigned_staff_id'] ? 'Ticket assigned successfully.' : 'Ticket unassigned successfully.');
    }

    /**
     * Add conversation/response to ticket.
     */
    public function addConversation(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'is_internal' => 'boolean',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB max
        ]);

        // Create conversation
        $conversation = $supportTicket->conversations()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'type' => auth()->user()->isAdmin() || auth()->user()->isStaff() ? 'staff' : 'user',
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        // Handle file attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('support-tickets/' . $supportTicket->id, $fileName, 'public');

                $conversation->attachments()->create([
                    'support_ticket_id' => $supportTicket->id,
                    'user_id' => auth()->id(),
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Update ticket status if it was resolved/closed
        if ($supportTicket->status === 'closed' && !($validated['is_internal'] ?? false)) {
            $supportTicket->update(['status' => 'open']);
        }

        // Send email notification if reply is from staff and not internal
        if ((auth()->user()->isAdmin() || auth()->user()->isStaff()) && !($validated['is_internal'] ?? false)) {
            $emailService = new EmailService();
            $emailService->sendSupportReply($supportTicket, $conversation, $supportTicket->user);
            
            // Send in-app notification
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifySupportTicketReply($supportTicket->user, $supportTicket);
        }

        return back()->with('success', 'Response added successfully.');
    }

    /**
     * Update ticket status.
     */
    public function updateStatus(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $supportTicket->update(['status' => $validated['status']]);

        return back()->with('success', 'Ticket status updated successfully.');
    }
}
