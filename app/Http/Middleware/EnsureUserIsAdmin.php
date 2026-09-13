<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Permite accesul în /admin doar utilizatorilor autentificați cu rol admin sau staff.
     * (Ambele roluri intră în panou; unele acțiuni sensibile pot fi restricționate ulterior cu ->isAdmin())
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! in_array($request->user()->role, ['admin', 'staff'], true)) {
            abort(403, 'Nu ai acces la panoul de administrare.');
        }

        return $next($request);
    }
}
