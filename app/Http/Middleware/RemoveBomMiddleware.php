<?php

namespace App\Http\Middleware;

use Closure;

class RemoveBomMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        
        $content = $response->getContent();
        if ($content) {
            // Remove BOM
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            $content = preg_replace('/^\xFEFF/', '', $content);
            $content = preg_replace('/^ï»¿/', '', $content);
            $response->setContent($content);
        }
        
        return $response;
    }
}