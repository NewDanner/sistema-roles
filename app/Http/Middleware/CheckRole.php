<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            // Redirigir al panel correcto según su rol real
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.users')->with('error', 'Acceso no autorizado.');
            }
            return redirect()->route('user.profile')->with('error', 'Acceso no autorizado.');
        }

        return $next($request);
    }
}
