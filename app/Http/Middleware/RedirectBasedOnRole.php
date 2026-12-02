<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if ($request->user()->role == 0) {
            return redirect()->route('requester');
        } elseif ($request->user()->role == 1) {
            return redirect()->route('contractor');
        } elseif ($request->user()->role == 2) {
            return redirect()->route('admin');
        }

        return $next($request);
    }
}
