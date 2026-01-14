<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VerificationRequest;
use App\Http\Requests\Admin\VerificationRequest\StoreVerificationRequest;
use App\Http\Requests\Admin\VerificationRequest\UpdateVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VerificationRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = VerificationRequest::with(['user', 'reviewer'])->latest();

        // Filter by status
        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('national_id', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                    });
            });
        }

        $verificationRequests = $query->paginate(15);

        // Calculate statistics
        $stats = [
            'pending' => VerificationRequest::where('status', 'pending')->count(),
            'approved' => VerificationRequest::where('status', 'approved')->count(),
            'rejected' => VerificationRequest::where('status', 'rejected')->count(),
            'total' => VerificationRequest::count(),
        ];

        return view('admin.verification_requests.index', compact('verificationRequests', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.verification_requests.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(StoreVerificationRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('national_id_image')) {
            $data['national_id_image'] = $request->file('national_id_image')
                ->store('verification_ids', 'public');
        }

        if (in_array($data['status'], ['approved', 'rejected'])) {
            $data['reviewed_at'] = now();
        }

        $verificationRequest = VerificationRequest::create($data);

        return redirect()
            ->route('admin.verification-requests.show', $verificationRequest)
            ->with('success', 'Verification request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VerificationRequest $verificationRequest)
    {
        $verificationRequest->load(['user', 'reviewer']);

        return view('admin.verification_requests.show', compact('verificationRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VerificationRequest $verificationRequest)
    {
        $verificationRequest->load('user');

        return view('admin.verification_requests.edit', compact('verificationRequest'));
    }

    /**
     * Update the specified resource.
     */
    public function update(UpdateVerificationRequest $request, VerificationRequest $verificationRequest)
    {
        $data = $request->validated();

        if ($request->hasFile('national_id_image')) {
            if ($verificationRequest->national_id_image) {
                Storage::disk('public')->delete($verificationRequest->national_id_image);
            }

            $data['national_id_image'] = $request->file('national_id_image')
                ->store('verification_ids', 'public');
        }

        if (
            $request->filled('status') &&
            in_array($data['status'], ['approved', 'rejected']) &&
            $verificationRequest->isPending()
        ) {
            $data['reviewed_at'] = now();
        }

        $verificationRequest->update($data);

        return redirect()
            ->route('admin.verification-requests.show', $verificationRequest)
            ->with('success', 'Verification request updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(VerificationRequest $verificationRequest)
    {
        if ($verificationRequest->national_id_image) {
            Storage::disk('public')->delete($verificationRequest->national_id_image);
        }

        $verificationRequest->delete();

        return redirect()
            ->route('admin.verification-requests.index')
            ->with('success', 'Verification request deleted successfully.');
    }

    /**
     * Approve a verification request.
     * ✅ Sets users.is_verified = 1
     */
    public function approve(VerificationRequest $verificationRequest)
    {
        if (!$verificationRequest->isPending()) {
            return back()->with('error', 'Only pending requests can be approved.');
        }

        DB::transaction(function () use ($verificationRequest) {

            $verificationRequest->update([
                'status' => 'approved',
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            // ✅ VERIFY USER
            $verificationRequest->user->update([
                'is_verified' => 1,
            ]);
        });

        return back()->with('success', 'Verification request approved and user verified successfully.');
    }

    /**
     * Reject a verification request.
     * ❌ Sets users.is_verified = 0
     */
    public function reject(Request $request, VerificationRequest $verificationRequest)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if (!$verificationRequest->isPending()) {
            return back()->with('error', 'Only pending requests can be rejected.');
        }

        DB::transaction(function () use ($request, $verificationRequest) {

            $verificationRequest->update([
                'status' => 'rejected',
                'reviewed_at' => now(),
                'rejection_reason' => $request->rejection_reason,
            ]);

            // ❌ UNVERIFY USER
            $verificationRequest->user->update([
                'is_verified' => 0,
            ]);
        });

        return back()->with('success', '');
    }
}
