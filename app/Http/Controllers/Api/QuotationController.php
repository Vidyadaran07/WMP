<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    /**
     * Get user's quotations
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Quotation::where('user_id', $user->id);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $quotations = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $quotations,
        ]);
    }

    /**
     * Get quotation details
     */
    public function show(Quotation $quotation)
    {
        if ($quotation->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $quotation->load('user');

        return response()->json([
            'success' => true,
            'data' => [
                'quotation' => $quotation,
            ],
        ]);
    }

    /**
     * Accept quotation
     */
    public function accept(Quotation $quotation)
    {
        if ($quotation->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($quotation->status !== 'sent') {
            return response()->json([
                'success' => false,
                'message' => 'Only sent quotations can be accepted',
            ], 400);
        }

        $quotation->update(['status' => 'accepted']);

        return response()->json([
            'success' => true,
            'message' => 'Quotation accepted successfully',
            'data' => [
                'quotation' => $quotation,
            ],
        ]);
    }

    /**
     * Reject quotation
     */
    public function reject(Quotation $quotation)
    {
        if ($quotation->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($quotation->status !== 'sent') {
            return response()->json([
                'success' => false,
                'message' => 'Only sent quotations can be rejected',
            ], 400);
        }

        $quotation->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'Quotation rejected',
            'data' => [
                'quotation' => $quotation,
            ],
        ]);
    }
}

