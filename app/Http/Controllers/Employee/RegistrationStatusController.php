<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RegistrationStatusController extends Controller
{
    /**
     * Menampilkan status pendaftaran karyawan yang sedang login.
     */
    public function show(): View
    {
        return view('employee.registration-status', [
            'user' => auth()->user(),
        ]);
    }
}
