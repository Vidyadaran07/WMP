<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    public function index()
    {
        $bills = Bill::where('user_id', Auth::id())
            ->with('payments')
            ->latest()
            ->paginate(15);

        return view('user.bills.index', compact('bills'));
    }

    public function show(Bill $bill)
    {
        // Ensure user can only view their own bills
        if ($bill->user_id !== Auth::id()) {
            abort(403);
        }

        $bill->load(['payments', 'user']);
        return view('user.bills.show', compact('bill'));
    }
}
