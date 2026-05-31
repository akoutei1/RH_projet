<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission): Response
    {
        if (! $request->user()) return redirect('login');
        if ($request->user()->hasPermissionTo($permission)) return $next($request);
        abort(403, 'Unauthorized. Missing required permission.');
    }
}
