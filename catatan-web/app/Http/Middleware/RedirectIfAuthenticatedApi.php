<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticatedApi
{
    public function handle(Request $request, Closure $next): Response
    {
        return $request->session()->has('api_token')
            ? redirect()->route('dashboard')
            : $next($request);
    }
}
