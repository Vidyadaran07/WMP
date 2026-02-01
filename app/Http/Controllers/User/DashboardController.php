<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_projects' => $user->projects()->count(),
            'active_projects' => $user->projects()->whereIn('status', ['planning', 'in_progress'])->count(),
            'pending_bills' => $user->bills()->whereIn('status', ['pending'])->count(),
            'open_tickets' => $user->supportTickets()->whereIn('status', ['open', 'in_progress'])->count(),
        ];

        $activeProjects = $user->projects()->whereIn('status', ['planning', 'in_progress'])->latest()->take(5)->get();
        $recentQuotations = $user->quotations()->latest()->take(5)->get();
        $recentBills = $user->bills()->latest()->take(5)->get();

        return view('user.dashboard.index', compact('stats', 'activeProjects', 'recentQuotations', 'recentBills'));
    }
}
