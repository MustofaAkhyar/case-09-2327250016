<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        // Pesan notifikasi tetap terbawa ke halaman tujuan
        $request->session()->reflash();

        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isApproved()) {
            return redirect()->route('employee.dashboard');
        }

        return redirect()->route('employee.registration.status');
    }
}
