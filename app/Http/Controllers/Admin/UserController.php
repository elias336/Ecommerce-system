<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // list users
    public function index(Request $request)
    {
        $status = $request->query('status', null);

        $users = User::query()
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users.index', compact('users', 'status'));
    }

    // show create form
    public function create()
    {
        $categories = Category::all();
        return view('admin.users.create', compact('categories'));
    }

    // store new user - FIXED VERSION
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'national_id' => 'nullable|string|max:50|unique:users,national_id',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'account_number' => 'nullable|string|max:50|unique:users,account_number',
            'status' => 'nullable|in:active,inactive,banned',
            'is_verified' => 'nullable|boolean',
        ]);

        // Combine first, middle, last into full_name
        $fullName = trim(
            $validated['first_name'] . ' ' .
            ($validated['middle_name'] ?? '') . ' ' .
            $validated['last_name']
        );

        // Clean up extra spaces
        $fullName = preg_replace('/\s+/', ' ', $fullName);

        // Create user data array
        $userData = [
            'full_name' => $fullName,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'national_id' => $validated['national_id'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'is_verified' => $validated['is_verified'] ?? false,
        ];

        // Handle verified_at timestamp
        if (($validated['is_verified'] ?? false) === true) {
            $userData['verified_at'] = now();
        }

        // Handle profile photo upload - store in profile_picture field
        if ($request->hasFile('profile_photo')) {
            $imageName = time() . '_' . Str::random(10) . '.' . $request->file('profile_photo')->getClientOriginalExtension();
            $imagePath = $request->file('profile_photo')->storeAs('users', $imageName, 'public');
            $userData['profile_picture'] = $imagePath;
        }

        // Create the user
        User::create($userData);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }

    // show single user
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    // show edit form
    public function edit(User $user)
    {
        $categories = Category::all();

        // Split full_name into parts for editing
        $nameParts = explode(' ', $user->full_name);
        $user->first_name = $nameParts[0] ?? '';
        $user->last_name = $nameParts[count($nameParts) - 1] ?? '';
        $user->middle_name = count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : '';

        return view('admin.users.edit', compact('user', 'categories'));
    }

    // update user
    public function update(Request $request, User $user)
    {
        // Validate the request
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $user->id,
            'national_id' => 'nullable|string|max:50|unique:users,national_id,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'account_number' => 'nullable|string|max:50|unique:users,account_number,' . $user->id,
            'status' => 'nullable|in:active,inactive,banned',
            'is_verified' => 'nullable|boolean',
        ]);

        // Combine first, middle, last into full_name
        $fullName = trim(
            $validated['first_name'] . ' ' .
            ($validated['middle_name'] ?? '') . ' ' .
            $validated['last_name']
        );

        // Clean up extra spaces
        $fullName = preg_replace('/\s+/', ' ', $fullName);

        // Update user data
        $userData = [
            'full_name' => $fullName,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
            'national_id' => $validated['national_id'] ?? $user->national_id,
            'account_number' => $validated['account_number'] ?? $user->account_number,
            'status' => $validated['status'] ?? $user->status,
            'is_verified' => $validated['is_verified'] ?? $user->is_verified,
        ];

        // Handle password update
        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        // Handle verified_at timestamp
        if (($validated['is_verified'] ?? false) === true && !$user->verified_at) {
            $userData['verified_at'] = now();
        } elseif (($validated['is_verified'] ?? false) === false) {
            $userData['verified_at'] = null;
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old image if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $imageName = time() . '_' . Str::random(10) . '.' . $request->file('profile_photo')->getClientOriginalExtension();
            $imagePath = $request->file('profile_photo')->storeAs('users', $imageName, 'public');
            $userData['profile_picture'] = $imagePath;
        }

        // Update the user
        $user->update($userData);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    // delete user
    public function destroy(User $user)
    {
        // Delete profile picture if exists
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }

    // Ban user - UPDATED FOR AJAX
    public function ban(Request $request, User $user)
    {
        try {
            // Check if it's an AJAX request
            if ($request->expectsJson() || $request->is('api/*') || $request->ajax()) {
                $request->validate([
                    'reason' => 'required|string|max:500',
                ]);

                $user->update([
                    'status' => 'banned',
                    'ban_reason' => $request->reason,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'User banned successfully!',
                    'user_id' => $user->id,
                    'new_status' => 'banned'
                ]);
            } else {
                // For regular form submission
                $user->update([
                    'status' => 'banned',
                    'ban_reason' => $request->reason ?? 'No reason provided',
                ]);

                return back()->with('success', 'User banned successfully!');
            }
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->is('api/*') || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to ban user: ' . $e->getMessage(),
                ], 500);
            } else {
                return back()->with('error', 'Failed to ban user: ' . $e->getMessage());
            }
        }
    }

    // Unban user - UPDATED FOR AJAX
    public function unban(Request $request, User $user)
    {
        try {
            // Check if it's an AJAX request
            if ($request->expectsJson() || $request->is('api/*') || $request->ajax()) {
                $user->update([
                    'status' => 'active',
                    'ban_reason' => null,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'User unbanned successfully!',
                    'user_id' => $user->id,
                    'new_status' => 'active'
                ]);
            } else {
                // For regular form submission
                $user->update([
                    'status' => 'active',
                    'ban_reason' => null,
                ]);

                return back()->with('success', 'User unbanned successfully!');
            }
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->is('api/*') || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to unban user: ' . $e->getMessage(),
                ], 500);
            } else {
                return back()->with('error', 'Failed to unban user: ' . $e->getMessage());
            }
        }
    }

    // Verify user
    public function verify(User $user)
    {
        $user->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);
        return back()->with('success', 'User verified successfully!');
    }
}
