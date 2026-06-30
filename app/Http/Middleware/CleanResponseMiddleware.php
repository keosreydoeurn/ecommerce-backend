<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CleanResponseMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Get content
        $content = $response->getContent();
        
        // Remove BOM if present
        if (substr($content, 0, 3) === "\xEF\xBB\xBF") {
            $content = substr($content, 3);
            $response->setContent($content);
        }
        
        return $response;
    }
}