<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (! isset($user->role) || ! in_array($user->role, ['staff', 'admin', 'kitchen'])) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
