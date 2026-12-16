<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {

            $user = Auth::user();

            // Blocked users are completely logged out
            if ($user->status === 'blocked') {
                Auth::logout();
                return redirect('/login')->with('error', 'Your account has been blocked. Please contact support.');
            }

            // Locked users can only access allowed routes
            $allowedRoutes = [
                '/user/deposit', // route name
                // add other allowed routes if needed
            ];

            if ($user->status === 'locked' && !in_array($request->route()->getName(), $allowedRoutes)) {
                return redirect()->route('login')->with('error', 'Your account is locked. Please make a deposit to reactivate.');
            }
        }

        return $next($request);
    }
}
