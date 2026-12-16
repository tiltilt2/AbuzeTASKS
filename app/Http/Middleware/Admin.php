<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('warning', 'Для доступа к этому разделу необходимо авторизоваться.');
        }

        if (!Auth::user()->isAdmin()) {
            return redirect()
                ->route('orders')
                ->with('error', 'У вас нет прав для доступа к административной панели!');
        }

        return $next($request);
    }
}
