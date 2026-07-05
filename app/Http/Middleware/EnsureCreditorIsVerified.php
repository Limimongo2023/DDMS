<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCreditorIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        // Check if user is creditor and not verified
        if ($user && $user->role === 'creditor' && !$user->is_verified) {
            return redirect()->route('creditor.pending.verification')
                ->with('warning', 'Your account is pending admin verification. You will be notified once verified.');
        }
        
        return $next($request);
    }
}