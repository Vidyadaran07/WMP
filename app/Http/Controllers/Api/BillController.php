<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    /**
     * Get user's bills
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Bill::where('user_id', $user->id)
            ->with('payments');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $bills = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $bills,
        ]);
    }

    /**
     * Get bill details
     */
    public function show(Bill $bill)
    {
        if ($bill->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $bill->load(['payments', 'user']);

        return response()->json([
            'success' => true,
            'data' => [
                'bill' => $bill,
                'remaining_amount' => $bill->remaining_amount,
                'is_paid' => $bill->isPaid(),
            ],
        ]);
    }
}

