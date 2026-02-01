<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BillController extends Controller
{
    /**
     * Display a listing of bills.
     */
    public function index(Request $request)
    {
        $query = Bill::with('user')->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by bill number or client name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('bill_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter overdue bills
        if ($request->has('overdue') && $request->overdue == '1') {
            $query->where('status', 'pending')
                  ->where('due_date', '<', now());
        }

        $bills = $query->paginate(15)->withQueryString();

        return view('admin.bills.index', compact('bills'));
    }

    /**
     * Show the form for creating a new bill.
     */
    public function create()
    {
        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        return view('admin.bills.create', compact('clients'));
    }

    /**
     * Store a newly created bill.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'due_date' => 'nullable|date|after_or_equal:today',
            'status' => 'required|in:pending',
        ]);

        // Calculate totals
        $subtotal = collect($validated['items'])->sum(function($item) {
            return $item['qty'] * $item['price'];
        });

        $taxRate = $validated['tax_rate'] ?? 18; // Default 18% GST
        $tax = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $tax, 2);

        // Generate bill number
        $billNumber = 'BL-' . strtoupper(Str::random(8));

        // Ensure uniqueness
        while (Bill::where('bill_number', $billNumber)->exists()) {
            $billNumber = 'BL-' . strtoupper(Str::random(8));
        }

        $bill = Bill::create([
            'bill_number' => $billNumber,
            'user_id' => $validated['user_id'],
            'description' => $validated['description'],
            'items' => $validated['items'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => 'pending',
            'due_date' => $validated['due_date'] ?? now()->addDays(15),
        ]);

        // Send notification to user
        $user = $bill->user;
        if ($user) {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyNewBill($user, $bill);
        }

        return redirect()->route('admin.bills.show', $bill)
            ->with('success', 'Bill created successfully.');
    }

    /**
     * Display the specified bill.
     */
    public function show(Bill $bill)
    {
        $bill->load('user');
        return view('admin.bills.show', compact('bill'));
    }

    /**
     * Show the form for editing the specified bill.
     */
    public function edit(Bill $bill)
    {
        if ($bill->status === 'paid' || $bill->status === 'cancelled') {
            return redirect()->route('admin.bills.show', $bill)
                ->with('error', 'Cannot edit paid or cancelled bills.');
        }

        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        return view('admin.bills.edit', compact('bill', 'clients'));
    }

    /**
     * Update the specified bill.
     */
    public function update(Request $request, Bill $bill)
    {
        if ($bill->status === 'paid' || $bill->status === 'cancelled') {
            return back()->with('error', 'Cannot update paid or cancelled bills.');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,overdue,cancelled',
        ]);

        // Calculate totals
        $subtotal = collect($validated['items'])->sum(function($item) {
            return $item['qty'] * $item['price'];
        });

        $taxRate = $validated['tax_rate'] ?? 18;
        $tax = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $tax, 2);

        $bill->update([
            'user_id' => $validated['user_id'],
            'description' => $validated['description'],
            'items' => $validated['items'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => $validated['status'],
            'due_date' => $validated['due_date'],
        ]);

        return redirect()->route('admin.bills.show', $bill)
            ->with('success', 'Bill updated successfully.');
    }

    /**
     * Remove the specified bill.
     */
    public function destroy(Bill $bill)
    {
        if ($bill->status === 'paid') {
            return back()->with('error', 'Cannot delete paid bills.');
        }

        $bill->delete();

        return redirect()->route('admin.bills.index')
            ->with('success', 'Bill deleted successfully.');
    }

    /**
     * Mark bill as paid.
     */
    public function markPaid(Bill $bill)
    {
        if ($bill->status === 'paid') {
            return back()->with('error', 'Bill is already marked as paid.');
        }

        $bill->update(['status' => 'paid']);

        // Send payment confirmation email
        $emailService = new EmailService();
        $emailService->sendBillNotification($bill, $bill->user);

        return back()->with('success', 'Bill marked as paid successfully.');
    }

    /**
     * Mark bill as cancelled.
     */
    public function cancel(Bill $bill)
    {
        if ($bill->status === 'paid') {
            return back()->with('error', 'Cannot cancel paid bills.');
        }

        $bill->update(['status' => 'cancelled']);

        return back()->with('success', 'Bill cancelled successfully.');
    }

    /**
     * Generate PDF for bill.
     */
    public function pdf(Bill $bill)
    {
        $bill->load('user');
        
        // Using inline PDF generation (requires barryvdh/laravel-dompdf package)
        // Install with: composer require barryvdh/laravel-dompdf
        
        // Uncomment when package is installed:
        /*
        $pdf = \PDF::loadView('admin.bills.pdf', compact('bill'));
        return $pdf->download("bill-{$bill->bill_number}.pdf");
        */
        
        // For now, return view (can be printed as PDF)
        return view('admin.bills.pdf', compact('bill'));
    }
}
