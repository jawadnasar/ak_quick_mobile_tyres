<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWwwToNonWww
{
    public function handle(Request $request, Closure $next): Response
    {
        if (strtolower($request->getHost()) === 'www.akquickmobiletyres.co.uk') {
            return redirect()->away(
                'https://akquickmobiletyres.co.uk'.$request->getRequestUri(),
                301
            );
        }

        return $next($request);
    }
}
