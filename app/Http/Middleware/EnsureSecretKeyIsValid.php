<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSecretKeyIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $provided = $request->header('X-SUPER-SECRET-KEY');
        $expected = config('app.super_secret_key');

        if ($provided && strcmp($expected, $provided)==0) {
            return $next($request);
        }

        return response()->json(['error' => 'unauthorized'], 401);
    }
}
