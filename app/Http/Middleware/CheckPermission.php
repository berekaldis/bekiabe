<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('admin.login');
        }

        if (! $user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Insufficient permissions.'], 403);
            }

            return redirect()->route('admin.overview')
                ->with('error', 'You do not have permission to access that module.');
        }

        return $next($request);
    }
}
