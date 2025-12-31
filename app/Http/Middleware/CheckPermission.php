<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponses;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    use ApiResponses;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        // Here you can implement your permission checking logic
        // For example, check if the authenticated user has the required permission
        $user = $request->user();
        $user->loadMissing('roles.permissions');
        if (!$user->hasPermission($permission)) {
            return $this->error([], "Forbidden: You don't have permission to access this resource." . $permission, 403);
        }
        return $next($request);
    }
}
