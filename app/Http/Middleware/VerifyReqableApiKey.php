<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyReqableApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = config('app.reqable_api_key') ?: env('REQABLE_API_KEY');

        if (!$expectedKey) {
            return response()->json(['error' => 'REQABLE_API_KEY is not configured'], 500);
        }

        $providedKey = $request->header('X-API-Key') ?: $request->query('api_key');

        if (!$providedKey || !hash_equals($expectedKey, $providedKey)) {
            return response()->json(['error' => 'Unauthorized — invalid or missing API key'], 401);
        }

        return $next($request);
    }
}
