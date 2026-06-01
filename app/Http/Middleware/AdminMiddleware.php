<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $userRole = Auth::user()->role ?? '';

        if (empty($roles)) {
            $roles = ['admin', 'editor'];
        }

        if (!in_array($userRole, $roles)) {
            abort(403, 'Acceso no autorizado.');
        }

        return $next($request);
    }
}
