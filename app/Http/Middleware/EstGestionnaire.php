<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EstGestionnaire
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
  public function handle(Request $request, Closure $next): Response
{
    if (!$request->user() || $request->user()->role !== 'gestionnaire') {
        abort(403, 'Accès réservé au gestionnaire.');
    }

    return $next($request);
}
}
