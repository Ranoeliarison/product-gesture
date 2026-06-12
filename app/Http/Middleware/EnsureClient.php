<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('client')->check() || Auth::guard('client')->user()->type !== 'client') {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
