<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    /**
     * Display a listing of the shipments.
     */
    public function index()
    {
        // Use paginate instead of get() for Blade links()
        $shipments = Shipment::with(['user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // adjust per page as needed

        return view('admin.shipments.index', compact('shipments'));
    }

    /**
     * Show the form for creating a new shipment.
     */
    public function create()
    {
        // Fetch users and payments for dropdowns
        $users = User::select('id', 'name', 'email')->get();
        $payments = Payment::select('id', 'status')->get();

        return view('admin.shipments.create', compact('users', 'payments'));
    }

    /**
     * Store a newly created shipment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'payment_id' => 'nullable|exists:payments,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'shipment_address' => 'required|string',
            'payment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $shipment = new Shipment();
        $shipment->user_id = $request->user_id;
        $shipment->payment_id = $request->payment_id;
        $shipment->name = $request->name;
        $shipment->amount = $request->amount;
        $shipment->shipment_address = $request->shipment_address;
        $shipment->status = $request->status;

        // Upload payment image if exists
        if ($request->hasFile('payment_image')) {
            $file = $request->file('payment_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/payments'), $filename);
            $shipment->payment_image = $filename;
        }

        // Generate unique order number
        $shipment->order_number = Str::upper('ORD-' . Str::random(8));

        $shipment->save();

        return redirect()->route('admin.shipments.index')->with('success', 'Shipment created successfully.');
    }

    /**
     * Show a single shipment.
     */
    public function show(Shipment $shipment)
    {
        return view('admin.shipments.show', compact('shipment'));
    }

    /**
     * Show the form for editing the shipment.
     */
    public function edit(Shipment $shipment)
    {
        $users = User::select('id', 'name', 'email')->get();
        $payments = Payment::select('id', 'status')->get();

        return view('admin.shipments.edit', compact('shipment', 'users', 'payments'));
    }

    /**
     * Update the shipment.
     */
    public function update(Request $request, Shipment $shipment)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'payment_id' => 'nullable|exists:payments,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'shipment_address' => 'required|string',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'cancellation_reason' => 'nullable|string',
        ]);

        $shipment->update($request->only(
            'user_id',
            'payment_id',
            'name',
            'amount',
            'shipment_address',
            'status',
            'cancellation_reason'
        ));

        return redirect()->route('admin.shipments.index')->with('success', 'Shipment updated successfully.');
    }

    /**
     * Delete a shipment.
     */
    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('admin.shipments.index')->with('success', 'Shipment deleted successfully.');
    }
}
