<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->secure() && app()->environment('local', 'production')) {
            $host = $request->getHost();
            $uri = $request->getRequestUri();
            return redirect()->to('https://' . $host . ':8443' . $uri);
        }

        return $next($request);
    }
}
