<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    // Display admin profile page
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    // Update profile info, avatar, 2FA, and PIN
    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'role' => 'required|in:admin,super_admin,moderator',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'remove_avatar' => 'nullable|boolean',
            'two_factor' => 'nullable|boolean',
            'pin' => 'nullable|digits:4',
        ]);

        // Convert empty strings to null for phone and address
        $validated['phone'] = trim($validated['phone'] ?? '') === '' ? null : trim($validated['phone']);
        $validated['address'] = trim($validated['address'] ?? '') === '' ? null : trim($validated['address']);

        // Remove avatar if checked
        if ($request->has('remove_avatar') && $request->remove_avatar) {
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $admin->avatar = null;
        }

        // Upload new avatar
        if ($request->hasFile('avatar')) {
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $file = $request->file('avatar');
            $filename = 'admin_' . $admin->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('avatars/admin', $filename, 'public');
            $admin->avatar = $path;
        }

        // Handle 2FA
        if ($request->has('two_factor') && $request->two_factor) {
            if (!$admin->two_factor_secret) {
                // Generate a 16-character secret for TOTP apps
                $admin->two_factor_secret = strtoupper(Str::random(16));
            }
            $admin->two_factor_enabled = true;
        } else {
            $admin->two_factor_enabled = false;
            $admin->two_factor_secret = null;
        }

        // Handle 4-digit PIN
        if ($request->filled('pin')) {
            $admin->pin = $validated['pin'];
        }

        // Update admin info
        $admin->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'], // This will be null if empty
            'address' => $validated['address'], // This will be null if empty
            'role' => $validated['role'],
            'avatar' => $admin->avatar,
            'two_factor_enabled' => $admin->two_factor_enabled,
            'two_factor_secret' => $admin->two_factor_secret,
            'pin' => $admin->pin ?? null,
        ]);

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect'])->withInput();
        }

        $admin->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('admin.profile')->with('success', 'Password updated successfully!');
    }
}
