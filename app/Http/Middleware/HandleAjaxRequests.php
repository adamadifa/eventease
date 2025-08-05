<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleAjaxRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // If it's an AJAX request and the response is a redirect, convert it to JSON
        if ($request->ajax() && $response->isRedirection()) {
            return response()->json([
                'success' => true,
                'message' => 'Operation successful!',
                'redirect' => $response->headers->get('Location')
            ]);
        }

        return $response;
    }
}
