<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    /**
     * Display a listing of subscribers.
     */
    public function index(Request $request)
    {
        $query = Subscriber::latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by email, name, or phone
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $subscribers = $query->paginate(15)->withQueryString();

        // Counts for filters
        $statusCounts = [
            'all' => Subscriber::count(),
            'active' => Subscriber::where('status', 'active')->count(),
            'unsubscribed' => Subscriber::where('status', 'unsubscribed')->count(),
            'bounced' => Subscriber::where('status', 'bounced')->count(),
        ];

        return view('admin.subscribers.index', compact('subscribers', 'statusCounts'));
    }

    /**
     * Show the form for creating a new subscriber.
     */
    public function create()
    {
        return view('admin.subscribers.create');
    }

    /**
     * Store a newly created subscriber.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'tags' => 'nullable|string',
        ]);

        $subscriber = Subscriber::create([
            'email' => $validated['email'],
            'name' => $validated['name'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'status' => 'active',
            'subscribed_at' => now(),
            'tags' => $validated['tags'] ? explode(',', $validated['tags']) : null,
        ]);

        return redirect()->route('admin.subscribers.index')
            ->with('success', 'Subscriber added successfully.');
    }

    /**
     * Display the specified subscriber.
     */
    public function show(Subscriber $subscriber)
    {
        return view('admin.subscribers.show', compact('subscriber'));
    }

    /**
     * Show the form for editing the subscriber.
     */
    public function edit(Subscriber $subscriber)
    {
        return view('admin.subscribers.edit', compact('subscriber'));
    }

    /**
     * Update the subscriber.
     */
    public function update(Request $request, Subscriber $subscriber)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email,' . $subscriber->id,
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,unsubscribed,bounced',
            'tags' => 'nullable|string',
        ]);

        $subscriber->update([
            'email' => $validated['email'],
            'name' => $validated['name'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
            'tags' => $validated['tags'] ? explode(',', $validated['tags']) : null,
        ]);

        // Update unsubscribe date if status changed
        if ($validated['status'] === 'unsubscribed' && $subscriber->unsubscribed_at === null) {
            $subscriber->update(['unsubscribed_at' => now()]);
        } elseif ($validated['status'] !== 'unsubscribed') {
            $subscriber->update(['unsubscribed_at' => null]);
        }

        return redirect()->route('admin.subscribers.index')
            ->with('success', 'Subscriber updated successfully.');
    }

    /**
     * Remove the subscriber.
     */
    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.subscribers.index')
            ->with('success', 'Subscriber deleted successfully.');
    }

    /**
     * Toggle subscriber status (subscribe/unsubscribe)
     */
    public function toggleStatus(Subscriber $subscriber)
    {
        if ($subscriber->status === 'active') {
            $subscriber->unsubscribe();
            $message = 'Subscriber unsubscribed successfully.';
        } else {
            $subscriber->resubscribe();
            $message = 'Subscriber resubscribed successfully.';
        }

        return back()->with('success', $message);
    }

    /**
     * Bulk import subscribers
     */
    public function bulkImport(Request $request)
    {
        $validated = $request->validate([
            'subscribers' => 'required|string',
        ]);

        $lines = explode("\n", $validated['subscribers']);
        $imported = 0;
        $errors = [];

        foreach ($lines as $index => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $parts = array_map('trim', explode(',', $line));
            $email = $parts[0] ?? null;
            $name = $parts[1] ?? null;
            $phone = $parts[2] ?? null;

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Line " . ($index + 1) . ": Invalid email format";
                continue;
            }

            try {
                Subscriber::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'phone' => $phone,
                        'status' => 'active',
                        'subscribed_at' => now(),
                    ]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Line " . ($index + 1) . ": " . $e->getMessage();
            }
        }

        $message = "Imported {$imported} subscribers.";
        if (count($errors) > 0) {
            $message .= " " . count($errors) . " errors occurred.";
        }

        return back()->with('success', $message)->with('errors', $errors);
    }
}

