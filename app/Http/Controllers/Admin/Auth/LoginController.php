<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $usePin = $request->has('use_pin') && $request->use_pin;

        // Conditional validation
        $rules = $usePin
            ? ['pin' => 'required|digits:4']
            : [
                'email' => 'required|email',
                'password' => 'required|string|min:8',
            ];

        $request->validate($rules);

        if ($usePin) {
            $admin = Admin::where('pin', $request->pin)->first();
            if (!$admin) {
                return back()->withErrors(['pin' => 'Invalid PIN'])->withInput();
            }
        } else {
            $admin = Admin::where('email', $request->email)->first();
            if (!$admin || !Hash::check($request->password, $admin->password)) {
                return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
            }
        }

        if (!$admin->is_active) {
            return back()->withErrors(['email' => 'Your account is inactive.']);
        }

        Auth::guard('admin')->login($admin, $request->has('remember'));

        $request->session()->regenerate();

        // Prepare premium welcome message
        $greeting = $this->getTimeBasedGreeting();
        $welcomeMessage = "🌟 Welcome back, {$admin->name}!";
        $successMessage = "{$greeting} Access granted to the administration panel.";

        // Store admin name for use in dashboard
        $request->session()->flash('admin_name', $admin->name);
        $request->session()->flash('admin_initial', strtoupper(substr($admin->name, 0, 1)));

        return redirect()->route('admin.dashboard')
            ->with('success', $successMessage)
            ->with('welcome', $welcomeMessage)
            ->with('login_time', now()->format('g:i A'))
            ->with('login_date', now()->format('F j, Y'));
    }

    /**
     * Get time-based greeting
     */
    private function getTimeBasedGreeting(): string
    {
        $hour = now()->hour;

        if ($hour < 12) {
            return '🌅 Good morning!';
        } elseif ($hour < 17) {
            return '☀️ Good afternoon!';
        } elseif ($hour < 20) {
            return '🌇 Good evening!';
        } else {
            return '🌙 Good night!';
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        // Store admin name for logout message
        $adminName = Auth::guard('admin')->user()->name ?? 'Admin';

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('info', "👋 Farewell, {$adminName}! You've been securely logged out.")
            ->with('logout_time', now()->format('g:i A'));
    }
}
