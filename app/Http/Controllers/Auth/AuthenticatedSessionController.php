<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        
        // Update last login timestamp
        $user->update(['last_login' => now()]);

        // Log login activity (non-blocking)
        try {
            app(ActivityLogService::class)->logCustom(
                'logged_in',
                "User logged in: {$user->name} ({$user->email})",
                $user
            );
        } catch (\Exception $e) {
            // Activity logging failed, but don't block login
                Log::warning('Failed to log login activity: ' . $e->getMessage());
        }

        // Redirect based on role
        if ($user->isAdmin() || $user->isStaff()) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return redirect()->intended(route('user.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        // Log logout activity before logout (non-blocking)
        if ($user) {
            try {
                app(ActivityLogService::class)->logCustom(
                    'logged_out',
                    "User logged out: {$user->name} ({$user->email})",
                    $user
                );
            } catch (\Exception $e) {
                // Activity logging failed, but don't block logout
                Log::warning('Failed to log logout activity: ' . $e->getMessage());
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
