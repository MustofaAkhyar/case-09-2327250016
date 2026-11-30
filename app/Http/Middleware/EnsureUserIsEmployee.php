<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isEmployee()) {
            return redirect()->route('dashboard')
                ->with('error', 'Halaman tersebut khusus untuk karyawan.');
        }

        return $next($request);
    }
}
