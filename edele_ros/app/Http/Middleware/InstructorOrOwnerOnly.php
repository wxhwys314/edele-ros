<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InstructorOrOwnerOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if ((auth()->check() && auth()->user()->role === 'owner') || (auth()->check() && auth()->user()->role === 'instructor')) {
            return $next($request);
        }

        return redirect()->back()->with('error', 'Je hebt geen toegang tot deze pagina.');
    }
}
