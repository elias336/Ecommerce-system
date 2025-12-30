<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout()
    {
        // Logout the admin
        Auth::guard('admin')->logout();

        // Option 1: Show logout confirmation page (with CSS/animation)
        return view('admin.auth.logout');

        // Option 2: Immediate redirect to login page
        // return redirect()->route('login');
    }
}
