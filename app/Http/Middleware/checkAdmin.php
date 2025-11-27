<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use function auth; 
use Symfony\Component\HttpFoundation\Response;

class checkAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!auth()->check()) {
            return response()->json([
                "message" => "Access denied. Unauthorized user",
            ], 403);
        }

        // Allowed roles
        $allowedRoles = ["admin", "manager", "sale"];

        // Check role
        if (!in_array(auth()->user()->role, $allowedRoles)) {
            return response()->json([
                "message" => "Access denied. Admin, Manager, or Sale only",
            ], 403);
        }

        return $next($request);
    }


}
