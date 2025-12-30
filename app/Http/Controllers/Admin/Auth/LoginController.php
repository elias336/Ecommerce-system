<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Show the admin login form
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        // 1. Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        // 2. Fetch the admin from the database
        $admin = Admin::where('email', $email)->first();

        if (!$admin) {
            return back()->withErrors(['email' => 'Admin not found.'])->withInput();
        }

        // 3. Check if password matches
        if (!Hash::check($password, $admin->password)) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        // 4. Check if admin is active
        if (!$admin->is_active) {
            return back()->withErrors(['email' => 'Your account is inactive.']);
        }

        // 5. Login the admin using the admin guard
        Auth::guard('admin')->login($admin);

        // 6. Regenerate session to prevent session fixation
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Login successful');
    }

    /**
     * Logout admin
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
