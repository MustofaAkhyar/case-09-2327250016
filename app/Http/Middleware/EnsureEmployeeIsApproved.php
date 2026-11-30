<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isApproved()) {
            return redirect()->route('employee.registration.status')
                ->with('warning', 'Akun Anda belum disetujui admin, sehingga fitur aplikasi belum dapat digunakan.');
        }

        return $next($request);
    }
}
