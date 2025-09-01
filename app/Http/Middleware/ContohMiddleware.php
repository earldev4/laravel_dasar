<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContohMiddleware
{
    public function handle(Request $request, Closure $next, string $key, string $status){
        $apiKey = $request->header('X-API-KEY');
        if($apiKey == $key){
            return $next($request);
        } else {
            return response('Forbidden', $status);
        }
    }
}
