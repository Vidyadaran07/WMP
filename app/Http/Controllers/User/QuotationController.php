<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('user.quotations.index', compact('quotations'));
    }

    public function show(Quotation $quotation)
    {
        // Ensure user can only view their own quotations
        if ($quotation->user_id !== Auth::id()) {
            abort(403);
        }

        $quotation->load('user');
        return view('user.quotations.show', compact('quotation'));
    }

    public function accept(Quotation $quotation)
    {
        if ($quotation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($quotation->status !== 'sent') {
            return back()->with('error', 'Only sent quotations can be accepted.');
        }

        $quotation->update(['status' => 'accepted']);

        return back()->with('success', 'Quotation accepted successfully.');
    }

    public function reject(Quotation $quotation)
    {
        if ($quotation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($quotation->status !== 'sent') {
            return back()->with('error', 'Only sent quotations can be rejected.');
        }

        $quotation->update(['status' => 'rejected']);

        return back()->with('success', 'Quotation rejected.');
    }
}
