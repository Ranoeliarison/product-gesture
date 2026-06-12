<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->type !== 'client') {
            return response()->json(['message' => 'Accès réservé aux clients.'], 403);
        }

        return $next($request);
    }
}
