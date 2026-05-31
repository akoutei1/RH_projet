<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Check if user is authenticated and has required role.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Ensure user must be authenticated first
        if (! $request->user()) {
            return redirect('login');
        }

        // 2. Then check role name (null-safe)
        $userRole = $request->user()->role?->name;

        if (!$userRole) {
            Log::warning('User without role attempted access', ['user_id' => $request->user()->id]);
            abort(403, 'Unauthorized Access: Contact administrator to assign a role.');
        }

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // 3. Block unauthorized access with 403 page
        abort(403, 'Unauthorized Action: You lack the required permissions to view this resource.');
    }
}
