<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\User;
use App\Services\EmailService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuotationController extends Controller
{
    /**
     * Display a listing of quotations.
     */
    public function index(Request $request)
    {
        $query = Quotation::with('user')->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by quotation number or client name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $quotations = $query->paginate(15)->withQueryString();

        return view('admin.quotations.index', compact('quotations'));
    }

    /**
     * Show the form for creating a new quotation.
     */
    public function create()
    {
        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        return view('admin.quotations.create', compact('clients'));
    }

    /**
     * Store a newly created quotation.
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
            'valid_until' => 'nullable|date|after:today',
            'status' => 'required|in:draft,sent',
        ]);

        // Calculate totals
        $subtotal = collect($validated['items'])->sum(function($item) {
            return $item['qty'] * $item['price'];
        });

        $taxRate = $validated['tax_rate'] ?? 18; // Default 18% GST
        $tax = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $tax, 2);

        // Generate quotation number
        $quotationNumber = 'QT-' . strtoupper(Str::random(8));

        // Ensure uniqueness
        while (Quotation::where('quotation_number', $quotationNumber)->exists()) {
            $quotationNumber = 'QT-' . strtoupper(Str::random(8));
        }

        $quotation = Quotation::create([
            'quotation_number' => $quotationNumber,
            'user_id' => $validated['user_id'],
            'description' => $validated['description'],
            'items' => $validated['items'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => $validated['status'],
            'valid_until' => $validated['valid_until'] ?? now()->addDays(30),
        ]);

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation created successfully.');
    }

    /**
     * Display the specified quotation.
     */
    public function show(Quotation $quotation)
    {
        $quotation->load('user');
        return view('admin.quotations.show', compact('quotation'));
    }

    /**
     * Show the form for editing the specified quotation.
     */
    public function edit(Quotation $quotation)
    {
        if ($quotation->status === 'accepted' || $quotation->status === 'expired') {
            return redirect()->route('admin.quotations.show', $quotation)
                ->with('error', 'Cannot edit accepted or expired quotations.');
        }

        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        return view('admin.quotations.edit', compact('quotation', 'clients'));
    }

    /**
     * Update the specified quotation.
     */
    public function update(Request $request, Quotation $quotation)
    {
        if ($quotation->status === 'accepted' || $quotation->status === 'expired') {
            return back()->with('error', 'Cannot update accepted or expired quotations.');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'valid_until' => 'nullable|date',
            'status' => 'required|in:draft,sent,accepted,rejected',
        ]);

        // Calculate totals
        $subtotal = collect($validated['items'])->sum(function($item) {
            return $item['qty'] * $item['price'];
        });

        $taxRate = $validated['tax_rate'] ?? 18;
        $tax = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $tax, 2);

        $quotation->update([
            'user_id' => $validated['user_id'],
            'description' => $validated['description'],
            'items' => $validated['items'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => $validated['status'],
            'valid_until' => $validated['valid_until'],
        ]);

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation updated successfully.');
    }

    /**
     * Remove the specified quotation.
     */
    public function destroy(Quotation $quotation)
    {
        if ($quotation->status === 'accepted') {
            return back()->with('error', 'Cannot delete accepted quotations.');
        }

        $quotation->delete();

        return redirect()->route('admin.quotations.index')
            ->with('success', 'Quotation deleted successfully.');
    }

    /**
     * Send quotation email to client.
     */
    public function send(Quotation $quotation)
    {
        if ($quotation->status !== 'draft') {
            return back()->with('error', 'Only draft quotations can be sent.');
        }

        $quotation->update(['status' => 'sent']);

        // Send email notification
        $emailService = new EmailService();
        $emailSent = $emailService->sendQuotation($quotation, $quotation->user);
        
        // Send WhatsApp notification
        $whatsappService = new WhatsAppService();
        $whatsappService->sendQuotationNotification($quotation, $quotation->user);

        // Send in-app notification
        $notificationService = new \App\Services\NotificationService();
        $notificationService->notifyNewQuotation($quotation->user, $quotation);

        if ($emailSent) {
            return back()->with('success', 'Quotation sent to client successfully. Email and WhatsApp notifications sent.');
        } else {
            return back()->with('success', 'Quotation sent to client successfully. Email failed (SMTP not configured).');
        }
    }

    /**
     * Generate PDF for quotation.
     */
    public function pdf(Quotation $quotation)
    {
        $quotation->load('user');
        
        // Using inline PDF generation (requires barryvdh/laravel-dompdf package)
        // Install with: composer require barryvdh/laravel-dompdf
        
        // Uncomment when package is installed:
        /*
        $pdf = \PDF::loadView('admin.quotations.pdf', compact('quotation'));
        return $pdf->download("quotation-{$quotation->quotation_number}.pdf");
        */
        
        // For now, return view (can be printed as PDF)
        return view('admin.quotations.pdf', compact('quotation'));
    }

    /**
     * Mark quotation as accepted.
     */
    public function accept(Quotation $quotation)
    {
        if ($quotation->status !== 'sent') {
            return back()->with('error', 'Only sent quotations can be accepted.');
        }

        $quotation->update(['status' => 'accepted']);

        return back()->with('success', 'Quotation marked as accepted.');
    }

    /**
     * Mark quotation as rejected.
     */
    public function reject(Quotation $quotation)
    {
        if ($quotation->status !== 'sent') {
            return back()->with('error', 'Only sent quotations can be rejected.');
        }

        $quotation->update(['status' => 'rejected']);

        return back()->with('success', 'Quotation marked as rejected.');
    }
}
