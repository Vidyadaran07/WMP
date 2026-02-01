<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display a listing of conversations.
     */
    public function index()
    {
        $user = Auth::user();

        // Get all unique users this user has conversations with
        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('recipient_id', $user->id)
            ->with(['sender', 'recipient', 'project'])
            ->latest()
            ->get()
            ->groupBy(function($message) use ($user) {
                if ($message->sender_id === $user->id) {
                    return $message->recipient_id;
                }
                return $message->sender_id;
            })
            ->map(function($messages) use ($user) {
                $otherUser = $messages->first()->sender_id === $user->id 
                    ? $messages->first()->recipient 
                    : $messages->first()->sender;
                
                $lastMessage = $messages->first();
                $unreadCount = $messages->where('recipient_id', $user->id)
                    ->where('is_read', false)
                    ->count();

                return [
                    'user' => $otherUser,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                    'project' => $lastMessage->project,
                ];
            })
            ->sortByDesc(function($conversation) {
                return $conversation['last_message']->created_at;
            });

        $unreadCount = $user->unreadMessagesCount();

        return view('user.messages.index', compact('conversations', 'unreadCount'));
    }

    /**
     * Display the conversation with a specific user.
     */
    public function show(User $user, Request $request)
    {
        $currentUser = Auth::user();

        // Ensure user can only view conversations they're part of
        if ($user->id === $currentUser->id) {
            abort(403, 'Cannot view conversation with yourself.');
        }

        // Get project if specified in route
        $project = null;
        if ($request->route('project')) {
            $project = Project::findOrFail($request->route('project'));
            // Ensure project belongs to current user
            if ($project->user_id !== $currentUser->id) {
                abort(403, 'Unauthorized access to this project.');
            }
        }

        // Get conversation messages
        $messages = $currentUser->conversationWith($user);

        // Filter by project if specified
        if ($project) {
            $messages = $messages->filter(function($message) use ($project) {
                return $message->project_id === $project->id;
            })->values();
        }

        // Mark messages as read
        $messages->each(function($message) use ($currentUser) {
            if ($message->recipient_id === $currentUser->id && !$message->is_read) {
                $message->markAsRead();
            }
        });

        // Get user's projects for project filter
        $projects = $currentUser->projects()->latest()->get();

        return view('user.messages.show', compact('user', 'messages', 'projects', 'project'));
    }

    /**
     * Send a new message.
     */
    public function store(Request $request, User $user)
    {
        $currentUser = Auth::user();

        // Validate
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        // Ensure project belongs to current user if specified
        if ($validated['project_id']) {
            $project = Project::find($validated['project_id']);
            if ($project->user_id !== $currentUser->id) {
                return back()->with('error', 'Invalid project.');
            }
        }

        // Create message
        $message = Message::create([
            'sender_id' => $currentUser->id,
            'recipient_id' => $user->id,
            'project_id' => $validated['project_id'] ?? null,
            'message' => $validated['message'],
        ]);

        // Send notification to recipient
        $notificationService = new \App\Services\NotificationService();
        $link = route('user.messages.show', $user);
        if ($validated['project_id']) {
            $link = route('user.messages.show.project', ['user' => $user->id, 'project' => $validated['project_id']]);
        }
        $notificationService->notifyNewMessage($user, $currentUser->name, $link);

        // Send email notification
        try {
            $emailService = new \App\Services\EmailService();
            // You can add a sendMessageNotification method to EmailService if needed
        } catch (\Exception $e) {
            // Log error but don't fail message creation
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        return back()->with('success', 'Message sent successfully.');
    }
}

